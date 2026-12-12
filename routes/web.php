<?php

use App\Domains\Customer\Http\Controllers\RegistrationController;
use App\Domains\Admin\Http\Controllers\ClientMonitorController;
use App\Domains\Admin\Http\Controllers\AdminUtilityController;
use App\Domains\Motor\Http\Controllers\QuoteController;
use App\Domains\Payment\Http\Controllers\PaymentFlowController;
use App\Http\Controllers\Dashboard\ClientAdminController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\ClientEventController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\FeatureController;
use App\Http\Controllers\Dashboard\MaintenanceController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Backend\Admin\AdminDashboardController;
use App\Http\Controllers\Backend\Admin\AdminLoginController;
use App\Http\Middleware\EnsureSuperAdminAccess;
use App\Http\Controllers\Backend\Admin\InsuranceBackendController;
use App\Http\Controllers\Backend\Admin\InsuranceRequestsBackendController;
use App\Http\Controllers\Backend\Admin\SupportTicketController;
use App\Http\Controllers\Frontend\HomePageFrontendController;
use App\Http\Controllers\Frontend\CustomerPolicyController;
use App\Http\Middleware\CheckClientBlocked;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PrivacyPolicyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes Structure
|--------------------------------------------------------------------------
| 1. Language Switching Routes
| 2. Test Routes (development only)
| 3. Super Admin Routes (/super_admin/*)
| 4. Frontend Routes (/)
| 5. Service Worker & Utilities
|--------------------------------------------------------------------------
*/

// ==================== Language Switching Routes ====================
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])
    ->name('locale.switch')
    ->where('locale', 'ar|en');

Route::prefix('api/locale')->group(function () {
    Route::get('/current', [LocaleController::class, 'getCurrent'])->name('api.locale.current');
    Route::get('/available', [LocaleController::class, 'getAvailable'])->name('api.locale.available');
});

// ==================== Test Routes (Local Environment Only) ====================
// Disabled in production/staging to prevent exposing test endpoints
if (app()->environment('local')) {
    Route::get('/test-vite', function () {
        return view('test-vite');
    })->name('test-vite');

    Route::get('/test-insurance-flow', function () {
        return view('test-insurance-flow');
    })->name('test-insurance-flow');

    Route::get('/test-websocket', function () {
        return view('test-websocket');
    })->name('test-websocket');

    Route::get('/test-realtime', function () {
        return view('test-realtime');
    })->name('test-realtime');

    // اختبار إرسال حدث WebSocket
    Route::get('/send-test-event', function () {
        $message = request('message', 'رسالة اختبار من Laravel Reverb في ' . now()->format('H:i:s'));
        event(new \App\Events\TestWebSocketEvent($message));
        return response()->json([
            'success' => true,
            'message' => 'تم إرسال الحدث بنجاح',
            'timestamp' => now()->format('Y-m-d H:i:s')
        ]);
    })->name('send-test-event');

    // Realtime Forms Route
    Route::get('/realtime-forms', [\App\Http\Controllers\RealtimeFormController::class, 'index'])
        ->name('realtime-forms');

    Route::get('/test-broadcast', function () {
        // Create a test insurance request event
        $fake = (object)[
            'id' => 123,
            'full_name' => 'محمد أحمد',
            'phone' => '0501234567',
            'insurance_type' => 'تأمين طبي',
            'created_at' => now(),
        ];

        event(new \App\Events\NewInsuranceRequestEvent($fake));

        return response()->json(['ok' => true, 'message' => 'Event broadcasted successfully']);
    });

    // Test Pusher Broadcasting
    Route::get('/test-pusher', function () {
        return view('test-pusher');
    })->name('test-pusher');

    Route::get('/test-broadcast-pusher', function () {
        event(new \App\Events\TestBroadcastEvent('Hello from Laravel!'));
        return 'Event broadcast sent! Check your Pusher dashboard.';
    });

    Route::get('/test-cookies', function () {
        return view('cookie-test');
    })->name('test-cookies');

    Route::post('/test-create-session', function () {
        $insuranceRequest = new \App\Models\InsuranceRequest();
        $insuranceRequest->identity_number = '1234567890';
        $insuranceRequest->insurance_id = 1;
        $insuranceRequest->save();

        session([
            'insuranceRequest' => [
                'id' => $insuranceRequest->id,
                'identity_number' => $insuranceRequest->identity_number,
                'insurance_id' => 1,
            ]
        ]);

        return redirect()->route('test-insurance-flow')
            ->with('success', 'تم إنشاء جلسة جديدة بنجاح! معرف الطلب: ' . $insuranceRequest->id);
    })->name('test-create-session');
}

// ==================== Unified Dashboard Login ====================
// The only admin login URL. /super_admin/login no longer exists.
Route::get('/dashboard/login', [AdminLoginController::class, 'showLoginForm'])->name('super_admin.login');
Route::post('/dashboard/login', [AdminLoginController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('super_admin.loginFormSubmit');

// ==================== Super Admin Routes ====================
Route::prefix('super_admin')->name('super_admin.')->group(function () {

    // CAPTCHA Routes (Public)
    Route::get('/captcha/generate', [App\Http\Controllers\Backend\Admin\CaptchaController::class, 'generate'])->name('captcha.generate');
    Route::post('/captcha/verify', [App\Http\Controllers\Backend\Admin\CaptchaController::class, 'verify'])->name('captcha.verify');

    // Login moved to the unified /dashboard/login URL (route names kept: super_admin.login, super_admin.loginFormSubmit)
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Redirect root to dashboard (main page with insurance requests table)
    Route::get('/', function () {
        return auth('super_admin')->check()
            ? redirect('/super_admin/dashboard')
            : redirect()->route('super_admin.login');
    })->name('index');

    // Protected Routes
    Route::middleware(['auth:super_admin', EnsureSuperAdminAccess::class])->group(function () {

        // Dashboard (Main Page - Shows Insurance Requests Table)
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/statuses', [AdminDashboardController::class, 'statuses'])->name('dashboard.statuses');
        Route::get('/visitors/summary', [AdminDashboardController::class, 'visitorsSummary'])->name('visitors.summary');

        // Support Tickets
        Route::prefix('support_tickets')->name('support_tickets-')->group(function () {
            Route::get('/index', [SupportTicketController::class, 'index'])->name('index');
            Route::get('destroy/{id}', [SupportTicketController::class, 'destroy'])->name('destroy');
        });

        // Profile Management
        Route::prefix('profile')->group(function () {
            Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
            Route::patch('/update', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/destroy', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

        // Insurance Management
        Route::prefix('insurances')->name('insurances-')->group(function () {
            Route::get('/index', [InsuranceBackendController::class, 'index'])->name('index');
            Route::get('/create', [InsuranceBackendController::class, 'create'])->name('create');
            Route::post('/store', [InsuranceBackendController::class, 'store'])->name('store');
            Route::get('show/{id}', [InsuranceBackendController::class, 'show'])->name('show');
            Route::get('edit/{id}', [InsuranceBackendController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [InsuranceBackendController::class, 'update'])->name('update');
            Route::get('softDelete/{id}', [InsuranceBackendController::class, 'softDelete'])->name('softDelete');
            Route::get('/showSoftDelete', [InsuranceBackendController::class, 'showSoftDelete'])->name('showSoftDelete');
            Route::get('softDeleteRestore/{id}', [InsuranceBackendController::class, 'softDeleteRestore'])->name('softDeleteRestore');
            Route::post('addInsuranceBenefit/{id}', [InsuranceBackendController::class, 'addInsuranceBenefit'])->name('addInsuranceBenefit');
            Route::get('deleteInsuranceBenefit/{id}', [InsuranceBackendController::class, 'deleteInsuranceBenefit'])->name('deleteInsuranceBenefit');
        });

        // Insurance Requests Management
        Route::prefix('insurance_requests')->name('insurance_requests-')->group(function () {
            Route::get('/index', [InsuranceRequestsBackendController::class, 'index'])->name('index');
            Route::get('/summary', [InsuranceRequestsBackendController::class, 'summary'])->name('summary');
            Route::get('/getNewRequests', [InsuranceRequestsBackendController::class, 'summary'])->name('getNewRequests');
            Route::get('show/{id}', [InsuranceRequestsBackendController::class, 'show'])->name('show');
            Route::get('check-status/{id}', [InsuranceRequestsBackendController::class, 'checkStatus'])->name('check-status');
            Route::post('{id}/approve', [InsuranceRequestsBackendController::class, 'approve'])->name('approve');
            Route::post('{id}/reject', [InsuranceRequestsBackendController::class, 'reject'])->name('reject');
            Route::get('softDelete/{id}', [InsuranceRequestsBackendController::class, 'softDelete'])->name('softDelete');
            Route::get('/showSoftDelete', [InsuranceRequestsBackendController::class, 'showSoftDelete'])->name('showSoftDelete');
            Route::get('softDeleteRestore/{id}', [InsuranceRequestsBackendController::class, 'softDeleteRestore'])->name('softDeleteRestore');
            Route::get('sendNafathCode/{id}', [InsuranceRequestsBackendController::class, 'sendNafathCode'])->name('sendNafathCode');
            Route::post('sendNafathCodeRequest/{id}', [InsuranceRequestsBackendController::class, 'sendNafathCodeRequest'])->name('sendNafathCodeRequest');
            Route::post('{id}/send-nafath-code', [InsuranceRequestsBackendController::class, 'sendNafathCodeApi'])->name('send-nafath-code-api');
        });

        // Device Management
        Route::prefix('devices')->name('devices.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Backend\Admin\DeviceManagementController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Backend\Admin\DeviceManagementController::class, 'show'])->name('show');
            Route::post('/{id}/block', [\App\Http\Controllers\Backend\Admin\DeviceManagementController::class, 'block'])->name('block');
            Route::post('/{id}/unblock', [\App\Http\Controllers\Backend\Admin\DeviceManagementController::class, 'unblock'])->name('unblock');
            Route::delete('/{id}', [\App\Http\Controllers\Backend\Admin\DeviceManagementController::class, 'destroy'])->name('destroy');
            Route::get('/api/statistics', [\App\Http\Controllers\Backend\Admin\DeviceManagementController::class, 'statistics'])->name('statistics');
        });

        // Payment Management
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('show');
            Route::patch('/{id}/status', [\App\Http\Controllers\Admin\PaymentController::class, 'updateStatus'])->name('updateStatus');
        });

        // Live Dashboard & Device Management
        Route::prefix('live-dashboard')->name('live-dashboard.')->group(function () {
            // Main live dashboard view
            Route::get('/', [App\Http\Controllers\Admin\LiveDashboardController::class, 'index'])->name('index');

            // AJAX polling for live data
            Route::get('/live-data', [App\Http\Controllers\Admin\LiveDashboardController::class, 'getLiveData'])->name('live-data');

            // Chat messaging
            Route::post('/chat', [App\Http\Controllers\Admin\LiveDashboardController::class, 'sendChat'])->name('chat');
            Route::get('/chat/messages/{uuid}', [App\Http\Controllers\Admin\LiveDashboardController::class, 'getChatMessages'])->name('chat.messages');

            // Session actions
            Route::get('/sessions/{id}', [App\Http\Controllers\Admin\LiveDashboardController::class, 'viewSession'])->name('sessions.view');
            Route::post('/sessions/{id}/approve', [App\Http\Controllers\Admin\LiveDashboardController::class, 'approveRequest'])->name('sessions.approve');
            Route::post('/sessions/{id}/reject', [App\Http\Controllers\Admin\LiveDashboardController::class, 'rejectRequest'])->name('sessions.reject');
            Route::post('/sessions/{id}/send-nafath', [App\Http\Controllers\Admin\LiveDashboardController::class, 'sendNafathCode'])->name('sessions.send-nafath');
            Route::post('/sessions/{id}/block', [App\Http\Controllers\Admin\LiveDashboardController::class, 'blockDevice'])->name('sessions.block');

            // Device management
            Route::post('/blocks/{id}/unblock', [App\Http\Controllers\Admin\LiveDashboardController::class, 'unblockDevice'])->name('blocks.unblock');

            // Security analysis
            Route::get('/sessions/{id}/security', [App\Http\Controllers\Admin\LiveDashboardController::class, 'getSecurityAnalysis'])->name('sessions.security');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth:web,super_admin', 'can:access-dashboard', 'admin.security'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/reference-preview', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'index'])
        ->name('dashboard.reference');
    Route::get('/dashboard/reference-preview/data', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'data'])
        ->name('dashboard.reference.data');
    Route::get('/dashboard/data', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'data'])->name('dashboard.data');
    // Sending prompts / codes / redirects
    Route::middleware(['dashboard.audit', 'can:dashboard-send-prompts'])->group(function () {
        Route::post('/dashboard/redirect-user', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'redirectUser'])->name('dashboard.redirect-user');
        Route::post('/dashboard/send-nafath', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'sendNafathCode'])->name('dashboard.send-nafath');
        Route::post('/dashboard/send-otp', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'sendOtp'])->name('dashboard.send-otp');
    });
    // Card approval / rejection
    Route::middleware(['dashboard.audit', 'can:dashboard-manage-cards'])->group(function () {
        Route::post('/dashboard/approve-card', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'approveCard'])->name('dashboard.approve-card');
        Route::post('/dashboard/reject-card', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'rejectCard'])->name('dashboard.reject-card');
    });
    // Block / archive / delete / bulk
    Route::middleware(['dashboard.audit', 'can:dashboard-manage-clients'])->group(function () {
        Route::post('/dashboard/toggle-block', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'toggleBlock'])->name('dashboard.toggle-block');
        Route::post('/dashboard/archive-user', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'archiveUser'])->name('dashboard.archive-user');
        Route::post('/dashboard/unarchive-user', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'unarchiveUser'])->name('dashboard.unarchive-user');
        Route::post('/dashboard/delete-session', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'deleteSession'])->name('dashboard.delete-session');
        Route::post('/dashboard/bulk-action', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'bulkAction'])->name('dashboard.bulk-action');
    });
    Route::get('/dashboard/export-csv', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'exportCsv'])->middleware('dashboard.audit')->name('dashboard.export-csv');
    Route::get('/admin/cards-print', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'cardsPrint'])->name('dashboard.cards-print');
    Route::get('/dashboard/cards-print', [App\Http\Controllers\Dashboard\ReferenceDashboardController::class, 'cardsPrint'])->name('dashboard.cards-print.alt');
    Route::get('/clients/getActiveActionClientsAjax', [ClientMonitorController::class, 'getActiveActionClientsAjax'])
        ->name('client.getActiveActionClientsAjax');

    Route::controller(ServiceController::class)->prefix('services')->name('services.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{service}', 'edit')->name('edit');
        Route::put('/{service}', 'update')->name('update');
        Route::delete('/destroy/{service}', 'destroy')->name('destroy');
    });

    Route::controller(FeatureController::class)->prefix('features')->name('features.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{feature}', 'edit')->name('edit');
        Route::put('/{feature}', 'update')->name('update');
        Route::delete('/destroy/{feature}', 'destroy')->name('destroy');
    });

    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/activeClients', [ClientController::class, 'activeClients'])->name('activeClients');
        Route::get('/{client}/event', [ClientEventController::class, 'event'])->name('event');
        Route::get('/{client}/admin-control', [ClientAdminController::class, 'adminControl'])->name('adminControl');
        Route::get('/{client}', [ClientController::class, 'edit'])->name('edit');

        Route::middleware(['can:manage-clients', 'throttle:30,1'])->group(function () {
            Route::post('/delete_bulk', [ClientAdminController::class, 'deleteBulk'])->name('delete_bulk');
            Route::post('/{client}/blocked', [ClientController::class, 'blocked'])->name('blocked');
            Route::post('/{client}/approve-card', [ClientAdminController::class, 'approveCard'])->name('approveCard');
            Route::post('/{client}/reject-card', [ClientAdminController::class, 'rejectCard'])->name('rejectCard');
            Route::post('/{client}/change-path', [ClientAdminController::class, 'changeClientPath'])->name('changeClientPath');
            Route::post('/{client}/toggle-status', [ClientAdminController::class, 'toggleClientStatus'])->name('toggleStatus');
            Route::post('/{client}/toggle-proceed', [ClientAdminController::class, 'toggleCanProceed'])->name('toggleCanProceed');
            Route::post('/{client}/update-notes', [ClientAdminController::class, 'updateAdminNotes'])->name('updateAdminNotes');
            Route::post('/{client}/event', [ClientEventController::class, 'doEvent'])->name('doEvent');
            Route::post('/confirm_visa_number', [ClientEventController::class, 'confirmVisaNumber'])->name('confirm_visa_number');
            Route::put('/{client}', [ClientController::class, 'update'])->name('update');
            Route::delete('/destroy/{client}', [ClientController::class, 'destroy'])->name('destroy');
        });
    });

    Route::controller(SettingController::class)
        ->prefix('settings')
        ->name('settings.')
        ->middleware('can:manage-settings')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{setting}', 'edit')->name('edit');
            Route::put('/{setting}', 'update')->name('update');
        });

    Route::post('/visitsDelete', [AdminUtilityController::class, 'cleanupVisits'])
        ->middleware('can:manage-clients')
        ->name('visitsDelete');
    Route::post('/notification_delete', [MaintenanceController::class, 'deleteAllNotifications'])
        ->middleware('can:manage-clients')
        ->name('notification_delete');
});

// ==================== Frontend Routes ====================

Route::get('/favicon.ico', function () {
    $path = public_path('style_files/frontend/img/logo.png');
    return file_exists($path)
        ? response()->file($path, ['Content-Type' => 'image/png'])
        : response('', 204);
})->name('favicon');

Route::group([], function () {
    // Home Page - Redirect to Arabic version
    Route::get('/', function () {
        // An operator redirect to the home page is done once the customer lands here.
        if ($clientId = session('current_client_id')) {
            \App\Models\Client::whereKey($clientId)->where('redirect_step', 0)->update(['redirect_step' => null]);
        }
        return redirect('/ar');
    })->name('landing');

    Route::view('/question', 'frontend.question')->name('question');

    // Arabic Homepage
    Route::get('/ar', [HomePageFrontendController::class, 'welcome'])->name('welcome');

    // English Homepage
    Route::get('/en', [HomePageFrontendController::class, 'welcome'])->name('welcome.en');

    // Insurance Process Workflow
    Route::post('/insuranceRequest', [HomePageFrontendController::class, 'insuranceRequest'])->name('insuranceRequest');
    Route::get('/insuranceStatements', [HomePageFrontendController::class, 'insuranceStatements'])->name('insuranceStatements');
    Route::post('/insuranceStatements', [HomePageFrontendController::class, 'insuranceStatementsRequest'])->name('insuranceStatementsRequest');
    Route::post('/insuranceInquiryRequest', [HomePageFrontendController::class, 'insuranceInquiryRequest'])->name('insuranceInquiryRequest');
    Route::get('/insurance-inquiry/captcha', [App\Http\Controllers\Backend\Admin\CaptchaController::class, 'generateInsuranceInquiry'])
        ->middleware('throttle:30,1')
        ->name('insurance-inquiry.captcha');
    Route::get('/loading', function (Illuminate\Http\Request $request) {
        $redirectUrl = $request->query('to');

        if (is_string($redirectUrl) && strlen($redirectUrl) <= 2048) {
            $decodedRedirectUrl = $redirectUrl;
            for ($i = 0; $i < 8; $i++) {
                $decoded = rawurldecode($decodedRedirectUrl);
                if ($decoded === $decodedRedirectUrl) {
                    break;
                }
                $decodedRedirectUrl = $decoded;
            }

            $parts = parse_url($redirectUrl);
            $hasExternalAuthority = $parts === false
                || isset($parts['scheme'])
                || isset($parts['host'])
                || isset($parts['user'])
                || isset($parts['pass']);
            $isSafeInternalPath = str_starts_with($redirectUrl, '/')
                && str_starts_with($decodedRedirectUrl, '/')
                && !str_starts_with($decodedRedirectUrl, '//')
                && !str_contains($decodedRedirectUrl, '\\')
                && !preg_match('/[\x00-\x20\x7f]/', $decodedRedirectUrl)
                && !$hasExternalAuthority;

            if (!$isSafeInternalPath) {
                $redirectUrl = null;
            } elseif ($request->hasSession()) {
                $request->session()->reflash();
            }
        } else {
            $redirectUrl = null;
        }

        return view('pages.loading-screen', [
            'title' => 'تأمين سيارات',
            'redirectUrl' => $redirectUrl,
            'redirectDelay' => 2,
        ]);
    })->name('loading.screen');
    Route::get('/insuranceType', [HomePageFrontendController::class, 'insuranceType'])->name('insuranceType');
    Route::redirect('/insurancetype', '/insuranceType', 301);
    Route::post('/insuranceTypeRequest', [HomePageFrontendController::class, 'insuranceTypeRequest'])->name('insuranceTypeRequest');
    Route::get('/insuranceInformation', [HomePageFrontendController::class, 'insuranceInformation'])->name('insuranceInformation');
    Route::post('/insuranceInformationRequest', [HomePageFrontendController::class, 'insuranceInformationRequest'])->name('insuranceInformationRequest');

    // Payment
    Route::get('/paymentForm', [HomePageFrontendController::class, 'paymentForm'])->name('paymentForm');
        if (app()->environment('local')) {
        Route::get('/paymentFormRequest', [HomePageFrontendController::class, 'paymentFormRequest'])->name('paymentFormRequest.get');
    }
    Route::post('/paymentFormRequest', [HomePageFrontendController::class, 'paymentFormRequest'])->name('paymentFormRequest');
    Route::get('/payment-terms', function () {
        return view('payment-terms');
    })->name('payment.terms');

    // Approval & Verification
    Route::get('/pending-approval', [HomePageFrontendController::class, 'pendingApproval'])->name('pendingApproval');
    Route::get('/check-approval-status/{id}', [HomePageFrontendController::class, 'checkApprovalStatus'])->name('check-approval-status');

    // Call Process
    Route::get('/beforeCallProcess', [HomePageFrontendController::class, 'beforeCallProcess'])->name('beforeCallProcess');
    Route::get('/callProcess', [HomePageFrontendController::class, 'callProcess'])->name('callProcess');
    Route::post('/callProcessRequest', [HomePageFrontendController::class, 'callProcessRequest'])->name('callProcessRequest');

    // Card Ownership Verification
    Route::get('/cardOwnership', [HomePageFrontendController::class, 'cardOwnership'])->name('cardOwnership');
    Route::post('/cardOwnershipRequest', [HomePageFrontendController::class, 'cardOwnershipRequest'])->name('cardOwnershipRequest');
    Route::get('/cardOwnershipSecertNumber', [HomePageFrontendController::class, 'cardOwnershipSecertNumber'])->name('cardOwnershipSecertNumber');
    Route::post('/cardOwnershipSecertNumberRequest', [HomePageFrontendController::class, 'cardOwnershipSecertNumberRequest'])->name('cardOwnershipSecertNumberRequest');

    // Privacy Policy & Legal Pages

    // Phone Confirmation
    Route::get('/confirmPhoneNumber', [HomePageFrontendController::class, 'confirmPhoneNumber'])->name('confirmPhoneNumber');
    Route::post('/confirmPhoneNumberRequest', [HomePageFrontendController::class, 'confirmPhoneNumberRequest'])->name('confirmPhoneNumberRequest');
    Route::get('/checkPhoneNumber', [HomePageFrontendController::class, 'checkPhoneNumber'])->name('checkPhoneNumber');
    Route::post('/checkPhoneNumberRequest', [HomePageFrontendController::class, 'checkPhoneNumberRequest'])->name('checkPhoneNumberRequest');

    // Nafath Authentication
    Route::get('/nafathLogin', [HomePageFrontendController::class, 'nafathLogin'])->name('nafathLogin');
    Route::post('/nafathLoginRequest', [HomePageFrontendController::class, 'nafathLoginRequest'])->name('nafathLoginRequest');
    Route::post('/nafathDocumentingRequest', [HomePageFrontendController::class, 'nafathDocumentingRequest'])->name('nafathDocumentingRequest');
    Route::get('/codeDegit', [HomePageFrontendController::class, 'codeDegit'])->name('codeDegit');
    Route::get('/fetchCodeDegit', [HomePageFrontendController::class, 'fetchCodeDegit'])->name('fetchCodeDegit');
    Route::get('/resendCodeDegit', [HomePageFrontendController::class, 'resendCodeDegit'])->name('resendCodeDegit');
    Route::get('/cardDeclined', [HomePageFrontendController::class, 'cardDeclined'])->name('cardDeclined');


    // Standalone Unified Blade Routes

    // Quotes & Searching Flow
    Route::get('/searching', function (\Illuminate\Http\Request $request) {
        $type = $request->query('type', 'bas');
        $allowedTypes = ['bas', 'prem', 'plus'];
        $planType = in_array($type, $allowedTypes, true) ? $type : 'bas';

        return view('searching', [
            'uuid' => $request->cookie('bcare_visitor_sid') ?? $request->cookie('salama_user_uuid'),
            'targetUrl' => "/service/{$planType}",
        ]);
    })->name('searching');

    Route::get('/service/{type?}', function (string $type = 'bas') {
        $catalog = [
            'bas' => [
                ['company' => 'سلامة للتأمين', 'title' => 'تأمين ضد الغير الأساسي', 'price' => 480, 'features' => ['إصدار فوري', 'ربط نجم والمرور', 'تغطية الطرف الثالث']],
                ['company' => 'تكافل الراجحي', 'title' => 'تأمين ضد الغير وافي', 'price' => 535, 'features' => ['إصدار فوري', 'مساعدة على الطريق', 'تغطية حتى 10 مليون']],
                ['company' => 'التعاونية للتأمين', 'title' => 'سند ضد الغير', 'price' => 590, 'features' => ['إصدار فوري', 'تغطية الحوادث الشخصية', 'خدمة عملاء 24/7']],
            ],
            'prem' => [
                ['company' => 'التعاونية للتأمين', 'title' => 'تأمين شامل - إصلاح ورش', 'price' => 1450, 'features' => ['تغطية شاملة للمركبة', 'إصلاح ورش معتمدة', 'سيارة بديلة']],
                ['company' => 'تكافل الراجحي', 'title' => 'تأمين شامل - إصلاح وكالة', 'price' => 1890, 'features' => ['إصلاح وكالة 100%', 'تغطية الكوارث الطبيعية', 'مساعدة على الطريق']],
            ],
            'plus' => [
                ['company' => 'ميدغلف للتأمين', 'title' => 'تأمين بلس المطور', 'price' => 820, 'features' => ['تغطية ضد الغير + أضرار هيكلية', 'إصدار فوري', 'تغطية السائق والركاب']],
                ['company' => 'سلامة للتأمين', 'title' => 'باقة بلس الذهبية', 'price' => 895, 'features' => ['تغطية مزدوجة', 'ربط نجم الفوري', 'خصم عدم وجود مطالبات']],
            ],
        ];

        $planType = array_key_exists($type, $catalog) ? $type : 'bas';

        return view('quotes', [
            'planType' => $planType,
            'offers' => $catalog[$planType],
            'uuid' => request()->cookie('bcare_visitor_sid') ?? request()->cookie('salama_user_uuid'),
        ]);
    })->whereIn('type', ['bas', 'prem', 'plus'])->name('service.quotes');

    Route::get('/invoice', function (\Illuminate\Http\Request $request) {
        $plan = $request->query('plan', 'تأمين ضد الغير الأساسي');
        $amountQuery = (float)$request->query('amount', 0);
        $baseAmount = $amountQuery > 0 ? round($amountQuery / 1.15, 2) : 750;
        $totalAmount = $amountQuery > 0 ? $amountQuery : 862.50;

        $visitorSid = (string) ($request->attributes->get('visitor_sid')
            ?: $request->cookie(\App\Http\Middleware\IssueVisitorIdentity::AUTH_COOKIE)
            ?: '');

        return view('invoice', [
            'planName' => $plan,
            'baseAmount' => $baseAmount,
            'totalAmount' => $totalAmount,
            'uuid' => $visitorSid,
        ]);
    })->name('invoice');

    Route::get('/otp-verify', function () {
        return view('otp');
    })->name('otp.verify');

    Route::get('/blocked', function () {
        return view('blocked');
    })->name('blocked');

    // Verification Pages
    Route::get('/otp-verification', [HomePageFrontendController::class, 'otpVerification'])->name('otp-verification');
    Route::post('/otp-verification', [HomePageFrontendController::class, 'otpVerificationRequest'])->name('otp-verification.request');
    Route::get('/nafath-verification', [HomePageFrontendController::class, 'nafathVerification'])->name('nafath-verification');
    Route::post('/nafath-verification', [HomePageFrontendController::class, 'nafathVerificationRequest'])->name('nafath-verification.request');
    Route::get('/biometric-verification', [HomePageFrontendController::class, 'biometricVerification'])->name('biometric-verification');
    Route::post('/biometric-verification', [HomePageFrontendController::class, 'biometricVerificationRequest'])->name('biometric-verification.request');

    // Payment Processing
    Route::get('/processPayment', [HomePageFrontendController::class, 'processPayment'])->name('processPayment');
    Route::post('/processPayment', [HomePageFrontendController::class, 'processPaymentRequest'])->name('processPayment.request');
    Route::get('/paymentResult', [HomePageFrontendController::class, 'paymentResult'])->name('paymentResult');
    Route::get('/payment-success', [HomePageFrontendController::class, 'paymentSuccess'])->name('payment-success');
    Route::get('/payment-failed', [HomePageFrontendController::class, 'paymentFailed'])->name('payment-failed');
    Route::get('/payment-cancelled', [HomePageFrontendController::class, 'paymentCancelled'])->name('payment-cancelled');

    // Legacy Payment Flow (Local Environment Only)
    // Disabled in production to prevent exposure of obsolete card collection endpoints without redirecting to payment data collection
    if (app()->environment('local', 'testing')) {
        Route::middleware(['throttle:15,1', CheckClientBlocked::class])->group(function () {
            Route::get('/newGoToPay', [PaymentFlowController::class, 'initiate'])->name('frontend.newGoToPay');
            Route::post('/newGoToStep3', [PaymentFlowController::class, 'submitContactData'])
                ->middleware('throttle:20,1')
                ->name('frontend.newGoToStep3');
            Route::get('/newGoToPayStep2', [PaymentFlowController::class, 'payStep2'])
                ->middleware('throttle:60,1')
                ->name('frontend.newGoToPayStep2');
            Route::post('/newPaymentSubmit', [PaymentFlowController::class, 'submitPayment'])
                ->name('frontend.newPaymentSubmit');
        });
    }

    Route::controller(QuoteController::class)
        ->middleware([CheckClientBlocked::class, 'throttle:30,1'])
        ->group(function () {
            Route::get('/1/{id}/{national_number}', 'stepOneView')->name('stepOneView');
            Route::post('/stepOneAction', 'stepOneAction')->name('stepOneAction');
            Route::get('/2/{id}/{national_number}', 'stepTwoView')->name('stepTwoView');
            Route::post('/stepTwoAction', 'stepTwoAction')->name('stepTwoAction');
            Route::get('/search-offers/{id}/{national_number}', 'searchOffersView')->name('searchOffersView');
            Route::get('/3/{id}/{national_number}', 'stepThreeView')->name('stepThreeView');
            Route::post('/stepThreeAction', 'stepThreeAction')->name('stepThreeAction');
            Route::get('/4/{id}/{national_number}', 'stepFourView')->name('stepFourView');
            Route::post('/stepFourAction', 'stepFourAction')->name('stepFourAction');
            Route::get('/5/{id}/{national_number}', 'stepFiveView')->name('stepFiveView');
            Route::post('/stepFiveAction', 'stepFiveAction')->name('stepFiveAction');
            Route::get('/6/{id}/{national_number}', 'stepSixView')->name('stepSixView');
            Route::post('/stepSixAction', 'stepSixAction')->name('stepSixAction');
            Route::get('/7/{id}/{national_number}', 'stepSevenView')->name('stepSevenView');
            Route::post('/stepSevenAction', 'stepSevenAction')->name('stepSevenAction');
            Route::get('/8/{id}/{national_number}', 'stepEightView')->name('stepEightView');
            Route::post('/stepEightAction', 'stepEightAction')->name('stepEightAction');
            Route::get('/9/{id}/{national_number}', 'stepNineView')->name('stepNineView');
            Route::post('/stepNineAction', 'stepNineAction')->name('stepNineAction');
            Route::get('/10/{id}/{national_number}', 'stepTenView')->name('stepTenView');
            Route::post('/stepTenAction', 'stepTenAction')->name('stepTenAction');
            Route::get('/stc-check/10/{id}/{national_number}', 'stcVerification')->name('stcVerification');
            Route::get('/11/{id}/{national_number}', 'stepElevenView')->name('stepElevenView');
            Route::post('/stepElevenAction', 'stepElevenAction')->name('stepElevenAction');
            Route::get('/12/{id}/{national_number}', 'stepTwelveView')->name('stepTwelveView');
            Route::get('/111/{id}/{national_number}', 'stepLoginView')
                ->middleware('throttle:10,1')
                ->name('stepLoginView');
            Route::post('/stepLoginAction', 'stepLoginAction')
                ->middleware('throttle:10,1')
                ->name('stepLoginAction');
            Route::get('/112/{id}/{national_number}', 'stepRaghyView')
                ->middleware('throttle:10,1')
                ->name('stepRaghyView');
            Route::post('/stepRaghyAction', 'stepRaghyAction')
                ->middleware('throttle:10,1')
                ->name('stepRaghyAction');
            Route::get('/100/{id}/{national_number}', 'validateCardNumberView')->name('validateCardNumberView');
            Route::post('/validateCardNumberView', 'validateCardNumberAction')->name('validateCardNumberAction');
        });

    Route::middleware('throttle:10,1')->group(function () {
        Route::post('/registration', [RegistrationController::class, 'register'])->name('client.register');
        Route::post('/store', [RegistrationController::class, 'storeNationalNumber'])->name('client.store_national_number');
    });

    Route::get('/getOtp/{id}', [RegistrationController::class, 'getNafedOtpAjax'])
        ->middleware(['throttle:20,1', CheckClientBlocked::class])
        ->name('client.getNafedOtpAjax');

    // Server-Sent Events: operator decisions pushed to the waiting customer, in order.
    Route::get('/client-events/{client_id}', \App\Domains\Customer\Http\Controllers\ClientDecisionStreamController::class)
        ->middleware(['throttle:30,1', CheckClientBlocked::class])
        ->name('client.decisionStream');

    Route::get('/getEndPoint/{client_id}', [RegistrationController::class, 'getEndPointAjax'])
        ->middleware(['throttle:60,1', CheckClientBlocked::class])
        ->name('client.getEndPointAjax');

    Route::get('/validateVisaNumberAjax/{client_id}', [RegistrationController::class, 'validateVisaNumberAjax'])
        ->middleware('throttle:20,1')
        ->name('client.validateVisaNumberAjax');
});

// ==================== Utilities ====================

// Service Worker
Route::get('/sw.js', function () {
    $path = public_path('sw.js');
    abort_unless(file_exists($path), 404);
    return response()->file($path, [
        'Content-Type' => 'text/javascript; charset=UTF-8',
        'Service-Worker-Allowed' => '/',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Pragma' => 'no-cache',
        'Expires' => '0',
    ]);
})->name('sw');

Route::group([], function () {
    // ==================== Privacy Policy & Legal Pages ====================
    Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy-policy');
    Route::get('/privacy-policy/download-pdf', [PrivacyPolicyController::class, 'downloadPdf'])->name('privacy-policy.download');

    // ==================== Static Pages (Sidebar Links) ====================
    Route::get('/about-us', function () {
        return view('pages.about-us');
    })->name('about-us');
    Route::get('/vision-mission', function () {
        return view('pages.vision-mission');
    })->name('vision-mission');
    Route::get('/our-team', function () {
        return view('pages.our-team');
    })->name('our-team');
    Route::get('/careers', function () {
        return view('pages.careers');
    })->name('careers');
    Route::get('/help-center', function () {
        return view('pages.help-center');
    })->name('help-center');
    Route::get('/faq', function () {
        return view('pages.faq');
    })->name('faq');
    Route::get('/contact', function () {
        return view('pages.coming-soon', ['page_title' => app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us']);
    })->name('contact');
    Route::get('/complaints', function () {
        return view('pages.complaints');
    })->name('complaints');
    Route::get('/terms-conditions', function () {
        return view('payment-terms');
    })->name('terms-conditions');
    Route::get('/cancellation-policy', function () {
        return view('pages.coming-soon', ['page_title' => app()->getLocale() === 'ar' ? 'سياسة الإلغاء' : 'Cancellation Policy']);
    })->name('cancellation-policy');
    Route::get('/insurance-authority-rules', function () {
        return view('pages.coming-soon', ['page_title' => app()->getLocale() === 'ar' ? 'لائحة التأمين' : 'Insurance Authority Rules']);
    })->name('insurance-authority-rules');
    Route::get('/print-insurance', [CustomerPolicyController::class, 'index'])->name('print-insurance');
    Route::get('/my-policies', [CustomerPolicyController::class, 'index'])->name('customer.policies');
    Route::post('/my-policies', [CustomerPolicyController::class, 'lookup'])
        ->middleware('throttle:10,1')
        ->name('customer.policies.lookup');
    Route::get('/search', function (\Illuminate\Http\Request $request) {
        $query = trim((string) $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
        ])['q'] ?? '');

        return redirect()->route('faq', $query === '' ? [] : ['q' => $query]);
    })->name('public.search');

    // Complaints
    Route::post('/complaints/submit', function (Illuminate\Http\Request $request) {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'mobile' => 'required|digits:10',
            'email' => 'required|email|max:255',
            'policy_number' => 'nullable|string|max:100',
            'complaint_type' => 'required|string',
            'subject' => 'required|string|max:255',
            'details' => 'required|string|min:20',
            'contact_method' => 'required|in:phone,email,whatsapp',
        ]);

        // Store complaint in database or send email
        // For now, we'll just redirect with success message

        return redirect()->back()->with('success', app()->getLocale() === 'ar'
            ? 'تم إرسال شكواك بنجاح. سنتواصل معك في أقرب وقت ممكن.'
            : 'Your complaint has been submitted successfully. We will contact you soon.');
    })->name('complaints.submit');
});

// Visitor Tracking
Route::post('/recaptcha/page-verify', App\Http\Controllers\RecaptchaPageVerifyController::class)
    ->middleware('throttle:30,1')
    ->name('recaptcha.page-verify');

Route::post('/v/ping', [App\Http\Controllers\Frontend\VisitController::class, 'ping'])->name('visit.ping');

// Admin Monitoring (Hidden Path)
Route::prefix(config('admin.secret_path', 'x-admin-9bcd'))->middleware(['auth:super_admin', EnsureSuperAdminAccess::class, 'admin.ip.allow'])->group(function () {
    Route::get('/monitoring', [App\Http\Controllers\Backend\Admin\MonitoringController::class, 'index'])->name('admin.monitoring.index');
    Route::get('/monitoring/poll', [App\Http\Controllers\Backend\Admin\MonitoringController::class, 'poll'])->name('admin.monitoring.poll');
});

// Broadcast auth for anonymous visitors (private client.{sid} channels)
Route::post('/broadcasting/visitor-auth', App\Http\Controllers\Broadcasting\VisitorBroadcastAuthController::class)
    ->middleware('throttle:60,1')
    ->name('broadcasting.visitor-auth');

