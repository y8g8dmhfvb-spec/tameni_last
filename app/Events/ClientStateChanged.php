<?php

namespace App\Events;

use App\Domains\Customer\Services\ClientWaitStatus;
use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * The customer's own state changed (operator command or flow progress).
 *
 * Sent on the customer's private channel `customer.{clientId}` right after the
 * database transaction commits, so the browser never sees a state that was rolled
 * back. Carries only what the customer's page needs to react: the wait status,
 * the step, a redirect URL when the operator moved or blocked the customer, and
 * whether an STC answer or a Nafath code is ready. No card or personal data.
 */
class ClientStateChanged implements ShouldBroadcastNow, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets;

    public readonly int $clientId;
    public readonly array $state;

    public function __construct(Client $client)
    {
        $this->clientId = (int) $client->id;
        $this->state = self::snapshot($client);
    }

    public static function snapshot(Client $client): array
    {
        $status = ClientWaitStatus::resolve($client);

        $state = [
            'status' => $status,
            'end_point' => (int) ($client->end_point ?? 0),
            'stc' => (int) ($client->stc_a ?? 0),
            'nafath_ready' => !empty($client->nafed_otp),
        ];

        if ($status === ClientWaitStatus::REDIRECT) {
            $state['redirect_url'] = ClientWaitStatus::redirectUrl($client);
        } elseif ($status === ClientWaitStatus::BLOCKED) {
            $state['redirect_url'] = route('landing');
        }

        return $state;
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('customer.' . $this->clientId);
    }

    public function broadcastAs(): string
    {
        return 'customer.state';
    }

    public function broadcastWith(): array
    {
        return $this->state;
    }
}
