<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DeviceTrackingService;
use App\Services\SessionManagementService;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Device Tracking API Controller
 *
 * Handles client-side tracking requests:
 * - Heartbeat/ping
 * - Event tracking
 * - Session status checks
 *
 * @author BCare Development Team
 * @version 1.0.0
 */
class DeviceTrackingController extends Controller
{
    protected DeviceTrackingService $deviceTracking;
    protected SessionManagementService $sessionManagement;
    protected SecurityService $security;

    public function __construct(
        DeviceTrackingService $deviceTracking,
        SessionManagementService $sessionManagement,
        SecurityService $security
    ) {
        $this->deviceTracking = $deviceTracking;
        $this->sessionManagement = $sessionManagement;
        $this->security = $security;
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
            // Prepare data
            $data = [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'current_page' => $request->input('current_page'),
                'screen_resolution' => $request->input('screen_resolution'),
                'timezone' => $request->input('timezone'),
                'language' => $request->input('language'),
                'referrer' => $request->header('Referer'),
                'fingerprint_data' => $request->input('fingerprint_data', []),
            ];

            // Process heartbeat
            $response = $this->deviceTracking->processHeartbeat(
                $request->input('sid'),
                $data
            );

            return response()->json($response);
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
            // Get session
            $session = $this->deviceTracking->getOrCreateSession(
                $request->input('sid'),
                [
                    'ip' => $request->ip(),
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
            $session = \App\Models\VisitorSession::where('sid', '=', $sid, 'and')->first();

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
}
