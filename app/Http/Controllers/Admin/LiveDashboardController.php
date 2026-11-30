<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DeviceTrackingService;
use App\Services\SessionManagementService;
use App\Services\SecurityService;
use App\Models\VisitorSession;
use App\Models\SessionOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Live Dashboard Controller
 *
 * Real-time admin monitoring dashboard for visitor tracking
 *
 * Features:
 * - Live session monitoring
 * - Approval/rejection actions
 * - Nafath code sending
 * - Device blocking
 * - Security analysis
 *
 * @author BCare Development Team
 * @version 1.0.0
 */
class LiveDashboardController extends Controller
{
    protected DeviceTrackingService $deviceTracking;
    protected SessionManagementService $sessionManagement;
    protected SecurityService $security;

    public function __construct(
        DeviceTrackingService $deviceTracking,
        SessionManagementService $sessionManagement,
        SecurityService $security
    ) {
        $this->middleware('auth');
        $this->middleware('role:super_admin');

        $this->deviceTracking = $deviceTracking;
        $this->sessionManagement = $sessionManagement;
        $this->security = $security;
    }

    /**
     * Display live dashboard
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $stats = $this->deviceTracking->getStatistics();
        $securityStats = $this->security->getSecurityStats();

        $waitingSessions = $this->sessionManagement->getWaitingSessions();
        $recentSessions = $this->deviceTracking->getRecentSessions(50, 120);

        return view('admin.live_dashboard.index', compact(
            'stats',
            'securityStats',
            'waitingSessions',
            'recentSessions'
        ));
    }

    /**
     * Get live data for AJAX polling
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLiveData(Request $request)
    {
        $lastFetchTime = $request->input('last_fetch_time');

        // Get waiting sessions
        $waitingSessions = SessionOverride::with(['session', 'insuranceRequest'])
            ->where('state', 'WAITING_REVIEW')
            ->when($lastFetchTime, function ($query) use ($lastFetchTime) {
                $query->orWhere('updated_at', '>', $lastFetchTime);
            })
            ->orderBy('pending_since', 'asc')
            ->get()
            ->map(function ($override) {
                $session = $override->session;
                return [
                    'id' => $override->id,
                    'session_id' => $session->id,
                    'sid' => $session->sid,
                    'ip' => $session->ip,
                    'device_type' => $session->device_type,
                    'browser' => $session->browser_name,
                    'current_page' => $override->current_page,
                    'previous_page' => $override->previous_page,
                    'pending_since' => $override->pending_since->toIso8601String(),
                    'timeout_at' => $override->timeout_at->toIso8601String(),
                    'seconds_remaining' => max(0, now()->diffInSeconds($override->timeout_at, false)),
                    'waiting_time' => $override->pending_since->diffForHumans(),
                    'insurance_request_id' => $override->insurance_request_id,
                    'is_new' => $lastFetchTime && $override->created_at > $lastFetchTime,
                ];
            });

        // Get recent sessions
        $recentSessions = VisitorSession::with('override')
            ->when($lastFetchTime, function ($query) use ($lastFetchTime) {
                $query->where('updated_at', '>', $lastFetchTime);
            })
            ->recent(60)
            ->orderBy('last_seen_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'sid' => $session->sid,
                    'ip' => $session->ip,
                    'device_type' => $session->device_type,
                    'browser' => $session->browser_name,
                    'os' => $session->os_name,
                    'current_page' => $session->current_page,
                    'is_online' => $session->is_online,
                    'is_blocked' => $session->is_blocked,
                    'is_suspicious' => $session->is_suspicious,
                    'last_seen' => $session->last_seen_at->diffForHumans(),
                    'page_views' => $session->page_views,
                    'has_override' => $session->override !== null,
                    'override_state' => $session->override?->state,
                ];
            });

        return response()->json([
            'waiting_sessions' => $waitingSessions,
            'recent_sessions' => $recentSessions,
            'users' => $recentSessions->map(function ($session) {
                return [
                    'id' => $session['id'],
                    'ip_address' => $session['ip'],
                    'full_name' => '—',
                    'id_number' => '—',
                    'mobile_number' => '—',
                    'current_route' => $session['current_page'] ?? '—',
                    'is_active' => $session['is_online'] ?? false,
                    'last_activity' => $session['last_seen'],
                ];
            })->values(),
            'stats' => $this->deviceTracking->getStatistics(),
            'timestamp' => now()->toIso8601String(),
            'statistics' => [
                'online' => $this->deviceTracking->getStatistics()['online'] ?? 0,
                'total' => $this->deviceTracking->getStatistics()['total'] ?? 0,
                'pending' => count($waitingSessions),
                'completed' => 0,
            ],
        ]);
    }

    /**
     * View session details
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function viewSession($id)
    {
        $session = VisitorSession::with(['events' => function ($query) {
            $query->latest()->limit(50);
        }, 'override', 'blocks'])->findOrFail($id);

        // Get security analysis
        $securityAnalysis = $this->security->detectSuspiciousActivity($id);

        return response()->json([
            'session' => [
                'id' => $session->id,
                'sid' => $session->sid,
                'ip' => $session->ip,
                'device_info' => $session->device_info,
                'location' => $session->location,
                'fingerprint' => $session->fingerprint,
                'current_page' => $session->current_page,
                'referrer' => $session->referrer,
                'is_blocked' => $session->is_blocked,
                'is_suspicious' => $session->is_suspicious,
                'first_seen_at' => $session->first_seen_at->toDateTimeString(),
                'last_seen_at' => $session->last_seen_at->toDateTimeString(),
                'session_age' => $session->session_age,
                'page_views' => $session->page_views,
                'total_events' => $session->total_events,
            ],
            'events' => $session->events->map(function ($event) {
                return [
                    'id' => $event->id,
                    'kind' => $event->kind,
                    'kind_label' => $event->kind_label,
                    'event_name' => $event->event_name,
                    'page_url' => $event->page_url,
                    'metadata' => $event->metadata,
                    'created_at' => $event->created_at->toDateTimeString(),
                ];
            }),
            'override' => $session->override ? [
                'state' => $session->override->state,
                'current_page' => $session->override->current_page,
                'pending_since' => $session->override->pending_since?->toDateTimeString(),
                'admin_decision' => $session->override->admin_decision,
            ] : null,
            'blocks' => $session->blocks->map(function ($block) {
                return [
                    'id' => $block->id,
                    'reason' => $block->reason,
                    'is_active' => $block->is_active,
                    'blocked_at' => $block->blocked_at->toDateTimeString(),
                    'expires_at' => $block->expires_at?->toDateTimeString(),
                ];
            }),
            'security_analysis' => $securityAnalysis,
        ]);
    }

    /**
     * Approve request
     *
     * @param Request $request
     * @param int $sessionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function approveRequest(Request $request, $sessionId)
    {
        $request->validate([
            'next_route' => 'required|string|max:255',
            'notice' => 'nullable|string|max:500',
        ]);

        try {
            $override = $this->sessionManagement->approveRequest(
                $sessionId,
                auth()->id(),
                $request->next_route,
                $request->notice
            );

            return response()->json([
                'success' => true,
                'message' => 'تمت الموافقة على الطلب بنجاح',
                'override' => $override,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reject request
     *
     * @param Request $request
     * @param int $sessionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function rejectRequest(Request $request, $sessionId)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'return_route' => 'nullable|string|max:255',
        ]);

        try {
            $override = $this->sessionManagement->rejectRequest(
                $sessionId,
                auth()->id(),
                $request->reason,
                $request->return_route
            );

            return response()->json([
                'success' => true,
                'message' => 'تم رفض الطلب',
                'override' => $override,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send Nafath code
     *
     * @param Request $request
     * @param int $sessionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendNafathCode(Request $request, $sessionId)
    {
        $request->validate([
            'nafath_code' => 'required|digits:2',
        ], [
            'nafath_code.required' => 'رقم النفاذ مطلوب',
            'nafath_code.digits' => 'رقم النفاذ يجب أن يكون رقمين فقط (00-99)',
        ]);

        try {
            $override = $this->sessionManagement->sendNafathCode(
                $sessionId,
                auth()->id(),
                $request->nafath_code
            );

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال رقم النفاذ: ' . $request->nafath_code,
                'nafath_code' => $request->nafath_code,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Block device
     *
     * @param Request $request
     * @param int $sessionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function blockDevice(Request $request, $sessionId)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        try {
            $block = $this->security->blockDevice(
                $sessionId,
                auth()->id(),
                $request->reason,
                $request->duration_minutes
            );

            return response()->json([
                'success' => true,
                'message' => 'تم حظر الجهاز بنجاح',
                'block' => $block,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Unblock device
     *
     * @param Request $request
     * @param int $blockId
     * @return \Illuminate\Http\JsonResponse
     */
    public function unblockDevice(Request $request, $blockId)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        try {
            $block = $this->security->unblockDevice(
                $blockId,
                auth()->id(),
                $request->reason
            );

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء حظر الجهاز',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get security analysis for session
     *
     * @param int $sessionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSecurityAnalysis($sessionId)
    {
        try {
            $analysis = $this->security->detectSuspiciousActivity($sessionId);

            return response()->json([
                'success' => true,
                'analysis' => $analysis,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }
}
