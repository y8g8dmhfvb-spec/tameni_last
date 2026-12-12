<?php

namespace App\Http\Controllers\Broadcasting;

use App\Http\Controllers\Controller;
use App\Http\Middleware\IssueVisitorIdentity;
use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Str;

/**
 * Authorizes anonymous visitors and wizard customers for their own private channels.
 *
 * - `private-client.{sid}`      identity from the encrypted HttpOnly `bcare_vid` cookie
 *                               issued by IssueVisitorIdentity.
 * - `private-customer.{id}`     identity from the server-side session (`current_client_id`)
 *                               set when the customer registered in the motor wizard.
 *
 * There is intentionally no fallback to request input for either identity.
 */
class VisitorBroadcastAuthController extends Controller
{
    public function __invoke(Request $request)
    {
        $channel = (string) $request->input('channel_name', '');

        if (str_starts_with($channel, 'private-customer.')) {
            $clientId = $request->session()->get('current_client_id');
            if ($clientId === null || $clientId === '') {
                abort(403);
            }

            $request->setUserResolver(fn () => new GenericUser([
                'id' => 'customer:' . $clientId,
                'customer_client_id' => (string) $clientId,
            ]));

            return Broadcast::auth($request);
        }

        $sid = $request->cookie(IssueVisitorIdentity::AUTH_COOKIE);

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
