<?php

namespace App\Domains\Motor\Http\Requests;

use App\Models\Client;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StepThreeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $clientId = session('current_client_id');
        $nationalNumber = session('current_national_number');

        if (!$clientId || !$nationalNumber) {
            return false;
        }

        if (
            ($this->filled('client_id') && (int) $this->input('client_id') !== (int) $clientId)
            || ($this->filled('national_number') && $this->input('national_number') !== $nationalNumber)
        ) {
            return false;
        }

        return Client::where('id', $clientId)
            ->where('national_number', $nationalNumber)
            ->exists();
    }

    public function rules(): array
    {
        return [
            'client_id' => 'nullable|integer',
            'national_number' => 'nullable|string',
            'serial_number' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|numeric|digits:10',
            'year' => 'nullable|numeric|digits:4|between:1900,' . date('Y'),
            'captcha' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if ($value !== session('captcha_code')) {
                        $fail('Invalid CAPTCHA code.');
                    }
                },
            ],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')],
            'addon_ids'  => 'nullable|array',
            'addon_ids.*' => ['integer', 'distinct', Rule::exists('addons', 'id')->where('is_active', true)],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.numeric' => 'معرف العميل يجب ان يكون رقم',
            'national_number.numeric' => 'الرقم الوطني يجب ان يكون رقم',
            'national_number.digits' => 'الرقم الوطني يجب ان يكون 10 ارقام',
            'service_id.numeric' => 'هذا الحقل يجب ان يكون رقم',
            'service_id.integer' => 'معرف العرض غير صالح',
            'service_id.required' => 'يرجى اختيار عرض تأمين',
            'addon_ids.*.exists' => 'إحدى الإضافات المختارة لم تعد متاحة',
        ];
    }
}
