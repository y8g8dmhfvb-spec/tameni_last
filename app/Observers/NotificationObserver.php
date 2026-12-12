<?php

namespace App\Observers;

use App\Domains\Admin\Services\NotificationService;
use App\Events\NotificationUpdated;
use App\Models\Notification;

/**
 * Dispatches broadcast event when Notifications are created/updated/deleted
 * so the LiveNotifications component refreshes via Reverb.
 *
 * Also flushes NotificationService cache to ensure stale counts are never served.
 */
class NotificationObserver
{
    public function created(Notification $n): void
    {
        app(NotificationService::class)->flush();
        \App\Support\LiveBroadcast::send(new NotificationUpdated());
    }

    public function updated(Notification $n): void
    {
        app(NotificationService::class)->flush();
        \App\Support\LiveBroadcast::send(new NotificationUpdated());
    }

    public function deleted(Notification $n): void
    {
        app(NotificationService::class)->flush();
        \App\Support\LiveBroadcast::send(new NotificationUpdated());
    }
}
