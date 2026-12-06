<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Events\ClientOverrideChanged;
use App\Models\SessionOverride;
use App\Models\VisitorSession;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminLiveController extends Controller
{
    /**
     * Show admin live monitoring page
     */
    public function page()
    {
        return view('admin.live');
    }

    /**
     * Bootstrap data for admin page
     * GET /super_admin/live/bootstrap
     */
    public function bootstrap()
    {
        $sessions = VisitorSession::query()
            ->select([
                'id',
                'sid',
                'ip',
                'current_page',
                'country_code',
                'country',
                'city',
                'device_type',
                'browser',
                'os',
                'is_blocked',
                'blocked_reason',
                'last_seen',
                'last_seen_at',
            ])
            ->with([
                'latestEvent:id,visitor_session_id,kind,event_name,form_type,created_at',
                'override:id,visitor_session_id,state,force_route,notice',
            ])
            ->withCount(['events as card_events_count' => static function ($query) {
                $query->where('kind', 'CARD');
            }])
            ->recent(30) // Last 30 minutes
            ->byActivity()
            ->limit(200)
            ->get()
            ->map(function ($session) {
                return $this->formatSessionData($session);
            });

        return response()->json([
            'sessions' => $sessions,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Set override for a session
     * POST /super_admin/live/{session}/override
     */
    public function setOverride(Request $request, VisitorSession $session)
    {
        $validated = $request->validate([
            'state' => 'required|in:NONE,APPROVED,REJECTED,REDIRECT,NAFATH_REQUIRED',
            'force_route' => 'nullable|string|max:128',
            'notice' => 'nullable|string|max:256',
            'nafath_code' => 'nullable|string|max:16',
        ]);

        $override = $session->override()->updateOrCreate(
            ['visitor_session_id' => $session->id],
            $validated
        );

        // Broadcast to client
        broadcast(new ClientOverrideChanged($override, $session->sid));

        return response()->json(['ok' => true]);
    }

    /**
     * Handle card decision (approve/reject)
     * POST /super_admin/live/{session}/card/{action}
     */
    public function cardDecision(VisitorSession $session, string $action)
    {
        if (!in_array($action, ['approve', 'reject'])) {
            return response()->json(['error' => 'Invalid action'], 400);
        }

        $state = $action === 'approve' ? SessionOverride::STATE_APPROVED : SessionOverride::STATE_REJECTED;
        $forceRoute = $action === 'approve' ? '/cardOwnership' : '/paymentForm';
        $notice = $action === 'approve'
            ? 'تمت الموافقة على البطاقة'
            : 'تم رفض بيانات البطاقة، يرجى إدخال بيانات صحيحة';

        $override = $session->override()->updateOrCreate(
            ['visitor_session_id' => $session->id],
            [
                'state' => $state,
                'force_route' => $forceRoute,
                'notice' => $notice,
            ]
        );

        // Broadcast to client
        broadcast(new ClientOverrideChanged($override, $session->sid));

        return response()->json(['ok' => true]);
    }

    /**
     * Send Nafath code to client
     * POST /super_admin/live/{session}/nafath
     */
    public function sendNafathCode(Request $request, VisitorSession $session)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:16',
        ]);

        $override = $session->override()->updateOrCreate(
            ['visitor_session_id' => $session->id],
            [
                'state' => SessionOverride::STATE_NAFATH_REQUIRED,
                'nafath_code' => $validated['code'],
                'force_route' => '/nafath/wait',
                'notice' => 'رمز نفاذ: ' . $validated['code'],
            ]
        );

        // Broadcast to client
        broadcast(new ClientOverrideChanged($override, $session->sid));

        return response()->json(['ok' => true]);
    }

    /**
     * Format session data for JSON response
     */
    private function formatSessionData(VisitorSession $session): array
    {
        $latestEvent = $session->latestEvent;

        return [
            'sid' => $session->sid,
            'session_id' => $session->id,
            'ip' => $session->ip,
            'country_code' => $session->country_code ?? 'XX',
            'country' => $session->country ?? 'غير معروف',
            'city' => $session->city ?? '',
            'flag_url' => $session->country_flag_url,
            'device_type' => $session->device_type ?? 'desktop',
            'browser' => $session->browser ?? 'Unknown',
            'os' => $session->os ?? 'Unknown',
            'is_blocked' => (bool) $session->is_blocked,
            'blocked_reason' => $session->blocked_reason,
            'current_page' => $session->current_page,
            'latest_event' => $latestEvent ? $latestEvent->description : 'زائر جديد',
            'kind' => $latestEvent ? $latestEvent->kind : 'NEW_VISITOR',
            'card_events_count' => (int) $session->card_events_count,
            'updated_at' => ($session->last_seen ?? $session->last_seen_at ?? now())->toIso8601String(),
            'override' => $session->override ? [
                'state' => $session->override->state,
                'force_route' => $session->override->force_route,
                'notice' => $session->override->notice,
            ] : null,
        ];
    }
}
