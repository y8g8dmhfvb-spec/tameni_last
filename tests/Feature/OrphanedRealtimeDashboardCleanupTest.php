<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\DeviceTrackingController;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OrphanedRealtimeDashboardCleanupTest extends TestCase
{
    /**
     * Test that RealtimeDashboardController and its legacy view are removed.
     */
    public function test_realtime_dashboard_controller_and_view_files_are_deleted(): void
    {
        $controllerPath = app_path('Http/Controllers/Backend/Admin/RealtimeDashboardController.php');
        $viewPath = resource_path('views/admin/realtime_dashboard/index.blade.php');
        $viewDir = resource_path('views/admin/realtime_dashboard');

        $this->assertFileDoesNotExist($controllerPath, 'RealtimeDashboardController.php should be deleted.');
        $this->assertFileDoesNotExist($viewPath, 'admin/realtime_dashboard/index.blade.php should be deleted.');
        $this->assertDirectoryDoesNotExist($viewDir, 'admin/realtime_dashboard directory should be deleted.');
    }

    /**
     * Test that no registered route references RealtimeDashboardController or the orphan data endpoint.
     */
    public function test_no_routes_reference_realtime_dashboard_or_orphan_data_endpoint(): void
    {
        $this->assertFalse(
            Route::has('super_admin.realtime_dashboard_data'),
            'Legacy route super_admin.realtime_dashboard_data must not exist.'
        );

        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();
            $this->assertStringNotContainsString(
                'RealtimeDashboardController',
                $action,
                "Route [{$route->uri()}] must not point to RealtimeDashboardController."
            );

            $this->assertNotSame(
                'super_admin.realtime_dashboard_data',
                $route->getName(),
                "Route [{$route->uri()}] must not use the legacy name super_admin.realtime_dashboard_data."
            );
        }
    }

    /**
     * Test that PusherBeams notification links and config point to approved live dashboard.
     */
    public function test_pusher_beams_notification_links_point_to_approved_live_dashboard(): void
    {
        $defaultDeepLink = config('beams.defaults.deep_link');
        $this->assertSame(
            '/super_admin/live-dashboard',
            $defaultDeepLink,
            'Pusher Beams default deep link must point to /super_admin/live-dashboard.'
        );

        $this->assertTrue(
            Route::has('super_admin.live-dashboard.index'),
            'The approved live dashboard route [super_admin.live-dashboard.index] must exist.'
        );

        $routeUrl = route('super_admin.live-dashboard.index');
        $this->assertStringEndsWith(
            '/super_admin/live-dashboard',
            $routeUrl,
            'The live dashboard route URL must resolve to /super_admin/live-dashboard.'
        );

        // Verify PusherBeamsService file does not retain any references to legacy /super_admin/live
        $serviceCode = file_get_contents(app_path('Services/PusherBeamsService.php'));
        $this->assertStringNotContainsString(
            "url('/super_admin/live')",
            $serviceCode,
            'PusherBeamsService must not contain references to legacy /super_admin/live.'
        );
        $this->assertStringContainsString(
            "url('/super_admin/live-dashboard')",
            $serviceCode,
            'PusherBeamsService must use /super_admin/live-dashboard.'
        );
    }

    /**
     * Test that unregistered live-monitoring routes and TrackController are removed,
     * and active tracking routes remain registered under routes/api.php.
     */
    public function test_unregistered_live_monitoring_routes_removed_and_api_tracking_routes_active(): void
    {
        $this->assertFileDoesNotExist(
            base_path('routes/live-monitoring.php'),
            'routes/live-monitoring.php should be deleted.'
        );

        $this->assertFileDoesNotExist(
            app_path('Http/Controllers/TrackController.php'),
            'TrackController.php should be deleted.'
        );

        // Verify active API tracking endpoints exist and point to DeviceTrackingController
        $this->assertTrue(Route::has('api.track.heartbeat'), 'api.track.heartbeat route must exist.');
        $this->assertTrue(Route::has('api.track.event'), 'api.track.event route must exist.');
        $this->assertTrue(Route::has('api.track.status'), 'api.track.status route must exist.');
        $this->assertTrue(Route::has('api.track.ping'), 'api.track.ping route must exist.');

        $heartbeatRoute = Route::getRoutes()->getByName('api.track.heartbeat');
        $this->assertSame(
            DeviceTrackingController::class . '@heartbeat',
            $heartbeatRoute?->getActionName(),
            'api.track.heartbeat must map to DeviceTrackingController@heartbeat.'
        );
    }
}
