<?php

namespace App\Http\Controllers;

use App\Http\Middleware\BlockRecaptchaBots;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * التحقق الخلفي من reCAPTCHA v3 عند تحميل الصفحات.
 * إذا كانت النتيجة منخفضة تُعلَّم الجلسة كبوت مؤقتاً، ويقوم BlockRecaptchaBots بمنع طلباتها.
 */
class RecaptchaPageVerifyController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = config('services.recaptcha.secret_key');

        if (!config('services.recaptcha.enabled', true) || empty($secret)) {
            return response()->json(['ok' => true, 'skipped' => true]);
        }

        $token = $request->input('token');
        if (empty($token) || !is_string($token)) {
            return response()->json(['ok' => false], 422);
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);
            $body = $response->json() ?? [];
        } catch (\Throwable $e) {
            // تعذر الوصول لخوادم Google: لا نحظر الزائر بسبب عطل خارجي
            Log::warning('reCAPTCHA page verify unreachable: ' . $e->getMessage());
            return response()->json(['ok' => true, 'skipped' => true]);
        }

        $score = (float) ($body['score'] ?? 0);
        $minScore = (float) config('services.recaptcha.min_score', 0.5);
        $actionOk = ($body['action'] ?? null) === 'page_view';
        $passed = $response->successful() && !empty($body['success']) && $actionOk && $score >= $minScore;

        if ($passed) {
            $request->session()->forget(BlockRecaptchaBots::SESSION_KEY);
            return response()->json(['ok' => true]);
        }

        $request->session()->put(BlockRecaptchaBots::SESSION_KEY, now()->addMinutes(BlockRecaptchaBots::BLOCK_MINUTES)->timestamp);

        Log::warning('reCAPTCHA page check flagged session as bot', [
            'ip' => $request->ip(),
            'path' => $request->input('path'),
            'score' => $score,
            'action' => $body['action'] ?? null,
            'errors' => $body['error-codes'] ?? null,
        ]);

        return response()->json(['ok' => false]);
    }
}
