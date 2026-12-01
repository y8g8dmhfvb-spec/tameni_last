<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رمز Captcha
 * 
 * - يقارن الرمز بالنسخة المخزنة في جلسة الخادم
 * - كل رمز صالح لمحاولة إرسال واحدة فقط
 */
class CaptchaRule implements ValidationRule
{
    public const SESSION_KEY = 'insurance_inquiry_captcha';

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $challenge = session()->pull(self::SESSION_KEY);
        $expectedCode = is_array($challenge) ? ($challenge['code'] ?? null) : null;
        $expiresAt = is_array($challenge) ? ($challenge['expires_at'] ?? null) : null;

        $isValid = is_string($expectedCode)
            && is_numeric($expiresAt)
            && now()->getTimestamp() < (int) $expiresAt
            && is_string($value)
            && hash_equals($expectedCode, trim($value));

        if (!$isValid) {
            $fail(app()->getLocale() === 'ar'
                ? 'رمز التحقق غير صحيح أو انتهت صلاحيته. يرجى المحاولة مرة أخرى.'
                : 'The verification code is incorrect or has expired. Please try again.');
        }
    }
}
