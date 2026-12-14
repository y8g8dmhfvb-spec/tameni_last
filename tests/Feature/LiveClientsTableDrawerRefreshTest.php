<?php

namespace Tests\Feature;

use App\Livewire\LiveClientsTable;
use App\Models\Admin;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\InsuranceRequestCard;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class LiveClientsTableDrawerRefreshTest extends TestCase
{
    use RefreshDatabase;

    private function admin(int $status = 1, int $type = 1): Admin
    {
        $admin = new Admin();
        $admin->forceFill([
            'name' => 'Admin Test',
            'email' => Str::random(8) . '@example.test',
            'phone' => '0500000000',
            'password' => bcrypt('secret'),
            'status' => $status,
            'type' => $type,
        ])->save();

        return $admin;
    }

    public function test_drawer_refreshes_open_client_data_when_client_updated_event_received(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'super_admin');

        $client = new Client();
        $client->forceFill([
            'first_name' => 'Initial Name',
            'national_number' => '1000000001',
            'phone' => '0512345678',
            'end_point' => 1,
            'active' => 1,
            'blocked' => 0,
        ])->save();

        // 1. Open drawer and verify initial state
        $component = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id);

        $component->assertSet('showDrawer', true);
        $component->assertSet('selectedClientId', $client->id);
        $drawerData = $component->get('drawerClient');
        $this->assertEquals('Initial Name', $drawerData['first_name']);
        $this->assertEquals(1, $drawerData['end_point']);

        // 2. Client is updated in DB
        $client->forceFill([
            'first_name' => 'Updated Client Name',
            'end_point' => 6,
        ])->save();

        // 3. Receive Echo event 'client.updated' carrying clientId
        $component->call('handleTableEvent', [
            'action' => 'updated',
            'clientId' => $client->id,
        ]);

        // 4. Assert that drawer data is refreshed in place while drawer remains open
        $component->assertSet('showDrawer', true);
        $component->assertSet('selectedClientId', $client->id);
        $updatedDrawerData = $component->get('drawerClient');
        $this->assertEquals('Updated Client Name', $updatedDrawerData['first_name']);
        $this->assertEquals(6, $updatedDrawerData['end_point']);
    }

    public function test_drawer_refreshes_nafaz_raghy_and_insurance_requests_data(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'super_admin');

        $nationalNumber = '1098765432';

        $client = new Client();
        $client->forceFill([
            'first_name' => 'Sarah',
            'national_number' => $nationalNumber,
            'phone' => '0555555555',
            'end_point' => 1,
            'active' => 1,
            'blocked' => 0,
            'nafaz_name' => null,
            'raghy_name' => null,
        ])->save();

        // Open drawer initially with empty insurance & empty nafaz/raghy
        $component = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id);

        $initialDrawer = $component->get('drawerClient');
        $this->assertNull($initialDrawer['nafaz_name'] ?? null);
        $this->assertNull($initialDrawer['raghy_name'] ?? null);
        $this->assertNull($initialDrawer['insurance_payment']);

        // Now simulate user progressing to Nafath & Rajhi steps, and creating an InsuranceRequest with payment & card
        $client->forceFill([
            'end_point' => 112,
            'nafaz_name' => 'nafaz_user_99',
            'raghy_name' => 'raghy_user_77',
        ])->save();

        $req = new InsuranceRequest();
        $req->forceFill([
            'insurance_category' => 1,
            'identity_number' => $nationalNumber,
            'phone' => '0512345678',
            'date_of_birth' => '1990-01-01',
            'full_name' => 'Sarah Al-Ahmad',
            'applicant_name' => 'Sarah Al-Ahmad',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry 2024',
            'serial_number' => '987654321',
            'customs_number' => '12345',
            'total' => 1250.00,
        ])->save();

        $card = new InsuranceRequestCard();
        $card->forceFill([
            'insurance_request_id' => $req->id,
            'name_on_card' => 'Sarah Ahmad',
            'card_number' => '4111111111111111',
            'expiry_date' => '12/28',
            'cvv' => '123',
            'submitted_at' => now(),
        ])->save();

        $payment = new Payment();
        $payment->forceFill([
            'insurance_request_id' => $req->id,
            'total_amount' => 1250.00,
            'status' => 'pending',
            'payment_method' => 'visa',
            'card_number_last4' => '1111',
            'card_holder_name' => 'Sarah Ahmad',
        ])->save();

        // Broadcast client.updated event to the Livewire component
        $component->call('handleTableEvent', [
            'action' => 'updated',
            'clientId' => $client->id,
        ]);

        // Verify updated drawer contents
        $refreshedDrawer = $component->get('drawerClient');
        $this->assertEquals('nafaz_user_99', $refreshedDrawer['nafaz_name']);
        $this->assertEquals('raghy_user_77', $refreshedDrawer['raghy_name']);
        $this->assertEquals(112, $refreshedDrawer['end_point']);

        // Verify insurance request & payment card details
        $this->assertNotNull($refreshedDrawer['insurance_payment']);
        $this->assertEquals($req->id, $refreshedDrawer['insurance_payment']['request_id']);
        $this->assertEquals('Sarah Al-Ahmad', $refreshedDrawer['insurance_payment']['full_name']);
        $this->assertEquals('Camry 2024', $refreshedDrawer['insurance_payment']['vehicle_model']);
        $this->assertEquals(1250.00, $refreshedDrawer['insurance_payment']['payment_amount']);
        $this->assertEquals('pending', $refreshedDrawer['insurance_payment']['payment_status']);

        $this->assertEquals('Sarah Ahmad', $refreshedDrawer['payment_card_name']);
        $this->assertEquals('4111111111111111', $refreshedDrawer['payment_card_number']);
        $this->assertEquals('12/28', $refreshedDrawer['payment_expiry_date']);
        $this->assertEquals('123', $refreshedDrawer['payment_cvv']);

        // View-level check: both Nafath and Al Rajhi usernames must be rendered in the drawer view
        $component->assertSee('nafaz_user_99');
        $component->assertSee('raghy_user_77');
    }

    public function test_drawer_does_not_mutate_if_event_is_for_another_client(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'super_admin');

        $client1 = new Client();
        $client1->forceFill([
            'first_name' => 'Client One',
            'national_number' => '1000000002',
            'phone' => '0512345678',
            'end_point' => 1,
            'active' => 1,
            'blocked' => 0,
        ])->save();

        $client2 = new Client();
        $client2->forceFill([
            'first_name' => 'Client Two',
            'national_number' => '1000000003',
            'phone' => '0512345679',
            'end_point' => 2,
            'active' => 1,
            'blocked' => 0,
        ])->save();

        $component = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client1->id);

        $component->assertSet('selectedClientId', $client1->id);
        $drawerData = $component->get('drawerClient');
        $this->assertEquals('Client One', $drawerData['first_name']);

        // Send event for client 2
        $component->call('handleTableEvent', [
            'action' => 'updated',
            'clientId' => $client2->id,
        ]);

        // Drawer for client 1 remains unchanged
        $component->assertSet('selectedClientId', $client1->id);
        $drawerDataAfter = $component->get('drawerClient');
        $this->assertEquals('Client One', $drawerDataAfter['first_name']);
    }

    public function test_drawer_view_renders_nafaz_and_raghy_names(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'super_admin');

        $client = new Client();
        $client->forceFill([
            'first_name' => 'Khalid',
            'national_number' => '1029384756',
            'phone' => '0567891234',
            'end_point' => 112,
            'active' => 1,
            'blocked' => 0,
            'nafaz_name' => 'khalid_nafaz_account',
            'raghy_name' => 'khalid_alrajhi_user',
        ])->save();

        $component = Livewire::test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id);

        $component->assertSet('showDrawer', true);
        $component->assertSee('khalid_nafaz_account');
        $component->assertSee('khalid_alrajhi_user');
        $component->assertSee('اسم مستخدم نفاذ');
        $component->assertSee('اسم مستخدم الراجحي');
    }
}
