<?php

namespace Tests\Feature\Auth;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('super_admin.login'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.login');
    }

    public function test_guest_accessing_admin_dashboard_is_redirected_to_admin_login(): void
    {
        $this->get(route('super_admin.dashboard'))
            ->assertRedirect(route('super_admin.login'));
    }

    public function test_admin_can_authenticate_using_the_login_screen(): void
    {
        $admin = $this->createAdmin();

        $response = $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $this->assertAuthenticatedAs($admin, 'super_admin');
        $response->assertRedirect(route('super_admin.dashboard'));
    }

    public function test_admin_can_not_authenticate_with_invalid_password(): void
    {
        $admin = $this->createAdmin();

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'wrong-password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $this->assertGuest('super_admin');
    }

    public function test_admin_can_logout(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'super_admin')
            ->post(route('super_admin.logout'));

        $this->assertGuest('super_admin');
        $response->assertRedirect(route('super_admin.login'));
    }

    public function test_dashboard_access_user_can_authorize_private_dashboard_channel(): void
    {
        $permission = Permission::findOrCreate('access-dashboard', 'web');
        $user = User::factory()->create();
        $user->givePermissionTo($permission);

        config([
            'broadcasting.default' => 'pusher',
            'broadcasting.connections.pusher.key' => 'test-key',
            'broadcasting.connections.pusher.secret' => 'test-secret',
            'broadcasting.connections.pusher.app_id' => 'test-app-id',
        ]);
        Broadcast::forgetDrivers();

        $this->actingAs($user, 'web')
            ->postJson('/broadcasting/auth', [
                'socket_id' => '123.456',
                'channel_name' => 'private-dashboard',
            ])
            ->assertOk()
            ->assertJsonStructure(['auth']);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'phone' => '1234567890',
            'password' => Hash::make('password'),
            'status' => 1,
            'type' => 1,
        ]);
    }

    private function captchaSession(): array
    {
        return [
            'captcha_code' => 'ABC123',
            'captcha_token' => 'test-captcha-token',
            'captcha_expires_at' => now()->addMinutes(10),
        ];
    }
}
