<?php

namespace Tests\Feature;

use App\Livewire\LiveClientsTable;
use App\Models\Admin;
use App\Models\Client;
use App\Models\MobileCompany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\Support\RecordingBroadcaster;
use Tests\TestCase;

/**
 * Tests for mobile company rename events and their impact on live screens:
 *
 * 1. Renaming a MobileCompany broadcasts client.updated for all connected clients.
 * 2. Unrelated saves (same name, touch) or renaming with 0 clients do not broadcast.
 * 3. Affected live screen (LiveClientsTable) refreshes its cached table rows and renders the new name.
 * 4. Affected live screen (client detail drawer) refreshes in place and renders the new name.
 * 5. An open drawer for an unaffected client is not mutated.
 */
class MobileCompanyRenameBroadcastTest extends TestCase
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

    private function actingAsAdmin(): Admin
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

        return $admin;
    }

    private function client(string $nationalNumber, ?int $networkId = null): Client
    {
        $client = new Client();
        $client->forceFill([
            'first_name' => 'Client ' . $nationalNumber,
            'national_number' => $nationalNumber,
            'phone' => '05' . substr($nationalNumber, -8),
            'network_id' => $networkId,
            'end_point' => 12,
            'active' => 1,
            'blocked' => 0,
        ])->save();

        return $client;
    }

    private function company(string $name): MobileCompany
    {
        $company = new MobileCompany();
        $company->forceFill(['name' => $name])->save();

        return $company;
    }

    public function test_renaming_mobile_company_broadcasts_client_updated_for_connected_clients(): void
    {
        $company = $this->company('Mobily');
        $otherCompany = $this->company('STC');

        $clientA = $this->client('1000000001', $company->id);
        $clientB = $this->client('1000000002', $company->id);
        $clientOther = $this->client('1000000003', $otherCompany->id);

        $this->broadcasts->flush();

        $company->update(['name' => 'Mobily 5G']);

        $updatedEvents = $this->broadcasts->sentOn('private-dashboard', 'client.updated');
        $this->assertCount(2, $updatedEvents, 'Expected one client.updated event per connected client.');

        $broadcastClientIds = array_map(fn ($e) => $e['payload']['clientId'], $updatedEvents);
        $this->assertEqualsCanonicalizing([$clientA->id, $clientB->id], $broadcastClientIds);
        $this->assertNotContains($clientOther->id, $broadcastClientIds);
    }

    public function test_saving_mobile_company_without_name_change_does_not_broadcast(): void
    {
        $company = $this->company('Zain');
        $this->client('1000000004', $company->id);

        $this->broadcasts->flush();

        $company->touch();

        $updatedEvents = $this->broadcasts->sentOn('private-dashboard', 'client.updated');
        $this->assertCount(0, $updatedEvents, 'Touching or saving with identical name must not broadcast.');
    }

    public function test_renaming_company_with_no_clients_does_not_broadcast(): void
    {
        $company = $this->company('Virgin Mobile');

        $this->broadcasts->flush();

        $company->update(['name' => 'Virgin KSA']);

        $updatedEvents = $this->broadcasts->sentOn('private-dashboard', 'client.updated');
        $this->assertCount(0, $updatedEvents, 'Renaming a company with no clients must not broadcast.');
    }

    public function test_clients_table_live_screen_refreshes_and_renders_new_company_name(): void
    {
        $this->actingAsAdmin();

        $company = $this->company('Salam Mobile');
        $client = $this->client('1000000005', $company->id);

        $component = Livewire::test(LiveClientsTable::class);
        $component->assertSee('Salam Mobile');

        // Rename company (triggers observer broadcast)
        $company->update(['name' => 'Salam Telecom']);

        // Component receives Echo client.updated event
        $component->call('handleTableEvent', [
            'action' => 'updated',
            'clientId' => $client->id,
        ]);

        $component->assertSee('Salam Telecom');
    }

    public function test_client_drawer_live_screen_refreshes_and_renders_new_company_name(): void
    {
        $this->actingAsAdmin();

        $company = $this->company('RedBull Mobile');
        $client = $this->client('1000000006', $company->id);

        $component = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id);

        $component->assertSet('showDrawer', true);
        $this->assertEquals('RedBull Mobile', $component->get('drawerClient')['mobile_company_name']);
        $component->assertSee('RedBull Mobile');

        // Rename company
        $company->update(['name' => 'RedBull KSA']);

        // Component receives Echo client.updated event
        $component->call('handleTableEvent', [
            'action' => 'updated',
            'clientId' => $client->id,
        ]);

        $component->assertSet('showDrawer', true);
        $this->assertEquals('RedBull KSA', $component->get('drawerClient')['mobile_company_name']);
        $component->assertSee('RedBull KSA');
    }

    public function test_open_drawer_for_other_client_does_not_mutate_when_different_company_renamed(): void
    {
        $this->actingAsAdmin();

        $companyA = $this->company('Company Alpha');
        $companyB = $this->company('Company Beta');

        $clientA = $this->client('1000000007', $companyA->id);
        $clientB = $this->client('1000000008', $companyB->id);

        // Open drawer for Client A
        $component = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $clientA->id);

        $this->assertEquals('Company Alpha', $component->get('drawerClient')['mobile_company_name']);

        // Rename company B (affects Client B only)
        $companyB->update(['name' => 'Company Beta Renamed']);

        // Component receives Echo client.updated event for Client B
        $component->call('handleTableEvent', [
            'action' => 'updated',
            'clientId' => $clientB->id,
        ]);

        // Drawer for Client A remains open and retains its data
        $component->assertSet('showDrawer', true);
        $component->assertSet('selectedClientId', $clientA->id);
        $this->assertEquals('Company Alpha', $component->get('drawerClient')['mobile_company_name']);
    }
}
