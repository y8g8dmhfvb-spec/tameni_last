<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

/**
 * @property string $full_name
 * @property string $identity_number
 * @property string $mobile_number
 * @property string $birth_date
 * @property string $region
 * @property string $city
 * @property string $driving_years
 * @property int $insurance_type
 * @property string $usage_category
 * @property string $policy_start_date
 * @property string $vehicle_type
 * @property string $vehicle_model
 * @property int $manufacturing_year
 * @property string $maintenance_type
 * @property float $approximate_price
 * @property string $has_additional_driver
 * @property string $driver_name
 * @property string $driver_identity_number
 * @property string $driver_mobile_number
 * @property string $driver_birth_date
 * @property string $driver_driving_years
 * @property int $driver_driving_percentage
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
            'identity_number' => 'required|string|regex:/^[12][0-9]{9}$/',
            'mobile_number' => 'required|string|regex:/^05[0-9]{8}$/',
            'birth_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . today()->subYears(18)->toDateString(),
            ],
            'region' => ['required', 'string', Rule::in(array_keys($regions))],
            'city' => ['required', 'string', Rule::in($regions[$region]['cities'] ?? [])],
            'driving_years' => ['required', 'string', Rule::in(['1', '2', '3', '5', '10', '10+'])],
            
            // Insurance Information
            'insurance_type' => 'required|integer|in:1,2',
            'usage_category' => 'required|string|in:personal,commercial,taxi,transport',
            'policy_start_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            
            // Vehicle Information
            'vehicle_type' => 'required|string|in:sedan,suv,truck,van,coupe,hatchback',
            'vehicle_model' => 'required|string|max:255',
            'car_plate_number_ar' => ['required', 'string', 'regex:/\A[٠-٩]{1,4}\z/u'],
            'car_plate_text_ar' => ['required', 'string', 'regex:/\A(?=[أ-ي\s]{1,5}\z)(?=.*[أ-ي])[أ-ي\s]+\z/u'],
            'manufacturing_year' => 'required|integer|min:1990|max:' . now()->year,
            'maintenance_type' => 'required|string|in:agency,workshop',
            'approximate_price' => 'required|numeric|min:1000|max:99999999',
            
            // Additional Driver (conditional)
            'has_additional_driver' => 'required|string|in:yes,no',
            'driver_name' => ['exclude_unless:has_additional_driver,yes', 'required', 'string', 'max:255'],
            'driver_identity_number' => [
                'exclude_unless:has_additional_driver,yes',
                'required',
                'string',
                'regex:/^[12][0-9]{9}$/',
            ],
            'driver_mobile_number' => [
                'exclude_unless:has_additional_driver,yes',
                'required',
                'string',
                'regex:/^05[0-9]{8}$/',
            ],
            'driver_birth_date' => [
                'exclude_unless:has_additional_driver,yes',
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . today()->subYears(18)->toDateString(),
                'after_or_equal:' . today()->subYears(80)->toDateString(),
            ],
            'driver_driving_years' => [
                'exclude_unless:has_additional_driver,yes',
                'required',
                'string',
                Rule::in(['0-5', '6-10', '11-15', '16-20', '21+']),
            ],
            'driver_driving_percentage' => [
                'exclude_unless:has_additional_driver,yes',
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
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
            
            'identity_number.required' => 'رقم الهوية مطلوب',
            'identity_number.regex' => 'رقم الهوية يجب أن يكون 10 أرقام ويبدأ بـ 1 أو 2',
            
            'mobile_number.required' => 'رقم الجوال مطلوب',
            'mobile_number.regex' => 'رقم الجوال يجب أن يبدأ بـ 05 ويتكون من 10 أرقام',
            
            'birth_date.required' => 'تاريخ الميلاد مطلوب',
            'birth_date.date_format' => 'تاريخ الميلاد غير صحيح',
            'birth_date.before_or_equal' => 'يجب أن يكون العمر 18 عامًا على الأقل',
            
            'region.required' => 'المنطقة مطلوبة',
            'region.in' => 'المنطقة المختارة غير صحيحة',
            'city.required' => 'المدينة مطلوبة',
            'city.in' => 'المدينة لا تتبع المنطقة المختارة',
            'driving_years.required' => 'عدد سنوات القيادة مطلوب',
            'driving_years.in' => 'عدد سنوات القيادة غير صحيح',
            
            // Insurance Information
            'insurance_type.required' => 'نوع التأمين مطلوب',
            'insurance_type.integer' => 'نوع التأمين غير صحيح',
            'insurance_type.in' => 'نوع التأمين غير صالح',
            
            'usage_category.required' => 'فئة الاستعمال مطلوبة',
            'usage_category.in' => 'فئة الاستعمال غير صالحة',
            
            'policy_start_date.required' => 'تاريخ بدء الوثيقة مطلوب',
            'policy_start_date.date_format' => 'تاريخ بدء الوثيقة غير صحيح',
            'policy_start_date.after_or_equal' => 'تاريخ بدء الوثيقة يجب أن يكون من اليوم أو بعده',
            
            // Vehicle Information
            'vehicle_type.required' => 'نوع المركبة مطلوب',
            'vehicle_type.in' => 'نوع المركبة غير صحيح',
            'vehicle_model.required' => 'موديل المركبة مطلوب',
            'vehicle_model.max' => 'موديل المركبة طويل جدًا',
            'car_plate_number_ar.required' => 'أرقام لوحة السيارة مطلوبة',
            'car_plate_number_ar.regex' => 'أرقام لوحة السيارة يجب أن تكون من رقم إلى أربعة أرقام عربية',
            'car_plate_text_ar.required' => 'أحرف لوحة السيارة مطلوبة',
            'car_plate_text_ar.regex' => 'أحرف لوحة السيارة يجب أن تكون أحرفًا عربية',
            
            'manufacturing_year.required' => 'سنة الصنع مطلوبة',
            'manufacturing_year.integer' => 'سنة الصنع يجب أن تكون رقمًا',
            'manufacturing_year.min' => 'سنة الصنع غير صحيحة',
            'manufacturing_year.max' => 'سنة الصنع غير صحيحة',
            
            'maintenance_type.required' => 'نوع الصيانة مطلوب',
            'maintenance_type.in' => 'نوع الصيانة غير صالح',
            
            'approximate_price.required' => 'السعر التقريبي مطلوب',
            'approximate_price.numeric' => 'السعر التقريبي يجب أن يكون رقمًا',
            'approximate_price.min' => 'السعر التقريبي يجب أن يكون 1000 ريال على الأقل',
            'approximate_price.max' => 'السعر التقريبي كبير جدًا',
            
            // Additional Driver
            'has_additional_driver.required' => 'يرجى تحديد ما إذا كان هناك سائق إضافي',
            'has_additional_driver.in' => 'اختيار السائق الإضافي غير صحيح',
            'driver_name.required' => 'اسم السائق الإضافي مطلوب',
            'driver_name.max' => 'اسم السائق الإضافي طويل جدًا',
            'driver_identity_number.required' => 'رقم هوية السائق الإضافي مطلوب',
            'driver_identity_number.regex' => 'رقم الهوية يجب أن يكون 10 أرقام ويبدأ بـ 1 أو 2',
            'driver_mobile_number.required' => 'رقم جوال السائق الإضافي مطلوب',
            'driver_mobile_number.regex' => 'رقم الجوال يجب أن يبدأ بـ 05 ويتكون من 10 أرقام',
            'driver_birth_date.required' => 'تاريخ ميلاد السائق الإضافي مطلوب',
            'driver_birth_date.date_format' => 'تاريخ ميلاد السائق الإضافي غير صحيح',
            'driver_birth_date.before_or_equal' => 'يجب أن يكون عمر السائق الإضافي 18 عامًا على الأقل',
            'driver_birth_date.after_or_equal' => 'عمر السائق الإضافي يجب ألا يتجاوز 80 عامًا',
            'driver_driving_years.required' => 'عدد سنوات قيادة السائق الإضافي مطلوب',
            'driver_driving_years.in' => 'عدد سنوات قيادة السائق الإضافي غير صحيح',
            'driver_driving_percentage.required' => 'نسبة قيادة السائق الإضافي مطلوبة',
            'driver_driving_percentage.min' => 'نسبة القيادة يجب أن تكون على الأقل 1%',
            'driver_driving_percentage.max' => 'نسبة القيادة يجب ألا تتجاوز 100%',
        ];
    }
}
