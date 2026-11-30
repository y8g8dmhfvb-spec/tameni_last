<?php

namespace App\Events;

use App\Models\VisitorEvent;
use App\Models\VisitorSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VisitorEventCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $event;
    public $session;

    public function __construct(VisitorEvent $event)
    {
        $this->event = $event;
        $this->session = $event->session;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin.live'),
            new Channel('client.' . $this->session->sid),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'visitor.event';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        // Get all card events with full data (up to 20)
        $cards = $this->session->events()
            ->where('kind', 'CARD')
            ->limit(20)
            ->get()
            ->map(function ($e) {
                // Return full card data
                return $e->payload;
            })
            ->values()
            ->toArray();

        return [
            'sid' => $this->session->sid,
            'session_id' => $this->session->id,
            'ip' => $this->session->ip,
            'kind' => $this->event->kind,
            'form_type' => $this->event->form_type,
            'payload' => $this->event->payload,
            'cards' => $cards,
            'latest_event' => $this->event->description ?? $this->event->kind,
            'created_at' => $this->event->created_at->toIso8601String(),
            'updated_at' => $this->session->updated_at->toIso8601String(),
        ];
    }
}
