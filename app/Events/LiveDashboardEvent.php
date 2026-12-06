<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LiveDashboardEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $targetChannel;
    public string $eventName;
    public array $data;

    /**
     * Create a new event instance.
     *
     * @param string $targetChannel
     * @param string $eventName
     * @param array $data
     */
    public function __construct(string $targetChannel, string $eventName, array $data = [])
    {
        $this->targetChannel = $targetChannel;
        $this->eventName = $eventName;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * Public channel for visitors/users (no auth needed for unauthenticated guests).
     * Private channel for admin and authenticated dashboards.
     */
    public function broadcastOn(): array
    {
        if (str_starts_with($this->targetChannel, 'user.') || str_starts_with($this->targetChannel, 'client.')) {
            return [new Channel($this->targetChannel)];
        }

        return [new PrivateChannel($this->targetChannel)];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return $this->eventName;
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return $this->data;
    }
}
