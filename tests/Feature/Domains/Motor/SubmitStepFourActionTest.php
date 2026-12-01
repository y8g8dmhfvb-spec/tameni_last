<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\InsuranceType;
use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepFour;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Addon;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepFourActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculates_tpl_price_correctly(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create([
            'price_against_other' => 1500.00,
            'price_general' => 3000.00,
        ]);

        $client = Client::factory()->create([
            'insurance_type' => InsuranceType::TPL->value,
            'service_id' => $service->id,
        ]);

        $action = new SubmitStepFour();
        $result = $action->execute($client);

        $this->assertEquals(QuoteStep::PRICE_CONFIRMATION->value, $result->end_point);
        $this->assertEquals(1725.00, $result->total_price);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id
                && $event->stepNumber === 4
                && ($event->stepData['total_price'] ?? null) == 1725.00;
        });
    }

    public function test_calculates_comprehensive_price_correctly(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create([
            'price_against_other' => 1500.00,
            'price_general' => 3000.00,
        ]);

        $client = Client::factory()->create([
            'insurance_type' => InsuranceType::COMPREHENSIVE->value,
            'service_id' => $service->id,
        ]);

        $action = new SubmitStepFour();
        $result = $action->execute($client);

        $this->assertEquals(3450.00, $result->total_price);

        Event::assertDispatched(QuoteStepCompleted::class);
    }

    public function test_legacy_insurance_type_defaults_to_tpl(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create([
            'price_against_other' => 800.00,
            'price_general' => 2000.00,
        ]);

        $client = Client::factory()->create([
            'insurance_type' => 50, // legacy value
            'service_id' => $service->id,
        ]);

        $action = new SubmitStepFour();
        $result = $action->execute($client);

        $this->assertEquals(920.00, $result->total_price);
    }

    public function test_calculates_selected_addons_and_vat_on_the_server(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create(['price_against_other' => 1500.00]);
        $addon = Addon::create([
            'name' => 'مساعدة على الطريق',
            'price' => 75.00,
            'is_active' => true,
        ]);
        $client = Client::factory()->create([
            'insurance_type' => InsuranceType::TPL->value,
            'service_id' => $service->id,
        ]);
        $client->addons()->attach($addon);

        $result = (new SubmitStepFour())->execute($client);

        $this->assertEquals(1811.25, $result->total_price);
        Event::assertDispatched(QuoteStepCompleted::class, function ($event) {
            return ($event->stepData['subtotal'] ?? null) == 1575.00
                && ($event->stepData['vat_amount'] ?? null) == 236.25
                && ($event->stepData['total_price'] ?? null) == 1811.25;
        });
    }

    public function test_get_service_details_returns_correct_columns_for_tpl(): void
    {
        $service = Service::factory()->create([
            'name' => 'التعاونية',
            'price_against_other' => 1200.00,
        ]);

        $client = Client::factory()->create([
            'insurance_type' => InsuranceType::TPL->value,
            'service_id' => $service->id,
        ]);

        $action = new SubmitStepFour();
        $details = $action->getServiceDetails($client);

        $this->assertEquals(1200.00, $details->price);
        $this->assertEquals('التعاونية', $details->name);
    }

    public function test_get_service_details_returns_correct_columns_for_comprehensive(): void
    {
        $service = Service::factory()->create([
            'price_general' => 4500.00,
        ]);

        $client = Client::factory()->create([
            'insurance_type' => InsuranceType::COMPREHENSIVE->value,
            'service_id' => $service->id,
        ]);

        $action = new SubmitStepFour();
        $details = $action->getServiceDetails($client);

        $this->assertEquals(4500.00, $details->price);
    }
}
