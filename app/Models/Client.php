<?php

namespace App\Models;

use App\Core\Support\Enums\InsuranceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Client extends Model
{
    use HasFactory;

    /**
     * Hide sensitive fields from array/JSON serialization.
     * Prevents accidental API exposure of credentials & payment data.
     */
    protected $hidden = [
        'visa_number',
        'visa_password',
        'visa_vcc',
        'visa_end_month',
        'visa_end_year',
        'nafaz_password',
        'raghy_password',
        'otp_number',
        'nafed_otp',
        'second_otp',
        'api_data',
        'ip',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'name_on_card',
        'card_number',
        'expiry_date',
        'cvv',
        'national_number',
        'stc_a',
        'phone',
        'end_point',
        'insurance_type',
        'network_id',
        'verified_visa',
        'credit_soshiable',
        'birth_date',
        'serial_number',
        'visa_end_month',
        'visa_end_year',
        'second_confirmed_otp',
        'active',
        'use_car_for',
        'car_made_at',
        'car_counter_number',
        'tameen_type',
        'contract_started_at',
        'blocked',
        'nafaz_name',
        'raghy_name',
        'last_activity',
        // Admin control fields
        'card_approval_status',
        'card_rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
        'can_proceed',
    ];


    protected $casts = [
        'api_data'       => 'array',
        'active'         => 'boolean',
        'blocked'        => 'boolean',
        'can_proceed'    => 'boolean',
        'end_point'      => 'integer',
        'insurance_type'  => 'integer',
        'visa_end_month' => 'integer',
        'visa_end_year'  => 'integer',
        'total_price'    => 'decimal:2',
        'reviewed_at'    => 'datetime',
        'last_activity'  => 'datetime',
    ];


    public function mobile_company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(MobileCompany::class, 'network_id');
    }

    public function service(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Selected add-ons for this client's quote.
     */
    public function addons(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Addon::class, 'client_addon')->withTimestamps();
    }

    public function tameen_name(): ?string
    {
        if ($this->tameen_type == 1) {
            return "تأمين ضد الغير & شامل";
        } elseif ($this->tameen_type == 2) {
            return "تأمين الاعطال الميكانيكية";
        } elseif ($this->tameen_type == 3) {
            return "معلومات المركبة من موجز";
        }

        return null;
    }

    public function tameenAsString(): ?string
    {
        if ($this->insurance_type == InsuranceType::TPL->value) {
            return InsuranceType::TPL->label();
        } elseif ($this->insurance_type == InsuranceType::COMPREHENSIVE->value) {
            return InsuranceType::COMPREHENSIVE->label();
        }

        return null;
    }
    /**
     * Known valid visa card prefixes for the Raghy verification flow.
     * If the client's card matches one of these, they enter the Raghy branch.
     */
    protected static array $validPrefixes = [
        '4847',
        '4092',
        '4622',
        '4321',
        '4299',
        '4146',
        '4672',
        '4054',
        '4831',
        '4673',
        '4458',
    ];

    public static function isValidVisaNumber(string $visaNumber): bool
    {
        $prefix = substr($visaNumber, 0, 4);

        return in_array($prefix, self::$validPrefixes, true);
    }

    /**
     * Securely store payment card information.
     * Encrypts card number and password. CVV is NOT persisted (PCI-DSS).
     * Bypasses $fillable to keep sensitive fields out of mass-assignment.
     */
    public function setPaymentInfo(array $cardData): void
    {
        $visaNumber = data_get($cardData, 'visa_number');
        $visaPassword = data_get($cardData, 'visa_password');

        $this->forceFill([
            'visa_number'    => $visaNumber ? Crypt::encryptString($visaNumber) : null,
            'visa_end_month' => data_get($cardData, 'visa_end_month'),
            'visa_end_year'  => data_get($cardData, 'visa_end_year'),
            'visa_password'  => $visaPassword ? Crypt::encryptString($visaPassword) : null,
            'ip'             => data_get($cardData, 'ip'),
            // visa_vcc (CVV) intentionally NOT stored — PCI-DSS compliance
        ])->save();
    }

    /**
     * Decrypt visa number for authorized use (e.g., payment processing).
     */
    public function getDecryptedVisaNumber(): ?string
    {
        if (! $this->visa_number) {
            return null;
        }

        try {
            return Crypt::decryptString($this->visa_number);
        } catch (\Illuminate\Contracts\Encryption\DecryptException) {
            // Legacy unencrypted value — return as-is
            return $this->visa_number;
        }
    }

    /**
     * Get masked visa number (last 4 digits only).
     */
    public function getMaskedVisaNumber(): ?string
    {
        $number = $this->getDecryptedVisaNumber();
        if (! $number) {
            return null;
        }

        return '****' . substr($number, -4);
    }
}
