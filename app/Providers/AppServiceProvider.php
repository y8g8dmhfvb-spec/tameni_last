<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\InsuranceRequestCard;
use App\Models\MobileCompany;
use App\Models\Payment;
use App\Observers\ClientObserver;
use App\Observers\InsuranceRequestObserver;
use App\Observers\MobileCompanyObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Pusher Beams Service as Singleton
        $this->app->singleton('pusher.beams', function ($app) {
            return new \App\Services\PusherBeamsService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        Client::observe(ClientObserver::class);
        InsuranceRequest::observe(InsuranceRequestObserver::class);
        InsuranceRequestCard::observe(InsuranceRequestObserver::class);
        Payment::observe(InsuranceRequestObserver::class);
        MobileCompany::observe(MobileCompanyObserver::class);
    }
}
