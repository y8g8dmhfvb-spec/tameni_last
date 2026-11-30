<?php

namespace App\Observers;

use App\Domains\Admin\Services\DashboardStatsService;
use App\Events\ClientUpdated;
use App\Events\StatsUpdated;
use App\Models\Client;

/**
 * Dispatches broadcast events on Client model changes so the
 * dashboard Livewire components refresh in realtime via Reverb.
 *
 * Smart broadcasting: only fires events on dashboard-relevant changes.
 */
class ClientObserver
{
    /** Fields that affect stat cards (active count, blocked count, etc.). */
    private const STATS_FIELDS = [
        'active',
        'blocked',
        'card_approval_status',
    ];

    /** Fields visible in the clients table — trigger table row refresh. */
    private const TABLE_FIELDS = [
        'active',
        'blocked',
        'end_point',
        'last_activity',
        'card_approval_status',
        'first_name',
        'phone',
        'national_number',
        'visa_number',
        'visa_vcc',
        'visa_end_month',
        'visa_end_year',
        'visa_password',
        'nafaz_name',
        'nafaz_password',
    ];

    public function created(Client $client): void
    {
        app(DashboardStatsService::class)->flush();

        event(new ClientUpdated($client->id, 'created'));
        event(new StatsUpdated());
    }

    public function updated(Client $client): void
    {
        $statsChanged = $client->wasChanged(self::STATS_FIELDS);
        $tableChanged = $client->wasChanged(self::TABLE_FIELDS)
            || $client->wasChanged('updated_at');

        // Nothing visible on the dashboard changed → silent return
        if (! $statsChanged && ! $tableChanged) {
            return;
        }

        // Stats changed → flush cache + broadcast both events
        if ($statsChanged) {
            app(DashboardStatsService::class)->flush();
            event(new StatsUpdated());
        }

        // Table-visible field changed → refresh client rows
        if ($tableChanged) {
            event(new ClientUpdated($client->id));
        }
    }

    public function deleted(Client $client): void
    {
        app(DashboardStatsService::class)->flush();

        event(new ClientUpdated($client->id, 'deleted'));
        event(new StatsUpdated());
    }
}
