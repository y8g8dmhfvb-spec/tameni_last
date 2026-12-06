<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Services\GeoIpService;
use App\Services\DeviceTrackingService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Country & Device Gatekeeping Middleware
 *
 * Enforces geographic gating and device restrictions at the initial HTTP entry point.
 * Gracefully handles GeoIP unavailability to avoid blocking legitimate visitors on service downtime.
 * Persists block state in 4 client cookies to prevent bypass on refresh:
 * - salama_user_blocked = "true"
 * - salama_user_blocked_message
 * - salama_user_blocked_reason (country_not_allowed | mobile_only | admin_blocked)
 * - salama_user_blocked_at (timestamp in milliseconds)
 */
class CheckCountryGateMiddleware
{
    protected GeoIpService $geoIpService;
    protected DeviceTrackingService $deviceTracking;

    const TEMPORARY_BLOCK_DURATION_MS = 120000; // 2 minutes (120 seconds)

    public function __construct(GeoIpService $geoIpService, DeviceTrackingService $deviceTracking)
    {
        $this->geoIpService = $geoIpService;
        $this->deviceTracking = $deviceTracking;
    }

    /**
     * Handle incoming request
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Skip admin routes, assets, and webhook callbacks
        if ($this->shouldSkipGate($request)) {
            return $next($request);
        }

        $nowMs = (int) (now()->timestamp * 1000);

        // 2. Check 4 blocking cookies first
        $isBlockedCookie = $request->cookie('salama_user_blocked') ?? $request->cookie('bcare_user_blocked');
        $blockedReason = $request->cookie('salama_user_blocked_reason') ?? $request->cookie('bcare_user_blocked_reason') ?? 'country_not_allowed';
        $blockedMessage = $request->cookie('salama_user_blocked_message') ?? $request->cookie('bcare_user_blocked_message');
        $blockedAt = (int) ($request->cookie('salama_user_blocked_at') ?? $request->cookie('bcare_user_blocked_at') ?? 0);

        if ($isBlockedCookie === 'true') {
            // Permanent vs Temporary check
            if ($blockedReason === 'country_not_allowed' || $blockedReason === 'mobile_only') {
                return $this->renderBlockedResponse($request, $blockedMessage, $blockedReason, $blockedAt);
            }

            // Temporary admin block: check if 120s have elapsed
            if ($blockedAt > 0 && ($nowMs - $blockedAt) > self::TEMPORARY_BLOCK_DURATION_MS) {
                // Time elapsed: clear cookies and proceed to re-verify
                $this->clearBlockCookies();
            } else {
                return $this->renderBlockedResponse($request, $blockedMessage, $blockedReason, $blockedAt);
            }
        }

        // 3. Resolve Real IP
        $ip = $this->geoIpService->resolveIp($request);

        // 4. Check device/IP block list
        $sid = $request->cookie('visitor_sid') ?? $request->cookie('bcare_visitor_sid');
        if ($this->deviceTracking->isDeviceBlocked($ip, null) || $this->geoIpService->isIpBlocked($ip)) {
            $reason = 'device_blocked';
            $message = 'تم حظر جهازك أو عنوان IP الخاص بك من الوصول إلى النظام';
            return $this->blockAndRespond($request, $message, $reason, $nowMs, $ip);
        }

        // 5. Check Country Gating (GeoIP Lookup)
        $geo = $this->geoIpService->lookup($ip, $request);
        $countryCode = $geo['country_code'] ?? 'XX';
        $lookupFailed = !empty($geo['lookup_failed']) || $countryCode === 'XX';

        // Avoid blocking the visitor if GeoIP lookup failed or service was unreachable
        if ($lookupFailed && config('geoip.allow_on_lookup_failure', true)) {
            // Allow visitor through, session will record country_code as XX
            return $next($request);
        }

        if (!$this->geoIpService->isCountryAllowed($countryCode, $lookupFailed)) {
            $reason = 'country_not_allowed';
            $message = 'عذراً، الخدمة غير متاحة في منطقتك الجغرافية حالياً (' . $countryCode . ')';
            return $this->blockAndRespond($request, $message, $reason, $nowMs, $ip, $countryCode);
        }

        // 6. Check Device Restriction (e.g. Mobile-Only)
        if (!$this->geoIpService->isDeviceAllowed($request->userAgent())) {
            $reason = 'mobile_only';
            $message = 'عذراً، يرجى تصفح الموقع باستخدام هاتف ذكي';
            return $this->blockAndRespond($request, $message, $reason, $nowMs, $ip, $countryCode);
        }

        // Request permitted
        return $next($request);
    }

    /**
     * Determine if path should skip gatekeeper
     */
    protected function shouldSkipGate(Request $request): bool
    {
        $path = $request->path();
        $skipPrefixes = [
            'super_admin',
            'admin',
            'api/track/ping',
            'broadcasting',
            'build',
            'assets',
            'images',
            'storage',
            'telescope',
            'horizon',
            '_debugbar',
        ];

        foreach ($skipPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Block request, set the 4 cookies, and return response
     */
    protected function blockAndRespond(
        Request $request,
        string $message,
        string $reason,
        int $nowMs,
        string $ip,
        ?string $countryCode = null
    ): Response {
        $minutes = 525600; // 1 year
        Cookie::queue(cookie('salama_user_blocked', 'true', $minutes, '/', null, false, false, 'lax'));
        Cookie::queue(cookie('salama_user_blocked_message', $message, $minutes, '/', null, false, false, 'lax'));
        Cookie::queue(cookie('salama_user_blocked_reason', $reason, $minutes, '/', null, false, false, 'lax'));
        Cookie::queue(cookie('salama_user_blocked_at', (string) $nowMs, $minutes, '/', null, false, false, 'lax'));

        return $this->renderBlockedResponse($request, $message, $reason, $nowMs, $ip, $countryCode);
    }

    /**
     * Render blocked HTML page or JSON error
     */
    protected function renderBlockedResponse(
        Request $request,
        ?string $message = null,
        ?string $reason = null,
        ?int $blockedAt = null,
        ?string $ip = null,
        ?string $countryCode = null
    ): Response {
        $clientIp = $ip ?: $this->geoIpService->resolveIp($request);
        $finalReason = $reason ?: 'country_not_allowed';
        $finalMessage = $message ?: 'تم تقييد الوصول إلى هذا النظام';
        $nowMs = (int) (now()->timestamp * 1000);
        $remainingMs = max(0, self::TEMPORARY_BLOCK_DURATION_MS - ($nowMs - ($blockedAt ?: $nowMs)));

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'blocked',
                'error' => 'تم تقييد الوصول',
                'message' => $finalMessage,
                'reason' => $finalReason,
                'ip' => $clientIp,
                'country_code' => $countryCode,
                'retry_after' => ceil($remainingMs / 1000),
            ], 403);
        }

        return response()->view('errors.device-blocked', [
            'ip' => $clientIp,
            'message' => $finalMessage,
            'reason' => $finalReason,
            'country_code' => $countryCode,
            'is_temporary' => !in_array($finalReason, ['country_not_allowed', 'mobile_only']),
            'remaining_seconds' => (int) ceil($remainingMs / 1000),
        ], 403);
    }

    /**
     * Clear the 4 blocking cookies
     */
    protected function clearBlockCookies(): void
    {
        Cookie::queue(Cookie::forget('salama_user_blocked'));
        Cookie::queue(Cookie::forget('salama_user_blocked_message'));
        Cookie::queue(Cookie::forget('salama_user_blocked_reason'));
        Cookie::queue(Cookie::forget('salama_user_blocked_at'));
        Cookie::queue(Cookie::forget('bcare_user_blocked'));
        Cookie::queue(Cookie::forget('bcare_user_blocked_message'));
        Cookie::queue(Cookie::forget('bcare_user_blocked_reason'));
        Cookie::queue(Cookie::forget('bcare_user_blocked_at'));
    }
}
