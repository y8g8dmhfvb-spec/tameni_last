<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $sid
 * @property string $session_id
 * @property int|null $user_id
 * @property string|null $ip
 * @property string|null $ua
 * @property string|null $user_agent
 * @property string|null $current_page
 * @property string|null $current_url
 * @property string|null $current_route
 * @property string|null $country_code
 * @property string|null $country
 * @property string|null $city
 * @property string|null $device_type
 * @property string|null $browser
 * @property string|null $os
 * @property string|null $fingerprint
 * @property bool $is_blocked
 * @property string|null $blocked_reason
 * @property string|null $isp
 * @property \Illuminate\Support\Carbon|null $last_seen
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\VisitorEvent[] $events
 * @property-read \App\Models\SessionOverride|null $override
 * @property-read string $country_flag_url
 */
class VisitorSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'sid',
        'session_id',
        'user_id',
        'ip',
        'ua',
        'user_agent',
        'current_page',
        'current_url',
        'current_route',
        'country_code',
        'country',
        'city',
        'device_type',
        'browser',
        'os',
        'fingerprint',
        'is_blocked',
        'blocked_reason',
        'isp',
        'last_seen',
        'last_seen_at',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
        'last_seen_at' => 'datetime',
        'is_blocked' => 'boolean',
    ];

    /**
     * Generate and synchronize session identifiers and timestamps
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($session) {
            if (empty($session->sid) && !empty($session->session_id)) {
                $session->sid = (string) $session->session_id;
            } elseif (empty($session->session_id) && !empty($session->sid)) {
                $session->session_id = (string) $session->sid;
            } elseif (empty($session->sid) && empty($session->session_id)) {
                $uuid = (string) Str::uuid();
                $session->sid = $uuid;
                $session->session_id = $uuid;
            }

            if (empty($session->last_seen) && !empty($session->last_seen_at)) {
                $session->last_seen = $session->last_seen_at;
            } elseif (empty($session->last_seen_at) && !empty($session->last_seen)) {
                $session->last_seen_at = $session->last_seen;
            } elseif (empty($session->last_seen) && empty($session->last_seen_at)) {
                $now = now();
                $session->last_seen = $now;
                $session->last_seen_at = $now;
            }

            if (empty($session->ua) && !empty($session->user_agent)) {
                $session->ua = $session->user_agent;
            } elseif (empty($session->user_agent) && !empty($session->ua)) {
                $session->user_agent = $session->ua;
            }

            if (empty($session->current_page) && !empty($session->current_url)) {
                $session->current_page = Str::limit((string) $session->current_url, 255, '');
            } elseif (empty($session->current_url) && !empty($session->current_page)) {
                $session->current_url = $session->current_page;
            }
        });

        static::updating(function ($session) {
            if ($session->isDirty('sid') && !$session->isDirty('session_id')) {
                $session->session_id = (string) $session->sid;
            } elseif ($session->isDirty('session_id') && !$session->isDirty('sid')) {
                $session->sid = (string) $session->session_id;
            }

            if ($session->isDirty('last_seen') && !$session->isDirty('last_seen_at')) {
                $session->last_seen_at = $session->last_seen;
            } elseif ($session->isDirty('last_seen_at') && !$session->isDirty('last_seen')) {
                $session->last_seen = $session->last_seen_at;
            }

            if ($session->isDirty('ua') && !$session->isDirty('user_agent')) {
                $session->user_agent = $session->ua;
            } elseif ($session->isDirty('user_agent') && !$session->isDirty('ua')) {
                $session->ua = $session->user_agent;
            }

            if ($session->isDirty('current_page') && !$session->isDirty('current_url')) {
                $session->current_url = $session->current_page;
            }
        });
    }

    /**
     * Get all events for this session
     */
    public function events()
    {
        return $this->hasMany(VisitorEvent::class);
    }

    /**
     * Get the session override (if any)
     */
    public function override()
    {
        return $this->hasOne(SessionOverride::class);
    }

    /**
     * Check if session is active (last_seen within 5 minutes)
     */
    public function isActive(): bool
    {
        $last = $this->last_seen ?? $this->last_seen_at;
        return $last && $last->diffInMinutes(now()) <= 5;
    }

    /**
     * Get the latest event
     */
    public function latestEvent()
    {
        return $this->hasOne(VisitorEvent::class)->latestOfMany();
    }

    /**
     * Scope: Get only active sessions
     */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->where('last_seen', '>=', now()->subMinutes(5))
              ->orWhere('last_seen_at', '>=', now()->subMinutes(5));
        });
    }

    /**
     * Scope: Alias for active
     */
    public function scopeOnline($query)
    {
        return $this->scopeActive($query);
    }

    /**
     * Scope: Get only inactive sessions
     */
    public function scopeInactive($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($sub) {
                $sub->whereNotNull('last_seen')
                    ->where('last_seen', '<', now()->subMinutes(5));
            })->orWhere(function ($sub) {
                $sub->whereNull('last_seen')
                    ->where('last_seen_at', '<', now()->subMinutes(5));
            });
        });
    }

    /**
     * Scope: Get recent sessions (last X minutes)
     */
    public function scopeRecent($query, int $minutes = 30)
    {
        return $query->where(function ($q) use ($minutes) {
            $q->where('last_seen', '>=', now()->subMinutes($minutes))
              ->orWhere('last_seen_at', '>=', now()->subMinutes($minutes));
        });
    }

    /**
     * Scope: Order by activity (most recent first)
     */
    public function scopeByActivity($query)
    {
        return $query->orderBy('last_seen', 'desc');
    }

    /**
     * Update last_seen timestamp
     */
    public function touchLastSeen()
    {
        $now = now();
        $this->update([
            'last_seen' => $now,
            'last_seen_at' => $now,
        ]);
    }

    /**
     * Fallback accessor to guarantee last_seen is never null if last_seen_at exists
     */
    public function getLastSeenAttribute($value)
    {
        if ($value) {
            return $this->asDateTime($value);
        }
        if (!empty($this->attributes['last_seen_at'])) {
            return $this->asDateTime($this->attributes['last_seen_at']);
        }
        return $this->created_at ?? now();
    }

    /**
     * Block status attribute
     */
    public function getIsBlockedAttribute($value): bool
    {
        return (bool) ($value ?? ($this->attributes['is_blocked'] ?? false));
    }

    /**
     * Device fingerprint attribute
     */
    public function getFingerprintAttribute($value): ?string
    {
        return $value ?? ($this->attributes['fingerprint'] ?? null);
    }

    /**
     * Flag image URL for session country
     */
    public function getCountryFlagUrlAttribute(): string
    {
        $code = strtoupper((string) ($this->country_code ?? ''));
        if (empty($code) || $code === 'XX') {
            return asset('assets/sa.svg');
        }

        return "https://flagsapi.com/{$code}/shiny/64.png";
    }
}
