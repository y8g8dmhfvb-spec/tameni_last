<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DeviceTrackingService;
use App\Services\SessionManagementService;
use App\Services\SecurityService;
use App\Services\GeoIpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Services\RecaptchaService;

/**
 * Device Tracking API Controller
 *
 * Handles client-side tracking requests:
 * - Heartbeat/ping
 * - Event tracking
 * - Session status checks
 * - Geolocation verification
 *
 * @author BCare Development Team
 * @version 2.0.0
 */
class DeviceTrackingController extends Controller
{
    protected DeviceTrackingService $deviceTracking;
    protected SessionManagementService $sessionManagement;
    protected SecurityService $security;
    protected GeoIpService $geoIpService;

    public function __construct(
        DeviceTrackingService $deviceTracking,
        SessionManagementService $sessionManagement,
        SecurityService $security,
        GeoIpService $geoIpService
    ) {
        $this->deviceTracking = $deviceTracking;
        $this->sessionManagement = $sessionManagement;
        $this->security = $security;
        $this->geoIpService = $geoIpService;
    }

    /**
     * Process heartbeat from client
     *
     * POST /api/track/heartbeat
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function heartbeat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sid' => 'required|uuid',
            'current_page' => 'required|string|max:255',
            'fingerprint_data' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'بيانات غير صحيحة',
                'details' => $validator->errors(),
            ], 422);
        }

        // Rate limiting check
        $identifier = $request->input('sid');
        if (!$this->security->checkRateLimit($identifier, 'heartbeat', 120, 1)) {
            return response()->json([
                'error' => 'تم تجاوز الحد المسموح',
                'retry_after' => 60,
            ], 429);
        }

        try {
            $ip = $this->geoIpService->resolveIp($request);

            // Prepare data
            $data = [
                'ip' => $ip,
                'user_agent' => $request->userAgent(),
                'current_page' => $request->input('current_page'),
                'screen_resolution' => $request->input('screen_resolution'),
                'timezone' => $request->input('timezone'),
                'language' => $request->input('language'),
                'referrer' => $request->header('Referer'),
                'fingerprint_data' => $request->input('fingerprint_data', []),
            ];

            // Process heartbeat
            $result = $this->deviceTracking->processHeartbeat(
                $request->input('sid'),
                $data
            );

            $response = response()->json($result);

            // If visitor is blocked, set the 4 blocking cookies in browser
            if (!empty($result['is_blocked'])) {
                $nowMs = (string) (now()->timestamp * 1000);
                $reason = $result['reason'] ?? 'country_not_allowed';
                $message = $result['message'] ?? 'تم تقييد الوصول';

                $minutes = 525600; // 1 year
                $response->withCookie(cookie('salama_user_blocked', 'true', $minutes, '/', null, false, false, 'lax'));
                $response->withCookie(cookie('salama_user_blocked_message', $message, $minutes, '/', null, false, false, 'lax'));
                $response->withCookie(cookie('salama_user_blocked_reason', $reason, $minutes, '/', null, false, false, 'lax'));
                $response->withCookie(cookie('salama_user_blocked_at', $nowMs, $minutes, '/', null, false, false, 'lax'));
            }

            return $response;
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ في معالجة الطلب',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Track event from client
     *
     * POST /api/track/event
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function trackEvent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sid' => 'required|uuid',
            'kind' => 'required|in:PAGE_VIEW,FORM_START,FORM_SUBMIT,BUTTON_CLICK,SCROLL,MOUSE_MOVE,ERROR,OTHER',
            'event_name' => 'required|string|max:255',
            'page_url' => 'required|string|max:500',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'بيانات غير صحيحة',
                'details' => $validator->errors(),
            ], 422);
        }

        // Rate limiting check
        $identifier = $request->input('sid');
        if (!$this->security->checkRateLimit($identifier, 'track_event', 200, 1)) {
            return response()->json([
                'error' => 'تم تجاوز الحد المسموح',
            ], 429);
        }

        try {
            $ip = $this->geoIpService->resolveIp($request);

            // Get session
            $session = $this->deviceTracking->getOrCreateSession(
                $request->input('sid'),
                [
                    'ip' => $ip,
                    'user_agent' => $request->userAgent(),
                    'current_page' => $request->input('page_url'),
                ]
            );

            // Track event
            $event = $this->deviceTracking->trackEvent(
                $session->id,
                $request->input('kind'),
                $request->input('event_name'),
                $request->input('page_url'),
                $request->input('metadata', [])
            );

            return response()->json([
                'success' => true,
                'event_id' => $event->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ في تتبع الحدث',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get session status (for approval waiting)
     *
     * GET /api/track/status/{sid}
     *
     * @param string $sid
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatus($sid)
    {
        try {
            // Find session
            $session = \App\Models\VisitorSession::where('sid', $sid)
                ->orWhere('session_id', $sid)
                ->first();

            if (!$session) {
                return response()->json([
                    'state' => 'IDLE',
                    'has_decision' => false,
                ]);
            }

            // Get status
            $status = $this->sessionManagement->getSessionStatus($session->id);

            return response()->json($status);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ping endpoint (lightweight health check)
     *
     * GET /api/track/ping
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function ping()
    {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Submit tracking form with optional reCAPTCHA verification
     *
     * POST /api/track/form
     *
     * @param Request $request
     * @param RecaptchaService $recaptcha
     * @return \Illuminate\Http\JsonResponse
     */
    public function submitForm(Request $request, RecaptchaService $recaptcha)
    {
        $data = $request->validate([
            'uuid' => 'nullable|string|max:100',
            'sid' => 'nullable|string|max:100',
            'formType' => 'required|string|max:50',
            'formData' => 'required|array',
            'recaptchaToken' => 'nullable|string',
        ]);

        $ip = $this->geoIpService->resolveIp($request);

        // Verify reCAPTCHA token if provided or configured
        if (!$recaptcha->verify($data['recaptchaToken'] ?? null, $ip, 'submit_form')) {
            return response()->json([
                'error' => 'recaptcha_failed',
                'message' => 'فشل التحقق الأمني، يرجى تحديث الصفحة والمحاولة مرة أخرى.',
            ], 422);
        }

        $sid = $data['uuid'] ?? $data['sid'] ?? (string) Str::uuid();

        try {
            $session = $this->deviceTracking->getOrCreateSession($sid, [
                'ip' => $ip,
                'user_agent' => $request->userAgent(),
                'current_page' => $request->header('Referer', '/'),
            ]);

            $event = $this->deviceTracking->trackEvent(
                $session->id,
                'FORM_SUBMIT',
                'form_' . $data['formType'],
                $request->header('Referer', '/'),
                [
                    'form_type' => $data['formType'],
                    'fields_count' => count($data['formData']),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'تم استلام النموذج بنجاح',
                'sid' => $sid,
                'event_id' => $event->id ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'submission_failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
