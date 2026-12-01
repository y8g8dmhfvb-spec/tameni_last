<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('super_admin')->user();

        if (! $admin instanceof Admin || ! $admin->canAccessSuperAdmin()) {
            Auth::guard('super_admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('super_admin.login');
        }

        return $next($request);
    }
}
