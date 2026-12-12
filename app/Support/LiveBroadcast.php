<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * The single way live-monitoring events leave the application.
 *
 * - Sent through the default broadcaster (Laravel Reverb) synchronously, so delivery
 *   does not depend on a queue worker being up.
 * - Sent only after the surrounding database transaction commits, so no browser ever
 *   reacts to a change that was rolled back.
 * - A Reverb outage is reported but never breaks the request that changed the data:
 *   a customer submitting a step or an operator pressing a button still succeeds,
 *   and the next page load or reconnect resynchronises the screens.
 */
final class LiveBroadcast
{
    public static function send(object $event): void
    {
        DB::afterCommit(static function () use ($event): void {
            try {
                broadcast($event);
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }

    /** Public Reverb connection settings for the browser (no secret). */
    public static function clientConfig(): array
    {
        $browser = (array) config('broadcasting.connections.reverb.browser', []);

        return [
            'key' => config('broadcasting.connections.reverb.key'),
            'host' => $browser['host'] ?? null,
            'port' => isset($browser['port']) ? (int) $browser['port'] : null,
            'scheme' => $browser['scheme'] ?? null,
        ];
    }
}
