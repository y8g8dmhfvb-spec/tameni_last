<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepThree;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Addon;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

final class SubmitStepThreeActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_updates_existing_client_service(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create();
        $client = Client::factory()->create([
            'national_number' => '1234567890',
        ]);
        $action = new SubmitStepThree();

        $data = [
            'service_id'      => $service->id,
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::SELECT_PROVIDER->value, $result->end_point);
        $this->assertEquals($service->id, $result->service_id);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 3;
        });
    }

    public function test_syncs_only_active_selected_addons(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create();
        $addon = Addon::create([
            'name' => 'مساعدة على الطريق',
            'price' => 75,
            'is_active' => true,
        ]);
        $client = Client::factory()->create();
        $action = new SubmitStepThree();

        $result = $action->execute($client, [
            'service_id' => $service->id,
            'addon_ids' => [$addon->id],
        ]);

        $this->assertSame([$addon->id], $result->addons()->pluck('addons.id')->all());
    }

    public function test_rejects_a_service_without_a_price_for_the_clients_insurance_type(): void
    {
        $service = Service::factory()->create(['price_against_other' => 0]);
        $client = Client::factory()->create(['insurance_type' => 1]);

        try {
            (new SubmitStepThree())->execute($client, ['service_id' => $service->id]);
            $this->fail('An unavailable service should not be selectable.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('service_id', $exception->errors());
        }
    }

    public function test_rejects_inactive_addons(): void
    {
        $service = Service::factory()->create();
        $addon = Addon::create([
            'name' => 'غير متاح',
            'price' => 25,
            'is_active' => false,
        ]);
        $client = Client::factory()->create();

        $this->expectException(ValidationException::class);
        (new SubmitStepThree())->execute($client, [
            'service_id' => $service->id,
            'addon_ids' => [$addon->id],
        ]);
    }
}
