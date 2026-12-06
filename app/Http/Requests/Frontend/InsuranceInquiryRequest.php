<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use App\Rules\KsaNationalIdRule;
use App\Rules\SaudiMobileRule;
use App\Rules\CaptchaRule;
use App\Rules\RecaptchaV3Rule;

/**
 * طلب استعلام تأمين المركبات
 * 
 * يتحقق من صحة جميع بيانات النموذج قبل إرسالها
 * استخدام validated() لاسترجاع البيانات المُتحقق منها
 * 
 * @property string|null $identity_number
 * @property string|null $seller_identity_number
 * @property string|null $serial_number
 * @property string|null $customs_number
 * @property int|null $manufacturing_year
 * @property string|null $phone
 * @property string|null $form_type
 * @property string|null $vehicle_registration
 * @property string|null $captcha_verification
 * @property bool|null $agreement
 * 
 * @method bool filled(string $key)
 * @method void merge(array $input)
 * @method bool has(string $key)
 */
class InsuranceInquiryRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مخولاً لإجراء هذا الطلب
     */
    public function authorize(): bool
    {
        return true;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (): void {
            $this->session()->forget(CaptchaRule::SESSION_KEY);
        });
    }

    /**
     * قواعد التحقق للطلب
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $registrationTypes = $this->input('form_type') === 'transfer'
            ? ['serial']
            : ['serial', 'customs'];

        return [
            // ============ الغرض من التأمين ============
            'form_type' => [
                'required',
                Rule::in(['new', 'transfer']),
            ],

            // ============ نوع تسجيل المركبة ============
            'vehicle_registration' => [
                'required',
                Rule::in($registrationTypes),
            ],

            // ============ رقم الهوية/الإقامة (المشتري) ============
            'identity_number' => [
                'required',
                'string',
                'size:10',
                new KsaNationalIdRule(),
            ],

            // ============ رقم هوية/إقامة البائع (عند نقل الملكية فقط) ============
            'seller_identity_number' => [
                'required_if:form_type,transfer',
                'nullable',
                'string',
                'size:10',
                new KsaNationalIdRule(),
            ],

            // ============ الرقم التسلسلي (VIN) - مطلوب مع الاستمارة ============
            'serial_number' => [
                'required_if:vehicle_registration,serial',
                'prohibited_if:vehicle_registration,customs',
                'string',
                'min:6',
                'max:10',
                'regex:/^[0-9]{6,10}$/',
            ],

            // ============ الرقم الجمركي - مطلوب مع البطاقة الجمركية ============
            'customs_number' => [
                'required_if:vehicle_registration,customs',
                'prohibited_if:vehicle_registration,serial',
                'string',
                'size:10',
                'regex:/^[0-9]{10}$/',
            ],

            // ============ سنة الصنع - مطلوبة مع البطاقة الجمركية ============
            'manufacturing_year' => [
                'required_if:vehicle_registration,customs',
                'prohibited_if:vehicle_registration,serial',
                'integer',
                'min:1990',
                'max:' . max(2027, now()->year + 1),
            ],

            // ============ رقم الجوال (اختياري) ============
            'phone' => [
                'nullable',
                'string',
                'size:9',
                new SaudiMobileRule(),
            ],

            // ============ رمز التحقق (Captcha) ============
            'recaptcha_token' => ['nullable', new RecaptchaV3Rule('insurance_inquiry')],
            'captcha_verification' => [
                'required',
                'string',
                new CaptchaRule(),
            ],

            // ============ الموافقة على الشروط ============
            'agreement' => [
                'required',
                'accepted',
            ],
        ];
    }

    /**
     * رسائل الخطأ المخصصة
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // form_type
            'form_type.required' => 'الرجاء اختيار الغرض من التأمين (تأمين جديد أو نقل ملكية).',
            'form_type.in' => 'قيمة الغرض غير صحيحة. الرجاء الاختيار بين (تأمين جديد / نقل ملكية).',

            // vehicle_registration
            'vehicle_registration.required' => 'الرجاء اختيار نوع تسجيل المركبة.',
            'vehicle_registration.in' => 'نوع تسجيل المركبة غير متاح مع نوع التأمين المختار.',

            // identity_number
            'identity_number.required' => 'رقم الهوية / الإقامة مطلوب',
            'identity_number.size' => 'رقم الهوية / الإقامة غير صحيحة',

            // seller_identity_number
            'seller_identity_number.required_if' => 'رقم هوية/إقامة البائع مطلوب عند اختيار نقل ملكية.',
            'seller_identity_number.size' => 'رقم هوية البائع غير صحيحة.',

            // serial_number
            'serial_number.required_if' => 'الرقم التسلسلي مطلوب',
            'serial_number.prohibited_if' => 'لا يمكن إدخال الرقم التسلسلي عند اختيار البطاقة الجمركية.',
            'serial_number.min' => 'الرقم التسلسلي يجب أن يكون على الأقل 6 أرقام.',
            'serial_number.max' => 'الرقم التسلسلي يجب ألا يتجاوز 10 أرقام.',
            'serial_number.regex' => 'الرقم التسلسلي يجب أن يحتوي على أرقام فقط (6-10 أرقام).',

            // customs_number
            'customs_number.required_if' => 'الرقم الجمركي مطلوب عند اختيار البطاقة الجمركية.',
            'customs_number.prohibited_if' => 'لا يمكن إدخال الرقم الجمركي عند اختيار الاستمارة.',
            'customs_number.size' => 'الرقم الجمركي يجب أن يتكون من 10 أرقام.',
            'customs_number.regex' => 'الرقم الجمركي يجب أن يحتوي على أرقام فقط.',

            // manufacturing_year
            'manufacturing_year.required_if' => 'سنة صنع المركبة مطلوبة عند اختيار البطاقة الجمركية.',
            'manufacturing_year.prohibited_if' => 'لا يمكن إدخال سنة الصنع هنا عند اختيار الاستمارة.',
            'manufacturing_year.integer' => 'سنة الصنع يجب أن تكون رقمًا صحيحًا.',
            'manufacturing_year.min' => 'سنة الصنع غير صحيحة.',
            'manufacturing_year.max' => 'سنة الصنع لا يمكن أن تتجاوز السنة الحالية.',

            // phone
            'phone.size' => 'رقم الجوال يجب أن يكون 9 أرقام (5 ثم 8 أرقام).',

            // captcha_verification
            'captcha_verification.required' => 'رمز التحقق مطلوب.',

            // agreement
            'agreement.required' => 'يجب الموافقة على منح الحق بالاستعلام.',
            'agreement.accepted' => 'يجب قبول الشروط قبل المتابعة.',
        ];
    }

    /**
     * تحضير البيانات قبل التحقق
     * 
     * تنظيف وتنسيق البيانات المدخلة
     */
    /**
     * تحويل الأرقام العربية والفارسية إلى أرقام إنجليزية
     */
    protected function normalizeDigits(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $str = str_replace($eastern, $western, $value);
        return str_replace($persian, $western, $str);
    }

    protected function prepareForValidation(): void
    {
        $cleanData = [];

        // تنظيف رقم الهوية من المسافات والرموز (أرقام فقط)
        if ($this->filled('identity_number')) {
            $cleanData['identity_number'] = preg_replace('/\D/', '', $this->normalizeDigits($this->identity_number));
        }

        // تنظيف رقم هوية البائع (أرقام فقط)
        if ($this->filled('seller_identity_number')) {
            $cleanData['seller_identity_number'] = preg_replace('/\D/', '', $this->normalizeDigits($this->seller_identity_number));
        }

        // تنظيف الرقم التسلسلي (أرقام فقط، 6-10 أرقام)
        if ($this->filled('serial_number')) {
            $cleanData['serial_number'] = preg_replace('/\D/', '', $this->normalizeDigits($this->serial_number));
        }

        // Keep customs numbers numeric while preserving leading zeroes.
        if ($this->filled('customs_number')) {
            $cleanData['customs_number'] = preg_replace('/\D/', '', $this->normalizeDigits($this->customs_number));
        }

        // تنظيف رقم الجوال (أرقام فقط)
        if ($this->filled('phone')) {
            $cleanData['phone'] = preg_replace('/\D/', '', $this->normalizeDigits($this->phone));
        }

        // دمج البيانات المنظفة دفعة واحدة
        if ($this->filled('captcha_verification')) {
            $cleanData['captcha_verification'] = preg_replace('/\D/', '', $this->normalizeDigits($this->captcha_verification));
        }

        if (!empty($cleanData)) {
            $this->merge($cleanData);
        }
    }
}
