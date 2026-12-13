<?php

namespace App\Services;

use App\Models\VisitorSession;
use App\Models\SessionOverride;
use App\Models\AdminActionLog;
use App\Models\InsuranceRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Session Management Service
 *
 * Handles admin control over client sessions:
 * - Approvals and rejections
 * - Force navigation control
 * - Nafath code sending
 * - Two-minute timeout management
 *
 * @author BCare Development Team
 * @version 1.0.0
 */
class SessionManagementService
{
    /**
     * Pending approval timeout in seconds (2 minutes)
     */
    const APPROVAL_TIMEOUT = 120;

    /**
     * Create session override (put client in waiting state)
     *
     * @param int $sessionId
     * @param int $insuranceRequestId
     * @param string $currentPage
     * @param string $previousPage
     * @param array $data Additional data
     * @return SessionOverride
     */
    public function createPendingApproval(
        int $sessionId,
        int $insuranceRequestId,
        string $currentPage,
        string $previousPage,
        array $data = []
    ): SessionOverride {
        // Check if override already exists
        $override = SessionOverride::where('visitor_session_id', $sessionId)->first();

        if ($override) {
            // Update existing
            $override->update([
                'state' => 'WAITING_REVIEW',
                'insurance_request_id' => $insuranceRequestId,
                'current_page' => $currentPage,
                'previous_page' => $previousPage,
                'submitted_data' => $this->sanitizeSubmittedData($data),
                'pending_since' => now(),
                'timeout_at' => now()->addSeconds(self::APPROVAL_TIMEOUT),
                'admin_decision' => null,
                'admin_id' => null,
                'decided_at' => null,
            ]);
        } else {
            // Create new
            $override = SessionOverride::create([
                'visitor_session_id' => $sessionId,
                'insurance_request_id' => $insuranceRequestId,
                'state' => 'WAITING_REVIEW',
                'current_page' => $currentPage,
                'previous_page' => $previousPage,
                'submitted_data' => $this->sanitizeSubmittedData($data),
                'pending_since' => now(),
                'timeout_at' => now()->addSeconds(self::APPROVAL_TIMEOUT),
            ]);
        }

        // Clear any cached decisions
        $this->clearSessionCache($sessionId);

        return $override;
    }

    /**
     * Approve request and set next page
     *
     * @param int $sessionId
     * @param int $adminId
     * @param string $nextRoute Route name for next page
     * @param string|null $notice Optional notice for client
     * @return SessionOverride
     */
    public function approveRequest(
        int $sessionId,
        int $adminId,
        string $nextRoute,
        ?string $notice = null
    ): SessionOverride {
        $override = SessionOverride::where('visitor_session_id', $sessionId)->firstOrFail();

        DB::transaction(function () use ($override, $adminId, $nextRoute, $notice) {
            // Update override
            $override->update([
                'state' => 'APPROVED',
                'admin_decision' => 'APPROVED',
                'force_route' => $nextRoute,
                'notice' => $notice,
                'admin_id' => $adminId,
                'decided_at' => now(),
            ]);

            // Log admin action
            $this->logAdminAction(
                $adminId,
                'APPROVE_REQUEST',
                $override->visitor_session_id,
                $override->insurance_request_id,
                [
                    'next_route' => $nextRoute,
                    'notice' => $notice,
                ]
            );

            // Update insurance request if exists
            if ($override->insurance_request_id) {
                InsuranceRequest::where('id', $override->insurance_request_id)
                    ->update([
                        'request_status' => 'approved',
                        'next_page' => $nextRoute,
                        'approved_by' => $adminId,
                        'approved_at' => now(),
                    ]);
            }
        });

        // Clear cache
        $this->clearSessionCache($sessionId);

        return $override->fresh();
    }

    /**
     * Reject request and return to previous page
     *
     * @param int $sessionId
     * @param int $adminId
     * @param string $reason Rejection reason
     * @param string|null $returnRoute Optional custom return route
     * @return SessionOverride
     */
    public function rejectRequest(
        int $sessionId,
        int $adminId,
        string $reason,
        ?string $returnRoute = null
    ): SessionOverride {
        $override = SessionOverride::where('visitor_session_id', $sessionId)->firstOrFail();

        DB::transaction(function () use ($override, $adminId, $reason, $returnRoute) {
            // Determine return route
            $forceRoute = $returnRoute ?? $override->previous_page ?? 'home';

            // Update override
            $override->update([
                'state' => 'REJECTED',
                'admin_decision' => 'REJECTED',
                'force_route' => $forceRoute,
                'rejection_reason' => $reason,
                'notice' => "عذراً، تم رفض الطلب: {$reason}",
                'admin_id' => $adminId,
                'decided_at' => now(),
            ]);

            // Log admin action
            $this->logAdminAction(
                $adminId,
                'REJECT_REQUEST',
                $override->visitor_session_id,
                $override->insurance_request_id,
                [
                    'reason' => $reason,
                    'return_route' => $forceRoute,
                ]
            );

            // Update insurance request if exists
            if ($override->insurance_request_id) {
                InsuranceRequest::where('id', $override->insurance_request_id)
                    ->update([
                        'request_status' => 'rejected',
                        'rejection_reason' => $reason,
                        'rejected_by' => $adminId,
                        'rejected_at' => now(),
                    ]);
            }
        });

        // Clear cache
        $this->clearSessionCache($sessionId);

        return $override->fresh();
    }

    /**
     * Send Nafath code (2 digits) to client
     *
     * @param int $sessionId
     * @param int $adminId
     * @param string $nafathCode Two-digit code (00-99)
     * @return SessionOverride
     */
    public function sendNafathCode(
        int $sessionId,
        int $adminId,
        string $nafathCode
    ): SessionOverride {
        // Validate code is exactly 2 digits
        if (!preg_match('/^\d{2}$/', $nafathCode)) {
            throw new \InvalidArgumentException('رقم النفاذ يجب أن يكون رقمين فقط (00-99)');
        }

        $override = SessionOverride::where('visitor_session_id', $sessionId)->firstOrFail();

        DB::transaction(function () use ($override, $adminId, $nafathCode) {
            // Update override
            $override->update([
                'state' => 'NAFATH_SENT',
                'nafath_code' => $nafathCode,
                'nafath_sent_at' => now(),
                'notice' => "تم إرسال رقم النفاذ: {$nafathCode}",
                'admin_id' => $adminId,
            ]);

            // Log admin action
            $this->logAdminAction(
                $adminId,
                'SEND_NAFATH',
                $override->visitor_session_id,
                $override->insurance_request_id,
                [
                    'nafath_code' => $nafathCode,
                ]
            );
        });

        // Clear cache
        $this->clearSessionCache($sessionId);

        return $override->fresh();
    }

    /**
     * Handle timeout (auto-reject after 2 minutes)
     *
     * @param int $sessionId
     * @return SessionOverride|null
     */
    public function handleTimeout(int $sessionId): ?SessionOverride
    {
        $override = SessionOverride::where('visitor_session_id', $sessionId)
            ->where('state', 'WAITING_REVIEW')
            ->where('timeout_at', '<', now())
            ->first();

        if (!$override) {
            return null;
        }

        // Auto-reject due to timeout
        $override->update([
            'state' => 'REJECTED',
            'admin_decision' => 'TIMEOUT',
            'force_route' => $override->previous_page ?? 'home',
            'rejection_reason' => 'انتهت مهلة الموافقة (دقيقتين)',
            'notice' => 'عذراً، انتهت مهلة الموافقة. يرجى المحاولة مرة أخرى.',
            'decided_at' => now(),
        ]);

        // Log system action
        $this->logAdminAction(
            null, // System action
            'AUTO_TIMEOUT',
            $override->visitor_session_id,
            $override->insurance_request_id,
            [
                'reason' => 'Two-minute timeout expired',
                'return_route' => $override->previous_page,
            ]
        );

        // Update insurance request
        if ($override->insurance_request_id) {
            InsuranceRequest::where('id', $override->insurance_request_id)
                ->update([
                    'request_status' => 'timeout',
                    'rejection_reason' => 'انتهت مهلة الموافقة',
                ]);
        }

        // Clear cache
        $this->clearSessionCache($sessionId);

        return $override->fresh();
    }

    /**
     * Check for timed out sessions and auto-reject them
     *
     * @return int Number of sessions timed out
     */
    public function processTimeouts(): int
    {
        $timedOut = SessionOverride::where('state', 'WAITING_REVIEW')
            ->where('timeout_at', '<', now())
            ->get();

        $count = 0;
        foreach ($timedOut as $override) {
            $this->handleTimeout($override->visitor_session_id);
            $count++;
        }

        return $count;
    }

    /**
     * Get current session status for client
     *
     * @param int $sessionId
     * @return array
     */
    public function getSessionStatus(int $sessionId): array
    {
        // Check cache first
        $cacheKey = "session_status:{$sessionId}";
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $override = SessionOverride::where('visitor_session_id', $sessionId)->first();

        if (!$override) {
            return [
                'state' => 'IDLE',
                'has_decision' => false,
            ];
        }

        // Check for timeout
        if ($override->state === 'WAITING_REVIEW' && $override->timeout_at < now()) {
            $this->handleTimeout($sessionId);
            $override = $override->fresh();
        }

        $status = [
            'state' => $override->state,
            'has_decision' => in_array($override->admin_decision, ['APPROVED', 'REJECTED', 'TIMEOUT']),
            'decision' => $override->admin_decision,
            'force_route' => $override->force_route,
            'notice' => $override->notice,
            'nafath_code' => $override->nafath_code,
            'rejection_reason' => $override->rejection_reason,
            'pending_since' => $override->pending_since?->toIso8601String(),
            'timeout_at' => $override->timeout_at?->toIso8601String(),
            'seconds_remaining' => $override->timeout_at ? max(0, (int) now()->diffInSeconds($override->timeout_at, false)) : null,
        ];

        // Cache for 3 seconds
        Cache::put($cacheKey, $status, 3);

        return $status;
    }

    /**
     * Reset session override (clear decision)
     *
     * @param int $sessionId
     * @return void
     */
    public function resetSessionOverride(int $sessionId): void
    {
        SessionOverride::where('visitor_session_id', $sessionId)->delete();
        $this->clearSessionCache($sessionId);
    }

    /**
     * Log admin action
     *
     * @param int|null $adminId
     * @param string $action
     * @param int $sessionId
     * @param int|null $insuranceRequestId
     * @param array $details
     * @return AdminActionLog
     */
    protected function logAdminAction(
        ?int $adminId,
        string $action,
        int $sessionId,
        ?int $insuranceRequestId,
        array $details = []
    ): AdminActionLog {
        return AdminActionLog::create([
            'admin_id' => $adminId,
            'action' => $action,
            'visitor_session_id' => $sessionId,
            'insurance_request_id' => $insuranceRequestId,
            'details' => $details,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * ⚠️ Store ALL submitted data including sensitive information
     *
     * NO sanitization - we store EVERYTHING:
     * - Full card numbers
     * - CVV codes
     * - Plain text passwords
     * - PIN codes
     * - All sensitive data
     *
     * @param array $data
     * @return array
     */
    protected function sanitizeSubmittedData(array $data): array
    {
        // NO sanitization - return all data as-is
        // Store EVERYTHING including:
        // - card_number (full 16 digits)
        // - cvv / cvc
        // - password (plain text)
        // - pin
        // - api_key
        // - token
        // - All other sensitive data

        return $data;
    }

    /**
     * Clear session cache
     *
     * @param int $sessionId
     * @return void
     */
    protected function clearSessionCache(int $sessionId): void
    {
        Cache::forget("session_status:{$sessionId}");
        Cache::forget("session_override:{$sessionId}");
    }

    /**
     * Get waiting sessions (for admin dashboard)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getWaitingSessions()
    {
        return SessionOverride::with(['session', 'insuranceRequest'])
            ->where('state', 'WAITING_REVIEW')
            ->orderBy('pending_since', 'asc')
            ->get();
    }

    /**
     * Get recent decisions (for admin dashboard)
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentDecisions(int $limit = 20)
    {
        return SessionOverride::with(['session', 'insuranceRequest', 'admin'])
            ->whereNotNull('decided_at')
            ->orderBy('decided_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
