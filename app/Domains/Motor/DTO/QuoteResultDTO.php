<?php

namespace App\Domains\Motor\DTO;

use App\Domains\Motor\Models\Quote;
use Carbon\Carbon;

class QuoteResultDTO
{
    public function __construct(
        public readonly int $providerId,
        public readonly string $providerName,
        public readonly string $providerLogo,
        public readonly int $insuranceType,
        public readonly float $basePrice,
        public readonly float $finalPrice,
        public readonly float $discountAmount,
        public readonly ?float $coverageLimit = null,
        public readonly ?int $repairMethod = 1,
        public readonly ?float $deductible = null,
        public readonly array $features = [],
        public readonly ?array $providerResponse = null,
        public readonly ?string $quoteReference = null,
        public readonly ?Carbon $expiresAt = null,
        public readonly ?int $activationTimeMinutes = null,
        public readonly ?int $qitafPoints = null,
        public readonly bool $supportsTabby = false,
        public readonly ?int $maxInstallments = null,
    ) {}

    /**
     * Create from Quote model.
     */
    public static function fromQuote(Quote $quote): self
    {
        return new self(
            providerId: $quote->provider_id,
            providerName: $quote->provider_name,
            providerLogo: '', // Will be populated from service
            insuranceType: $quote->insurance_type,
            basePrice: $quote->base_price,
            finalPrice: $quote->final_price,
            discountAmount: $quote->discount_amount,
            coverageLimit: $quote->coverage_limit,
            repairMethod: $quote->repair_method,
            deductible: $quote->deductible,
            features: $quote->features ?? [],
            providerResponse: $quote->provider_response,
            quoteReference: $quote->quote_reference,
            expiresAt: $quote->expires_at,
            activationTimeMinutes: null,
            qitafPoints: null,
            supportsTabby: $quote->supportsInstallments(),
            maxInstallments: $quote->getMaxInstallments(),
        );
    }

    /**
     * Create from API response.
     */
    public static function fromApiResponse(array $response, int $insuranceType): self
    {
        return new self(
            providerId: $response['provider_id'],
            providerName: $response['provider_name'],
            providerLogo: $response['provider_logo'] ?? '',
            insuranceType: $insuranceType,
            basePrice: $response['base_price'],
            finalPrice: $response['final_price'],
            discountAmount: $response['discount_amount'] ?? 0,
            coverageLimit: $response['coverage_limit'] ?? null,
            repairMethod: $response['repair_method'] ?? 1,
            deductible: $response['deductible'] ?? null,
            features: $response['features'] ?? [],
            providerResponse: $response,
            quoteReference: $response['quote_reference'] ?? null,
            expiresAt: isset($response['expires_at']) ? Carbon::parse($response['expires_at']) : null,
            activationTimeMinutes: $response['activation_time_minutes'] ?? null,
            qitafPoints: $response['qitaf_points'] ?? null,
            supportsTabby: $response['supports_tabby'] ?? false,
            maxInstallments: $response['max_installments'] ?? null,
        );
    }

    /**
     * Convert to array.
     */
    public function toArray(): array
    {
        return [
            'provider_id' => $this->providerId,
            'provider_name' => $this->providerName,
            'provider_logo' => $this->providerLogo,
            'insurance_type' => $this->insuranceType,
            'base_price' => $this->basePrice,
            'final_price' => $this->finalPrice,
            'discount_amount' => $this->discountAmount,
            'coverage_limit' => $this->coverageLimit,
            'repair_method' => $this->repairMethod,
            'deductible' => $this->deductible,
            'features' => $this->features,
            'quote_reference' => $this->quoteReference,
            'expires_at' => $this->expiresAt?->toDateTimeString(),
            'activation_time_minutes' => $this->activationTimeMinutes,
            'qitaf_points' => $this->qitafPoints,
            'supports_tabby' => $this->supportsTabby,
            'max_installments' => $this->maxInstallments,
        ];
    }

    /**
     * Get formatted price.
     */
    public function getFormattedPrice(): string
    {
        return number_format($this->finalPrice, 2) . ' ريال';
    }

    /**
     * Get time until expiration in seconds.
     */
    public function getTimeUntilExpiration(): ?int
    {
        if (!$this->expiresAt) {
            return null;
        }

        $seconds = (int) now()->diffInSeconds($this->expiresAt, false);
        return $seconds > 0 ? $seconds : 0;
    }

    /**
     * Check if quote is expired.
     */
    public function isExpired(): bool
    {
        return $this->expiresAt && $this->expiresAt->isPast();
    }
}
