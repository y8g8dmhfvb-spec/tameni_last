<?php

namespace App\Domains\Customer\Services;

use App\Models\Client;

/**
 * What the customer's page should do, derived from the client state. Shared by
 * the polling endpoint and the SSE stream so both give the same answer.
 *
 *   0 keep waiting
 *   1 proceed (waiting pages 7/11 submit their step form)
 *   2 card rejected (back to step 5)
 *   3 operator redirect (open the page in redirect_url)
 *   4 blocked (leave the flow)
 */
final class ClientWaitStatus
{
    public const WAITING = 0;
    public const PROCEED = 1;
    public const REJECTED = 2;
    public const REDIRECT = 3;
    public const BLOCKED = 4;

    public static function resolve(Client $client): int
    {
        if ((bool) $client->blocked) {
            return self::BLOCKED;
        }

        // An explicit operator redirect wins over anything derived from end_point.
        if ($client->redirect_step !== null) {
            return self::REDIRECT;
        }

        // Rejection takes precedence over an end_point that would otherwise mean "proceed".
        if ((int) $client->verified_visa === -1) {
            return self::REJECTED;
        }

        if (in_array((int) $client->end_point, [5, 7, 9, 11], true)) {
            return self::PROCEED;
        }

        return self::WAITING;
    }

    /** URL for a REDIRECT status, from the client's pending target. */
    public static function redirectUrl(Client $client): ?string
    {
        return $client->redirect_step === null
            ? null
            : ClientRedirectTarget::url($client, (int) $client->redirect_step);
    }
}
