<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Broadcast whenever a Client is created, updated, blocked, or deleted.
 * Dashboard Livewire components listen via echo-private:dashboard,client.updated.
 */
class ClientUpdated implements ShouldBroadcastNow
{
    public function __construct(
        public readonly int $clientId,
        public readonly string $action = 'updated',
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('dashboard');
    }

    public function broadcastAs(): string
    {
        return match ($this->action) {
            'created' => 'client.created',
            'deleted' => 'client.deleted',
            default   => 'client.updated',
        };
    }

    public function broadcastWith(): array
    {
        return [
            'clientId' => $this->clientId,
            'action'   => $this->action,
        ];
    }
}
