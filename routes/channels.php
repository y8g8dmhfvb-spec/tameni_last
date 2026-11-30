<?php

use App\Models\User;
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

Broadcast::channel('dashboard', function (User $user) {
    return $user->can('access-dashboard');
}, ['guards' => ['web']]);

/*
|--------------------------------------------------------------------------
| Live Visitor Tracking Channels
|--------------------------------------------------------------------------
*/

// Admin live monitoring channel - restricted to authenticated super admins or users with dashboard access
Broadcast::channel('admin.live', function ($user = null) {
    if (auth('super_admin')->check()) {
        return true;
    }
    if ($user && method_exists($user, 'can') && $user->can('access-dashboard')) {
        return true;
    }
    return false;
}, ['guards' => ['super_admin', 'web']]);

// Client session channel - open to anonymous users with matching SID
Broadcast::channel('client.{sid}', function ($user, $sid) {
    // Allow access if the SID matches the cookie
    $visitorSid = request()->cookie('visitor_sid');

    return $visitorSid === $sid;
});
