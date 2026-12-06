<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DeviceTrackingService;
use App\Services\SessionManagementService;
use App\Services\SecurityService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\LiveDashboardEvent;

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
        return view('admin.live_dashboard.index', [
            'statistics' => $this->dashboardStatistics(),
        ]);
    }

    /**
     * Get live data for AJAX polling
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLiveData(Request $request)
    {
        $validated = $request->validate([
            'draw' => ['nullable', 'integer', 'min:0'],
            'start' => ['nullable', 'integer', 'min:0'],
            'length' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search.value' => ['nullable', 'string', 'max:100'],
        ]);

        $eventCounts = DB::table('visitor_events')
            ->select('visitor_session_id')
            ->selectRaw('COUNT(*) as event_count')
            ->groupBy('visitor_session_id');

        $sessions = DB::table('visitor_sessions as sessions')
            ->leftJoinSub($eventCounts, 'event_counts', function ($join) {
                $join->on('event_counts.visitor_session_id', '=', 'sessions.id');
            })
            ->select([
                'sessions.id',
                'sessions.session_id',
                'sessions.ip',
                'sessions.user_agent',
                'sessions.current_route',
                'sessions.current_url',
                'sessions.last_seen_at',
                'event_counts.event_count',
            ]);

        $total = DB::table('visitor_sessions')->count();
        $search = trim(data_get($validated, 'search.value', ''));

        if ($search !== '') {
            $sessions->where(function ($query) use ($search) {
                $query->where('sessions.session_id', 'like', "%{$search}%")
                    ->orWhere('sessions.ip', 'like', "%{$search}%")
                    ->orWhere('sessions.current_route', 'like', "%{$search}%")
                    ->orWhere('sessions.current_url', 'like', "%{$search}%");
            });
        }

        $filtered = (clone $sessions)->count('sessions.id');
        $length = (int) ($validated['length'] ?? 25);
        $start = (int) ($validated['start'] ?? 0);

        $rows = $sessions
            ->orderByDesc('sessions.last_seen_at')
            ->orderByDesc('sessions.id')
            ->offset($start)
            ->limit($length)
            ->get()
            ->map(function ($session) {
                $lastSeen = $session->last_seen_at
                    ? Carbon::parse($session->last_seen_at)
                    : null;

                return [
                    'id' => (int) $session->id,
                    'session_id' => $session->session_id,
                    'ip_address' => $session->ip,
                    'user_agent' => $session->user_agent,
                    'current_route' => $this->sessionPath($session->current_route, $session->current_url),
                    'event_count' => (int) ($session->event_count ?? 0),
                    'is_active' => $lastSeen?->greaterThanOrEqualTo(now()->subMinutes(5)) ?? false,
                    'last_activity' => $lastSeen?->toIso8601String(),
                ];
            });

        return response()->json([
            'draw' => (int) ($validated['draw'] ?? 0),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $rows,
            'statistics' => $this->dashboardStatistics(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Return aggregate session and event counts for the live dashboard.
     */
    private function dashboardStatistics(): array
    {
        return [
            'online' => DB::table('visitor_sessions')
                ->whereNotNull('last_seen_at')
                ->where('last_seen_at', '>=', now()->subMinutes(5))
                ->count(),
            'total' => DB::table('visitor_sessions')->count(),
            'events_today' => DB::table('visitor_events')
                ->whereDate('created_at', today())
                ->count(),
            'total_events' => DB::table('visitor_events')->count(),
        ];
    }

    private function sessionPath(?string $route, ?string $url): ?string
    {
        $value = $route ?: $url;
        if (!$value) {
            return null;
        }

        $path = parse_url($value, PHP_URL_PATH);

        return is_string($path) && $path !== '' ? $path : '/';
    }

    /**
     * View session details
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function viewSession($id)
    {
        $session = DB::table('visitor_sessions')
            ->where('id', $id)
            ->first();

        abort_if(!$session, 404);

        return response()->json([
            'session' => [
                'id' => $session->id,
                'session_id' => $session->session_id,
                'ip' => $session->ip,
                'user_agent' => $session->user_agent,
                'current_route' => $this->sessionPath($session->current_route, $session->current_url),
                'last_seen_at' => $session->last_seen_at,
            ],
            'event_count' => DB::table('visitor_events')
                ->where('visitor_session_id', $session->id)
                ->count(),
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
                'message' => 'تم إرسال الرمز بنجاح',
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

    /**
     * Send chat message to visitor and broadcast to admins
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendChat(Request $request)
    {
        $data = $request->validate([
            'uuid' => 'required|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $senderName = auth('super_admin')->user()?->name
            ?? auth()->user()?->name
            ?? 'الدعم الفني';

        $id = DB::table('chat_messages')->insertGetId([
            'uuid' => $data['uuid'],
            'sender_type' => 'admin',
            'sender_name' => $senderName,
            'message' => $data['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $msg = [
            'id' => $id,
            'uuid' => $data['uuid'],
            'userId' => $data['uuid'],
            'targetUserId' => $data['uuid'],
            'userName' => $senderName,
            'userType' => 'admin',
            'message' => $data['message'],
            'timestamp' => now()->toIso8601String(),
        ];

        // Broadcast to visitor channel on user.{uuid} (matching frontend/React expectations)
        broadcast(new LiveDashboardEvent("user.{$data['uuid']}", 'chat.message', $msg));

        // Also broadcast to client.{uuid} to match visitor-tracker.js convention
        if (!empty($data['uuid'])) {
            broadcast(new LiveDashboardEvent("client.{$data['uuid']}", 'chat.message', $msg));
        }

        // Broadcast to other connected admins
        broadcast(new LiveDashboardEvent('admin.live', 'chat.message', $msg));

        return response()->json(['ok' => true, 'message' => $msg]);
    }

    /**
     * Get chat messages history for a visitor
     *
     * @param string $uuid
     * @return \Illuminate\Http\JsonResponse
     */
    public function getChatMessages($uuid)
    {
        $messages = DB::table('chat_messages')
            ->where('uuid', $uuid)
            ->orderBy('id', 'asc')
            ->limit(100)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }
}

