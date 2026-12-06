<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

/**
 * @property string $full_name
 * @property string $mobile_number
 * @property string $region
 * @property int $insurance_type
 * @property string $policy_start_date
 * @property string $vehicle_type
 * @property string $vehicle_model
 * @property int $manufacturing_year
 * @property float $approximate_price
 */
class InsurancStatementsRequestFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $regions = config('saudi_regions', []);
        $region = $this->input('region');

        return [
            // Personal Information
            'full_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|regex:/^05[0-9]{8}$/',
            'region' => ['required', 'string', Rule::in(array_keys($regions))],
            
            // Insurance Information
            'insurance_type' => 'required|integer|in:1,2',
            'policy_start_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            
            // Vehicle Information
            'vehicle_type' => 'required|string|in:sedan,suv,truck,van,coupe,hatchback',
            'vehicle_model' => 'required|string|max:255',
            'manufacturing_year' => 'required|integer|min:1990|max:' . max(2027, now()->year + 1),
            'approximate_price' => 'required|numeric|min:1000|max:99999999',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Log::error('=== Validation Failed for insuranceStatementsRequest ===');
        Log::error('Validation Errors: ' . json_encode($validator->errors()->all()));
        
        parent::failedValidation($validator);
    }

    public function messages()
    {
        return [
            // Personal Information
            'full_name.required' => 'الاسم الكامل مطلوب',
            'full_name.string' => 'الاسم الكامل يجب أن يكون نصًا',
            'full_name.max' => 'الاسم الكامل طويل جدًا',
            
            'mobile_number.required' => 'رقم الجوال مطلوب',
            'mobile_number.regex' => 'رقم الجوال يجب أن يبدأ بـ 05 ويتكون من 10 أرقام',
            
            'region.required' => 'المنطقة مطلوبة',
            'region.in' => 'المنطقة المختارة غير صحيحة',
            
            // Insurance Information
            'insurance_type.required' => 'نوع التأمين مطلوب',
            'insurance_type.integer' => 'نوع التأمين غير صحيح',
            'insurance_type.in' => 'نوع التأمين غير صالح',
            
            'policy_start_date.required' => 'تاريخ بدء الوثيقة مطلوب',
            'policy_start_date.date_format' => 'تاريخ بدء الوثيقة غير صحيح',
            'policy_start_date.after_or_equal' => 'تاريخ بدء الوثيقة يجب أن يكون من اليوم أو بعده',
            
            // Vehicle Information
            'vehicle_type.required' => 'نوع المركبة مطلوب',
            'vehicle_type.in' => 'نوع المركبة غير صحيح',
            'vehicle_model.required' => 'موديل المركبة مطلوب',
            'vehicle_model.max' => 'موديل المركبة طويل جدًا',
            'manufacturing_year.required' => 'سنة الصنع مطلوبة',
            'manufacturing_year.integer' => 'سنة الصنع يجب أن تكون رقمًا',
            'manufacturing_year.min' => 'سنة الصنع غير صحيحة',
            'manufacturing_year.max' => 'سنة الصنع غير صحيحة',
            
            'approximate_price.required' => 'السعر التقريبي مطلوب',
            'approximate_price.numeric' => 'السعر التقريبي يجب أن يكون رقمًا',
            'approximate_price.min' => 'السعر التقريبي يجب أن يكون 1000 ريال على الأقل',
            'approximate_price.max' => 'السعر التقريبي كبير جدًا',
        ];
    }
}
