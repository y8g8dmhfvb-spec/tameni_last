<?php

namespace App\Domains\Customer\Services;

use App\Models\Client;

/**
 * What a customer on a waiting screen (steps 7 and 11) should do, derived from
 * the client state. Shared by the polling endpoint and the SSE stream so both
 * give the same answer.
 *
 *   0 keep waiting, 1 proceed (submit the step form), 2 card rejected.
 */
final class ClientWaitStatus
{
    public const WAITING = 0;
    public const PROCEED = 1;
    public const REJECTED = 2;

    public static function resolve(Client $client): int
    {
        // Rejection takes precedence over an end_point that would otherwise mean "proceed".
        if ((int) $client->verified_visa === -1) {
            return self::REJECTED;
        }

        if (in_array((int) $client->end_point, [5, 7, 9, 11], true)) {
            return self::PROCEED;
        }

        return self::WAITING;
    }
}
