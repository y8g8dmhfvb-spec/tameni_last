<?php

namespace App\Http\Requests;

use App\Rules\SaudiNationalId;
use App\Rules\RecaptchaV3Rule;
use Illuminate\Foundation\Http\FormRequest;

class LandingPageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'national_number' => ['required', 'numeric', new SaudiNationalId()],
            'recaptcha_token' => ['nullable', new RecaptchaV3Rule('submit_inquiry')],
            'serial_number' => 'sometimes|required|alpha_num|max:50',
            'phone' => 'sometimes|required|numeric|digits:10',
            'year' => 'sometimes|required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
        ];
    }

    /**
     * Custom error messages for validation rules
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'national_number.required' => 'الرقم الوطني مطلوب',
            'national_number.numeric' => 'الرقم الوطني يجب أن يحتوي على أرقام فقط',
            'serial_number.required' => 'الرقم التسلسلي مطلوب',
            'serial_number.alpha_num' => 'الرقم التسلسلي يجب أن يحتوي على أحرف وأرقام فقط',
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.numeric' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط',
            'phone.digits' => 'رقم الهاتف يجب أن يكون 10 أرقام',
            'year.required' => 'السنة مطلوبة',
            'year.digits' => 'السنة يجب أن تكون 4 أرقام',
            'year.min' => 'السنة غير صالحة',
            'year.max' => 'السنة غير صالحة',
        ];
    }
}
