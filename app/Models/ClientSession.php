<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Tracks visitor sessions for analytics.
 *
 * Renamed from SessionsClint for clarity.
 * Maps to the existing `sessions_clints` table.
 */
class ClientSession extends Model
{
    protected $table = 'sessions_clints';

    protected $fillable = [
        'session_id',
        'last_seen',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('last_seen', '>=', now()->subMinutes(1));
    }
}
