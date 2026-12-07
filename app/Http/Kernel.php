<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            // Block sessions flagged as bots by page-level reCAPTCHA v3
            \App\Http\Middleware\BlockRecaptchaBots::class,
            // Server-issued visitor identity (encrypted HttpOnly cookie) for private client channels
            \App\Http\Middleware\IssueVisitorIdentity::class,
            // Country & Device Gatekeeping Check (CountryGate)
            \App\Http\Middleware\CheckCountryGateMiddleware::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            // Detect and set locale (Arabic/English)
            \App\Http\Middleware\LocaleMiddleware::class,
            // Track visitor sessions for Admin insight
            \App\Http\Middleware\TrackVisitor::class,
            // Track devices for security and analytics
            \App\Http\Middleware\TrackDevice::class,
            // Auto-save form data in any path
            \App\Http\Middleware\AutoSaveFormData::class,
            // Cache static assets for better performance
            \App\Http\Middleware\CacheStaticAssets::class,
        ],

        'api' => [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's middleware aliases.
     *
     * Aliases may be used instead of class names to conveniently assign middleware to routes and groups.
     *
     * @var array<string, class-string|string>>
     */
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \App\Http\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // Custom Security, Gating & Tracking Aliases
        'gate.country' => \App\Http\Middleware\CheckCountryGateMiddleware::class,
        'check.device.block' => \App\Http\Middleware\CheckDeviceBlockMiddleware::class,
        'track.visitor' => \App\Http\Middleware\TrackVisitor::class,
        'track.device' => \App\Http\Middleware\TrackDevice::class,
        'admin.ip.allow' => \App\Http\Middleware\AdminIpAllow::class,
        'security.headers' => \App\Http\Middleware\SecurityHeaders::class,
        'admin.security' => \App\Http\Middleware\AdminSecurityHeaders::class,
        'dashboard.audit' => \App\Http\Middleware\AuditDashboardAction::class,
        'disable.console' => \App\Http\Middleware\DisableConsoleInProduction::class,
        'compress' => \App\Http\Middleware\CompressResponse::class,
        'cache.static' => \App\Http\Middleware\CacheStaticAssets::class,
        'auto.save' => \App\Http\Middleware\AutoSaveFormData::class,
        'locale' => \App\Http\Middleware\LocaleMiddleware::class,
    ];
}
