<?php

namespace App\Http\Middleware;

use App\Services\AuditLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records every dashboard action (allowed or denied) in admin_action_logs.
 * Runs before the permission check so denied attempts (403) are logged too.
 * Only non-secret identifiers are stored; codes, card data and passwords are never read.
 */
class AuditDashboardAction
{
    private const SAFE_INPUT = ['visitor_id', 'client_id', 'end_point', 'action'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $status = $response->getStatusCode();
            $outcome = match (true) {
                $status >= 200 && $status < 300 => 'success',
                $status === 401, $status === 403 => 'denied',
                $status === 422 => 'invalid',
                default => 'failure',
            };

            $details = array_filter($request->only(self::SAFE_INPUT), fn ($v) => $v !== null);
            if (is_array($request->input('visitor_ids'))) {
                $details['visitor_ids_count'] = count($request->input('visitor_ids'));
            }
            $details['http_status'] = $status;
            $details['route'] = $request->route()?->getName();

            $visitorId = $request->input('visitor_id');

            AuditLogger::log(
                $this->actionName($request),
                $details,
                is_numeric($visitorId) ? (int) $visitorId : null,
                null,
                $outcome
            );
        } catch (\Throwable $e) {
            // Auditing must never break the admin action itself.
        }

        return $response;
    }

    private function actionName(Request $request): string
    {
        $name = (string) ($request->route()?->getName() ?? $request->path());
        return strtoupper(str_replace(['dashboard.', '-', '.'], ['', '_', '_'], $name));
    }
}
