<?php

namespace Tests\Feature;

use App\Domains\Admin\Services\ClientMutationService;
use App\Livewire\LiveClientsTable;
use App\Models\Admin;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\InsuranceRequestCard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\Support\RecordingBroadcaster;
use Tests\TestCase;

/**
 * The three paths where admin-visible data used to change without the live screens
 * hearing about it (docs/REALTIME_CLIENT_UPDATED_FIELDS.md):
 *
 * 1. Bulk deactivate / delete (mass update skips ClientObserver).
 * 2. Insurance request / card / payment changes (dashboard.updated) and the open drawer.
 * 3. The drawer's card fallback to the request and client columns.
 */
class LiveClientsRealtimeGapsTest extends TestCase
{
    use RefreshDatabase;

    private RecordingBroadcaster $broadcasts;

    protected function setUp(): void
    {
        parent::setUp();

        $this->broadcasts = new RecordingBroadcaster();
        $recorder = $this->broadcasts;

        Broadcast::extend('recording', static fn () => $recorder);
        config([
            'broadcasting.connections.recording' => ['driver' => 'recording'],
            'broadcasting.default' => 'recording',
        ]);
        Broadcast::forgetDrivers();
    }

    private function actingAsAdmin(): void
    {
        $admin = new Admin();
        $admin->forceFill([
            'name' => 'Admin Test',
            'email' => Str::random(8) . '@example.test',
            'phone' => '0500000000',
            'password' => bcrypt('secret'),
            'status' => 1,
            'type' => 1,
        ])->save();

        $this->actingAs($admin, 'super_admin');
    }

    private function client(string $nationalNumber, array $extra = []): Client
    {
        $client = new Client();
        $client->forceFill(array_merge([
            'first_name' => 'Client ' . $nationalNumber,
            'national_number' => $nationalNumber,
            'phone' => '05' . substr($nationalNumber, -8),
            'end_point' => 12,
            'active' => 1,
            'blocked' => 0,
        ], $extra))->save();

        return $client;
    }

    private function insuranceRequest(string $nationalNumber, array $extra = []): InsuranceRequest
    {
        $request = new InsuranceRequest();
        $request->forceFill(array_merge([
            'insurance_category' => 1,
            'identity_number' => $nationalNumber,
            'phone' => '0512345678',
            'date_of_birth' => '1990-01-01',
            'full_name' => 'Applicant ' . $nationalNumber,
            'applicant_name' => 'Applicant ' . $nationalNumber,
            'insurance_type' => 1,
            'vehicle_model' => 'Camry 2024',
            'serial_number' => '987654321',
            'customs_number' => '12345',
            'total' => 1000,
        ], $extra))->save();

        return $request;
    }

    private function card(InsuranceRequest $request, array $extra = []): InsuranceRequestCard
    {
        $card = new InsuranceRequestCard();
        $card->forceFill(array_merge([
            'insurance_request_id' => $request->id,
            'name_on_card' => 'Card Holder',
            'card_number' => '4111111111111111',
            'expiry_date' => '12/28',
            'cvv' => '123',
            'submitted_at' => now(),
        ], $extra))->save();

        return $card;
    }

    /** The last dashboard.updated payload the observers actually broadcast. */
    private function lastDashboardUpdatedPayload(): array
    {
        $events = $this->broadcasts->sentOn('private-dashboard', 'dashboard.updated');
        $this->assertNotEmpty($events, 'Expected InsuranceRequestObserver to broadcast dashboard.updated.');

        return end($events)['payload'];
    }

    // ── 1. Bulk operations ───────────────────────────────────────

    public function test_bulk_deactivate_broadcasts_each_existing_client_and_stats_once(): void
    {
        $a = $this->client('1000000101');
        $b = $this->client('1000000102');
        $this->broadcasts->flush();

        $result = app(ClientMutationService::class)->bulkOperation([$a->id, $b->id, 999999], 5000);

        $this->assertSame(1, $result['status']);
        $this->assertSame(0, (int) $a->fresh()->active);
        $this->assertSame(0, (int) $b->fresh()->active);

        $updated = $this->broadcasts->sentOn('private-dashboard', 'client.updated');
        $this->assertEqualsCanonicalizing([$a->id, $b->id], array_map(
            fn ($e) => $e['payload']['clientId'], $updated
        ), 'One client.updated per existing client; unknown ids are skipped.');
        $this->assertCount(1, $this->broadcasts->sentOn('private-dashboard', 'stats.updated'));
    }

    public function test_bulk_delete_broadcasts_client_deleted_and_stats(): void
    {
        $a = $this->client('1000000103');
        $this->broadcasts->flush();

        app(ClientMutationService::class)->bulkOperation([$a->id], 1);

        $this->assertNull(Client::find($a->id));
        $deleted = $this->broadcasts->sentOn('private-dashboard', 'client.deleted');
        $this->assertCount(1, $deleted);
        $this->assertSame(['clientId' => $a->id, 'action' => 'deleted'], array_intersect_key(
            $deleted[0]['payload'], ['clientId' => true, 'action' => true]
        ));
        $this->assertCount(1, $this->broadcasts->sentOn('private-dashboard', 'stats.updated'));
    }

    public function test_bulk_operation_with_no_existing_clients_stays_silent(): void
    {
        app(ClientMutationService::class)->bulkOperation([999998, 999999], 5000);

        $this->assertSame([], $this->broadcasts->sentOn('private-dashboard', 'client.updated'));
        $this->assertSame([], $this->broadcasts->sentOn('private-dashboard', 'stats.updated'));
    }

    // ── 2. Drawer listens to dashboard.updated ───────────────────

    public function test_component_listens_to_dashboard_updated(): void
    {
        $listeners = (new LiveClientsTable())->getListeners();

        $this->assertSame('handleInsuranceDataEvent', $listeners['echo-private:dashboard,dashboard.updated'] ?? null);
    }

    public function test_open_drawer_refreshes_when_its_card_changes(): void
    {
        $this->actingAsAdmin();
        $client = $this->client('1000000201');
        $request = $this->insuranceRequest('1000000201');
        $card = $this->card($request);

        $component = Livewire::test(LiveClientsTable::class)->call('showClientDetail', $client->id);
        $this->assertSame('4111111111111111', $component->get('drawerClient')['payment_card_number']);

        $this->broadcasts->flush();
        $card->forceFill(['card_number' => '5500000000000004', 'name_on_card' => 'New Holder'])->save();

        $component->call('handleInsuranceDataEvent', $this->lastDashboardUpdatedPayload());

        $drawer = $component->get('drawerClient');
        $this->assertSame('5500000000000004', $drawer['payment_card_number']);
        $this->assertSame('New Holder', $drawer['payment_card_name']);
        $component->assertSet('showDrawer', true);
    }

    public function test_open_drawer_picks_up_a_new_request_for_the_same_client(): void
    {
        $this->actingAsAdmin();
        $client = $this->client('1000000202');

        $component = Livewire::test(LiveClientsTable::class)->call('showClientDetail', $client->id);
        $this->assertNull($component->get('drawerClient')['insurance_payment']);

        $request = $this->insuranceRequest('1000000202', ['vehicle_model' => 'Sonata 2025']);
        $this->broadcasts->flush();
        $this->card($request); // InsuranceRequestCard created -> dashboard.updated

        $component->call('handleInsuranceDataEvent', $this->lastDashboardUpdatedPayload());

        $drawer = $component->get('drawerClient');
        $this->assertSame($request->id, $drawer['insurance_payment']['request_id']);
        $this->assertSame('Sonata 2025', $drawer['insurance_payment']['vehicle_model']);
    }

    public function test_open_drawer_ignores_another_clients_request(): void
    {
        $this->actingAsAdmin();
        $client = $this->client('1000000203');
        $other = $this->insuranceRequest('1000000299');

        $component = Livewire::test(LiveClientsTable::class)->call('showClientDetail', $client->id);
        $before = $component->get('drawerClient');

        // Change the client row directly (no observer) so a refresh would be visible.
        Client::whereKey($client->id)->update(['first_name' => 'Should Not Appear']);

        $component->call('handleInsuranceDataEvent', [
            'eventType' => 'insurance_request_updated',
            'data' => ['insurance_request_id' => $other->id, 'status' => 'updated'],
        ]);

        $this->assertSame($before['first_name'], $component->get('drawerClient')['first_name']);
    }

    public function test_dashboard_updated_without_open_drawer_is_a_no_op(): void
    {
        $this->actingAsAdmin();

        Livewire::test(LiveClientsTable::class)
            ->call('handleInsuranceDataEvent', ['data' => ['insurance_request_id' => 1]])
            ->assertSet('showDrawer', false)
            ->assertSet('drawerClient', null);
    }

    // ── 3. Card fallback ─────────────────────────────────────────

    public function test_drawer_falls_back_to_the_request_card_columns(): void
    {
        $this->actingAsAdmin();
        $client = $this->client('1000000301');
        $this->insuranceRequest('1000000301', [
            'name_on_card' => 'Request Holder',
            'card_number' => '4000000000000002',
            'expiry_date' => '01/29',
            'cvv' => '456',
        ]);

        $drawer = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id)
            ->get('drawerClient');

        $this->assertSame('Request Holder', $drawer['payment_card_name']);
        $this->assertSame('4000000000000002', $drawer['payment_card_number']);
        $this->assertSame('01/29', $drawer['payment_expiry_date']);
        $this->assertEquals('456', $drawer['payment_cvv']); // InsuranceRequest casts cvv
    }

    public function test_drawer_falls_back_to_the_client_card_columns_without_raw_copies(): void
    {
        $this->actingAsAdmin();
        $client = $this->client('1000000302', [
            'name_on_card' => 'Client Holder',
            'card_number' => '4242424242424242',
            'expiry_date' => '02/30',
            'cvv' => '789',
        ]);

        $drawer = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id)
            ->get('drawerClient');

        $this->assertSame('Client Holder', $drawer['payment_card_name']);
        $this->assertSame('4242424242424242', $drawer['payment_card_number']);
        $this->assertSame('02/30', $drawer['payment_expiry_date']);
        $this->assertSame('789', $drawer['payment_cvv']);

        // The raw columns stay hidden: only the four display keys carry card data.
        foreach (['name_on_card', 'card_number', 'expiry_date', 'cvv'] as $raw) {
            $this->assertArrayNotHasKey($raw, $drawer);
        }
    }

    public function test_saved_card_still_wins_over_both_fallbacks(): void
    {
        $this->actingAsAdmin();
        $client = $this->client('1000000303', ['card_number' => '4242424242424242']);
        $request = $this->insuranceRequest('1000000303', ['card_number' => '4000000000000002']);
        $this->card($request, ['card_number' => '5555555555554444']);

        $drawer = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id)
            ->get('drawerClient');

        $this->assertSame('5555555555554444', $drawer['payment_card_number']);
    }
}
