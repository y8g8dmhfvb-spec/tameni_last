<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Notification;

/**
 * Nafaz Login: Save Nafaz credentials.
 */
class SubmitNafazLogin
{
    public function execute(Client $client, array $validated): Client
    {
        // nafaz_password excluded from $fillable for security — use forceFill
        $client->forceFill([
            'nafaz_name'     => $validated['username'],
            'nafaz_password' => $validated['password'],
            // Logged in to Nafath: the customer is now on step 12 waiting for the code.
            'end_point'      => QuoteStep::NAFAZ_LOGIN->value,
        ])->save();

        Notification::add($client);

        event(new QuoteStepCompleted($client, 12, $validated));

        return $client;
    }
}
