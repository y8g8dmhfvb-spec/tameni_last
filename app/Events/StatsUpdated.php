<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Broadcast whenever dashboard stats change (client created/updated/deleted, visits, etc.).
 * LiveDashboardStats component listens via echo-private:dashboard,stats.updated.
 */
class StatsUpdated implements ShouldBroadcastNow
{
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('dashboard');
    }

    public function broadcastAs(): string
    {
        return 'stats.updated';
    }
}
