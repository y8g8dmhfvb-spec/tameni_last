<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Broadcast whenever a new Notification is created or updated.
 * LiveNotifications component listens via echo-private:dashboard,notification.updated.
 */
class NotificationUpdated implements ShouldBroadcastNow
{
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('dashboard');
    }

    public function broadcastAs(): string
    {
        return 'notification.updated';
    }
}
