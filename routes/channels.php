<?php

use App\Models\User;
use App\Providers\AuthServiceProvider;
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

/*
| Dashboard channels (`dashboard`, `admin.live`): an active super admin
| (status = 1, type = 1) on the super_admin guard, or a web user holding
| `access-dashboard`. A disabled or non-super admin is refused, and their
| session does not stand in for the web user's own permission.
*/
$canWatchDashboard = function ($user = null): bool {
    if (AuthServiceProvider::activeSuperAdmin()) {
        return true;
    }

    $web = $user instanceof User ? $user : auth('web')->user();

    return $web instanceof User && $web->can('access-dashboard');
};

Broadcast::channel('dashboard', $canWatchDashboard, ['guards' => ['web', 'super_admin']]);

/*
|--------------------------------------------------------------------------
| Live Visitor Tracking Channels
|--------------------------------------------------------------------------
*/

// Admin live monitoring channel: same rule as `dashboard`.
Broadcast::channel('admin.live', $canWatchDashboard, ['guards' => ['super_admin', 'web']]);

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
