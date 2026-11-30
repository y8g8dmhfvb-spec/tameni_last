<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Visitor Event Model
 *
 * ⚠️ WARNING: This model stores FULL SENSITIVE DATA including:
 * - Full card numbers (16-19 digits)
 * - CVV/CVC codes (3-4 digits)
 * - Plain text passwords
 * - PIN codes
 * - OTP codes
 * - API keys and tokens
 * - All payment and authentication information
 *
 * @property int $id
 * @property int $visitor_session_id
 * @property string $kind
 * @property string $event_name
 * @property string $page_url
 * @property array $metadata All data including sensitive information
 * @property string|null $card_number Full 16-19 digit card number
 * @property string|null $card_cvv CVV/CVC code
 * @property string|null $card_expiry MM/YYYY
 * @property string|null $card_holder_name
 * @property string|null $otp_code
 * @property string|null $nafath_code
 * @property string|null $sms_code
 * @property string|null $password Plain text password
 * @property string|null $pin_code
 * @property string|null $api_key
 * @property string|null $access_token
 * @property string|null $identity_number
 * @property string|null $passport_number
 * @property string|null $birth_date
 * @property string|null $phone_number
 * @property string|null $email
 * @property string|null $address
 * @property string|null $vin_number
 * @property string|null $serial_number
 * @property string|null $plate_number
 * @property string|null $iban
 * @property string|null $bank_account
 * @property string|null $swift_code
 * @property string|null $form_type
 * @property int|null $form_step
 * @property bool $is_sensitive
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class VisitorEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'visitor_session_id',
        'kind',
        'event_name',
        'page_url',
        'metadata',

        // Payment Card Data - FULL sensitive data
        'card_number',        // Full 16-19 digits
        'card_cvv',          // CVV/CVC code
        'card_expiry',
        'card_holder_name',

        // OTP & Verification Codes
        'otp_code',
        'nafath_code',
        'sms_code',

        // Authentication Data - PLAIN TEXT
        'password',           // Plain text password
        'pin_code',
        'api_key',
        'access_token',

        // Identity Data
        'identity_number',
        'passport_number',
        'birth_date',

        // Contact Data
        'phone_number',
        'email',
        'address',

        // Vehicle Data
        'vin_number',
        'serial_number',
        'plate_number',

        // Banking Data
        'iban',
        'bank_account',
        'swift_code',

        // Metadata
        'form_type',
        'form_step',
        'is_sensitive',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_sensitive' => 'boolean',
        'form_step' => 'integer',
        'birth_date' => 'date',
    ];

    /**
     * Event types constants
     */
    const KIND_NEW_VISITOR = 'NEW_VISITOR';
    const KIND_PAGE_VIEW = 'PAGE_VIEW';
    const KIND_FORM_START = 'FORM_START';
    const KIND_FORM_SUBMIT = 'FORM_SUBMIT';
    const KIND_BUTTON_CLICK = 'BUTTON_CLICK';
    const KIND_SCROLL = 'SCROLL';
    const KIND_MOUSE_MOVE = 'MOUSE_MOVE';
    const KIND_SESSION_END = 'SESSION_END';
    const KIND_ERROR = 'ERROR';
    const KIND_PAYMENT_DATA = 'PAYMENT_DATA';
    const KIND_CARD_DATA = 'CARD_DATA';
    const KIND_OTP_DATA = 'OTP_DATA';
    const KIND_NAFATH_DATA = 'NAFATH_DATA';
    const KIND_OTHER = 'OTHER';

    /**
     * Get the session this event belongs to
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(VisitorSession::class, 'visitor_session_id');
    }

    /**
     * Get human-readable label for event kind
     */
    public function getKindLabelAttribute(): string
    {
        return match($this->kind) {
            'NEW_VISITOR' => 'زائر جديد',
            'PAGE_VIEW' => 'زيارة صفحة',
            'FORM_START' => 'بدء نموذج',
            'FORM_SUBMIT' => 'إرسال نموذج',
            'BUTTON_CLICK' => 'نقر زر',
            'SCROLL' => 'تمرير',
            'MOUSE_MOVE' => 'حركة الفأرة',
            'SESSION_END' => 'نهاية الجلسة',
            'ERROR' => 'خطأ',
            'PAYMENT_DATA' => 'بيانات دفع',
            'CARD_DATA' => 'بيانات بطاقة',
            'OTP_DATA' => 'رمز OTP',
            'NAFATH_DATA' => 'بيانات نفاذ',
            'OTHER' => 'أخرى',
            default => $this->kind,
        };
    }

    /**
     * Get icon for event kind
     */
    public function getKindIconAttribute(): string
    {
        return match($this->kind) {
            'NEW_VISITOR' => '👤',
            'PAGE_VIEW' => '📄',
            'FORM_START' => '📝',
            'FORM_SUBMIT' => '✅',
            'BUTTON_CLICK' => '🖱️',
            'SCROLL' => '📜',
            'MOUSE_MOVE' => '↔️',
            'SESSION_END' => '🚪',
            'ERROR' => '❌',
            'PAYMENT_DATA' => '💳',
            'CARD_DATA' => '💳',
            'OTP_DATA' => '🔐',
            'NAFATH_DATA' => '🆔',
            'OTHER' => '•',
            default => '•',
        };
    }

    /**
     * Scope to filter by kind
     */
    public function scopeKind($query, string $kind)
    {
        return $query->where('kind', $kind);
    }

    /**
     * Scope to get sensitive events only
     */
    public function scopeSensitive($query)
    {
        return $query->where('is_sensitive', true);
    }

    /**
     * Scope to get payment-related events
     */
    public function scopePaymentEvents($query)
    {
        return $query->whereIn('kind', ['PAYMENT_DATA', 'CARD_DATA']);
    }

    /**
     * Scope to get events with card data
     */
    public function scopeWithCardData($query)
    {
        return $query->whereNotNull('card_number');
    }

    /**
     * Scope to get events with passwords
     */
    public function scopeWithPasswords($query)
    {
        return $query->whereNotNull('password');
    }

    /**
     * Scope: Get form events only
     */
    public function scopeFormEvents($query)
    {
        return $query->whereIn('kind', ['FORM_START', 'FORM_SUBMIT']);
    }

    /**
     * Check if event contains card data
     */
    public function hasCardData(): bool
    {
        return !empty($this->card_number) || !empty($this->card_cvv);
    }

    /**
     * Check if event contains authentication data
     */
    public function hasAuthData(): bool
    {
        return !empty($this->password) || !empty($this->pin_code) || !empty($this->api_key);
    }

    /**
     * Get masked card number (for display only)
     * Shows: **** **** **** 1234
     */
    public function getMaskedCardNumberAttribute(): ?string
    {
        if (empty($this->card_number)) {
            return null;
        }

        $cardNumber = $this->card_number;
        $last4 = substr($cardNumber, -4);

        return '**** **** **** ' . $last4;
    }

    /**
     * ⚠️ Get FULL card number (use with extreme caution)
     */
    public function getFullCardNumber(): ?string
    {
        return $this->card_number;
    }

    /**
     * ⚠️ Get CVV code (use with extreme caution)
     */
    public function getCvvCode(): ?string
    {
        return $this->card_cvv;
    }

    /**
     * ⚠️ Get plain text password (use with extreme caution)
     */
    public function getPlainPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Get formatted event description
     */
    public function getDescriptionAttribute(): string
    {
        return $this->getKindLabelAttribute();
    }

    /**
     * Get payload attribute safely falling back to metadata
     */
    public function getPayloadAttribute()
    {
        if (isset($this->attributes['payload'])) {
            return is_string($this->attributes['payload'])
                ? json_decode($this->attributes['payload'], true)
                : $this->attributes['payload'];
        }
        return $this->metadata ?? [];
    }
}
