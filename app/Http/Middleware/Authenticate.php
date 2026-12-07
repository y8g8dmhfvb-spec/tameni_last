<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
    {
        if ($request->expectsJson()) {
            return;
        }

        if ($request->routeIs('super_admin.*') || $request->is('super_admin/*') || $request->is('dashboard') || $request->is('dashboard/*')) {
            return route('super_admin.login');
        }

        return route('welcome');
    }
}
