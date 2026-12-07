<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Device Tracking API Routes
|--------------------------------------------------------------------------
|
| These routes handle client-side device tracking and visitor monitoring
| - Heartbeat/ping for session updates
| - Event tracking
| - Session status checks for approval waiting
|
*/

use App\Http\Controllers\Api\DeviceTrackingController;

// Public tracking endpoints (no auth required)
Route::prefix('track')->group(function () {
    // Heartbeat - update session activity
    Route::post('/heartbeat', [DeviceTrackingController::class, 'heartbeat'])
        ->name('api.track.heartbeat');

    // Track event - log visitor actions
    Route::post('/event', [DeviceTrackingController::class, 'trackEvent'])
        ->name('api.track.event');

    // Get session status - check for admin decisions
    Route::get('/status/{sid}', [DeviceTrackingController::class, 'getStatus'])
        ->name('api.track.status');

    // Ping - health check
    Route::get('/ping', [DeviceTrackingController::class, 'ping'])
        ->name('api.track.ping');

    // Submit form with reCAPTCHA verification
    Route::post('/form', [DeviceTrackingController::class, 'submitForm'])
        ->name('api.track.form');
});

/*
|--------------------------------------------------------------------------
| Form Submission API Routes
|--------------------------------------------------------------------------
|
| These endpoints return submission results directly to the caller.
| Public WebSocket broadcasts are disabled; the legacy notification route
| returns HTTP 410 until an authorized channel contract is approved.
|
*/

use App\Http\Controllers\RealtimeFormController;

Route::prefix('forms')->group(function () {
    // Contact form submission
    Route::post('/contact', [RealtimeFormController::class, 'submitContactForm'])
        ->name('api.forms.contact');

    // Insurance quote form submission
    Route::post('/quote', [RealtimeFormController::class, 'submitQuoteForm'])
        ->name('api.forms.quote');

    // Retained as an explicit disabled response; this route does not broadcast.
    Route::post('/notify', [RealtimeFormController::class, 'broadcastNotification'])
        ->name('api.forms.notify');
});

/*
|--------------------------------------------------------------------------
| WebSocket Testing API Routes
|--------------------------------------------------------------------------
|
| These routes are for testing WebSocket/Reverb real-time functionality
| - Test dashboard events
| - Test payment events
| - Test visitor tracking events
|
*/

use App\Http\Controllers\Api\TestWebSocketController;

// Test endpoints restricted strictly to local environment
if (app()->environment('local')) {
    Route::prefix('test')->group(function () {
        Route::post('/dashboard-event', [TestWebSocketController::class, 'testDashboard'])
            ->name('api.test.dashboard');
        
        Route::post('/payment-event', [TestWebSocketController::class, 'testPayment'])
            ->name('api.test.payment');
        
        Route::post('/visitor-event', [TestWebSocketController::class, 'testVisitor'])
            ->name('api.test.visitor');
    });
}
