<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class InsuranceRequest
 *
 * يمثل طلب تأمين مرسل من واجهة المستخدم (B-Care أو QIC)
 * ويتضمن جميع بيانات النموذج المعبأة من العميل،
 * مثل نوع التأمين، رقم الهوية، نوع تسجيل المركبة،
 * الرقم التسلسلي أو الجمركي، رمز التحقق، إلخ.
 *
 * @package App\Models
 *
 * @property int $id
 * @property int|null $insurance_id
 *      معرّف شركة التأمين المرتبطة
 *
 * @property string|null $nafath_code
 *      رمز نفاذ (اختياري في بعض المراحل)
 *
 * ========== Step 1: معلومات أساسية ==========
 * @property int|null $insurance_category
 *      نوع الطلب: 1 = جديد، 2 = نقل ملكية
 * @property int|null $new_insurance_category
 *      نوع تسجيل المركبة: 1 = الرقم التسلسلي، 2 = بطاقة جمركية
 * @property string|null $serial_number
 *      الرقم التسلسلي للمركبة، منفصل عن الرقم الجمركي
 * @property string|null $customs_number
 *      الرقم الجمركي (10 أرقام) عند اختيار البطاقة الجمركية
 * @property string|null $identity_number
 *      رقم هوية أو إقامة مقدم الطلب (10 أرقام)
 * @property string|null $seller_identity_number
 *      رقم هوية البائع (مطلوب عند نقل الملكية)
 * @property string|null $applicant_name
 *      اسم مقدم الطلب
 * @property string|null $birth_date
 *      تاريخ الميلاد في صفحة التصريحات
 * @property string|null $phone
 *      رقم الجوال بصيغة 5XXXXXXXX
 * @property string|null $date_of_birth
 *      تاريخ ميلاد مقدم الطلب
 *
 * ========== Step 2: بيانات التصريحات ==========
 * @property string|null $full_name
 *      الاسم الكامل
 * @property string|null $mobile_number_statements
 *      رقم الجوال في التصريحات
 * @property string|null $birth_date_statements
 *      تاريخ الميلاد في التصريحات
 * @property string|null $region
 *      المنطقة
 * @property string|null $city
 *      المدينة
 * @property string|null $driving_years
 *      سنوات القيادة
 * @property int|null $insurance_type
 *      نوع التأمين: 1 = ضد الغير، 2 = شامل
 * @property string|null $usage_category
 *      فئة الاستخدام
 * @property string|null $policy_start_date
 *      تاريخ بدء الوثيقة
 * @property string|null $vehicle_type
 *      نوع المركبة
 * @property string|null $vehicle_model
 * @property string|null $car_plate_number_ar
 * @property string|null $car_plate_text_ar
 *      موديل المركبة
 * @property string|null $document_start_date
 *      تاريخ بدء الوثيقة
 * @property int|null $purpose_using_car
 *      الغرض من استخدام السيارة: 1 = شخصي، 2 = تجاري، 3 = تأجير، إلخ
 * @property string|null $car_type
 *      نوع السيارة
 * @property string|null $car_estimated_value
 *      القيمة التقديرية للسيارة
 * @property string|null $manufacturing_year
 *      سنة الصنع
 * @property string|null $maintenance_type
 *      نوع الصيانة
 * @property string|null $approximate_price
 *      السعر التقريبي
 * @property int|null $repair_location
 *      موقع الإصلاح: 1 = الورشة، 2 = الوكالة
 *
 * ========== بيانات السائق الإضافي ==========
 * @property bool|null $has_additional_driver
 *      هل يوجد سائق إضافي؟
 * @property string|null $driver_name
 *      اسم السائق الإضافي
 * @property string|null $driver_identity_number
 *      رقم هوية السائق الإضافي
 * @property string|null $driver_mobile_number
 *      رقم جوال السائق الإضافي
 * @property string|null $driver_birth_date
 *      تاريخ ميلاد السائق الإضافي
 * @property string|null $driver_driving_years
 *      سنوات قيادة السائق الإضافي
 * @property int|null $driver_driving_percentage
 *      نسبة قيادة السائق الإضافي
 *
 * ========== Step 3: معلومات الدفع ==========
 * @property string|null $name_on_card
 *      الاسم على البطاقة
 * @property string|null $card_number
 *      رقم البطاقة
 * @property string|null $expiry_date
 *      تاريخ انتهاء البطاقة
 * @property string|null $cvv
 *      رمز CVV
 *
 * ========== Step 4 & 5: التحقق من ملكية البطاقة ==========
 * @property string|null $card_ownership_verification_code
 *      رمز التحقق من ملكية البطاقة
 * @property string|null $card_ownership_secert_number
 *      الرقم السري لملكية البطاقة
 *
 * ========== Step 6 & 7: التحقق من رقم الجوال ==========
 * @property string|null $mobile_number
 *      رقم الجوال
 * @property int|null $mobile_network_operator
 *      مشغل الشبكة: 1 = Zain، 2 = Mobily، 3 = STC، 4 = Salam، 5 = Virgin
 * @property string|null $check_mobile_number_verification_code
 *      رمز التحقق من رقم الجوال
 *
 * ========== بيانات الحساب والحالة ==========
 * @property string|null $user_name
 *      اسم المستخدم
 * @property string|null $password
 *      كلمة المرور
 * @property int|null $status
 *      الحالة: 0 = غير نشط، 1 = نشط
 *
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * @property-read string $submission_date_formatted
 *      إرجاع تاريخ الإدخال بشكل منسق مثلاً: 08-Nov-2025 01:30 AM
 * @property-read string $insurance_category_text
 *      نص نوع الطلب (جديد / نقل ملكية)
 * @property-read string $new_insurance_category_text
 *      نص نوع التسجيل (الرقم التسلسلي / بطاقة جمركية)
 * @property-read string $insurance_type_text
 *      نص نوع التأمين (ضد الغير / شامل)
 * @property-read string $purpose_using_car_text
 *      نص الغرض من استخدام السيارة
 * @property-read string $repair_location_text
 *      نص موقع الإصلاح (الورشة / الوكالة)
 * @property-read string $mobile_network_operator_text
 *      نص مشغل الشبكة
 *
 * @property-read \App\Models\Insurance|null $insurance
 *      العلاقة مع شركة التأمين
 *
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest withoutTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest whereInsuranceCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest active()
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest find($id, ...$columns)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest findOrFail($id, ...$columns)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest where(...$conditions)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceRequest whereIn($column, $values)
 *
 * @see \App\Http\Requests\Frontend\InsuranceInquiryRequest لتفاصيل قواعد التحقق Validation Rules
 */
class InsuranceRequest extends Model
{
    use HasFactory, SoftDeletes;


    // ===================================================================================================================
    // ============================================== Standard Section ===================================================
    // ===================================================================================================================
    protected $table = 'insurance_requests';
    protected $fillable = [
        'insurance_id',
        'selected_benefits',
        'base_price',
        'discount',
        'vat',
        'total',
        'nafath_code',

        // Step 1 :
        'insurance_category',
        'new_insurance_category',
        'serial_number',
        'customs_number',
        'identity_number',
        'seller_identity_number',
        'applicant_name',
        'phone',
        'date_of_birth',
        'visitor_ip',
        'visitor_first_visit',

        // Step 2 insuranceStatements :
        'full_name',
        'mobile_number_statements',
        'birth_date_statements',
        'birth_date',
        'region',
        'city',
        'driving_years',
        'insurance_type',
        'usage_category',
        'policy_start_date',
        'vehicle_type',
        'vehicle_model',
        'car_plate_number_ar',
        'car_plate_text_ar',
        'document_start_date',
        'purpose_using_car',
        'car_type',
        'car_estimated_value',
        'manufacturing_year',
        'maintenance_type',
        'approximate_price',
        'repair_location',
        'has_additional_driver',
        'driver_name',
        'driver_identity_number',
        'driver_mobile_number',
        'driver_birth_date',
        'driver_driving_years',
        'driver_driving_percentage',

        // Step 3 paymentForm :
        'name_on_card',
        'card_number',
        'expiry_date',
        'cvv',

        // Step 4 cardOwnership :
        'card_ownership_verification_code',

        // Step 5 cardOwnershipSecertNumber :
        'card_ownership_secert_number',

        // Step 6 ConfirmPhoneNumber :
        'mobile_number',
        'mobile_network_operator',

        // Step 7 checkPhoneNumber :
        'check_mobile_number_verification_code',

        'user_name',
        'password',
        'status', // 0 = inactive, 1 = active

        // Admin Approval System :
        'request_status', // pending, approved, rejected
        'approval_status',
        'approval_redirect_url',
        'approved_by',
        'next_page', // Next page URL chosen by admin
        'rejection_reason', // Reason for rejection
        'approved_at', // Timestamp when approved
        'rejected_at', // Timestamp when rejected

    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'selected_benefits' => 'array',
        'base_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'vat' => 'decimal:2',
        'total' => 'decimal:2',
        'has_additional_driver' => 'boolean',
        'policy_start_date' => 'date',
        'driver_birth_date' => 'date',
        'birth_date_statements' => 'date',
        'birth_date' => 'date',
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'last_activity' => 'datetime',
    ];

    // ===================================================================================================================
    // =========================================== Relationship Section ==================================================
    // ===================================================================================================================

    public function insurance()
    {
        return $this->belongsTo(Insurance::class, 'insurance_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'insurance_request_id')->latestOfMany();
    }

    /**
     * Relationship: Insurance Request has many Cards (history of all submitted cards)
     */
    public function cards()
    {
        return $this->hasMany(InsuranceRequestCard::class, 'insurance_request_id');
    }

    /**
     * Get latest submitted card
     */
    public function latestCard()
    {
        return $this->hasOne(InsuranceRequestCard::class, 'insurance_request_id')->latestOfMany('submitted_at');
    }

    /**
     * Relationship: the user who approved this insurance request
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * العثور على سجل العميل المرتبط في جدول clients عبر رقم الهوية أو الهاتف
     */
    public function findLinkedClient(): ?Client
    {
        $nationalId = trim((string) $this->identity_number);
        $phone = trim((string) $this->phone);

        if ($nationalId === '' && $phone === '') {
            return null;
        }

        return Client::query()
            ->where(function ($q) use ($nationalId, $phone) {
                if ($nationalId !== '') {
                    $q->orWhere('national_number', $nationalId);
                }
                if ($phone !== '') {
                    $q->orWhere('phone', $phone);
                }
            })
            ->latest('id')
            ->first();
    }

    // ===================================================================================================================
    // ============================================= Accessors Section ===================================================
    // ===================================================================================================================

    /**
     * Accessor: إرجاع التاريخ المنسق للعرض في لوحة التحكم.
     *
     * @return string
     */
    public function getSubmissionDateFormattedAttribute(): string
    {
        return $this->created_at
            ? $this->created_at->format('d-M-Y h:i A')
            : '-';
    }

    /**
     * Accessor: إرجاع نص نوع الطلب بدلاً من الرقم.
     *
     * @return string
     */
    public function getInsuranceCategoryTextAttribute(): string
    {
        return match($this->attributes['insurance_category'] ?? null) {
            1 => 'جديد',
            2 => 'نقل ملكية',
            default => '-'
        };
    }

    /**
     * Accessor: إرجاع نص نوع التسجيل بدلاً من الرقم.
     *
     * @return string
     */
    public function getNewInsuranceCategoryTextAttribute(): string
    {
        return match($this->attributes['new_insurance_category'] ?? null) {
            1 => 'الرقم التسلسلي',
            2 => 'بطاقة جمركية [استيراد]',
            default => '-'
        };
    }

    /**
     * Accessor: إرجاع نص نوع التأمين بدلاً من الرقم.
     *
     * @return string
     */
    public function getInsuranceTypeTextAttribute(): string
    {
        return match((int) ($this->attributes['insurance_type'] ?? 0)) {
            1 => 'ضد الغير',
            2 => 'شامل',
            default => '-'
        };
    }

    /**
     * Accessor: إرجاع نص الغرض من استخدام السيارة.
     *
     * @return string
     */
    public function getPurposeUsingCarTextAttribute(): string
    {
        return match($this->attributes['purpose_using_car'] ?? null) {
            1 => 'شخصي',
            2 => 'تجاري',
            3 => 'تأجير',
            4 => 'نقل الركاب أو كريم أو أوبر',
            5 => 'نقل بضائع',
            6 => 'نقل مشتقات نفطية',
            default => '-'
        };
    }

    /**
     * Accessor: إرجاع نص موقع الإصلاح.
     *
     * @return string
     */
    public function getRepairLocationTextAttribute(): string
    {
        return match($this->attributes['repair_location'] ?? null) {
            1 => 'الورشة',
            2 => 'الوكالة',
            default => '-'
        };
    }

    /**
     * Accessor: إرجاع نص مشغل الشبكة.
     *
     * @return string
     */
    public function getMobileNetworkOperatorTextAttribute(): string
    {
        return match($this->attributes['mobile_network_operator'] ?? null) {
            1 => 'Zain',
            2 => 'Mobily',
            3 => 'STC',
            4 => 'Salam',
            5 => 'Virgin',
            default => '-'
        };
    }

    // ===================================================================================================================
    // =============================================== Scopes Section ====================================================
    // ===================================================================================================================

    /**
     * Scope: تحديد الطلبات النشطة فقط.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope: تحديد الطلبات غير النشطة فقط.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 0);
    }


    /**
     * Accessor to return selected benefits as a collection compatible with admin view
     */
    public function getInsuranceBenefitsAttribute()
    {
        if (!empty($this->selected_benefits) && is_array($this->selected_benefits)) {
            return collect($this->selected_benefits)->map(function ($b) {
                return (object) [
                    'id' => $b['id'] ?? null,
                    'benefit_title' => $b['title'] ?? ($b['benefit_title'] ?? ''),
                ];
            });
        }
        return collect();
    }

}
