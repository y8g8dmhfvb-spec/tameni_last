<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property int $insurance_id
 */
class InsuranceTypeRequestFormRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'insurance_id' => [
                'required',
                'integer',
                Rule::exists('insurances', 'id')->where(fn ($query) => $query
                    ->where('status', 1)
                    ->whereNotNull('price')
                    ->where('price', '>', 0)
                    ->whereNull('deleted_at')),
            ],
            'benefit' => 'nullable|array',
            'benefit.*' => [
                'integer',
                'distinct',
                Rule::exists('insurance_benefits', 'id')->where(fn ($query) => $query
                    ->where('insurance_id', $this->input('insurance_id'))),
            ],
        ];
    }

    public function messages()
    {
        return [
            'insurance_id.required' => 'Insurance selection is required !!',
            'insurance_id.integer' => 'Insurance ID must be an integer !!',
            'insurance_id.exists' => 'العرض المحدد غير متاح أو لم يعد صالحاً. اختر عرضاً متاحاً.',
            'benefit.array' => 'Benefits must be an array !!',
            'benefit.*.integer' => 'Benefit ID must be an integer !!',
            'benefit.*.distinct' => 'لا يمكن اختيار المزية أكثر من مرة.',
            'benefit.*.exists' => 'المزايا يجب أن تتبع العرض المحدد.',
        ];
    }
}
