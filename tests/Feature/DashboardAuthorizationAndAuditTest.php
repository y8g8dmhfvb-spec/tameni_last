<?php

namespace Tests\Feature;

use App\Models\AdminActionLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * View permission must never grant send / approve / reject / moderation,
 * every action is denied without its own permission, and actions are audited
 * without storing verification codes or card data.
 */
class DashboardAuthorizationAndAuditTest extends TestCase
{
    use RefreshDatabase;

    private const MISSING_VISITOR = 999999;

    private User $viewer;
    private User $cardManager;
    private User $promptSender;
    private User $clientManager;
    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['access-dashboard', 'dashboard-manage-cards', 'dashboard-send-prompts', 'dashboard-manage-clients'] as $p) {
            Permission::findOrCreate($p, 'web');
        }

        $this->viewer = $this->makeUser('viewer', ['access-dashboard']);
        $this->cardManager = $this->makeUser('staff', ['access-dashboard', 'dashboard-manage-cards']);
        $this->promptSender = $this->makeUser('staff', ['access-dashboard', 'dashboard-send-prompts']);
        $this->clientManager = $this->makeUser('staff', ['access-dashboard', 'dashboard-manage-clients']);
        $this->superAdmin = $this->makeUser('super_admin', []);
    }

    private function makeUser(string $role, array $permissions): User
    {
        $user = User::factory()->create(['role' => $role, 'is_active' => true]);
        if ($permissions) {
            $user->givePermissionTo($permissions);
        }
        return $user;
    }

    /** @return array<string, array{string, array}> */
    public static function promptActions(): array
    {
        return [
            'send-nafath' => ['/dashboard/send-nafath', ['visitor_id' => self::MISSING_VISITOR, 'nafath_code' => '42']],
            'send-otp' => ['/dashboard/send-otp', ['visitor_id' => self::MISSING_VISITOR]],
            'redirect-user' => ['/dashboard/redirect-user', ['visitor_id' => self::MISSING_VISITOR, 'end_point' => 11]],
        ];
    }

    /** @return array<string, array{string, array}> */
    public static function cardActions(): array
    {
        return [
            'approve-card' => ['/dashboard/approve-card', ['visitor_id' => self::MISSING_VISITOR]],
            'reject-card' => ['/dashboard/reject-card', ['visitor_id' => self::MISSING_VISITOR]],
        ];
    }

    /** @return array<string, array{string, array}> */
    public static function clientActions(): array
    {
        return [
            'toggle-block' => ['/dashboard/toggle-block', ['visitor_id' => self::MISSING_VISITOR]],
            'archive-user' => ['/dashboard/archive-user', ['visitor_id' => self::MISSING_VISITOR]],
            'unarchive-user' => ['/dashboard/unarchive-user', ['visitor_id' => self::MISSING_VISITOR]],
            'delete-session' => ['/dashboard/delete-session', ['visitor_id' => self::MISSING_VISITOR]],
            'bulk-action' => ['/dashboard/bulk-action', ['action' => 'archive', 'visitor_ids' => [self::MISSING_VISITOR]]],
        ];
    }

    /** @return array<string, array{string, array}> */
    public static function allActions(): array
    {
        return array_merge(self::promptActions(), self::cardActions(), self::clientActions());
    }

    // ─── View permission ───────────────────────────────────────

    public function test_viewer_can_open_dashboard_and_poll_data(): void
    {
        $this->actingAs($this->viewer)->get('/dashboard')->assertOk();
        $this->actingAs($this->viewer)->getJson('/dashboard/data')->assertOk();
    }

    /** @dataProvider allActions */
    public function test_view_permission_alone_cannot_run_any_action(string $uri, array $payload): void
    {
        $this->actingAs($this->viewer)->postJson($uri, $payload)->assertForbidden();
    }

    // ─── Each action needs its own permission ─────────────────

    /** @dataProvider promptActions */
    public function test_prompt_actions_denied_without_send_permission(string $uri, array $payload): void
    {
        $this->actingAs($this->cardManager)->postJson($uri, $payload)->assertForbidden();
        $this->actingAs($this->clientManager)->postJson($uri, $payload)->assertForbidden();
        $this->assertNotSame(403, $this->actingAs($this->promptSender)->postJson($uri, $payload)->status());
    }

    /** @dataProvider cardActions */
    public function test_card_actions_denied_without_card_permission(string $uri, array $payload): void
    {
        $this->actingAs($this->promptSender)->postJson($uri, $payload)->assertForbidden();
        $this->actingAs($this->clientManager)->postJson($uri, $payload)->assertForbidden();
        $this->assertNotSame(403, $this->actingAs($this->cardManager)->postJson($uri, $payload)->status());
    }

    /** @dataProvider clientActions */
    public function test_client_actions_denied_without_client_permission(string $uri, array $payload): void
    {
        $this->actingAs($this->promptSender)->postJson($uri, $payload)->assertForbidden();
        $this->actingAs($this->cardManager)->postJson($uri, $payload)->assertForbidden();
        $this->assertNotSame(403, $this->actingAs($this->clientManager)->postJson($uri, $payload)->status());
    }

    /** @dataProvider allActions */
    public function test_super_admin_is_not_blocked_by_action_gates(string $uri, array $payload): void
    {
        $this->assertNotSame(403, $this->actingAs($this->superAdmin)->postJson($uri, $payload)->status());
    }

    /** @dataProvider allActions */
    public function test_guest_gets_401_on_every_action(string $uri, array $payload): void
    {
        $this->postJson($uri, $payload)->assertUnauthorized();
    }

    // ─── Unified login URL ─────────────────────────────────────

    public function test_login_lives_at_dashboard_login_only(): void
    {
        $this->assertSame(url('/dashboard/login'), route('super_admin.login'));
        $this->get('/dashboard/login')->assertOk();
        $this->get('/super_admin/login')->assertNotFound();
        $this->get('/dashboard')->assertRedirect(route('super_admin.login'));
    }

    // ─── Audit log ─────────────────────────────────────────────

    public function test_denied_action_is_audited_with_actor_and_outcome(): void
    {
        $this->actingAs($this->viewer)->postJson('/dashboard/approve-card', ['visitor_id' => self::MISSING_VISITOR])
            ->assertForbidden();

        $log = AdminActionLog::latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame('APPROVE_CARD', $log->action);
        $this->assertSame('denied', $log->status);
        $this->assertSame($this->viewer->id, $log->user_id);
        $this->assertNotNull($log->created_at);
    }

    public function test_allowed_action_audit_never_stores_the_code(): void
    {
        $this->actingAs($this->promptSender)->postJson('/dashboard/send-nafath', [
            'visitor_id' => self::MISSING_VISITOR,
            'nafath_code' => '42',
        ]);

        $log = AdminActionLog::where('action', 'SEND_NAFATH')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame($this->promptSender->id, $log->user_id);
        $this->assertArrayNotHasKey('nafath_code', $log->details ?? []);
        $this->assertStringNotContainsString('"42"', json_encode($log->details));
    }

    public function test_audit_logger_redacts_secret_keys(): void
    {
        $clean = AuditLogger::sanitize([
            'nafath_code' => '42', 'otp_code' => '123456', 'cvv' => '999',
            'card_number' => '4111111111111111', 'pin' => '1234', 'visitor_id' => 7,
        ]);

        foreach (['nafath_code', 'otp_code', 'cvv', 'card_number', 'pin'] as $key) {
            $this->assertSame('[REDACTED]', $clean[$key]);
        }
        $this->assertSame(7, $clean['visitor_id']);
    }
}
