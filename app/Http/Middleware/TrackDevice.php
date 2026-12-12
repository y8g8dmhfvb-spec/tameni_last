<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserDevice;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpFoundation\Response;

class TrackDevice
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get device information
        $userAgent = $request->userAgent();
        $ipAddress = $request->ip();
        $fingerprint = md5($userAgent . $ipAddress);

        // Device tracking must never break the page itself: if the tracking
        // store is unavailable, report the error and continue the request.
        try {
            $device = UserDevice::firstOrCreate(
                ['fingerprint' => $fingerprint],
                [
                    'fingerprint' => $fingerprint,
                    'user_agent' => $userAgent,
                    'ip_address' => $ipAddress,
                    'last_seen_at' => now(),
                ]
            );

            if (! $device->wasRecentlyCreated) {
                $device->update(['last_seen_at' => now()]);
            }

            // Store device_id in request for later use
            $request->merge(['device_id' => $device->id]);
        } catch (QueryException $e) {
            report($e);
        }

        return $next($request);
    }
}
