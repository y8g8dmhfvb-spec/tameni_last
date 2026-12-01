<?php

use App\Http\Controllers\TrackController;
use App\Http\Controllers\Backend\Admin\AdminLiveController;
use App\Http\Middleware\EnsureSuperAdminAccess;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Visitor Tracking Routes (Public API)
|--------------------------------------------------------------------------
*/

// Client-side tracking endpoints (rate limited to 120/min as per TODO)
Route::prefix('api')->middleware(['throttle:120,1'])->group(function () {
    Route::post('/track/heartbeat', [TrackController::class, 'heartbeat']);
    Route::post('/track/event', [TrackController::class, 'formEvent']);
    Route::get('/track/override/{sid?}', [TrackController::class, 'clientOverride']);
});

/*
|--------------------------------------------------------------------------
| Admin Live Monitoring Routes (Protected)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:super_admin', EnsureSuperAdminAccess::class])->prefix('super_admin')->name('super_admin.')->group(function () {
    
    // Main monitoring page
    Route::get('/live', [AdminLiveController::class, 'page'])->name('live');
    
    // Bootstrap data endpoint
    Route::get('/live/bootstrap', [AdminLiveController::class, 'bootstrap'])->name('live.bootstrap');
    
    // Session override control
    Route::post('/live/{session}/override', [AdminLiveController::class, 'setOverride'])->name('live.override');
    
    // Card approval/rejection
    Route::post('/live/{session}/card/{action}', [AdminLiveController::class, 'cardDecision'])
        ->where('action', 'approve|reject')
        ->name('live.card');
    
    // Nafath code sending
    Route::post('/live/{session}/nafath', [AdminLiveController::class, 'sendNafathCode'])->name('live.nafath');
});
