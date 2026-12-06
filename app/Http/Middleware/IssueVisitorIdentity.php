<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Issues a server-generated visitor identity.
 *
 * - bcare_vid          : encrypted + HttpOnly. The ONLY value trusted for authorizing
 *                        the private `client.{sid}` broadcast channel. JavaScript can
 *                        neither read nor forge it.
 * - bcare_visitor_sid  : plain, readable copy so visitor-tracker.js knows which
 *                        channel to subscribe to. Never trusted server-side.
 */
class IssueVisitorIdentity
{
    public const AUTH_COOKIE = 'bcare_vid';
    public const CLIENT_COOKIE = 'bcare_visitor_sid';

    private const LIFETIME_MINUTES = 525600; // 1 year

    public function handle(Request $request, Closure $next): Response
    {
        $sid = $request->cookie(self::AUTH_COOKIE);
        $isValid = is_string($sid) && Str::isUuid($sid);

        if (! $isValid) {
            $sid = (string) Str::uuid();
        }

        $request->attributes->set('visitor_sid', $sid);

        if (! $isValid || $request->cookie(self::CLIENT_COOKIE) !== $sid) {
            $secure = $request->isSecure();

            Cookie::queue(cookie(self::AUTH_COOKIE, $sid, self::LIFETIME_MINUTES, '/', null, $secure, true, false, 'lax'));
            Cookie::queue(cookie(self::CLIENT_COOKIE, $sid, self::LIFETIME_MINUTES, '/', null, $secure, false, false, 'lax'));
        }

        return $next($request);
    }
}
