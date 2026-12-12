<?php

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('dashboard', function ($user) {
    if ($user instanceof User) {
        return $user->can('access-dashboard');
    }

    $admin = auth('super_admin')->user();

    return $admin instanceof Admin && $admin->canAccessSuperAdmin();
}, ['guards' => ['web', 'super_admin']]);

/*
|--------------------------------------------------------------------------
| Live Visitor Tracking Channels
|--------------------------------------------------------------------------
*/

// Admin live monitoring channel - restricted to authenticated super admins or users with dashboard access
Broadcast::channel('admin.live', function ($user = null) {
    $admin = auth('super_admin')->user();
    if ($admin instanceof Admin && $admin->canAccessSuperAdmin()) {
        return true;
    }
    if ($user && method_exists($user, 'can') && $user->can('access-dashboard')) {
        return true;
    }
    return false;
}, ['guards' => ['super_admin', 'web']]);

// Private visitor channel - authorized only via /broadcasting/visitor-auth, which
// resolves the visitor from the encrypted HttpOnly `bcare_vid` cookie.
Broadcast::channel('client.{sid}', function ($user, $sid) {
    return $user instanceof \Illuminate\Auth\GenericUser
        && is_string($user->visitor_sid ?? null)
        && hash_equals($user->visitor_sid, (string) $sid);
});

// Private customer channel for the motor wizard: operator commands and state changes
// (ClientStateChanged). Authorized only via /broadcasting/visitor-auth, which takes the
// client id exclusively from the server-side session (`current_client_id`).
Broadcast::channel('customer.{clientId}', function ($user, $clientId) {
    return $user instanceof \Illuminate\Auth\GenericUser
        && ($user->customer_client_id ?? null) !== null
        && (string) $user->customer_client_id === (string) $clientId;
});
