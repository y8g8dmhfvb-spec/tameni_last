<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * التحقق من رمز Google reCAPTCHA v3
 */
class RecaptchaV3Rule implements ValidationRule
{
    protected ?string $expectedAction;
    protected float $minScore;

    public function __construct(?string $expectedAction = null, ?float $minScore = null)
    {
        $this->expectedAction = $expectedAction;
        $this->minScore = $minScore ?? (float) config('services.recaptcha.min_score', 0.5);
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // إذا تم تعطيل reCAPTCHA في الإعدادات يتم التجاوز تلقائياً
        if (!config('services.recaptcha.enabled', true)) {
            return;
        }

        $secret = config('services.recaptcha.secret_key');

        if (empty($secret)) {
            Log::warning('reCAPTCHA secret key is not configured.');
            return;
        }

        if (empty($value) || !is_string($value)) {
            $fail(app()->getLocale() === 'ar'
                ? 'فشل التحقق الأمني (reCAPTCHA مطلوب).'
                : 'Security verification failed (reCAPTCHA token missing).');
            return;
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

            $body = $response->json();

            if (!$response->successful() || empty($body['success'])) {
                Log::warning('reCAPTCHA verification failed', ['response' => $body]);
                $fail(app()->getLocale() === 'ar'
                    ? 'فشل التحقق الأمني من reCAPTCHA. يرجى المحاولة لاحقاً.'
                    : 'Security check failed. Please try again.');
                return;
            }

            // التحقق من النقاط (Score)
            $score = (float) ($body['score'] ?? 0);
            if ($score < $this->minScore) {
                Log::warning('reCAPTCHA score too low', ['score' => $score, 'min' => $this->minScore]);
                $fail(app()->getLocale() === 'ar'
                    ? 'تم حظر الطلب بسبب نشاط غير اعتيادي.'
                    : 'Suspicious activity detected.');
                return;
            }

            // التحقق من اسم الحدث (Action) إذا كان محدداً
            if ($this->expectedAction && isset($body['action']) && $body['action'] !== $this->expectedAction) {
                Log::warning('reCAPTCHA action mismatch', ['expected' => $this->expectedAction, 'received' => $body['action']]);
                $fail(app()->getLocale() === 'ar'
                    ? 'فشل التحقق من صحة النموذج.'
                    : 'reCAPTCHA action mismatch.');
                return;
            }
        } catch (\Throwable $e) {
            Log::error('reCAPTCHA verification exception: ' . $e->getMessage());
            // في حالة فشل الاتصال بجوجل، يتم إما التمرير أو الرفض حسب بيئة التطبيق
            if (app()->isProduction()) {
                $fail(app()->getLocale() === 'ar'
                    ? 'تعذر التحقق من خوادم الأمان. يرجى المحاولة لاحقاً.'
                    : 'Unable to verify security credentials. Please try again.');
            }
        }
    }
}
