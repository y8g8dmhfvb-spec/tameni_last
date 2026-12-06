<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pusher Beams Instance ID
    |--------------------------------------------------------------------------
    |
    | Your Pusher Beams instance ID from the dashboard
    |
    */

    'instance_id' => env('PUSHER_BEAMS_INSTANCE_ID'),

    /*
    |--------------------------------------------------------------------------
    | Pusher Beams Secret Key
    |--------------------------------------------------------------------------
    |
    | Your Pusher Beams secret key (Primary Key)
    |
    */

    'secret_key' => env('PUSHER_BEAMS_SECRET_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Interests (Topics)
    |--------------------------------------------------------------------------
    |
    | Define your notification interests/topics.
    | Use consistent naming across backend and frontend.
    |
    */

    'interests' => [
        'admin_live'       => 'admin-live-monitoring',
        'new_visitor'      => 'new-visitor',
        'card_submission'  => 'card-submission',
        'nafath_request'   => 'nafath-request',
        'form_submission'  => 'form-submission',
        // Future extensions:
        'vip_customers'    => 'vip-customers',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Notification Settings
    |--------------------------------------------------------------------------
    |
    | Default values for notifications
    |
    */

    'defaults' => [
        'icon' => '/favicon.ico',
        'badge' => '/favicon.ico',
        'vibrate' => [200, 100, 200, 100, 200],
        'deep_link' => '/super_admin/live-dashboard',
        'actions' => [
            ['action' => 'open', 'title' => 'فتح اللوحة'],
            ['action' => 'dismiss', 'title' => 'إغلاق'],
        ],
    ],

];
