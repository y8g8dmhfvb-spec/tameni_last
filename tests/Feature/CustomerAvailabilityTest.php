<?php

namespace Tests\Feature;

use App\Http\Middleware\AutoSaveFormData;
use App\Http\Middleware\CacheStaticAssets;
use App\Http\Middleware\CustomerAvailabilityMiddleware;
use App\Http\Middleware\TrackDevice;
use App\Http\Middleware\TrackVisitor;
use App\Services\GeoLocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CustomerAvailabilityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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

    public function test_visitors_in_saudi_can_continue_to_customer_pages(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCode')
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
            ->shouldReceive('countryCode')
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
            ->shouldReceive('countryCode')
            ->once()
            ->andReturn(null);

        $this->get('/geo-check?to=%2F__customer-availability-test')
            ->assertServiceUnavailable()
            ->assertJsonPath('status', 'unavailable')
            ->assertJsonPath('message', 'تعذر التحقق من موقعك حاليًا. أعد المحاولة بعد التأكد من اتصالك.');
    }

    public function test_customer_form_submission_checks_location_without_intercepting_the_post(): void
    {
        $this->disableTrackingMiddleware();
        $this->mock(GeoLocationService::class)
            ->shouldReceive('countryCode')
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
            ->shouldReceive('countryCode')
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
        $this->withoutMiddleware([
            TrackVisitor::class,
            TrackDevice::class,
            AutoSaveFormData::class,
            CacheStaticAssets::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
        ]);
    }
}
