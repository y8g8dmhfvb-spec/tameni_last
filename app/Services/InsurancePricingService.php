<?php

namespace App\Services;

use App\Models\Insurance;

class InsurancePricingService
{
    /**
     * Calculate the customer-facing price from the stored insurance premium.
     *
     * @return array{base_price: float, discount: float, subtotal: float, vat: float, total: float}
     */
    public function calculate(Insurance $insurance): array
    {
        $basePrice = round((float) $insurance->price, 2);
        $discount = 0.0;
        $subtotal = max(0.0, round($basePrice - $discount, 2));
        $vat = round($subtotal * 0.15, 2);

        return [
            'base_price' => $basePrice,
            'discount' => $discount,
            'subtotal' => $subtotal,
            'vat' => $vat,
            'total' => round($subtotal + $vat, 2),
        ];
    }
}
