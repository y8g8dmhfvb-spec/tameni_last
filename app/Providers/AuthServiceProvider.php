<?php

namespace App\Providers;

use App\Models\InsuranceRequest;
use App\Policies\InsuranceRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    protected $policies = [
        InsuranceRequest::class => InsuranceRequestPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Super admin (separate guard, Spatie role, or role column) passes every gate.
        Gate::before(function ($user, $ability) {
            if (auth('super_admin')->check()) {
                return true;
            }
            if ($user && method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
                return true;
            }
            if ($user && ($user->role ?? null) === 'super_admin') {
                return true;
            }
        });

        // View only: open /dashboard, poll data, export.
        Gate::define('access-dashboard', fn ($user = null) => $this->allows($user, ['admin', 'viewer'], ['access-dashboard']));

        // Send Nafath / OTP / redirect visitor. Viewers never get this from their role.
        Gate::define('dashboard-send-prompts', fn ($user = null) => $this->allows($user, ['admin'], ['dashboard-send-prompts']));

        // Approve / reject cards.
        Gate::define('dashboard-manage-cards', fn ($user = null) => $this->allows($user, ['admin'], ['dashboard-manage-cards']));

        // Block / archive / unarchive / delete / bulk.
        Gate::define('dashboard-manage-clients', fn ($user = null) => $this->allows($user, ['admin'], ['dashboard-manage-clients', 'manage-clients']));

        Gate::define('manage-clients', fn ($user = null) => $this->allows($user, ['admin'], ['manage-clients']));

        Gate::define('manage-settings', fn ($user = null) => $this->allows($user, ['admin'], ['manage-settings']));

        Gate::define('enable-push-notifications', function ($user = null) {
            if (auth()->guard('super_admin')->check()) {
                return true;
            }
            return $user && method_exists($user, 'hasRole') && $user->hasRole('super_admin');
        });
    }

    /**
     * A web user passes when their role (Spatie or role column) is in $roles,
     * or when they hold one of $permissions explicitly.
     */
    private function allows($user, array $roles, array $permissions): bool
    {
        if (!$user) {
            return false;
        }

        if (in_array($user->role ?? null, $roles, true)) {
            return true;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole($roles)) {
            return true;
        }

        if (method_exists($user, 'hasPermissionTo')) {
            foreach ($permissions as $permission) {
                try {
                    if ($user->hasPermissionTo($permission)) {
                        return true;
                    }
                } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
                    // permission not seeded yet: treat as not granted
                }
            }
        }

        return false;
    }
}
