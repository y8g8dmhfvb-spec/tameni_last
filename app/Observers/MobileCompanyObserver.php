<?php

namespace App\Observers;

use App\Events\ClientUpdated;
use App\Models\Client;
use App\Models\MobileCompany;
use App\Support\LiveBroadcast;
use Illuminate\Support\Facades\Cache;

/**
 * Live-monitoring observer for mobile carrier companies.
 *
 * When a mobile carrier is renamed, any client associated with it (via network_id)
 * broadcasts a client.updated event on the private `dashboard` channel, causing
 * the live clients table and any open detail drawer to refresh its displayed carrier name.
 */
class MobileCompanyObserver
{
    public function updated(MobileCompany $company): void
    {
        if (! $company->wasChanged('name')) {
            return;
        }

        Cache::forget('mobile_companies.all');

        Client::query()
            ->where('network_id', $company->id)
            ->pluck('id')
            ->each(function (int|string $clientId): void {
                LiveBroadcast::send(new ClientUpdated((int) $clientId));
            });
    }

    public function created(MobileCompany $company): void
    {
        Cache::forget('mobile_companies.all');
    }

    public function deleted(MobileCompany $company): void
    {
        Cache::forget('mobile_companies.all');

        Client::query()
            ->where('network_id', $company->id)
            ->pluck('id')
            ->each(function (int|string $clientId): void {
                LiveBroadcast::send(new ClientUpdated((int) $clientId));
            });
    }
}
