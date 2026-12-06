<?php

namespace App\Events;

use App\Models\SessionOverride;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ClientOverrideChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $override;
    public $sid;

    public function __construct(SessionOverride $override, string $sid)
    {
        $this->override = $override;
        $this->sid = $sid;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('client.' . $this->sid),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'override.changed';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'state' => $this->override->state,
            'force_route' => $this->override->force_route,
            'notice' => $this->override->notice,
            'nafath_code' => $this->override->nafath_code,
        ];
    }
}
