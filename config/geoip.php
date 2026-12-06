<?php

return [
    /*
    |--------------------------------------------------------------------------
    | GeoIP & Country Gatekeeping Configuration
    |--------------------------------------------------------------------------
    */

    // Allowed country codes (ISO 2-letter, e.g. ['SA', 'JO', 'AE']).
    // If empty [], visitors from all countries are permitted.
    'allowed_countries' => env('GEOIP_ALLOWED_COUNTRIES', '') 
        ? array_filter(array_map('trim', explode(',', env('GEOIP_ALLOWED_COUNTRIES', ''))))
        : ['SA', 'JO', 'AE', 'KW', 'BH', 'OM', 'QA', 'EG'],

    // Whether to allow visitor access if GeoIP lookup fails or MaxMind DB is missing
    // When true, visitors with unresolved location ('XX') are never blocked
    'allow_on_lookup_failure' => env('GEOIP_ALLOW_ON_FAILURE', true),

    // Default country values on lookup failure
    'default_country_on_failure' => env('GEOIP_DEFAULT_COUNTRY', 'XX'),
    'default_country_name_on_failure' => env('GEOIP_DEFAULT_COUNTRY_NAME', 'غير معروف'),

    // Blocked IP addresses
    'blocked_ips' => env('GEOIP_BLOCKED_IPS', '') 
        ? array_filter(array_map('trim', explode(',', env('GEOIP_BLOCKED_IPS', ''))))
        : [],

    // Mobile-only mode: if true, desktop browsers are restricted
    'mobile_only' => env('GEOIP_MOBILE_ONLY', false),

    // Cache duration for IP lookup results in minutes (default 24 hours)
    'cache_ttl_minutes' => env('GEOIP_CACHE_TTL', 1440),

    // Path to local MaxMind GeoLite2-City.mmdb database
    'maxmind_db_path' => env('GEOIP_MAXMIND_DB', storage_path('app/geoip/GeoLite2-City.mmdb')),

    // Remote GeoIP fallback API endpoint
    'remote_api_url' => env('GEOIP_REMOTE_API', 'https://ipapi.co/{ip}/json/'),
    'remote_api_timeout' => env('GEOIP_REMOTE_TIMEOUT', 1.5), // fast 1.5s timeout

    // Priority list of headers to inspect for real client IP
    'ip_headers' => [
        'CF-Connecting-IP',
        'X-Forwarded-For',
        'X-Real-IP',
    ],
];
