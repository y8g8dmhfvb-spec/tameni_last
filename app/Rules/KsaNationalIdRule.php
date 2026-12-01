<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رقم الهوية/الإقامة السعودي
 * 
 * - يجب أن يكون 10 أرقام
 * - يبدأ بـ 1 (مواطن سعودي) أو 2 (مقيم)
 */
class KsaNationalIdRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $message = match ($attribute) {
            'identity_number' => 'رقم الهوية / الإقامة غير صحيحة',
            'seller_identity_number' => 'رقم هوية البائع غير صحيحة',
            default => 'رقم الهوية غير صحيح',
        };

        // تحقق من أن القيمة 10 أرقام
        if (!preg_match('/^\d{10}$/', $value)) {
            $fail($message);
            return;
        }

        // تحقق من أن الرقم يبدأ بـ 1 أو 2
        $firstDigit = (int) $value[0];
        if (!in_array($firstDigit, [1, 2])) {
            $fail($message);
            return;
        }
    }
}
