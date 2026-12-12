<?php

namespace App\Support;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Cache;

/**
 * Which wizard customers have a page open right now.
 *
 * Every wizard page subscribes to its private `customer.{id}` channel on Reverb, so a
 * customer is connected exactly when that channel is occupied. Reverb answers this over
 * the Pusher HTTP API (GET /apps/{id}/channels), the same server the admin screens use:
 * one source for the connection state, no heartbeat traffic from the browsers.
 */
final class CustomerPresence
{
    private const CACHE_KEY = 'live:customer-presence';
    private const CACHE_SECONDS = 3;
    private const PREFIX = 'private-customer.';

    /**
     * @return array<int, true>|null  client ids with an open page, or null when Reverb cannot be asked
     */
    public static function connected(): ?array
    {
        $cached = Cache::remember(self::CACHE_KEY, self::CACHE_SECONDS, static function () {
            try {
                $response = Broadcast::connection('reverb')
                    ->getPusher()
                    ->getChannels(['filter_by_prefix' => self::PREFIX]);
            } catch (\Throwable $e) {
                report($e);

                return ['ok' => false];
            }

            $ids = [];
            foreach (array_keys((array) ($response->channels ?? [])) as $name) {
                $id = substr((string) $name, strlen(self::PREFIX));
                if (ctype_digit($id)) {
                    $ids[(int) $id] = true;
                }
            }

            return ['ok' => true, 'ids' => $ids];
        });

        return $cached['ok'] ? $cached['ids'] : null;
    }
}
