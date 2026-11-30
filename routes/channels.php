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

// Admin live monitoring channel - restricted to admins only
Broadcast::channel('admin.live', function ($user) {
    // Check if user is authenticated as super admin
    return auth('super_admin')->check();
});

// Client session channel - open to anonymous users with matching SID
Broadcast::channel('client.{sid}', function ($user, $sid) {
    // Allow access if the SID matches the cookie
    $visitorSid = request()->cookie('visitor_sid');

    return $visitorSid === $sid;
});
