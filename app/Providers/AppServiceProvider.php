<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Observers\ClientObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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

         try {
             \DB::connection()->getPdo();
            
            View::composer('*', function ($view) {
                $insurances = Insurance::get();
                $insuranceRequests = InsuranceRequest::get();
                view()->share([
                    'insurances' => $insurances,
                    'insuranceRequests' => $insuranceRequests,
                ]);
            });
        } catch (\Exception $e) {
            // إذا فشل الاتصال، لا تحمل البيانات
            View::composer('*', function ($view) {
                view()->share([
                    'insurances' => collect(),
                    'insuranceRequests' => collect(),
                ]);
            });
        }
    }
}
