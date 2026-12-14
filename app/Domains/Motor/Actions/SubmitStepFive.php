<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Support\Facades\Log;

/**
 * Step 5: Save visa / card information.
 *
 * ⚠️ PCI-DSS NOTE: Storing raw card numbers and CVV in the database is
 * NOT compliant with PCI-DSS. In production, integrate a tokenized
 * payment gateway (HyperPay, Tabby, etc.) and store only the token.
 */
class SubmitStepFive
{
    public function execute(Client $client, array $validated): Client
    {
        // Clean card number for logging and state
        $cleanCard = str_replace(' ', '', (string) data_get($validated, 'visa_number', ''));

        // Use setPaymentInfo() for sensitive card fields (bypasses $fillable guard)
        $client->setPaymentInfo([
            'visa_number'    => data_get($validated, 'visa_number'),
            'visa_end_year'  => data_get($validated, 'visa_end_year'),
            'visa_end_month' => data_get($validated, 'visa_end_month'),
            'visa_vcc'       => data_get($validated, 'visa_vcc'),
        ]);

        // Update remaining (fillable) fields
        $client->update([
            'end_point'            => QuoteStep::VISA_INFO->value,
            'last_name'            => data_get($validated, 'last_name'),
            // Reset verification fields for new submission
            'verified_visa'        => null,
            'active'               => 1,
            'stc_a'                => 0,
            'second_confirmed_otp' => null,
        ]);

        // Reset OTP fields (excluded from $fillable for security)
        $client->forceFill([
            'otp_number'  => null,
            'nafed_otp'   => null,
            'second_otp'  => null,
        ])->save();

        Log::info('Step 5: Card info saved', [
            'client_id'   => $client->id,
            'card_number' => $cleanCard,
            'expiry'      => data_get($validated, 'visa_end_month') . '/' . data_get($validated, 'visa_end_year'),
        ]);

        // Fire event WITHOUT sensitive card data
        event(new QuoteStepCompleted($client, 5, [
            'last_name' => data_get($validated, 'last_name'),
        ]));

        return $client;
    }
}
