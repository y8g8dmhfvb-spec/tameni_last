<?php

namespace Tests\Feature;

use App\Http\Middleware\AutoSaveFormData;
use App\Http\Middleware\CacheStaticAssets;
use App\Http\Middleware\TrackDevice;
use App\Http\Middleware\TrackVisitor;
use App\Http\Middleware\VerifyCsrfToken;
use App\Models\Admin;
use Database\Seeders\InitialSeeder;
use Database\Seeders\TestSuperAdminSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminLoginRegressionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
            'services.recaptcha.enabled' => false,
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('admins', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('password');
            $table->unsignedTinyInteger('status');
            $table->unsignedTinyInteger('type');
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('admin_login_events', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('event', 24);
            $table->string('ip', 64)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device_id', 64)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        foreach (['insurances', 'insurance_requests'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table): void {
                $table->id();
                $table->softDeletes();
            });
        }

        $this->withoutMiddleware([
            TrackVisitor::class,
            TrackDevice::class,
            AutoSaveFormData::class,
            CacheStaticAssets::class,
            VerifyCsrfToken::class,
        ]);
    }

    public function test_invalid_email_format_returns_an_email_validation_error(): void
    {
        $response = $this->from(route('super_admin.login'))
            ->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => 'not-an-email',
                'password' => 'correct-password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $response->assertRedirect(route('super_admin.login'))
            ->assertSessionHasErrors(['email']);
        $errors = session()->get('errors');
        $this->assertFalse($errors->has('credentials'));
    }

    public function test_valid_email_with_wrong_credentials_shows_only_the_credentials_error(): void
    {
        $response = $this->from(route('super_admin.login'))
            ->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => 'valid@example.test',
                'password' => 'incorrect-password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ]);

        $response->assertRedirect(route('super_admin.login'))
            ->assertSessionHasErrors(['credentials']);
        $errors = session()->get('errors');
        $this->assertFalse($errors->has('email'));

        $this->get(route('super_admin.login'))
            ->assertOk()
            ->assertSee(__('auth.invalid_credentials'))
            ->assertSee('id="emailFormatFeedback" class="invalid-feedback" role="alert" hidden', false);
    }

    public function test_active_super_admin_can_authenticate_with_the_configured_guard(): void
    {
        $admin = Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'phone' => '0500000000',
            'password' => Hash::make('correct-password'),
            'status' => 1,
            'type' => 1,
        ]);

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => $admin->email,
                'password' => 'correct-password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ])
            ->assertRedirect(route('super_admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'super_admin');
    }

    public function test_initial_seeder_creates_the_account_used_by_the_super_admin_guard(): void
    {
        config([
            'admin.seeding.super_admin.email' => 'seeded-admin@example.test',
            'admin.seeding.super_admin.phone' => '0500000001',
            'admin.seeding.super_admin.password' => 'seeded-test-password',
        ]);

        (new InitialSeeder())->run();

        $admin = Admin::where('email', 'seeded-admin@example.test')->firstOrFail();

        $this->assertSame(1, (int) $admin->getRawOriginal('status'));
        $this->assertSame(1, (int) $admin->getRawOriginal('type'));
        $this->assertTrue(Hash::check('seeded-test-password', $admin->getAuthPassword()));
        $this->assertTrue($admin->canAccessSuperAdmin());

        $this->withSession($this->captchaSession())
            ->post(route('super_admin.loginFormSubmit'), [
                'email' => 'seeded-admin@example.test',
                'password' => 'seeded-test-password',
                'captcha_code' => 'ABC123',
                'captcha_token' => 'test-captcha-token',
            ])
            ->assertRedirect(route('super_admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'super_admin');
    }

    public function test_test_super_admin_seeder_uses_the_configured_admin_account(): void
    {
        config([
            'admin.seeding.super_admin.email' => 'test-seeded-admin@example.test',
            'admin.seeding.super_admin.phone' => '0500000002',
            'admin.seeding.super_admin.password' => 'seeded-test-password',
        ]);

        $this->seed(TestSuperAdminSeeder::class);

        $admin = Admin::where('email', 'test-seeded-admin@example.test')->firstOrFail();

        $this->assertSame(1, (int) $admin->getRawOriginal('status'));
        $this->assertSame(1, (int) $admin->getRawOriginal('type'));
        $this->assertTrue(Hash::check('seeded-test-password', $admin->getAuthPassword()));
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
