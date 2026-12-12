<?php

namespace App\Providers;

use App\Models\Client;
use App\Observers\ClientObserver;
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
        \App\Models\InsuranceRequest::observe(\App\Observers\InsuranceRequestObserver::class);
        \App\Models\InsuranceRequestCard::observe(\App\Observers\InsuranceRequestObserver::class);
        \App\Models\Payment::observe(\App\Observers\InsuranceRequestObserver::class);
    }
}
