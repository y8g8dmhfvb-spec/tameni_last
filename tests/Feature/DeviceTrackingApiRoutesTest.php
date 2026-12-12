<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\DeviceTrackingController;
use App\Models\VisitorSession;
use App\Services\DeviceTrackingService;
use App\Services\SecurityService;
use App\Services\SessionManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class DeviceTrackingApiRoutesTest extends TestCase
{
    use RefreshDatabase;

    // ─────────────────────────────────────────────────────────────
    // Route Registration & Architectural Checks
    // ─────────────────────────────────────────────────────────────

    public function test_tracking_routes_are_registered_with_correct_names_and_controller_actions(): void
    {
        $this->assertTrue(Route::has('api.track.ping'), 'api.track.ping route must exist.');
        $this->assertTrue(Route::has('api.track.heartbeat'), 'api.track.heartbeat route must exist.');
        $this->assertTrue(Route::has('api.track.event'), 'api.track.event route must exist.');
        $this->assertTrue(Route::has('api.track.status'), 'api.track.status route must exist.');

        $this->assertSame(
            DeviceTrackingController::class . '@ping',
            Route::getRoutes()->getByName('api.track.ping')?->getActionName()
        );
        $this->assertSame(
            DeviceTrackingController::class . '@heartbeat',
            Route::getRoutes()->getByName('api.track.heartbeat')?->getActionName()
        );
        $this->assertSame(
            DeviceTrackingController::class . '@trackEvent',
            Route::getRoutes()->getByName('api.track.event')?->getActionName()
        );
        $this->assertSame(
            DeviceTrackingController::class . '@getStatus',
            Route::getRoutes()->getByName('api.track.status')?->getActionName()
        );
    }

    // ─────────────────────────────────────────────────────────────
    // 1. Ping Endpoint (/api/track/ping)
    // ─────────────────────────────────────────────────────────────

    public function test_ping_returns_ok_status_and_iso8601_timestamp(): void
    {
        $response = $this->getJson(route('api.track.ping'));

        $response->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonStructure(['status', 'timestamp']);

        $timestamp = $response->json('timestamp');
        $this->assertIsString($timestamp);
        $this->assertNotEmpty($timestamp);
    }

    public function test_ping_rejects_unsupported_http_methods(): void
    {
        $this->postJson(route('api.track.ping'))->assertStatus(405);
        $this->putJson(route('api.track.ping'))->assertStatus(405);
        $this->deleteJson(route('api.track.ping'))->assertStatus(405);
    }

    // ─────────────────────────────────────────────────────────────
    // 2. Heartbeat Endpoint (/api/track/heartbeat)
    // ─────────────────────────────────────────────────────────────

    public function test_heartbeat_returns_expected_success_response_with_valid_payload(): void
    {
        $sid = (string) Str::uuid();

        $this->mock(DeviceTrackingService::class, function ($mock) use ($sid) {
            $mock->shouldReceive('processHeartbeat')
                ->once()
                ->withArgs(function ($passedSid, $passedData) use ($sid) {
                    return $passedSid === $sid
                        && $passedData['current_page'] === '/insurance/quote'
                        && isset($passedData['fingerprint_data']['canvas']);
                })
                ->andReturn([
                    'status' => 'ok',
                    'session_id' => 1234,
                    'is_blocked' => false,
                    'override' => null,
                ]);
        });

        $payload = [
            'sid' => $sid,
            'current_page' => '/insurance/quote',
            'screen_resolution' => '1920x1080',
            'timezone' => 'Asia/Riyadh',
            'language' => 'ar-SA',
            'fingerprint_data' => [
                'canvas' => 'mock_canvas_hash',
                'platform' => 'Linux',
            ],
        ];

        $response = $this->postJson(route('api.track.heartbeat'), $payload);

        $response->assertOk()
            ->assertExactJson([
                'status' => 'ok',
                'session_id' => 1234,
                'is_blocked' => false,
                'override' => null,
            ]);
    }

    public function test_heartbeat_returns_blocked_status_when_device_is_blocked(): void
    {
        $sid = (string) Str::uuid();

        $this->mock(DeviceTrackingService::class, function ($mock) {
            $mock->shouldReceive('processHeartbeat')
                ->once()
                ->andReturn([
                    'status' => 'blocked',
                    'message' => 'جهازك محظور من الوصول إلى هذا النظام',
                ]);
        });

        $response = $this->postJson(route('api.track.heartbeat'), [
            'sid' => $sid,
            'current_page' => '/insurance/step1',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'blocked')
            ->assertJsonPath('message', 'جهازك محظور من الوصول إلى هذا النظام');
    }

    public function test_heartbeat_returns_override_payload_when_session_has_active_override(): void
    {
        $sid = (string) Str::uuid();

        $this->mock(DeviceTrackingService::class, function ($mock) {
            $mock->shouldReceive('processHeartbeat')
                ->once()
                ->andReturn([
                    'status' => 'ok',
                    'session_id' => 555,
                    'is_blocked' => false,
                    'override' => [
                        'state' => 'WAITING_REVIEW',
                        'force_route' => '/nafath',
                        'notice' => 'يرجى إدخال رمز التحقق',
                        'admin_decision' => 'PENDING',
                        'nafath_code' => '42',
                    ],
                ]);
        });

        $response = $this->postJson(route('api.track.heartbeat'), [
            'sid' => $sid,
            'current_page' => '/insurance/waiting',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('override.state', 'WAITING_REVIEW')
            ->assertJsonPath('override.nafath_code', '42');
    }

    public function test_heartbeat_rejects_missing_required_sid_and_current_page(): void
    {
        $response = $this->postJson(route('api.track.heartbeat'), []);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'بيانات غير صحيحة');

        $details = $response->json('details');
        $this->assertIsArray($details);
        $this->assertArrayHasKey('sid', $details);
        $this->assertArrayHasKey('current_page', $details);
    }

    public function test_heartbeat_rejects_invalid_uuid_for_sid(): void
    {
        $response = $this->postJson(route('api.track.heartbeat'), [
            'sid' => 'not-a-valid-uuid',
            'current_page' => '/home',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'بيانات غير صحيحة');

        $details = $response->json('details');
        $this->assertArrayHasKey('sid', $details);
        $this->assertArrayNotHasKey('current_page', $details);
    }

    public function test_heartbeat_rejects_current_page_exceeding_max_length(): void
    {
        $response = $this->postJson(route('api.track.heartbeat'), [
            'sid' => (string) Str::uuid(),
            'current_page' => str_repeat('p', 256),
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'بيانات غير صحيحة');

        $details = $response->json('details');
        $this->assertArrayHasKey('current_page', $details);
    }

    public function test_heartbeat_rejects_non_array_fingerprint_data(): void
    {
        $response = $this->postJson(route('api.track.heartbeat'), [
            'sid' => (string) Str::uuid(),
            'current_page' => '/home',
            'fingerprint_data' => 'string_instead_of_array',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'بيانات غير صحيحة');

        $details = $response->json('details');
        $this->assertArrayHasKey('fingerprint_data', $details);
    }

    public function test_heartbeat_rejects_when_rate_limit_exceeded(): void
    {
        $this->mock(SecurityService::class, function ($mock) {
            $mock->shouldReceive('checkRateLimit')
                ->once()
                ->andReturn(false);
        });

        $response = $this->postJson(route('api.track.heartbeat'), [
            'sid' => (string) Str::uuid(),
            'current_page' => '/home',
        ]);

        $response->assertStatus(429)
            ->assertExactJson([
                'error' => 'تم تجاوز الحد المسموح',
                'retry_after' => 60,
            ]);
    }

    // ─────────────────────────────────────────────────────────────
    // 3. Event Tracking Endpoint (/api/track/event)
    // ─────────────────────────────────────────────────────────────

    public function test_track_event_returns_success_with_valid_payload(): void
    {
        $sid = (string) Str::uuid();

        $this->mock(DeviceTrackingService::class, function ($mock) use ($sid) {
            $mockSession = new \App\Models\VisitorSession();
            $mockSession->id = 88;
            $mockEvent = new \App\Models\VisitorEvent();
            $mockEvent->id = 777;

            $mock->shouldReceive('getOrCreateSession')
                ->once()
                ->with($sid, \Mockery::type('array'))
                ->andReturn($mockSession);

            $mock->shouldReceive('trackEvent')
                ->once()
                ->with(
                    88,
                    'FORM_SUBMIT',
                    'vehicle_info_submitted',
                    'https://example.com/insurance/step2',
                    ['form_step' => 2]
                )
                ->andReturn($mockEvent);
        });

        $payload = [
            'sid' => $sid,
            'kind' => 'FORM_SUBMIT',
            'event_name' => 'vehicle_info_submitted',
            'page_url' => 'https://example.com/insurance/step2',
            'metadata' => [
                'form_step' => 2,
            ],
        ];

        $response = $this->postJson(route('api.track.event'), $payload);

        $response->assertOk()
            ->assertExactJson([
                'success' => true,
                'event_id' => 777,
            ]);
    }

    public function test_track_event_accepts_all_allowed_kinds(): void
    {
        $allowedKinds = [
            'PAGE_VIEW',
            'FORM_START',
            'FORM_SUBMIT',
            'BUTTON_CLICK',
            'SCROLL',
            'MOUSE_MOVE',
            'ERROR',
            'OTHER',
        ];

        $counter = 200;
        $this->mock(DeviceTrackingService::class, function ($mock) use (&$counter) {
            $mock->shouldReceive('getOrCreateSession')
                ->andReturnUsing(function () {
                    $session = new \App\Models\VisitorSession();
                    $session->id = 100;
                    return $session;
                });

            $mock->shouldReceive('trackEvent')
                ->andReturnUsing(function () use (&$counter) {
                    $event = new \App\Models\VisitorEvent();
                    $event->id = $counter++;
                    return $event;
                });
        });

        foreach ($allowedKinds as $index => $kind) {
            $sid = (string) Str::uuid();

            $response = $this->postJson(route('api.track.event'), [
                'sid' => $sid,
                'kind' => $kind,
                'event_name' => "event_for_{$kind}",
                'page_url' => 'https://example.com/quote',
            ]);

            $response->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('event_id', 200 + $index);
        }
    }

    public function test_track_event_rejects_missing_required_fields(): void
    {
        $response = $this->postJson(route('api.track.event'), []);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'بيانات غير صحيحة');

        $details = $response->json('details');
        $this->assertIsArray($details);
        $this->assertArrayHasKey('sid', $details);
        $this->assertArrayHasKey('kind', $details);
        $this->assertArrayHasKey('event_name', $details);
        $this->assertArrayHasKey('page_url', $details);
    }

    public function test_track_event_rejects_invalid_uuid_sid(): void
    {
        $response = $this->postJson(route('api.track.event'), [
            'sid' => 'non-uuid-string',
            'kind' => 'PAGE_VIEW',
            'event_name' => 'page_view',
            'page_url' => 'https://example.com/home',
        ]);

        $response->assertStatus(422);
        $details = $response->json('details');
        $this->assertArrayHasKey('sid', $details);
    }

    public function test_track_event_rejects_disallowed_kind(): void
    {
        $response = $this->postJson(route('api.track.event'), [
            'sid' => (string) Str::uuid(),
            'kind' => 'DISALLOWED_OR_MALICIOUS_KIND',
            'event_name' => 'exploit_attempt',
            'page_url' => 'https://example.com/exploit',
        ]);

        $response->assertStatus(422);
        $details = $response->json('details');
        $this->assertArrayHasKey('kind', $details);
    }

    public function test_track_event_rejects_event_name_exceeding_max_length(): void
    {
        $response = $this->postJson(route('api.track.event'), [
            'sid' => (string) Str::uuid(),
            'kind' => 'BUTTON_CLICK',
            'event_name' => str_repeat('n', 256),
            'page_url' => 'https://example.com/quote',
        ]);

        $response->assertStatus(422);
        $details = $response->json('details');
        $this->assertArrayHasKey('event_name', $details);
    }

    public function test_track_event_rejects_page_url_exceeding_max_length(): void
    {
        $response = $this->postJson(route('api.track.event'), [
            'sid' => (string) Str::uuid(),
            'kind' => 'PAGE_VIEW',
            'event_name' => 'page_view',
            'page_url' => 'https://example.com/' . str_repeat('u', 490),
        ]);

        $response->assertStatus(422);
        $details = $response->json('details');
        $this->assertArrayHasKey('page_url', $details);
    }

    public function test_track_event_rejects_non_array_metadata(): void
    {
        $response = $this->postJson(route('api.track.event'), [
            'sid' => (string) Str::uuid(),
            'kind' => 'PAGE_VIEW',
            'event_name' => 'page_view',
            'page_url' => 'https://example.com/home',
            'metadata' => 'string_metadata',
        ]);

        $response->assertStatus(422);
        $details = $response->json('details');
        $this->assertArrayHasKey('metadata', $details);
    }

    public function test_track_event_rejects_when_rate_limit_exceeded(): void
    {
        $this->mock(SecurityService::class, function ($mock) {
            $mock->shouldReceive('checkRateLimit')
                ->once()
                ->andReturn(false);
        });

        $response = $this->postJson(route('api.track.event'), [
            'sid' => (string) Str::uuid(),
            'kind' => 'PAGE_VIEW',
            'event_name' => 'page_view',
            'page_url' => 'https://example.com/home',
        ]);

        $response->assertStatus(429)
            ->assertExactJson([
                'error' => 'تم تجاوز الحد المسموح',
            ]);
    }

    // ─────────────────────────────────────────────────────────────
    // 4. Session Status Endpoint (/api/track/status/{sid})
    // ─────────────────────────────────────────────────────────────

    public function test_get_status_returns_idle_when_session_does_not_exist(): void
    {
        $nonExistentSid = (string) Str::uuid();

        $response = $this->getJson(route('api.track.status', ['sid' => $nonExistentSid]));

        $response->assertOk()
            ->assertExactJson([
                'state' => 'IDLE',
                'has_decision' => false,
            ]);
    }

    public function test_get_status_returns_session_status_when_session_exists(): void
    {
        $sid = (string) Str::uuid();

        $session = VisitorSession::create([
            'sid' => $sid,
            'ip' => '127.0.0.1',
            'current_page' => '/insurance/waiting',
        ]);

        $this->mock(SessionManagementService::class, function ($mock) use ($session) {
            $mock->shouldReceive('getSessionStatus')
                ->once()
                ->with($session->id)
                ->andReturn([
                    'state' => 'WAITING_REVIEW',
                    'has_decision' => true,
                    'decision' => 'APPROVED',
                    'force_route' => '/payment',
                    'notice' => 'تم قبول الطلب',
                    'nafath_code' => null,
                    'rejection_reason' => null,
                    'pending_since' => '2026-12-06T00:00:00+00:00',
                    'timeout_at' => '2026-12-06T00:02:00+00:00',
                    'seconds_remaining' => 60,
                ]);
        });

        $response = $this->getJson(route('api.track.status', ['sid' => $sid]));

        $response->assertOk()
            ->assertJsonPath('state', 'WAITING_REVIEW')
            ->assertJsonPath('has_decision', true)
            ->assertJsonPath('decision', 'APPROVED')
            ->assertJsonPath('force_route', '/payment')
            ->assertJsonPath('notice', 'تم قبول الطلب');
    }

    public function test_get_status_rejects_unsupported_methods(): void
    {
        $sid = (string) Str::uuid();

        $this->postJson(route('api.track.status', ['sid' => $sid]))->assertStatus(405);
        $this->putJson(route('api.track.status', ['sid' => $sid]))->assertStatus(405);
        $this->deleteJson(route('api.track.status', ['sid' => $sid]))->assertStatus(405);
    }
}
