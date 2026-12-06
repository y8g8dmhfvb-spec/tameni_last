<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * يمنع الجلسات التي صنّفها reCAPTCHA v3 كبوت من إرسال أي طلبات (POST/PUT/PATCH/DELETE)
 * طوال مدة الحظر المؤقت. التصفح العادي (GET) يبقى متاحاً حتى لا يُحرم مستخدم حقيقي من الموقع،
 * وأي تحقق ناجح لاحق في صفحة جديدة يرفع الحظر تلقائياً.
 */
class BlockRecaptchaBots
{
    public const SESSION_KEY = 'recaptcha_bot_until';
    public const BLOCK_MINUTES = 30;

    public function handle(Request $request, Closure $next): Response
    {
        if (!config('services.recaptcha.enabled', true) || empty(config('services.recaptcha.secret_key'))) {
            return $next($request);
        }

        if ($request->isMethodSafe() || $request->routeIs('recaptcha.page-verify') || !$request->hasSession()) {
            return $next($request);
        }

        $until = (int) $request->session()->get(self::SESSION_KEY, 0);

        if ($until === 0) {
            return $next($request);
        }

        if ($until < now()->timestamp) {
            $request->session()->forget(self::SESSION_KEY);
            return $next($request);
        }

        $message = app()->getLocale() === 'ar'
            ? 'تم حظر الطلب بسبب نشاط غير اعتيادي. يرجى تحديث الصفحة والمحاولة لاحقاً.'
            : 'Request blocked due to suspicious activity. Please refresh and try again later.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }

        abort(403, $message);
    }
}
