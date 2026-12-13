<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Real HTTP tests for Reverb channel authorization.
 *
 * Every request goes through the HTTP kernel (web middleware, sessions, cookie
 * encryption, throttling) to the two endpoints the browser uses:
 *   POST /broadcasting/auth          Laravel's BroadcastController (web + super_admin guards)
 *   POST /broadcasting/visitor-auth  VisitorBroadcastAuthController (session / bcare_vid cookie)
 *
 * The numbers in the test names match the authorization matrix (cases 1–20).
 * A 200 response must carry a signed `auth` string; a refusal must be 403.
 */
class ReverbAuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SOCKET_ID = '1234.5678';

    /** Headers pusher-js / Laravel Echo send with the channel auth request (form-encoded body). */
    private const ECHO_HEADERS = ['Accept' => 'application/json', 'X-Requested-With' => 'XMLHttpRequest'];

    // ── helpers ─────────────────────────────────────────────────────────────

    private function auth(string $channel, array $extra = []): TestResponse
    {
        return $this->withHeaders(self::ECHO_HEADERS)
            ->post('/broadcasting/auth', ['channel_name' => $channel, 'socket_id' => self::SOCKET_ID] + $extra);
    }

    private function visitorAuth(string $channel, array $extra = []): TestResponse
    {
        return $this->withHeaders(self::ECHO_HEADERS)
            ->post('/broadcasting/visitor-auth', ['channel_name' => $channel, 'socket_id' => self::SOCKET_ID] + $extra);
    }

    private function assertGranted(TestResponse $response, string $channel): void
    {
        $response->assertOk();
        $auth = (string) $response->json('auth');
        [$key, $signature] = array_pad(explode(':', $auth, 2), 2, '');
        $this->assertSame(config('broadcasting.connections.reverb.key'), $key, 'auth must be signed with the app key');
        $this->assertSame(
            hash_hmac('sha256', self::SOCKET_ID.':'.$channel, config('broadcasting.connections.reverb.secret')),
            $signature,
            'auth signature must be valid for this socket and channel'
        );
    }

    private function assertDenied(TestResponse $response): void
    {
        $response->assertForbidden();
        $this->assertNull($response->json('auth'));
    }

    private function webUser(?string $role = null): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'Test '.($role ?? 'plain'),
            'email' => Str::random(8).'@example.test',
            'password' => bcrypt('secret'),
            'role' => $role ?? 'user',
        ])->save();

        return $user;
    }

    private function admin(int $status, int $type): Admin
    {
        $admin = new Admin();
        $admin->forceFill([
            'name' => "Admin s{$status} t{$type}",
            'email' => Str::random(8).'@example.test',
            'phone' => '0500000000',
            'password' => bcrypt('secret'),
            'status' => $status,
            'type' => $type,
        ])->save();

        return $admin;
    }

    private function asVisitor(string $sid): static
    {
        // Encrypted by the test client exactly as EncryptCookies expects.
        return $this->withCookie('bcare_vid', $sid);
    }

    // ── 1. CSRF ─────────────────────────────────────────────────────────────

    public function test_01_csrf_behaviour_of_both_endpoints(): void
    {
        // CSRF is skipped while running unit tests; leave the testing env for this case only.
        $this->app['env'] = 'production';
        $sid = (string) Str::uuid();

        // visitor-auth is a normal web POST: no token, no signature.
        // App\Exceptions\Handler turns TokenMismatchException into 422 JSON for XHR clients.
        $response = $this->asVisitor($sid)->visitorAuth("private-client.{$sid}");
        $response->assertStatus(422)->assertJson(['code' => 'CSRF_TOKEN_MISMATCH']);
        $this->assertNull($response->json('auth'));

        // Laravel's Broadcast::routes() excludes VerifyCsrfToken from /broadcasting/auth by
        // design: the answer is only a signature bound to the caller's socket_id, and the
        // channel callback still decides. Without a session it is refused (403), not 419.
        $this->assertDenied($this->auth('private-dashboard'));
    }

    // ── 2–4. guests ─────────────────────────────────────────────────────────

    public function test_02_guest_is_refused_on_every_private_channel(): void
    {
        foreach (['private-dashboard', 'private-admin.live', 'private-customer.5', 'private-App.Models.User.1'] as $channel) {
            $this->assertDenied($this->auth($channel));
        }
    }

    public function test_03_visitor_auth_without_customer_session_is_refused(): void
    {
        $this->assertDenied($this->visitorAuth('private-customer.5'));
    }

    public function test_04_visitor_auth_without_bcare_vid_cookie_is_refused(): void
    {
        $this->assertDenied($this->visitorAuth('private-client.'.Str::uuid()));
    }

    // ── 5–7. anonymous visitors (bcare_vid) ────────────────────────────────

    public function test_05_visitor_gets_own_client_channel(): void
    {
        $sid = (string) Str::uuid();
        $this->assertGranted($this->asVisitor($sid)->visitorAuth("private-client.{$sid}"), "private-client.{$sid}");
    }

    public function test_06_visitor_cannot_get_another_visitors_channel_idor(): void
    {
        $this->assertDenied($this->asVisitor((string) Str::uuid())->visitorAuth('private-client.'.Str::uuid()));
    }

    public function test_07_forged_cookie_or_sid_in_body_is_ignored(): void
    {
        $victim = (string) Str::uuid();

        // Plain (unencrypted) cookie value: decryption fails, no identity.
        $this->assertDenied(
            $this->withUnencryptedCookie('bcare_vid', $victim)->visitorAuth("private-client.{$victim}")
        );

        // Identity is never read from request input.
        $this->assertDenied(
            $this->asVisitor((string) Str::uuid())->visitorAuth("private-client.{$victim}", ['sid' => $victim, 'visitor_sid' => $victim])
        );

        // Not a UUID.
        $this->assertDenied($this->asVisitor('not-a-uuid')->visitorAuth('private-client.not-a-uuid'));
    }

    // ── 8–12. wizard customers (session current_client_id) ─────────────────

    public function test_08_customer_gets_own_customer_channel(): void
    {
        $this->assertGranted(
            $this->withSession(['current_client_id' => 5])->visitorAuth('private-customer.5'),
            'private-customer.5'
        );
    }

    public function test_09_customer_cannot_get_another_customers_channel_idor(): void
    {
        $this->assertDenied($this->withSession(['current_client_id' => 5])->visitorAuth('private-customer.6'));
    }

    public function test_10_client_id_in_request_body_does_not_override_session(): void
    {
        $this->assertDenied(
            $this->withSession(['current_client_id' => 5])
                ->visitorAuth('private-customer.6', ['client_id' => 6, 'current_client_id' => 6])
        );
    }

    public function test_11_customer_or_visitor_cannot_reach_admin_channels_through_visitor_auth(): void
    {
        $sid = (string) Str::uuid();
        foreach (['private-dashboard', 'private-admin.live', 'private-App.Models.User.1'] as $channel) {
            $this->assertDenied(
                $this->asVisitor($sid)->withSession(['current_client_id' => 5])->visitorAuth($channel)
            );
        }
    }

    public function test_12_customer_session_is_not_accepted_by_broadcasting_auth(): void
    {
        $this->assertDenied($this->withSession(['current_client_id' => 5])->auth('private-customer.5'));
    }

    // ── 13–15. dashboard users (web guard) ─────────────────────────────────

    public function test_13_web_user_without_role_is_refused_everywhere(): void
    {
        $this->actingAs($this->webUser(), 'web');

        foreach (['private-dashboard', 'private-admin.live', 'private-customer.5'] as $channel) {
            $this->assertDenied($this->auth($channel));
        }
    }

    public function test_14_web_user_gets_only_own_user_channel_idor(): void
    {
        $user = $this->webUser();
        $other = $this->webUser();
        $this->actingAs($user, 'web');

        $this->assertGranted($this->auth("private-App.Models.User.{$user->id}"), "private-App.Models.User.{$user->id}");
        $this->assertDenied($this->auth("private-App.Models.User.{$other->id}"));
    }

    public function test_15_viewer_and_admin_roles_get_dashboard_and_live_channels(): void
    {
        foreach (['viewer', 'admin'] as $role) {
            $this->actingAs($this->webUser($role), 'web');
            $this->assertGranted($this->auth('private-dashboard'), 'private-dashboard');
            $this->assertGranted($this->auth('private-admin.live'), 'private-admin.live');
            $this->assertDenied($this->auth('private-customer.5'));
        }
    }

    // ── 16–19. super_admin guard ────────────────────────────────────────────

    public function test_16_active_super_admin_gets_dashboard_and_live_channels(): void
    {
        $this->actingAs($this->admin(status: 1, type: 1), 'super_admin');

        $this->assertGranted($this->auth('private-dashboard'), 'private-dashboard');
        $this->assertGranted($this->auth('private-admin.live'), 'private-admin.live');
    }

    public function test_17_disabled_admin_is_refused_dashboard_channel(): void
    {
        foreach ([0, 2] as $status) {
            $this->actingAs($this->admin(status: $status, type: 1), 'super_admin');
            $this->assertDenied($this->auth('private-dashboard'));
        }
    }

    public function test_18_disabled_admin_is_refused_admin_live_channel(): void
    {
        foreach ([0, 2] as $status) {
            $this->actingAs($this->admin(status: $status, type: 1), 'super_admin');
            $this->assertDenied($this->auth('private-admin.live'));
        }
    }

    public function test_19_non_super_admin_type_is_refused_admin_live_channel(): void
    {
        foreach ([2, 3, 4] as $type) {
            $this->actingAs($this->admin(status: 1, type: $type), 'super_admin');
            $this->assertDenied($this->auth('private-admin.live'));
            $this->assertDenied($this->auth('private-dashboard'));
        }
    }

    public function test_19b_disabled_admin_session_does_not_pass_gates(): void
    {
        $this->actingAs($this->admin(status: 0, type: 1), 'super_admin');

        foreach (['access-dashboard', 'manage-settings', 'dashboard-send-prompts', 'enable-push-notifications'] as $ability) {
            $this->assertFalse(auth('super_admin')->user()->can($ability), "disabled admin must not pass {$ability}");
        }
    }

    public function test_19c_disabled_admin_session_does_not_elevate_a_plain_web_user(): void
    {
        $this->actingAs($this->admin(status: 0, type: 1), 'super_admin');
        $user = $this->webUser();
        $this->actingAs($user, 'web');

        $this->assertDenied($this->auth('private-dashboard'));
        $this->assertDenied($this->auth('private-admin.live'));
        $this->assertFalse($user->can('access-dashboard'));
    }

    // ── 20. public channels ─────────────────────────────────────────────────

    public function test_20_no_event_broadcasts_on_a_public_channel(): void
    {
        // Public channels are joined over the WebSocket with only the app key (shipped
        // in the JS bundle), without any HTTP authorization. None may exist.
        $offenders = [];
        foreach (glob(app_path('Events/*.php')) as $file) {
            $code = file_get_contents($file);
            if (preg_match('/new\s+(\\\\?Illuminate\\\\Broadcasting\\\\)?Channel\s*\(/', $code)) {
                $offenders[] = basename($file);
            }
        }
        $this->assertSame([], $offenders, 'events broadcasting on a public Channel');
    }

    public function test_20b_public_channel_names_cannot_be_authorized_over_http(): void
    {
        foreach (['insurance-requests', 'my-channel', 'test-channel'] as $channel) {
            $this->assertDenied($this->auth($channel));
        }
    }

    public function test_20c_test_routes_are_not_registered_outside_local(): void
    {
        $this->assertFalse($this->app->environment('local'));
        foreach (['/test-broadcast', '/test-broadcast-pusher', '/send-test-event'] as $uri) {
            $this->getJson($uri)->assertNotFound();
        }
        $this->assertFalse(Route::has('send-test-event'));
    }
}
