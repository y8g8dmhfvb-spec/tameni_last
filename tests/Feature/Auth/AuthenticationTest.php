<?php

namespace Tests\Feature\Auth;

use App\Models\Admin;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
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

    public function test_login_screen_loads_recaptcha_v3_when_enabled(): void
    {
        config([
            'services.recaptcha.enabled' => true,
            'services.recaptcha.site_key' => 'test-site-key',
        ]);

        $this->get(route('super_admin.login'))
            ->assertOk()
            ->assertSee('api.js?render=test-site-key', false)
            ->assertSee('name="g-recaptcha-response"', false)
            ->assertDontSee('class="g-recaptcha"', false);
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

    public function test_inactive_admin_cannot_authenticate(): void
    {
        $admin = $this->createAdmin();
        $admin->status = 2;
        $admin->save();

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $this->assertGuest('super_admin');
    }

    public function test_non_super_admin_cannot_authenticate_or_access_super_admin_routes(): void
    {
        $admin = $this->createAdmin();
        $admin->type = 2;
        $admin->save();

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $this->assertGuest('super_admin');

        $this->actingAs($admin, 'super_admin')
            ->get(route('super_admin.dashboard'))
            ->assertRedirect(route('super_admin.login'));

        $this->assertGuest('super_admin');
    }

    public function test_admin_login_password_is_not_auto_saved_to_an_insurance_request(): void
    {
        $insuranceRequest = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => 1234567890,
            'applicant_name' => 'Test Client',
            'phone' => '0501234567',
            'date_of_birth' => '1990-01-01',
            'password' => 'existing-value',
        ]);

        $this->withSession(array_merge($this->captchaSession(), [
            'allFormData' => ['id' => $insuranceRequest->id],
        ]))->post(route('super_admin.loginFormSubmit'), [
            'email' => 'admin@example.com',
            'password' => 'submitted-admin-password',
            'captcha_code' => 'ABC123',
            'captcha_token' => 'test-captcha-token',
        ]);

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $insuranceRequest->id,
            'password' => 'existing-value',
        ]);
    }

    public function test_admin_login_requires_a_valid_recaptcha_v3_score_and_action_when_enabled(): void
    {
        config([
            'app.url' => 'https://example.test',
            'services.recaptcha.enabled' => true,
            'services.recaptcha.secret_key' => 'test-recaptcha-secret',
            'services.recaptcha.min_score' => 0.5,
        ]);
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.4,
                'action' => 'admin_login',
                'hostname' => 'example.test',
            ]),
        ]);

        $admin = $this->createAdmin();

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
                'g-recaptcha-response' => 'test-recaptcha-token',
            ])
            ->assertSessionHasErrors(['g-recaptcha-response']);

        $this->assertGuest('super_admin');
        Http::assertSent(fn ($request) => $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
            && $request['secret'] === 'test-recaptcha-secret'
            && $request['response'] === 'test-recaptcha-token');
    }

    public function test_admin_login_requires_a_recaptcha_v3_token_when_enabled(): void
    {
        config([
            'services.recaptcha.enabled' => true,
            'services.recaptcha.secret_key' => 'test-recaptcha-secret',
        ]);
        Http::fake();

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => 'admin@example.com',
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ])
            ->assertSessionHasErrors(['g-recaptcha-response']);

        Http::assertNothingSent();
    }

    public function test_admin_login_rejects_a_recaptcha_v3_token_for_a_different_action(): void
    {
        config([
            'app.url' => 'https://example.test',
            'services.recaptcha.enabled' => true,
            'services.recaptcha.secret_key' => 'test-recaptcha-secret',
            'services.recaptcha.min_score' => 0.5,
        ]);
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
                'action' => 'password_reset',
                'hostname' => 'example.test',
            ]),
        ]);

        $admin = $this->createAdmin();

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
                'g-recaptcha-response' => 'test-recaptcha-token',
            ])
            ->assertSessionHasErrors(['g-recaptcha-response']);

        $this->assertGuest('super_admin');
    }

    public function test_admin_can_authenticate_when_recaptcha_v3_verifies(): void
    {
        config([
            'app.url' => 'https://example.test',
            'services.recaptcha.enabled' => true,
            'services.recaptcha.secret_key' => 'test-recaptcha-secret',
            'services.recaptcha.min_score' => 0.5,
        ]);
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
                'score' => 0.9,
                'action' => 'admin_login',
                'hostname' => 'example.test',
            ]),
        ]);

        $admin = $this->createAdmin();

        $response = $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
                'g-recaptcha-response' => 'test-recaptcha-token',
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
        require base_path('routes/channels.php');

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
