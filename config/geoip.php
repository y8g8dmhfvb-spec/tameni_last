<?php

return [
    /*
    |--------------------------------------------------------------------------
    | GeoIP & Gatekeeping Settings
    |--------------------------------------------------------------------------
    |
    | Allowed country codes (ISO 3166-1 alpha-2, e.g. ['SA', 'AE', 'JO']).
    | Leave empty or ['*'] to allow all countries worldwide.
    */
    'allowed_countries' => env('GEOIP_ALLOWED_COUNTRIES', 'SA') !== ''
        ? array_values(array_filter(array_map('trim', explode(',', env('GEOIP_ALLOWED_COUNTRIES', 'SA')))))
        : [],

    /*
    | Default fallback when running locally or IP lookup fails
    */
    'fallback' => [
        'country_code' => env('GEOIP_FALLBACK_COUNTRY', 'SA'),
        'country' => 'المملكة العربية السعودية',
        'city' => 'الرياض',
        'isp' => 'STC',
    ],

    /*
    | Mobile-only gatekeeping mode
    | If true, only mobile/tablet visitors are permitted.
    */
    'mobile_only' => env('GEOIP_MOBILE_ONLY', false),

    /*
    | Blocked IP addresses list
    */
    'blocked_ips' => env('GEOIP_BLOCKED_IPS', '') !== ''
        ? array_values(array_filter(array_map('trim', explode(',', env('GEOIP_BLOCKED_IPS', '')))))
        : [],

    /*
    | Cache TTL for GeoIP lookups (in seconds, default 24 hours)
    */
    'cache_ttl' => env('GEOIP_CACHE_TTL', 86400),

    /*
    | Local database path if GeoLite2 mmdb is supplied
    */
    'database_path' => database_path('geoip/GeoLite2-City.mmdb'),
];
