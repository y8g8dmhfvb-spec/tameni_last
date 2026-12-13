<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Google reCAPTCHA v3
    'recaptcha' => [
        'enabled' => env('RECAPTCHA_ENABLED', true),
        'site_key' => env('RECAPTCHA_V3_SITE_KEY', env('RECAPTCHA_SITE_KEY')),
        'secret_key' => env('RECAPTCHA_V3_SECRET_KEY', env('RECAPTCHA_SECRET_KEY')),
        'min_score' => (float) env('RECAPTCHA_V3_MIN_SCORE', env('RECAPTCHA_MIN_SCORE', 0.5)),
    ],

    // Payment gateway and identity adapters (bound in IntegrationServiceProvider)
    'hyperpay' => [
        'url' => env('HYPERPAY_URL', ''),
        'entity_id' => env('HYPERPAY_ENTITY_ID', ''),
        'access_token' => env('HYPERPAY_ACCESS_TOKEN', ''),
        'payment_page_url' => env('HYPERPAY_PAYMENT_PAGE_URL', '/payment'),
    ],

    'nafeth' => [
        'url' => env('NAFETH_URL', ''),
        'api_key' => env('NAFETH_API_KEY', ''),
        'timeout' => (int) env('NAFETH_TIMEOUT', 30),
    ],

];
