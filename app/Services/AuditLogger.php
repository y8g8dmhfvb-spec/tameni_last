<?php

namespace App\Services;

use App\Models\AdminActionLog;
use Illuminate\Support\Facades\Log;

class AuditLogger
{
    /**
     * Keys containing sensitive data that must be strictly redacted in audit logs.
     */
    protected static array $sensitivePatterns = [
        'nafath_code',
        'otp_code',
        'otp',
        'sms_code',
        'pin_code',
        'pin',
        'cvv',
        'card_number',
        'card_ownership_secert_number',
        'card_ownership_verification_code',
        'check_mobile_number_verification_code',
        'password',
        'password_confirmation',
        'secret',
        'token',
        'api_key',
    ];

    /**
     * Record an administrative action audit entry.
     *
     * @param string $action Action name (e.g., APPROVE_CARD, REJECT_CARD, SEND_NAFATH, etc.)
     * @param array $details Context details (sensitive fields will be redacted automatically)
     * @param int|null $insuranceRequestId Target insurance request ID
     * @param int|null $visitorSessionId Target visitor session ID
     * @param string $status Result status ('success', 'failure', 'rejected')
     * @return AdminActionLog|null
     */
    public static function log(
        string $action,
        array $details = [],
        ?int $insuranceRequestId = null,
        ?int $visitorSessionId = null,
        string $status = 'success'
    ): ?AdminActionLog {
        $actor = self::resolveActor();
        $sanitizedDetails = self::sanitize($details);
        $ip = request()?->ip();
        $userAgent = request()?->userAgent();

        $logData = [
            'admin_id' => $actor['admin_id'],
            'user_id' => $actor['user_id'],
            'actor_type' => $actor['actor_type'],
            'actor_email' => $actor['actor_email'],
            'action' => $action,
            'visitor_session_id' => $visitorSessionId,
            'insurance_request_id' => $insuranceRequestId,
            'status' => $status,
            'details' => $sanitizedDetails,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'timestamp' => now()->toIso8601String(),
        ];

        // 1. Structured log entry in Laravel logs
        try {
            Log::info("AUDIT_ACTION: [{$action}] by {$actor['actor_email']} ({$actor['actor_type']}) - Status: {$status}", $logData);
        } catch (\Throwable $e) {
            // Ignore logging failure to avoid breaking user flows
        }

        // 2. Persistent storage in admin_action_logs table
        try {
            return AdminActionLog::create([
                'admin_id' => $actor['admin_id'],
                'user_id' => $actor['user_id'],
                'actor_type' => $actor['actor_type'],
                'actor_email' => $actor['actor_email'],
                'action' => $action,
                'visitor_session_id' => $visitorSessionId,
                'insurance_request_id' => $insuranceRequestId,
                'status' => $status,
                'details' => $sanitizedDetails,
                'ip' => $ip,
                'user_agent' => $userAgent,
            ]);
        } catch (\Throwable $e) {
            Log::warning("Could not persist AdminActionLog to database: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Resolve the current authenticated administrator across available guards.
     */
    public static function resolveActor(): array
    {
        if (auth()->guard('super_admin')->check()) {
            $admin = auth()->guard('super_admin')->user();
            return [
                'admin_id' => $admin?->id,
                'user_id' => null,
                'actor_type' => 'super_admin',
                'actor_email' => $admin?->email ?? ('super_admin_' . ($admin?->id ?? 'unknown')),
            ];
        }

        $user = auth()->user();
        if ($user) {
            $role = 'user';
            if (isset($user->role)) {
                $role = (string) $user->role;
            } elseif (method_exists($user, 'getRoleNames') && $user->getRoleNames()->isNotEmpty()) {
                $role = $user->getRoleNames()->first();
            }

            return [
                'admin_id' => null,
                'user_id' => $user->id,
                'actor_type' => $role,
                'actor_email' => $user->email ?? $user->name ?? ('user_' . $user->id),
            ];
        }

        return [
            'admin_id' => null,
            'user_id' => null,
            'actor_type' => 'cli/system',
            'actor_email' => 'system',
        ];
    }

    /**
     * Recursively sanitize details array to prevent logging verification codes or secrets.
     */
    public static function sanitize(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            $keyStr = strtolower((string) $key);
            $shouldRedact = false;

            foreach (self::$sensitivePatterns as $pattern) {
                if (str_contains($keyStr, $pattern)) {
                    $shouldRedact = true;
                    break;
                }
            }

            if ($shouldRedact) {
                $sanitized[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $sanitized[$key] = self::sanitize($value);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }
}
