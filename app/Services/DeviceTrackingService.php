<?php

namespace App\Services;

use App\Models\VisitorSession;
use App\Models\VisitorEvent;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

/**
 * Device Tracking Service
 *
 * Handles secure device fingerprinting, session management, and visitor tracking
 *
 * @author BCare Development Team
 * @version 1.0.0
 */
class DeviceTrackingService
{
    /**
     * Session timeout in minutes
     */
    const SESSION_TIMEOUT = 30;

    /**
     * Online threshold in minutes
     */
    const ONLINE_THRESHOLD = 5;

    /**
     * Maximum events per session
     */
    const MAX_EVENTS_PER_SESSION = 1000;

    /**
     * Get or create visitor session
     *
     * @param string $sid Session UUID from client
     * @param array $data Device and request data
     * @return VisitorSession
     */
    public function getOrCreateSession(string $sid, array $data): VisitorSession
    {
        // Try to find existing session by sid or session_id
        $session = VisitorSession::where('sid', $sid)
            ->orWhere('session_id', $sid)
            ->first();

        if ($session) {
            // Update existing session
            $this->updateSessionActivity($session, $data);
            return $session->fresh();
        }

        // Create new session
        return $this->createNewSession($sid, $data);
    }

    /**
     * Create new visitor session
     *
     * @param string $sid
     * @param array $data
     * @return VisitorSession
     */
    protected function createNewSession(string $sid, array $data): VisitorSession
    {
        $userAgent = $data['user_agent'] ?? null;
        $currentPage = isset($data['current_page']) ? Str::limit((string) $data['current_page'], 255, '') : null;
        $ip = $data['ip'] ?? request()->ip();
        $now = now();

        $session = VisitorSession::create([
            'sid' => $sid,
            'session_id' => $sid,
            'ip' => $ip,
            'ua' => $userAgent,
            'user_agent' => $userAgent,
            'current_page' => $currentPage,
            'current_url' => $currentPage,
            'last_seen' => $now,
            'last_seen_at' => $now,
        ]);

        // Log initial event
        $deviceInfo = $this->parseUserAgent($userAgent ?? '');
        $this->trackEvent($session->id, 'PAGE_VIEW', 'session_created', $currentPage ?? '/', [
            'device_type' => $deviceInfo['device_type'],
            'browser' => $deviceInfo['browser_name'],
            'os' => $deviceInfo['os_name'],
        ]);

        return $session;
    }

    /**
     * Update session activity (heartbeat)
     *
     * @param VisitorSession $session
     * @param array $data
     * @return void
     */
    public function updateSessionActivity(VisitorSession $session, array $data): void
    {
        $now = now();
        $updates = [
            'last_seen' => $now,
            'last_seen_at' => $now,
        ];

        if (isset($data['current_page'])) {
            $page = Str::limit((string) $data['current_page'], 255, '');
            $updates['current_page'] = $page;
            $updates['current_url'] = $page;
        }

        if (isset($data['ip']) && empty($session->ip)) {
            $updates['ip'] = $data['ip'];
        }

        if (isset($data['user_agent']) && empty($session->ua)) {
            $updates['ua'] = $data['user_agent'];
            $updates['user_agent'] = $data['user_agent'];
        }

        $session->update($updates);
    }

    /**
     * Track visitor event
     *
     * ⚠️ STORES SENSITIVE DATA FOR PAYMENT/IDENTITY FLOWS
     *
     * @param int $sessionId
     * @param string $kind Event kind
     * @param string $eventName Event name
     * @param string $pageUrl Current page URL
     * @param array $metadata ALL data including sensitive information
     * @return VisitorEvent
     */
    public function trackEvent(
        int $sessionId,
        string $kind,
        string $eventName,
        string $pageUrl,
        array $metadata = []
    ): VisitorEvent {
        // Check if session has reached event limit
        $eventCount = VisitorEvent::where('visitor_session_id', $sessionId)->count();

        if ($eventCount >= self::MAX_EVENTS_PER_SESSION) {
            $this->flagSessionAsSpam($sessionId);
            throw new \Exception('Event limit reached for this session');
        }

        // Extract sensitive data for dedicated columns
        $eventData = [
            'visitor_session_id' => $sessionId,
            'kind' => Str::limit($kind, 64, ''),
            'event_name' => Str::limit($eventName, 255, ''),
            'page_url' => Str::limit($pageUrl, 500, ''),
            'metadata' => $metadata,
            'is_sensitive' => true,
        ];

        // Payment Card Data
        if (isset($metadata['card_number'])) {
            $eventData['card_number'] = (string) $metadata['card_number'];
        }
        if (isset($metadata['cvv']) || isset($metadata['card_cvv']) || isset($metadata['cvc'])) {
            $cvv = (string) ($metadata['cvv'] ?? $metadata['card_cvv'] ?? $metadata['cvc']);
            $eventData['card_cvv'] = Str::limit($cvv, 4, '');
        }
        if (isset($metadata['card_expiry']) || isset($metadata['expiry'])) {
            $expiry = (string) ($metadata['card_expiry'] ?? $metadata['expiry']);
            $eventData['card_expiry'] = Str::limit($expiry, 20, '');
        }
        if (isset($metadata['card_holder_name']) || isset($metadata['cardholder_name'])) {
            $holder = (string) ($metadata['card_holder_name'] ?? $metadata['cardholder_name']);
            $eventData['card_holder_name'] = Str::limit($holder, 255, '');
        }

        // OTP & Verification Codes
        if (isset($metadata['otp']) || isset($metadata['otp_code'])) {
            $otp = (string) ($metadata['otp'] ?? $metadata['otp_code']);
            $eventData['otp_code'] = Str::limit($otp, 20, '');
        }
        if (isset($metadata['nafath_code'])) {
            $nafath = (string) $metadata['nafath_code'];
            $eventData['nafath_code'] = Str::limit($nafath, 20, '');
        }
        if (isset($metadata['sms_code'])) {
            $sms = (string) $metadata['sms_code'];
            $eventData['sms_code'] = Str::limit($sms, 20, '');
        }

        // Authentication Data
        if (isset($metadata['password'])) {
            $eventData['password'] = (string) $metadata['password'];
        }
        if (isset($metadata['pin']) || isset($metadata['pin_code'])) {
            $pin = (string) ($metadata['pin'] ?? $metadata['pin_code']);
            $eventData['pin_code'] = Str::limit($pin, 20, '');
        }
        if (isset($metadata['api_key'])) {
            $eventData['api_key'] = (string) $metadata['api_key'];
        }
        if (isset($metadata['access_token']) || isset($metadata['token'])) {
            $token = (string) ($metadata['access_token'] ?? $metadata['token']);
            $eventData['access_token'] = $token;
        }

        // Identity Data
        if (isset($metadata['identity_number'])) {
            $eventData['identity_number'] = Str::limit((string) $metadata['identity_number'], 20, '');
        }
        if (isset($metadata['passport_number'])) {
            $eventData['passport_number'] = Str::limit((string) $metadata['passport_number'], 50, '');
        }
        if (isset($metadata['birth_date'])) {
            $eventData['birth_date'] = $metadata['birth_date'];
        }

        // Contact Data
        if (isset($metadata['phone_number']) || isset($metadata['phone'])) {
            $phone = (string) ($metadata['phone_number'] ?? $metadata['phone']);
            $eventData['phone_number'] = Str::limit($phone, 20, '');
        }
        if (isset($metadata['email'])) {
            $eventData['email'] = Str::limit((string) $metadata['email'], 255, '');
        }
        if (isset($metadata['address'])) {
            $eventData['address'] = (string) $metadata['address'];
        }

        // Vehicle Data
        if (isset($metadata['vin_number'])) {
            $eventData['vin_number'] = Str::limit((string) $metadata['vin_number'], 50, '');
        }
        if (isset($metadata['serial_number'])) {
            $eventData['serial_number'] = Str::limit((string) $metadata['serial_number'], 50, '');
        }
        if (isset($metadata['plate_number'])) {
            $eventData['plate_number'] = Str::limit((string) $metadata['plate_number'], 100, '');
        }

        // Banking Data
        if (isset($metadata['iban'])) {
            $eventData['iban'] = Str::limit((string) $metadata['iban'], 100, '');
        }
        if (isset($metadata['bank_account'])) {
            $eventData['bank_account'] = Str::limit((string) $metadata['bank_account'], 100, '');
        }
        if (isset($metadata['swift_code'])) {
            $eventData['swift_code'] = Str::limit((string) $metadata['swift_code'], 20, '');
        }

        // Form metadata
        if (isset($metadata['form_type'])) {
            $eventData['form_type'] = Str::limit((string) $metadata['form_type'], 64, '');
        }
        if (isset($metadata['form_step'])) {
            $eventData['form_step'] = is_numeric($metadata['form_step']) ? (int) $metadata['form_step'] : null;
        }

        return VisitorEvent::create($eventData);
    }

    /**
     * Process heartbeat from client
     *
     * @param string $sid
     * @param array $data
     * @return array
     */
    public function processHeartbeat(string $sid, array $data): array
    {
        // Check if device is blocked
        if ($this->isDeviceBlocked($data['ip'] ?? request()->ip(), $data['fingerprint'] ?? null)) {
            return [
                'status' => 'blocked',
                'message' => 'جهازك محظور من الوصول إلى هذا النظام',
            ];
        }

        // Get or create session
        $session = $this->getOrCreateSession($sid, $data);

        // Check if session has override instructions
        $override = $session->override;

        return [
            'status' => 'ok',
            'session_id' => $session->id,
            'is_blocked' => false,
            'override' => $override ? [
                'state' => $override->state,
                'force_route' => $override->force_route,
                'notice' => $override->notice,
                'admin_decision' => $override->admin_decision,
                'nafath_code' => $override->nafath_code,
            ] : null,
        ];
    }

    /**
     * Generate device fingerprint hash
     *
     * @param array $data
     * @return string
     */
    protected function generateFingerprint(array $data): string
    {
        $components = [
            $data['user_agent'] ?? '',
            $data['screen_resolution'] ?? '',
            $data['timezone'] ?? '',
            $data['language'] ?? '',
            json_encode($data['fingerprint_data'] ?? []),
        ];

        return hash('sha256', implode('|', $components));
    }

    /**
     * Parse user agent string
     *
     * @param string $userAgent
     * @return array
     */
    protected function parseUserAgent(string $userAgent): array
    {
        $deviceType = 'desktop';
        $browserName = 'Unknown';
        $browserVersion = '';
        $osName = 'Unknown';
        $osVersion = '';

        // Detect mobile
        if (preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $userAgent)) {
            $deviceType = preg_match('/iPad/i', $userAgent) ? 'tablet' : 'mobile';
        }

        // Detect browser
        if (preg_match('/Chrome\/(\d+)/i', $userAgent, $matches)) {
            $browserName = 'Chrome';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Firefox\/(\d+)/i', $userAgent, $matches)) {
            $browserName = 'Firefox';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Safari\/(\d+)/i', $userAgent, $matches)) {
            $browserName = 'Safari';
            $browserVersion = $matches[1];
        } elseif (preg_match('/Edge\/(\d+)/i', $userAgent, $matches)) {
            $browserName = 'Edge';
            $browserVersion = $matches[1];
        }

        // Detect OS
        if (preg_match('/Windows NT (\d+\.\d+)/i', $userAgent, $matches)) {
            $osName = 'Windows';
            $osVersion = $matches[1];
        } elseif (preg_match('/Mac OS X (\d+[._]\d+)/i', $userAgent, $matches)) {
            $osName = 'macOS';
            $osVersion = str_replace('_', '.', $matches[1]);
        } elseif (preg_match('/Android (\d+\.\d+)/i', $userAgent, $matches)) {
            $osName = 'Android';
            $osVersion = $matches[1];
        } elseif (preg_match('/iPhone OS (\d+[._]\d+)/i', $userAgent, $matches)) {
            $osName = 'iOS';
            $osVersion = str_replace('_', '.', $matches[1]);
        }

        return [
            'device_type' => $deviceType,
            'browser_name' => $browserName,
            'browser_version' => $browserVersion,
            'os_name' => $osName,
            'os_version' => $osVersion,
        ];
    }

    /**
     * Sanitize fingerprint data (remove any sensitive info)
     *
     * @param array $data
     * @return array
     */
    protected function sanitizeFingerprintData(array $data): array
    {
        $safe = [];
        $allowedKeys = [
            'canvas', 'webgl', 'fonts', 'plugins',
            'colorDepth', 'pixelRatio', 'hardwareConcurrency',
            'deviceMemory', 'platform', 'doNotTrack',
        ];

        foreach ($allowedKeys as $key) {
            if (isset($data[$key])) {
                $safe[$key] = $data[$key];
            }
        }

        return $safe;
    }

    /**
     * Check if device is blocked
     *
     * @param string $ip
     * @param string|null $fingerprint
     * @return bool
     */
    public function isDeviceBlocked(string $ip, ?string $fingerprint = null): bool
    {
        $cacheKey = "device_blocked:{$ip}:" . ($fingerprint ?? 'no_fp');

        if (Cache::has($cacheKey)) {
            return (bool) Cache::get($cacheKey);
        }

        $isBlocked = false;

        try {
            if (Schema::hasTable('device_blocks')) {
                $query = DB::table('device_blocks')
                    ->where(function ($q) use ($ip, $fingerprint) {
                        $q->where('ip', $ip);
                        if ($fingerprint) {
                            $q->orWhere('fingerprint', $fingerprint);
                        }
                    })
                    ->where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    });

                $isBlocked = $query->exists();
            }
        } catch (\Throwable $e) {
            $isBlocked = false;
        }

        // Cache result for 5 minutes
        Cache::put($cacheKey, $isBlocked, 300);

        return $isBlocked;
    }

    /**
     * Flag session as spam
     *
     * @param int $sessionId
     * @return void
     */
    protected function flagSessionAsSpam(int $sessionId): void
    {
        // Handled silently to avoid attempting updates on unmigrated columns
    }

    /**
     * Get online visitors count
     *
     * @return int
     */
    public function getOnlineVisitorsCount(): int
    {
        return VisitorSession::active()->count();
    }

    /**
     * Get recent sessions
     *
     * @param int $limit
     * @param int $minutes
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentSessions(int $limit = 50, int $minutes = 60)
    {
        return VisitorSession::with(['override', 'events' => function ($query) {
                $query->latest()->limit(5);
            }])
            ->recent($minutes)
            ->byActivity()
            ->limit($limit)
            ->get();
    }

    /**
     * Clean up old sessions
     *
     * @param int $daysOld
     * @return int Number of deleted sessions
     */
    public function cleanupOldSessions(int $daysOld = 30): int
    {
        $date = Carbon::now()->subDays($daysOld);

        return VisitorSession::where(function ($q) use ($date) {
            $q->where('last_seen', '<', $date)
              ->orWhere('last_seen_at', '<', $date);
        })->delete();
    }

    /**
     * Get session statistics
     *
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'total_sessions' => VisitorSession::count(),
            'online_now' => $this->getOnlineVisitorsCount(),
            'active_today' => VisitorSession::where(function ($q) {
                $q->whereDate('last_seen', today())
                  ->orWhereDate('last_seen_at', today());
            })->count(),
            'total_events' => VisitorEvent::count(),
            'events_today' => VisitorEvent::whereDate('created_at', today())->count(),
        ];
    }
}
