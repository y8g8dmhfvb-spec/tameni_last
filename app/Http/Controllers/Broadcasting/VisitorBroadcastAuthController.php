<?php

namespace App\Http\Controllers\Broadcasting;

use App\Http\Controllers\Controller;
use App\Http\Middleware\IssueVisitorIdentity;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Str;

/**
 * Authorizes anonymous visitors for their own private `client.{sid}` channel.
 *
 * Identity comes exclusively from the encrypted HttpOnly cookie issued by
 * IssueVisitorIdentity. There is intentionally no fallback to request input.
 */
class VisitorBroadcastAuthController extends Controller
{
    public function __invoke(Request $request)
    {
        $sid = $request->cookie(IssueVisitorIdentity::AUTH_COOKIE);
        $channel = (string) $request->input('channel_name', '');

        if (! is_string($sid) || ! Str::isUuid($sid) || ! str_starts_with($channel, 'private-client.')) {
            abort(403);
        }

        $request->setUserResolver(fn () => new GenericUser([
            'id' => 'visitor:' . $sid,
            'visitor_sid' => $sid,
        ]));

        return Broadcast::auth($request);
    }
}
