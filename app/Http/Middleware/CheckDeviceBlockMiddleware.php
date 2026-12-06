<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\SecurityService;
use App\Services\DeviceTrackingService;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Check Device Block Middleware
 *
 * Blocks requests from banned devices & malicious actors
 *
 * @author BCare Development Team
 */
class CheckDeviceBlockMiddleware
{
    protected SecurityService $security;
    protected DeviceTrackingService $deviceTracking;

    public function __construct(SecurityService $security, DeviceTrackingService $deviceTracking)
    {
        $this->security = $security;
        $this->deviceTracking = $deviceTracking;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for admin routes
        if ($request->is('super_admin/*') || $request->is('admin/*')) {
            return $next($request);
        }

        $ip = $request->ip();
        $fingerprint = null;

        // Try to get fingerprint from session/cookie
        $sid = $request->cookie('visitor_sid') ?? $request->cookie('bcare_visitor_sid');
        if ($sid) {
            $session = \App\Models\VisitorSession::where('sid', $sid)->first();
            if ($session) {
                $fingerprint = $session->fingerprint;
            }
        }

        // Check if device or IP is blocked
        if ($this->deviceTracking->isDeviceBlocked($ip, $fingerprint)) {
            $nowMs = (string) (now()->timestamp * 1000);
            $message = 'تم حظر جهازك أو عنوان IP الخاص بك من الوصول إلى هذا النظام';
            $minutes = 525600;

            Cookie::queue(cookie('salama_user_blocked', 'true', $minutes, '/', null, false, false, 'lax'));
            Cookie::queue(cookie('salama_user_blocked_message', $message, $minutes, '/', null, false, false, 'lax'));
            Cookie::queue(cookie('salama_user_blocked_reason', 'device_blocked', $minutes, '/', null, false, false, 'lax'));
            Cookie::queue(cookie('salama_user_blocked_at', $nowMs, $minutes, '/', null, false, false, 'lax'));

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'blocked',
                    'message' => $message,
                    'reason' => 'device_blocked',
                    'ip' => $ip,
                ], 403);
            }

            return response()->view('errors.device-blocked', [
                'ip' => $ip,
                'message' => $message,
                'reason' => 'device_blocked',
                'is_temporary' => false,
            ], 403);
        }

        return $next($request);
    }
}
