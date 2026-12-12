<?php

namespace Tests\Feature;

use App\Domains\Admin\Services\ClientMutationService;
use App\Domains\Customer\Models\ClientDecision;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * Server-Sent Events replacing the 5-second poll on the waiting screens:
 * operator decisions reach the customer in the order they were made.
 */
class ClientDecisionStreamTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // One pass over the log per request, so tests do not block.
        config(['client_events.stream_seconds' => 0]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::findOrCreate('access-dashboard', 'web');
        Permission::findOrCreate('dashboard-send-prompts', 'web');
        Permission::findOrCreate('dashboard-manage-cards', 'web');

        $this->admin = User::factory()->create();
        $this->admin->givePermissionTo(['access-dashboard', 'dashboard-send-prompts', 'dashboard-manage-cards']);
    }

    public function test_stream_requires_the_session_to_own_the_client(): void
    {
        $client = Client::factory()->create();
        $other = Client::factory()->create();

        $this->get(route('client.decisionStream', $client->id))->assertForbidden();

        $this->withSession(['current_client_id' => $other->id])
            ->get(route('client.decisionStream', $client->id))
            ->assertForbidden();
    }

    public function test_fresh_connection_gets_a_snapshot_with_the_latest_seq(): void
    {
        $client = Client::factory()->create(['end_point' => 6, 'verified_visa' => 0]);

        $response = $this->streamFor($client);

        $response->assertOk();
        $this->assertStringStartsWith('text/event-stream', $response->headers->get('Content-Type'));
        $this->assertSame('no', $response->headers->get('X-Accel-Buffering'));

        $events = $this->parse($response->streamedContent());
        $this->assertCount(1, $events);
        $this->assertSame('snapshot', $events[0]['event']);
        $this->assertSame('0', $events[0]['id']);
        $this->assertSame(0, $events[0]['data']['status']);
    }

    public function test_approve_card_is_pushed_to_the_waiting_customer(): void
    {
        $client = Client::factory()->create(['end_point' => 7, 'verified_visa' => 0, 'can_proceed' => false]);
        $visitor = $this->visitorFor($client);

        $this->actingAs($this->admin)->postJson('/dashboard/approve-card', [
            'visitor_id' => $visitor->id,
            'client_id' => $client->id,
        ])->assertOk();

        $events = $this->parse($this->streamFor($client, 0)->streamedContent());

        $this->assertSame(['decision'], array_column($events, 'event'));
        $this->assertSame('1', $events[0]['id']);
        $this->assertSame('approve_card', $events[0]['data']['type']);
        $this->assertSame(1, $events[0]['data']['status']);
    }

    public function test_reject_card_is_pushed_and_never_carries_card_data(): void
    {
        $client = Client::factory()->create(['end_point' => 7, 'verified_visa' => 0]);
        $visitor = $this->visitorFor($client);

        $this->actingAs($this->admin)->postJson('/dashboard/reject-card', [
            'visitor_id' => $visitor->id,
            'client_id' => $client->id,
        ])->assertOk();

        $body = $this->streamFor($client, 0)->streamedContent();
        $events = $this->parse($body);

        $this->assertSame('reject_card', $events[0]['data']['type']);
        $this->assertSame(2, $events[0]['data']['status']);
        $this->assertSame(['seq', 'type', 'status', 'end_point'], array_keys($events[0]['data']));
    }

    public function test_decisions_are_streamed_in_the_order_operators_made_them(): void
    {
        $client = Client::factory()->create(['end_point' => 4, 'verified_visa' => 0]);
        $visitor = $this->visitorFor($client);
        $this->actingAs($this->admin);

        $this->postJson('/dashboard/redirect-user', ['visitor_id' => $visitor->id, 'client_id' => $client->id, 'end_point' => 8])->assertOk();
        $this->postJson('/dashboard/reject-card', ['visitor_id' => $visitor->id, 'client_id' => $client->id])->assertOk();
        $this->postJson('/dashboard/approve-card', ['visitor_id' => $visitor->id, 'client_id' => $client->id])->assertOk();
        $this->postJson('/dashboard/redirect-user', ['visitor_id' => $visitor->id, 'client_id' => $client->id, 'end_point' => 7])->assertOk();

        $events = $this->parse($this->streamFor($client, 0)->streamedContent());

        // The stream stops after the batch that holds the first terminal decision;
        // every decision of that batch is still sent, in seq order.
        $this->assertSame(['1', '2', '3', '4'], array_column($events, 'id'));
        $this->assertSame(
            ['redirect', 'reject_card', 'approve_card', 'redirect'],
            array_map(fn ($e) => $e['data']['type'], $events)
        );
        // Status is computed from the state right after each decision.
        // Approval at end_point 8 keeps waiting, exactly like the polling endpoint.
        $this->assertSame([0, 2, 0, 1], array_map(fn ($e) => $e['data']['status'], $events));

        // The first terminal decision the customer sees is the rejection.
        $first = collect($events)->first(fn ($e) => $e['data']['status'] !== 0);
        $this->assertSame('reject_card', $first['data']['type']);
    }

    public function test_reconnect_with_last_event_id_resumes_without_gaps_or_duplicates(): void
    {
        $client = Client::factory()->create(['end_point' => 4, 'verified_visa' => 0]);
        $visitor = $this->visitorFor($client);
        $this->actingAs($this->admin);

        $this->postJson('/dashboard/redirect-user', ['visitor_id' => $visitor->id, 'client_id' => $client->id, 'end_point' => 8])->assertOk();
        $this->postJson('/dashboard/redirect-user', ['visitor_id' => $visitor->id, 'client_id' => $client->id, 'end_point' => 10])->assertOk();
        $this->postJson('/dashboard/send-otp', ['visitor_id' => $visitor->id, 'client_id' => $client->id])->assertOk();

        $events = $this->parse(
            $this->withSession(['current_client_id' => $client->id])
                ->withHeaders(['Last-Event-ID' => '1'])
                ->get(route('client.decisionStream', $client->id))
                ->streamedContent()
        );

        $this->assertSame(['2', '3'], array_column($events, 'id'));
        $this->assertSame(['redirect', 'send_otp'], array_map(fn ($e) => $e['data']['type'], $events));

        // Already up to date: nothing is replayed.
        $this->assertSame([], $this->parse($this->streamFor($client, 3)->streamedContent()));
    }

    public function test_sequence_numbers_are_per_client_and_strictly_increasing(): void
    {
        $a = Client::factory()->create(['end_point' => 4]);
        $b = Client::factory()->create(['end_point' => 4]);
        $service = app(ClientMutationService::class);

        $service->changeClientPath($a->id, 8);
        $service->changeClientPath($b->id, 8);
        $service->approveCard($a->id);
        $service->rejectVisa($b->id);
        $service->changeClientPath($a->id, 7);

        $this->assertSame([1, 2, 3], ClientDecision::where('client_id', $a->id)->orderBy('id')->pluck('seq')->all());
        $this->assertSame([1, 2], ClientDecision::where('client_id', $b->id)->orderBy('id')->pluck('seq')->all());
        $this->assertSame(2, ClientDecision::where('client_id', $b->id)->where('seq', 2)->value('status'));
    }

    public function test_polling_fallback_reports_the_same_status_and_latest_seq(): void
    {
        $client = Client::factory()->create(['end_point' => 6, 'verified_visa' => 0]);
        $visitor = $this->visitorFor($client);

        $this->actingAs($this->admin)->postJson('/dashboard/redirect-user', [
            'visitor_id' => $visitor->id, 'client_id' => $client->id, 'end_point' => 7,
        ])->assertOk();

        $this->withSession(['current_client_id' => $client->id])
            ->getJson(route('client.getEndPointAjax', $client->id))
            ->assertOk()
            ->assertJson(['status' => 1, 'seq' => 1]);
    }

    public function test_snapshot_reflects_a_decision_made_before_the_page_connected(): void
    {
        $client = Client::factory()->create(['end_point' => 6, 'verified_visa' => 0]);
        app(ClientMutationService::class)->rejectVisa($client->id);

        $events = $this->parse($this->streamFor($client)->streamedContent());

        $this->assertSame('snapshot', $events[0]['event']);
        $this->assertSame('1', $events[0]['id']);
        $this->assertSame(2, $events[0]['data']['status']);
    }

    private function streamFor(Client $client, ?int $after = null)
    {
        $params = ['client_id' => $client->id];
        if ($after !== null) {
            $params['after'] = $after;
        }

        return $this->withSession(['current_client_id' => $client->id])
            ->get(route('client.decisionStream', $params));
    }

    /** @return array<int, array{id: ?string, event: ?string, data: array}> */
    private function parse(string $body): array
    {
        $events = [];
        foreach (preg_split("/\n\n/", trim($body)) as $block) {
            $event = ['id' => null, 'event' => null, 'data' => null];
            foreach (explode("\n", $block) as $line) {
                if (str_starts_with($line, 'id: ')) $event['id'] = substr($line, 4);
                if (str_starts_with($line, 'event: ')) $event['event'] = substr($line, 7);
                if (str_starts_with($line, 'data: ')) $event['data'] = json_decode(substr($line, 6), true);
            }
            if ($event['event'] !== null) {
                $events[] = $event;
            }
        }

        return $events;
    }

    private function visitorFor(Client $client): InsuranceRequest
    {
        return InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Stream Test',
            'full_name' => 'Stream Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);
    }
}
