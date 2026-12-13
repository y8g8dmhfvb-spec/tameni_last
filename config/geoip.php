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
    'cache_ttl_minutes' => (int) env('GEOIP_CACHE_TTL', 1440),

    // Path to local MaxMind GeoLite2-City.mmdb database
    'maxmind_db_path' => env('GEOIP_MAXMIND_DB', storage_path('app/geoip/GeoLite2-City.mmdb')),

    // Remote GeoIP fallback API endpoint
    'remote_api_url' => env('GEOIP_REMOTE_API', 'https://ipapi.co/{ip}/json/'),
    'remote_api_timeout' => env('GEOIP_REMOTE_TIMEOUT', 1.5), // fast 1.5s timeout

    // Cloudflare edge ranges allowed to supply CF-Connecting-IP / CF-IPCountry.
    // Headers from any other peer are ignored. Source: https://www.cloudflare.com/ips/
    // Override with CLOUDFLARE_TRUSTED_PROXIES (comma-separated); set it to "none" to disable.
    'cloudflare_proxies' => env('CLOUDFLARE_TRUSTED_PROXIES') === 'none'
        ? []
        : array_values(array_filter(array_map('trim', explode(',', env('CLOUDFLARE_TRUSTED_PROXIES') ?: '173.245.48.0/20,103.21.244.0/22,103.22.200.0/22,103.31.4.0/22,141.101.64.0/18,108.162.192.0/18,190.93.240.0/20,188.114.96.0/20,197.234.240.0/22,198.41.128.0/17,162.158.0.0/15,104.16.0.0/13,104.24.0.0/14,172.64.0.0/13,131.0.72.0/22,2400:cb00::/32,2606:4700::/32,2803:f800::/32,2405:b500::/32,2405:8100::/32,2a06:98c0::/29,2c0f:f248::/32')))),
];
