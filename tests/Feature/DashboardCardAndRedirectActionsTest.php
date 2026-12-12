<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DashboardCardAndRedirectActionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::findOrCreate('access-dashboard', 'web');
        Permission::findOrCreate('dashboard-send-prompts', 'web');
        Permission::findOrCreate('dashboard-manage-cards', 'web');

        $this->admin = User::factory()->create();
        $this->admin->givePermissionTo(['access-dashboard', 'dashboard-send-prompts', 'dashboard-manage-cards']);
    }

    public function test_approve_card_updates_client_verified_visa_and_can_proceed(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
            'verified_visa' => 0,
            'can_proceed' => false,
        ]);

        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Card Test',
            'full_name' => 'Card Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);

        $response = $this->actingAs($this->admin)->postJson('/dashboard/approve-card', [
            'visitor_id' => $request->id,
            'client_id' => $client->id,
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $client->refresh();
        $this->assertSame('approved', $client->card_approval_status);
        $this->assertEquals(1, $client->verified_visa);
        $this->assertTrue((bool) $client->can_proceed);

        $request->refresh();
        $this->assertSame('approved', $request->request_status);
    }

    public function test_reject_card_updates_client_verified_visa_to_negative_one(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
            'verified_visa' => 0,
            'can_proceed' => true,
        ]);

        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Card Test',
            'full_name' => 'Card Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);

        $response = $this->actingAs($this->admin)->postJson('/dashboard/reject-card', [
            'visitor_id' => $request->id,
            'client_id' => $client->id,
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $client->refresh();
        $this->assertSame('rejected', $client->card_approval_status);
        $this->assertEquals(-1, $client->verified_visa);
        $this->assertFalse((bool) $client->can_proceed);

        $request->refresh();
        $this->assertSame('rejected', $request->request_status);
    }

    public function test_approve_card_resolves_client_by_visitor_when_client_id_omitted(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
            'verified_visa' => 0,
        ]);

        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Card Test',
            'full_name' => 'Card Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);

        $response = $this->actingAs($this->admin)->postJson('/dashboard/approve-card', [
            'visitor_id' => $request->id,
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $client->refresh();
        $this->assertEquals(1, $client->verified_visa);
        $this->assertSame('approved', $client->card_approval_status);
    }

    public function test_card_approval_is_visible_to_waiting_customer_and_advances_step_seven(): void
    {
        $client = Client::factory()->create([
            'end_point' => 7,
            'card_approval_status' => 'pending',
            'verified_visa' => 0,
            'can_proceed' => false,
        ]);
        $visitor = $this->createVisitorFor($client);

        $this->actingAs($this->admin)->postJson('/dashboard/approve-card', [
            'visitor_id' => $visitor->id,
            'client_id' => $client->id,
        ])->assertOk()->assertJson(['success' => true]);

        // The customer's next poll sees the decision immediately; no stale pending state.
        $this->withSession([
            'current_client_id' => $client->id,
            'current_national_number' => $client->national_number,
        ])->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]))
            ->assertOk()->assertJson(['status' => 1]);

        $this->post(route('stepSevenAction'), [
            'client_id' => $client->id,
            'national_number' => $client->national_number,
        ])->assertRedirect(route('stepEightView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));
    }

    public function test_card_rejection_is_visible_to_waiting_customer_without_being_overridden_by_approval_signal(): void
    {
        $client = Client::factory()->create([
            'end_point' => 7,
            'card_approval_status' => 'pending',
            'verified_visa' => 0,
            'can_proceed' => true,
        ]);
        $visitor = $this->createVisitorFor($client);

        $this->actingAs($this->admin)->postJson('/dashboard/reject-card', [
            'visitor_id' => $visitor->id,
            'client_id' => $client->id,
        ])->assertOk()->assertJson(['success' => true]);

        // Rejection takes precedence over end_point=7, which otherwise signals approval.
        $this->withSession([
            'current_client_id' => $client->id,
            'current_national_number' => $client->national_number,
        ])->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]))
            ->assertOk()->assertJson(['status' => 2]);

        $client->refresh();
        $this->assertSame('rejected', $client->card_approval_status);
        $this->assertEquals(-1, $client->verified_visa);
        $this->assertFalse((bool) $client->can_proceed);
    }

    public function test_redirect_is_visible_to_customer_and_resolves_to_the_selected_next_step(): void
    {
        $client = Client::factory()->create([
            'end_point' => 7,
            'can_proceed' => false,
        ]);
        $visitor = $this->createVisitorFor($client);

        $this->actingAs($this->admin)->postJson('/dashboard/redirect-user', [
            'visitor_id' => $visitor->id,
            'client_id' => $client->id,
            'end_point' => 5,
        ])->assertOk()->assertJson(['success' => true]);

        $this->withSession([
            'current_client_id' => $client->id,
            'current_national_number' => $client->national_number,
        ])->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]))
            ->assertOk()->assertJson(['status' => 1]);

        $this->post(route('stepSevenAction'), [
            'client_id' => $client->id,
            'national_number' => $client->national_number,
        ])->assertRedirect(route('stepSixView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $client->refresh();
        $this->assertSame(5, $client->end_point);
        $this->assertTrue((bool) $client->can_proceed);
    }

    private function createVisitorFor(Client $client): InsuranceRequest
    {
        return InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Dashboard Integration Test',
            'full_name' => 'Dashboard Integration Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);
    }

    public function test_redirect_user_updates_client_end_point_and_proceed(): void
    {
        $client = Client::factory()->create([
            'end_point' => 5,
        ]);

        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Redirect Test',
            'full_name' => 'Redirect Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'status' => 1,
        ]);

        $response = $this->actingAs($this->admin)->postJson('/dashboard/redirect-user', [
            'visitor_id' => $request->id,
            'client_id' => $client->id,
            'end_point' => 8,
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $client->refresh();
        $this->assertSame(8, $client->end_point);
        $this->assertTrue((bool) $client->can_proceed);
    }
}
