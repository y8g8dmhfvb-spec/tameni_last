<?php

namespace App\Providers;

use App\Models\InsuranceRequest;
use App\Policies\InsuranceRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        InsuranceRequest::class => InsuranceRequestPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Gate for push notifications - Super Admin only
        Gate::define('enable-push-notifications', function ($user = null) {
            // Check if authenticated as super admin
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            
            // Or check user roles if applicable
            return $user && method_exists($user, 'hasRole') && $user->hasRole('super_admin');
        });
    }
}

