<?php

namespace App\Http\Controllers;

use App\Events\VisitorEventCreated;
use App\Models\VisitorEvent;
use App\Models\VisitorSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class TrackController extends Controller
{
    /**
     * Handle heartbeat tracking
     * POST /api/track/heartbeat
     */
    public function heartbeat(Request $request)
    {
        $validated = $request->validate([
            'sid' => 'nullable|uuid',
            'page' => 'required|string|max:128',
        ]);

        $sid = $validated['sid'] ?? (string) Str::uuid();

        $session = VisitorSession::firstOrCreate(
            ['sid' => $sid],
            [
                'ip' => $request->ip(),
                'ua' => $request->userAgent(),
                'current_page' => $validated['page'],
                'last_seen' => now(),
            ]
        );

        // Update existing session
        if (!$session->wasRecentlyCreated) {
            $session->update([
                'current_page' => $validated['page'],
                'last_seen' => now(),
            ]);
        } else {
            // New visitor - create NEW_VISITOR event
            $event = VisitorEvent::create([
                'visitor_session_id' => $session->id,
                'kind' => 'NEW_VISITOR',
                'payload' => ['page' => $validated['page']],
            ]);

            broadcast(new VisitorEventCreated($event))->toOthers();
        }

        return response()->json([
            'ok' => true,
            'sid' => $sid,
        ])->cookie('visitor_sid', $sid, 60 * 24 * 7); // 7 days
    }

    /**
     * Handle form event tracking
     * POST /api/track/event
     */
    public function formEvent(Request $request)
    {
        $validated = $request->validate([
            'sid' => 'required|uuid',
            'kind' => 'required|in:FORM,CARD,NAFATH,PHONE,OTHER',
            'form_type' => 'nullable|string|max:64',
            'payload' => 'nullable|array',
        ]);

        $session = VisitorSession::where('sid', '=', $validated['sid'], 'and')->firstOrFail();
        $session->touchLastSeen();

        // Store full payload including complete card data
        $payload = $validated['payload'] ?? [];

        $event = VisitorEvent::create([
            'visitor_session_id' => $session->id,
            'kind' => $validated['kind'],
            'form_type' => $validated['form_type'] ?? null,
            'payload' => $payload,
        ]);

        broadcast(new VisitorEventCreated($event))->toOthers();

        return response()->json(['ok' => true]);
    }

    /**
     * Get current override for client
     * GET /api/track/override/{sid}
     */
    public function clientOverride(Request $request)
    {
        $sid = $request->input('sid') ?? $request->cookie('visitor_sid');

        if (!$sid) {
            return response()->json(['override' => null]);
        }

        $session = VisitorSession::where('sid', '=', $sid, 'and')->first();

        if (!$session || !$session->override) {
            return response()->json(['override' => null]);
        }

        return response()->json([
            'override' => [
                'state' => $session->override->state,
                'force_route' => $session->override->force_route,
                'notice' => $session->override->notice,
                'nafath_code' => $session->override->nafath_code,
            ],
        ]);
    }
}
