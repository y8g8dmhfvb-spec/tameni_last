<?php

namespace Tests\Feature;

use App\Http\Middleware\AutoSaveFormData;
use App\Http\Middleware\CacheStaticAssets;
use App\Http\Middleware\CustomerAvailabilityMiddleware;
use App\Http\Middleware\TrackDevice;
use App\Http\Middleware\TrackVisitor;
use App\Services\GeoLocationService;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CustomerAvailabilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (
            config('database.default') === 'sqlite'
            && config('database.connections.sqlite.database') === ':memory:'
        ) {
            Schema::create('insurances', function (Blueprint $table): void {
                $table->id();
                $table->softDeletes();
            });
            Schema::create('insurance_requests', function (Blueprint $table): void {
                $table->id();
                $table->softDeletes();
            });
        }

        Route::middleware(['web', CustomerAvailabilityMiddleware::class])
            ->get('/__customer-availability-test', fn () => response('customer page'));
        Route::middleware(['web', CustomerAvailabilityMiddleware::class])
            ->post('/__customer-availability-post-test', fn () => response('customer form submitted'));
    }

    public function test_customer_pages_show_a_temporary_check_screen_before_location_is_known(): void
    {
        $this->disableTrackingMiddleware();

        $this->get('/__customer-availability-test')
            ->assertOk()
            ->assertSee('جارٍ التحقق من الموقع')
            ->assertSee('id="geo-retry"', false);
    }

    public function test_insurance_offer_routes_bypass_the_location_gate(): void
    {
        $this->disableTrackingMiddleware();

        $this->get('/insuranceType')
            ->assertOk();

        $this->get('/insurancetype')
            ->assertRedirect('/insuranceType');
    }

    public function test_visitors_in_saudi_can_continue_to_customer_pages(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCodeForRequest')
            ->once()
            ->andReturn('SA');

        $this->get('/geo-check?to=%2F__customer-availability-test')
            ->assertOk()
            ->assertJsonPath('status', 'available')
            ->assertJsonPath('redirectUrl', '/__customer-availability-test');

        $this->get('/__customer-availability-test')
            ->assertOk()
            ->assertSee('customer page');
    }

    public function test_visitors_outside_saudi_receive_a_clear_restriction_message(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCodeForRequest')
            ->once()
            ->andReturn('US');

        $this->get('/geo-check?to=%2F__customer-availability-test')
            ->assertForbidden()
            ->assertJsonPath('status', 'outside');

        $this->get('/__customer-availability-test')
            ->assertForbidden()
            ->assertSee('الخدمة متاحة داخل السعودية فقط');
    }

    public function test_unknown_location_returns_a_retryable_unavailable_state(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCodeForRequest')
            ->once()
            ->andReturn(null);

        $this->get('/geo-check?to=%2F__customer-availability-test')
            ->assertServiceUnavailable()
            ->assertJsonPath('status', 'unavailable')
            ->assertJsonPath('message', 'تعذر التحقق من موقعك حاليًا. أعد المحاولة بعد التأكد من اتصالك.');
    }

    public function test_cloudflare_country_header_is_used_only_for_a_configured_trusted_proxy(): void
    {
        $this->disableTrackingMiddleware();
        config([
            'trustedproxy.proxies' => ['1.1.1.10'],
            'geolocation.cloudflare_proxies' => ['1.1.1.10'],
            'geolocation.database_path' => storage_path('app/geoip/missing-test.mmdb'),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '1.1.1.10'])
            ->withHeader('CF-IPCountry', 'SA')
            ->getJson('/geo-check')
            ->assertOk()
            ->assertJsonPath('status', 'available');
    }

    public function test_cloudflare_country_header_is_ignored_for_an_untrusted_proxy(): void
    {
        $this->disableTrackingMiddleware();
        config([
            'trustedproxy.proxies' => ['1.1.1.11'],
            'geolocation.cloudflare_proxies' => ['1.1.1.10'],
            'geolocation.database_path' => storage_path('app/geoip/missing-test.mmdb'),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '1.1.1.10'])
            ->withHeader('CF-IPCountry', 'SA')
            ->getJson('/geo-check')
            ->assertServiceUnavailable()
            ->assertJsonPath('status', 'unavailable');
    }

    public function test_geoip_result_takes_precedence_over_the_cloudflare_country_header(): void
    {
        $this->disableTrackingMiddleware();
        config([
            'trustedproxy.proxies' => ['1.1.1.12'],
            'geolocation.cloudflare_proxies' => ['1.1.1.12'],
        ]);
        Cache::put('customer-geo-country:' . hash('sha256', '1.1.1.12'), 'US', now()->addMinutes(5));

        $this->withServerVariables(['REMOTE_ADDR' => '1.1.1.12'])
            ->withHeader('CF-IPCountry', 'SA')
            ->getJson('/geo-check')
            ->assertForbidden()
            ->assertJsonPath('status', 'outside');
    }

    public function test_customer_form_submission_checks_location_without_intercepting_the_post(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCodeForRequest')
            ->once()
            ->andReturn('SA');

        $this->post('/__customer-availability-post-test')
            ->assertOk()
            ->assertSee('customer form submitted');
    }

    public function test_unverified_customer_form_submission_shows_retryable_error_without_replaying_post(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCodeForRequest')
            ->once()
            ->andReturn(null);

        $this->post('/__customer-availability-post-test')
            ->assertServiceUnavailable()
            ->assertSee('تعذر التحقق من الموقع')
            ->assertSee('data-return-url="/ar"', false);
    }

    public function test_administration_routes_do_not_use_customer_availability_middleware(): void
    {
        $routes = $this->app['router']->getRoutes();
        $customerRoute = $routes->getByName('welcome');
        $adminLoginRoute = $routes->getByName('super_admin.login');
        $adminDashboardRoute = $routes->match(Request::create('/admin', 'GET'));

        $this->assertContains(CustomerAvailabilityMiddleware::class, $customerRoute->gatherMiddleware());
        $this->assertNotContains(CustomerAvailabilityMiddleware::class, $adminLoginRoute->gatherMiddleware());
        $this->assertNotContains(CustomerAvailabilityMiddleware::class, $adminDashboardRoute->gatherMiddleware());
    }

    private function disableTrackingMiddleware(): void
    {
        $this->withSession(['customer_availability' => null]);

        $this->withoutMiddleware([
            TrackVisitor::class,
            TrackDevice::class,
            AutoSaveFormData::class,
            CacheStaticAssets::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
        ]);
    }
}
