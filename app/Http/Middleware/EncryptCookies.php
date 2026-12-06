<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Readable copy of the visitor SID for visitor-tracker.js (never trusted server-side)
        'bcare_visitor_sid',

        // Gatekeeping & Country Blocking Cookies (plain text so JS can read/clear them)
        'salama_user_blocked',
        'salama_user_blocked_message',
        'salama_user_blocked_reason',
        'salama_user_blocked_at',
        'bcare_user_blocked',
        'bcare_user_blocked_message',
        'bcare_user_blocked_reason',
        'bcare_user_blocked_at',
    ];
}
