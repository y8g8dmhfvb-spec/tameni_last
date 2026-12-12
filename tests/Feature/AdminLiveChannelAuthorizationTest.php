<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AdminLiveChannelAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'broadcasting.default' => 'pusher',
            'broadcasting.connections.pusher.key' => 'test-key',
            'broadcasting.connections.pusher.secret' => 'test-secret',
            'broadcasting.connections.pusher.app_id' => 'test-app-id',
            'broadcasting.connections.pusher.options' => [
                'cluster' => 'mt1',
                'host' => '127.0.0.1',
                'port' => 6001,
                'scheme' => 'http',
                'useTLS' => false,
            ],
        ]);
        \Illuminate\Support\Facades\Broadcast::forgetDrivers();
        require base_path('routes/channels.php');
    }

    /**
     * 1. Test guest / anonymous visitor cannot authorize on private-admin.live.
     */
    public function test_guest_visitor_is_forbidden_from_admin_live_channel(): void
    {
        $response = $this->postJson('/broadcasting/auth', [
            'channel_name' => 'private-admin.live',
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(403);
    }

    /**
     * 2. Test regular authenticated web user without access-dashboard ability is forbidden.
     */
    public function test_unauthorized_web_user_is_forbidden_from_admin_live_channel(): void
    {
        $user = new User([
            'name' => 'Regular User',
            'email' => 'regular_user@example.com',
        ]);
        $user->id = 101;
        $user->exists = true;

        $response = $this->actingAs($user, 'web')->postJson('/broadcasting/auth', [
            'channel_name' => 'private-admin.live',
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(403);
    }

    /**
     * 3. Test authenticated super_admin guard user is authorized on private-admin.live.
     */
    public function test_super_admin_is_authorized_for_admin_live_channel(): void
    {
        $admin = new Admin([
            'name' => 'Super Admin',
            'email' => 'super_admin@example.com',
            'status' => 1,
            'type' => 1,
        ]);
        $admin->id = 1;
        $admin->exists = true;
        $admin->syncOriginal();

        $response = $this->actingAs($admin, 'super_admin')->postJson('/broadcasting/auth', [
            'channel_name' => 'private-admin.live',
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['auth']);
    }

    /**
     * 4. Test authenticated web user with access-dashboard ability is authorized on private-admin.live.
     */
    public function test_web_user_with_access_dashboard_ability_is_authorized(): void
    {
        $user = new User([
            'name' => 'Dashboard Operator',
            'email' => 'dashboard_operator@example.com',
        ]);
        $user->id = 102;
        $user->exists = true;

        Gate::define('access-dashboard', function ($authUser) use ($user) {
            return (int) $authUser->id === (int) $user->id;
        });

        $response = $this->actingAs($user, 'web')->postJson('/broadcasting/auth', [
            'channel_name' => 'private-admin.live',
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['auth']);
    }

    /**
     * Direct callback logic verification across all four scenarios.
     */
    public function test_channel_authorization_logic_directly(): void
    {
        // 1. Unauthenticated guest: super_admin check is false
        $this->assertFalse(auth('super_admin')->check());

        // 2. Regular user without dashboard permission
        $regular = new User(['id' => 201]);
        $this->assertFalse($regular->can('access-dashboard'));

        // 3. Super admin authentication
        $admin = new Admin(['status' => 1, 'type' => 1]);
        $admin->id = 2;
        $admin->syncOriginal();
        $this->be($admin, 'super_admin');
        $this->assertTrue(auth('super_admin')->check());

        // 4. Web user with gate authorization
        Gate::define('access-dashboard', fn ($u) => (int)$u->id === 301);
        $authorizedUser = new User();
        $authorizedUser->id = 301;
        $this->be($authorizedUser, 'web');
        $this->assertTrue($authorizedUser->can('access-dashboard'));
    }
}
