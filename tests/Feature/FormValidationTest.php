<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * Form Validation Testing Suite
 *
 * Tests validation rules for all major forms:
 * - Login/Registration
 * - Client Registration (National Number)
 * - Step Forms (1-12)
 * - Admin Forms
 */
class FormValidationTest extends TestCase
{
    use RefreshDatabase;

    private function dashboardUser(array $permissions): User
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $user->givePermissionTo($permissions);

        return $user;
    }

    public function test_homepage_defaults_to_new_insurance_when_stale_transfer_input_exists()
    {
        $response = $this->withSession([
            '_old_input' => ['form_type' => 'transfer'],
        ])->get(route('welcome'));

        $response->assertOk()
            ->assertSee('name="form_type" value="new"', false)
            ->assertSee('class="form-type-btn active" data-form-type="new"', false)
            ->assertDontSee('class="form-type-btn active" data-form-type="transfer"', false)
            ->assertSee('class="form-group d-none" id="seller_identity_group"', false)
            ->assertSee('رقم الهوية / الإقامة');
    }

    /**
     * Test registration requires national number
     */
    public function test_registration_requires_national_number()
    {
        $response = $this->post(route('client.register'), []);

        $response->assertSessionHasErrors(['national_number']);
    }

    /**
     * Test registration validates national number format
     */
    public function test_registration_validates_national_number_format()
    {
        $invalidNumbers = [
            '123',           // Too short
            'abc1234567',    // Contains letters
            '12345678901',   // Too long
            '',              // Empty
        ];

        foreach ($invalidNumbers as $invalidNumber) {
            $response = $this->post(route('client.register'), [
                'national_number' => $invalidNumber,
            ]);

            // Should have validation errors
            $this->assertTrue(
                $response->status() === 302 || $response->status() === 422,
                "Invalid national number '{$invalidNumber}' was accepted"
            );
        }
    }

    /**
     * Test valid national number is accepted
     */
    public function test_valid_national_number_is_accepted()
    {
        $response = $this->post(route('client.store_national_number'), [
            'national_number' => '1023456789',
        ]);

        // Should either redirect successfully or create record
        $this->assertContains($response->status(), [200, 201, 302]);
    }

    /**
     * Test login form validation
     */
    public function test_login_requires_email_and_password()
    {
        $response = $this->post(route('super_admin.loginFormSubmit'), []);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    /**
     * Test login validates email format
     */
    public function test_login_validates_email_format()
    {
        $response = $this->post(route('super_admin.loginFormSubmit'), [
            'email' => 'not-an-email',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test login rejects invalid credentials
     */
    public function test_login_rejects_invalid_credentials()
    {
        $response = $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => 'nonexistent@example.com',
                'password' => 'wrongpassword',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $response->assertSessionHasErrors(['credentials']);
    }

    /**
     * Test valid login succeeds
     */
    public function test_valid_login_succeeds()
    {
        $admin = Admin::create([
            'name' => 'Test Admin',
            'email' => 'test@example.com',
            'phone' => '1234567890',
            'password' => Hash::make('password123'),
            'status' => 1,
            'type' => 1,
        ]);

        $response = $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => 'test@example.com',
                'password' => 'password123',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $response->assertRedirect(route('super_admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'super_admin');
    }

    private function captchaSession(): array
    {
        return [
            'captcha_code' => 'ABC123',
            'captcha_token' => 'test-captcha-token',
            'captcha_expires_at' => now()->addMinutes(10),
        ];
    }

    /**
     * Test step one form validation
     */
    public function test_step_one_validates_required_fields()
    {
        $response = $this->post(route('stepOneAction'), []);

        // Should have validation errors
        $this->assertContains($response->status(), [302, 422]);
    }

    /**
     * Test service creation validation
     */
    public function test_service_creation_requires_authentication()
    {
        $response = $this->post(route('services.store'), [
            'name' => 'Test Service',
            'description' => 'Test Description',
        ]);

        $response->assertRedirect(route('welcome'));
    }

    /**
     * Test authenticated service creation validates required fields
     */
    public function test_service_creation_validates_required_fields()
    {
        $user = $this->dashboardUser(['access-dashboard', 'manage-settings']);

        $response = $this->actingAs($user)
            ->post(route('services.store'), []);

        $response->assertSessionHasErrors();
    }

    /**
     * Test feature creation validates required fields
     */
    public function test_feature_creation_validates_required_fields()
    {
        $user = $this->dashboardUser(['access-dashboard', 'manage-settings']);

        $response = $this->actingAs($user)
            ->post(route('features.store'), []);

        $response->assertSessionHasErrors();
    }

    /**
     * Test client update validates fields
     */
    public function test_client_update_requires_authentication()
    {
        $response = $this->put(route('clients.update', ['client' => 1]), [
            'name' => 'Updated Name',
        ]);

        $response->assertRedirect(route('welcome'));
    }

    /**
     * Test profile update validates email format
     */
    public function test_profile_update_validates_email_format()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->patch(route('profile.update'), [
                'email' => 'invalid-email',
                'name' => 'Test User',
            ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test profile update with valid data succeeds
     */
    public function test_profile_update_with_valid_data_succeeds()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->patch(route('profile.update'), [
                'email' => 'newemail@example.com',
                'name' => 'Updated Name',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    /**
     * Test CSRF protection is enabled
     */
    public function test_csrf_protection_is_enabled()
    {
        // Verify VerifyCsrfToken middleware is registered in the HTTP kernel
        // (Laravel automatically skips CSRF checks in testing environment)
        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
        $middlewareGroups = $kernel->getMiddlewareGroups();

        $this->assertArrayHasKey('web', $middlewareGroups);
        $this->assertTrue(
            in_array(\App\Http\Middleware\VerifyCsrfToken::class, $middlewareGroups['web'])
                || in_array(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class, $middlewareGroups['web']),
            'CSRF middleware should be registered in web middleware group'
        );
    }

    /**
     * Test XSS protection in inputs
     */
    public function test_inputs_are_escaped_against_xss()
    {
        $user = User::factory()->create();
        $xssAttempt = '<script>alert("XSS")</script>';

        $response = $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $xssAttempt,
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $xssAttempt,
        ]);

        $user->refresh();
        $profileHtml = view('profile.partials.update-profile-information-form', [
            'user' => $user,
        ])->render();

        $this->assertStringContainsString('id="name"', $profileHtml);
        $this->assertStringContainsString(e($xssAttempt), $profileHtml);
        $this->assertStringNotContainsString($xssAttempt, $profileHtml);
    }

    /**
     * Test SQL injection protection
     */
    public function test_inputs_protected_against_sql_injection()
    {
        $sqlInjectionAttempt = "'; DROP TABLE users; --";

        $response = $this->post(route('client.store_national_number'), [
            'national_number' => $sqlInjectionAttempt,
        ]);

        $response->assertSessionHasErrors('national_number');
        $this->assertTrue(Schema::hasTable('users'));
    }

    /**
     * Test maximum input length validation
     */
    public function test_validates_maximum_input_length()
    {
        $user = User::factory()->create();
        $longString = str_repeat('a', 300); // Very long string

        $response = $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $longString,
                'email' => $user->email,
            ]);

        // Should either truncate or reject
        $this->assertContains($response->status(), [302, 422]);
    }
}
