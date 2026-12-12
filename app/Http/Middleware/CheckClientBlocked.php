<?php

namespace App\Http\Middleware;

use App\Models\Client;
use Closure;
use Illuminate\Http\Request;

/**
 * فحص حالة حظر العميل — إذا كان محظورًا يتم طرده فورًا
 *
 * يعمل بطريقتين:
 * 1. من الجلسة (current_client_id) — لخطوات التسجيل
 * 2. من route parameter (id) — للوصول المباشر للروابط
 *
 * عند الحظر: يمسح الجلسة بالكامل ويعيد التوجيه للصفحة الرئيسية
 */
class CheckClientBlocked
{
    public function handle(Request $request, Closure $next)
    {
        // Try session first (IDOR-safe), then fall back to route param
        $clientId = session('current_client_id') ?? $request->route('id');

        if (!$clientId) {
            return $next($request);
        }

        $isBlocked = Client::where('id', $clientId)
            ->where('blocked', 1)
            ->exists();

        if ($isBlocked) {
            // Destroy the entire session — kick the client out
            session()->flush();
            session()->invalidate();
            session()->regenerateToken();

            // AJAX polling and the SSE stream cannot follow a redirect to an HTML page:
            // answer with a status the page script turns into leaving the flow.
            if ($request->expectsJson() || $request->ajax() || str_contains((string) $request->header('Accept'), 'text/event-stream')) {
                return response()->json([
                    'status' => 4,
                    'blocked' => true,
                    'redirect_url' => route('landing'),
                ], 423);
            }

            return redirect()
                ->route('landing')
                ->with('blocked', 'تم إيقاف حسابك. يرجى التواصل مع الدعم الفني.');
        }

        return $next($request);
    }
}
