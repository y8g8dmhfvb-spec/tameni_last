<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepFive;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepFiveActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_visa_info_and_resets_verification(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'verified_visa' => 1,
            'otp_number'    => '1234',
        ]);
        $action = new SubmitStepFive();

        $data = [
            'last_name'      => 'الشمري',
            'visa_number'    => '4111111111111111',
            'visa_end_year'  => '2028',
            'visa_end_month' => '12',
            'visa_vcc'       => '123',
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::VISA_INFO->value, $result->end_point);
        $this->assertEquals('الشمري', $result->last_name);
        // visa_number is now encrypted at rest — verify via decryption helper
        $this->assertEquals('4111111111111111', $result->getDecryptedVisaNumber());
        $this->assertNull($result->verified_visa);
        $this->assertNull($result->otp_number);
        $this->assertEquals('123', $result->visa_vcc);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 5;
        });
    }
}
