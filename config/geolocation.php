<?php

return [
    'database_path' => env(
        'GEOIP_DATABASE_PATH',
        storage_path('app/geoip/GeoLite2-Country.mmdb')
    ),
    'cache_minutes' => (int) env('GEOIP_CACHE_MINUTES', 360),
    'session_minutes' => (int) env('CUSTOMER_GEO_SESSION_MINUTES', 30),
];
