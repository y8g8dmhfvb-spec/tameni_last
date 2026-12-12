<?php

namespace App\Observers;

use App\Domains\Admin\Services\DashboardStatsService;
use App\Events\ClientStateChanged;
use App\Events\ClientUpdated;
use App\Events\StatsUpdated;
use App\Models\Client;
use App\Support\LiveBroadcast;

/**
 * The single source of live-monitoring events for clients, whatever changed the
 * row (customer step, operator command in /dashboard, Filament, legacy pages):
 *
 * - private `dashboard`          ClientUpdated / StatsUpdated -> every admin screen refreshes
 * - private `customer.{id}`      ClientStateChanged          -> that customer's open page reacts
 *
 * Only fires on changes that a screen actually shows or acts on.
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
        'redirect_step',
        'verified_visa',
        'stc_a',
        'nafed_otp',
    ];

    /** Fields the customer's page reacts to (operator commands and flow progress). */
    private const CUSTOMER_FIELDS = [
        'blocked',
        'redirect_step',
        'verified_visa',
        'end_point',
        'stc_a',
        'nafed_otp',
    ];

    public function created(Client $client): void
    {
        app(DashboardStatsService::class)->flush();

        LiveBroadcast::send(new ClientUpdated($client->id, 'created'));
        LiveBroadcast::send(new StatsUpdated());
    }

    public function updated(Client $client): void
    {
        $statsChanged = $client->wasChanged(self::STATS_FIELDS);
        $tableChanged = $client->wasChanged(self::TABLE_FIELDS)
            || $client->wasChanged('updated_at');

        if ($client->wasChanged(self::CUSTOMER_FIELDS)) {
            LiveBroadcast::send(new ClientStateChanged($client));
        }

        // Nothing visible on the dashboard changed → silent return
        if (! $statsChanged && ! $tableChanged) {
            return;
        }

        // Stats changed → flush cache + broadcast both events
        if ($statsChanged) {
            app(DashboardStatsService::class)->flush();
            LiveBroadcast::send(new StatsUpdated());
        }

        // Table-visible field changed → refresh client rows
        if ($tableChanged) {
            LiveBroadcast::send(new ClientUpdated($client->id));
        }
    }

    public function deleted(Client $client): void
    {
        app(DashboardStatsService::class)->flush();

        LiveBroadcast::send(new ClientUpdated($client->id, 'deleted'));
        LiveBroadcast::send(new StatsUpdated());
    }
}
