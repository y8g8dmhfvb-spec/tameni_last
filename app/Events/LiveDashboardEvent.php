<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LiveDashboardEvent implements ShouldBroadcastNow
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
     * Always private: visitors authorize `client.{sid}` via /broadcasting/visitor-auth,
     * admins authorize `admin.live` via /broadcasting/auth.
     */
    public function broadcastOn(): array
    {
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
