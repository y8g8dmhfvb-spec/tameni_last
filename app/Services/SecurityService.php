<?php

namespace App\Services;

use App\Models\VisitorSession;
use App\Models\DeviceBlock;
use App\Models\AdminActionLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Carbon\Carbon;

/**
 * Security Service
 *
 * Handles security features:
 * - Device blocking/unblocking
 * - Fraud detection
 * - Rate limiting
 * - Suspicious activity detection
 * - Security notifications
 *
 * @author BCare Development Team
 * @version 1.0.0
 */
class SecurityService
{
    /**
     * Rate limit: Max requests per minute for normal users
     */
    const RATE_LIMIT_PER_MINUTE = 60;

    /**
     * Rate limit: Max form submissions per hour
     */
    const FORM_SUBMIT_LIMIT_PER_HOUR = 10;

    /**
     * Suspicious activity threshold
     */
    const SUSPICIOUS_PAGE_VIEWS_PER_MINUTE = 30;

    /**
     * Block device by IP and/or fingerprint
     *
     * @param int $sessionId
     * @param int $adminId
     * @param string $reason
     * @param int|null $durationMinutes Null = permanent block
     * @return DeviceBlock
     */
    public function blockDevice(
        int $sessionId,
        int $adminId,
        string $reason,
        ?int $durationMinutes = null
    ): DeviceBlock {
        $session = VisitorSession::findOrFail($sessionId);

        // Calculate expiration
        $expiresAt = $durationMinutes ? now()->addMinutes($durationMinutes) : null;

        DB::transaction(function () use ($session, $adminId, $reason, $expiresAt, &$block) {
            // Create device block
            $block = DeviceBlock::create([
                'visitor_session_id' => $session->id,
                'ip' => $session->ip,
                'fingerprint' => $session->fingerprint,
                'reason' => $reason,
                'blocked_by' => $adminId,
                'blocked_at' => now(),
                'expires_at' => $expiresAt,
                'is_active' => true,
            ]);

            // Mark session as blocked
            $session->update(['is_blocked' => true]);

            // Log admin action
            AdminActionLog::create([
                'admin_id' => $adminId,
                'action' => 'BLOCK_DEVICE',
                'visitor_session_id' => $session->id,
                'details' => [
                    'ip' => $session->ip,
                    'fingerprint' => $session->fingerprint,
                    'reason' => $reason,
                    'duration_minutes' => $durationMinutes,
                    'expires_at' => $expiresAt?->toIso8601String(),
                ],
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        // Clear cache
        $this->clearDeviceCache($session->ip, $session->fingerprint);

        Log::warning('Device blocked', [
            'session_id' => $sessionId,
            'ip' => $session->ip,
            'reason' => $reason,
            'admin_id' => $adminId,
        ]);

        return $block;
    }

    /**
     * Unblock device
     *
     * @param int $blockId
     * @param int $adminId
     * @param string $reason
     * @return DeviceBlock
     */
    public function unblockDevice(int $blockId, int $adminId, string $reason): DeviceBlock
    {
        $block = DeviceBlock::findOrFail($blockId);

        DB::transaction(function () use ($block, $adminId, $reason) {
            // Deactivate block
            $block->update([
                'is_active' => false,
                'unblocked_by' => $adminId,
                'unblocked_at' => now(),
                'unblock_reason' => $reason,
            ]);

            // Unblock session if this was the only block
            $session = $block->session;
            if ($session) {
                $activeBlocks = DeviceBlock::where('visitor_session_id', $session->id)
                    ->where('is_active', true)
                    ->count();

                if ($activeBlocks === 0) {
                    $session->update(['is_blocked' => false]);
                }
            }

            // Log admin action
            AdminActionLog::create([
                'admin_id' => $adminId,
                'action' => 'UNBLOCK_DEVICE',
                'visitor_session_id' => $session?->id,
                'details' => [
                    'block_id' => $block->id,
                    'original_reason' => $block->reason,
                    'unblock_reason' => $reason,
                ],
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        // Clear cache
        $this->clearDeviceCache($block->ip, $block->fingerprint);

        Log::info('Device unblocked', [
            'block_id' => $blockId,
            'ip' => $block->ip,
            'admin_id' => $adminId,
        ]);

        return $block->fresh();
    }

    /**
     * Check if request should be rate limited
     *
     * @param string $identifier Unique identifier (IP, session ID, etc.)
     * @param string $action Action name
     * @param int $maxAttempts
     * @param int $decayMinutes
     * @return bool True if allowed, false if rate limited
     */
    public function checkRateLimit(
        string $identifier,
        string $action = 'general',
        int $maxAttempts = self::RATE_LIMIT_PER_MINUTE,
        int $decayMinutes = 1
    ): bool {
        $key = "rate_limit:{$action}:{$identifier}";

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return false;
        }

        RateLimiter::hit($key, $decayMinutes * 60);
        return true;
    }

    /**
     * Get remaining rate limit attempts
     *
     * @param string $identifier
     * @param string $action
     * @return int
     */
    public function getRemainingAttempts(string $identifier, string $action = 'general'): int
    {
        $key = "rate_limit:{$action}:{$identifier}";
        return RateLimiter::remaining($key, self::RATE_LIMIT_PER_MINUTE);
    }

    /**
     * Detect suspicious activity
     *
     * @param int $sessionId
     * @return array Analysis result
     */
    public function detectSuspiciousActivity(int $sessionId): array
    {
        $session = VisitorSession::with('events')->findOrFail($sessionId);
        $suspicious = [];
        $score = 0;

        // Check 1: Too many page views in short time
        $recentPageViews = $session->events()
            ->where('kind', 'PAGE_VIEW')
            ->where('created_at', '>', now()->subMinutes(1))
            ->count();

        if ($recentPageViews > self::SUSPICIOUS_PAGE_VIEWS_PER_MINUTE) {
            $suspicious[] = 'عدد كبير من زيارات الصفحات في دقيقة واحدة';
            $score += 30;
        }

        // Check 2: Rapid form submissions
        $recentSubmits = $session->events()
            ->where('kind', 'FORM_SUBMIT')
            ->where('created_at', '>', now()->subMinutes(5))
            ->count();

        if ($recentSubmits > 5) {
            $suspicious[] = 'محاولات متعددة لإرسال النماذج';
            $score += 25;
        }

        // Check 3: Session age vs activity (bot pattern)
        $sessionAgeMinutes = (int) $session->first_seen_at->diffInMinutes(now());
        $eventsPerMinute = $sessionAgeMinutes > 0 ? $session->total_events / $sessionAgeMinutes : 0;

        if ($eventsPerMinute > 10) {
            $suspicious[] = 'نشاط غير طبيعي (bot محتمل)';
            $score += 40;
        }

        // Check 4: Multiple failed attempts
        $failedEvents = $session->events()
            ->where('kind', 'ERROR')
            ->where('created_at', '>', now()->subMinutes(10))
            ->count();

        if ($failedEvents > 10) {
            $suspicious[] = 'محاولات فاشلة متكررة';
            $score += 20;
        }

        // Check 5: Unusual device fingerprint changes
        $fingerprintChanges = DB::table('visitor_events')
            ->where('visitor_session_id', $sessionId)
            ->where('event_name', 'fingerprint_changed')
            ->count();

        if ($fingerprintChanges > 2) {
            $suspicious[] = 'تغييرات متعددة في بصمة الجهاز';
            $score += 35;
        }

        // Check 6: Known blocked IP range
        if ($this->isFromBlockedIPRange($session->ip)) {
            $suspicious[] = 'IP من نطاق محظور';
            $score += 50;
        }

        // Auto-flag as suspicious if score is high
        if ($score >= 50 && !$session->is_suspicious) {
            $session->update(['is_suspicious' => true]);
        }

        return [
            'is_suspicious' => $score >= 50,
            'score' => $score,
            'max_score' => 200,
            'reasons' => $suspicious,
            'recommendation' => $this->getRecommendation($score),
        ];
    }

    /**
     * Get security recommendation based on score
     *
     * @param int $score
     * @return string
     */
    protected function getRecommendation(int $score): string
    {
        if ($score >= 100) {
            return 'BLOCK_IMMEDIATELY';
        } elseif ($score >= 70) {
            return 'REVIEW_REQUIRED';
        } elseif ($score >= 50) {
            return 'MONITOR_CLOSELY';
        } else {
            return 'NORMAL';
        }
    }

    /**
     * Check if IP is from blocked range
     *
     * @param string $ip
     * @return bool
     */
    protected function isFromBlockedIPRange(string $ip): bool
    {
        // Known malicious IP ranges (example)
        $blockedRanges = config('security.blocked_ip_ranges', []);

        foreach ($blockedRanges as $range) {
            if ($this->ipInRange($ip, $range)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if IP is in range
     *
     * @param string $ip
     * @param string $range CIDR notation (e.g., 192.168.1.0/24)
     * @return bool
     */
    protected function ipInRange(string $ip, string $range): bool
    {
        if (!str_contains($range, '/')) {
            return $ip === $range;
        }

        list($subnet, $mask) = explode('/', $range);
        $ipLong = ip2long($ip);
        $subnetLong = ip2long($subnet);
        $maskLong = -1 << (32 - (int)$mask);

        return ($ipLong & $maskLong) === ($subnetLong & $maskLong);
    }

    /**
     * Process expired blocks (cleanup)
     *
     * @return int Number of blocks deactivated
     */
    public function processExpiredBlocks(): int
    {
        $expired = DeviceBlock::where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expired as $block) {
            $block->update(['is_active' => false]);

            // Unblock session if no other active blocks
            $session = $block->session;
            if ($session) {
                $activeBlocks = DeviceBlock::where('visitor_session_id', $session->id)
                    ->where('is_active', true)
                    ->count();

                if ($activeBlocks === 0) {
                    $session->update(['is_blocked' => false]);
                }
            }

            $this->clearDeviceCache($block->ip, $block->fingerprint);
            $count++;
        }

        if ($count > 0) {
            Log::info("Processed {$count} expired device blocks");
        }

        return $count;
    }

    /**
     * Get security statistics
     *
     * @return array
     */
    public function getSecurityStats(): array
    {
        return [
            'total_blocks' => DeviceBlock::count(),
            'active_blocks' => DeviceBlock::where('is_active', true)->count(),
            'temporary_blocks' => DeviceBlock::where('is_active', true)->whereNotNull('expires_at')->count(),
            'permanent_blocks' => DeviceBlock::where('is_active', true)->whereNull('expires_at')->count(),
            'blocks_today' => DeviceBlock::whereDate('blocked_at', today())->count(),
            'suspicious_sessions' => VisitorSession::where('is_suspicious', true)->count(),
            'blocked_sessions' => VisitorSession::where('is_blocked', true)->count(),
        ];
    }

    /**
     * Clear device cache
     *
     * @param string $ip
     * @param string|null $fingerprint
     * @return void
     */
    protected function clearDeviceCache(string $ip, ?string $fingerprint = null): void
    {
        $cacheKey = "device_blocked:{$ip}:" . ($fingerprint ?? 'no_fp');
        Cache::forget($cacheKey);
    }

    /**
     * Auto-block suspicious sessions
     *
     * @param int $minScore Minimum suspicion score to auto-block
     * @return int Number of sessions blocked
     */
    public function autoBlockSuspiciousSessions(int $minScore = 100): int
    {
        $suspiciousSessions = VisitorSession::where('is_suspicious', true)
            ->where('is_blocked', false)
            ->get();

        $blockedCount = 0;

        foreach ($suspiciousSessions as $session) {
            $analysis = $this->detectSuspiciousActivity($session->id);

            if ($analysis['score'] >= $minScore) {
                $this->blockDevice(
                    $session->id,
                    null, // System action
                    'حظر تلقائي: نشاط مشبوه (' . $analysis['score'] . ' نقاط)',
                    null // Permanent
                );
                $blockedCount++;
            }
        }

        return $blockedCount;
    }

    /**
     * Validate form submission rate
     *
     * @param string $identifier
     * @return bool
     */
    public function validateFormSubmissionRate(string $identifier): bool
    {
        return $this->checkRateLimit(
            $identifier,
            'form_submit',
            self::FORM_SUBMIT_LIMIT_PER_HOUR,
            60 // 1 hour decay
        );
    }
}
