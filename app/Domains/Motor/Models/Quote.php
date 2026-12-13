<?php

namespace App\Domains\Motor\Models;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'provider_id',
        'provider_name',
        'insurance_type',
        'base_price',
        'final_price',
        'discount_amount',
        'coverage_limit',
        'repair_method',
        'deductible',
        'features',
        'provider_response',
        'quote_reference',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'final_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'coverage_limit' => 'decimal:2',
        'deductible' => 'decimal:2',
        'features' => 'array',
        'provider_response' => 'array',
        'expires_at' => 'datetime',
    ];

    /**
     * Quote status constants
     */
    const STATUS_DRAFT = 'draft';
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_SELECTED = 'selected';
    const STATUS_REJECTED = 'rejected';

    /**
     * Insurance type constants (aligned with existing constants.php)
     */
    const TYPE_TPL = 1; // Third Party Liability (ضد الغير)
    const TYPE_COMPREHENSIVE = 2; // Comprehensive (شامل)

    /**
     * Repair method constants
     */
    const REPAIR_AUTHORIZED = 1;
    const REPAIR_ANY = 2;

    /**
     * Get the client that owns this quote.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Scope to get active (non-expired) quotes.
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                     ->where('expires_at', '>', now());
    }

    /**
     * Scope to get quotes for a specific insurance type.
     */
    public function scopeForInsuranceType($query, int $insuranceType)
    {
        return $query->where('insurance_type', $insuranceType);
    }

    /**
     * Scope to filter by provider.
     */
    public function scopeByProvider($query, int $providerId)
    {
        return $query->where('provider_id', $providerId);
    }

    /**
     * Check if quote is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if quote is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE && !$this->isExpired();
    }

    /**
     * Get time remaining until expiration in seconds.
     */
    public function timeUntilExpiration(): ?int
    {
        if (!$this->expires_at) {
            return null;
        }

        $seconds = (int) now()->diffInSeconds($this->expires_at, false);
        return $seconds > 0 ? $seconds : 0;
    }

    /**
     * Get formatted price with currency.
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->final_price, 2) . ' ريال';
    }

    /**
     * Check if quote supports installments (Tabby).
     */
    public function supportsInstallments(): bool
    {
        // Typically quotes above 1000 SAR support installments
        return $this->final_price >= 1000;
    }

    /**
     * Get maximum installments available.
     */
    public function getMaxInstallments(): int
    {
        if ($this->final_price >= 3000) {
            return 9;
        } elseif ($this->final_price >= 1000) {
            return 4;
        }
        return 0;
    }
}
