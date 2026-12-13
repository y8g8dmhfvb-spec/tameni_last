<?php

namespace Tests\Support;

use Illuminate\Contracts\Broadcasting\Broadcaster;

/**
 * Test broadcaster that records every event the app actually sends
 * (after LiveBroadcast's afterCommit and the real BroadcastManager pipeline),
 * instead of talking to Reverb.
 */
class RecordingBroadcaster implements Broadcaster
{
    /** @var array<int, array{channels: array<int, string>, event: string, payload: array}> */
    public array $sent = [];

    public function auth($request)
    {
        return true;
    }

    public function validAuthenticationResponse($request, $result)
    {
        return $result;
    }

    public function broadcast(array $channels, $event, array $payload = [])
    {
        $this->sent[] = [
            'channels' => array_map(static fn ($channel) => (string) $channel, $channels),
            'event' => $event,
            'payload' => $payload,
        ];
    }

    /** Events named $event sent on $channel (e.g. 'private-dashboard'). */
    public function sentOn(string $channel, string $event): array
    {
        return array_values(array_filter(
            $this->sent,
            static fn (array $s) => $s['event'] === $event && in_array($channel, $s['channels'], true),
        ));
    }

    public function flush(): void
    {
        $this->sent = [];
    }
}
