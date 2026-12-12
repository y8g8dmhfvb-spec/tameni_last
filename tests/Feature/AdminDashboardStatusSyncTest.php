<?php

namespace Tests\Feature;

use App\Events\DashboardUpdated;
use App\Models\InsuranceRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AdminDashboardStatusSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_status_endpoint_requires_super_admin_authentication(): void
    {
        $this->get(route('super_admin.dashboard.statuses'))
            ->assertRedirect(route('super_admin.login'));
    }

    public function test_dashboard_renders_and_syncs_the_server_status(): void
    {
        $activeRequest = $this->createInsuranceRequest(1);
        $inactiveRequest = $this->createInsuranceRequest(0);
        $activeRequest->update([
            'card_number' => 'TEST_CARD_SECRET',
            'cvv' => 'TEST_CVV',
            'nafath_code' => 'TEST_VERIFICATION_CODE',
        ]);

        $this->withoutMiddleware();

        $dashboard = $this->get(route('super_admin.dashboard'));
        $dashboard->assertOk()
            ->assertSee('bg-success status-badge', false)
            ->assertSee('bg-danger status-badge', false)
            ->assertSee('نشط')
            ->assertSee('غير نشط')
            ->assertSee('REQ-00001')
            ->assertSee('Dashboard Status Test')
            ->assertSee('Corolla')
            ->assertSee('ملخص الدفع')
            ->assertSee('setInterval(refreshDashboardRequests, 15000)', false)
            ->assertDontSee('TEST_CARD_SECRET')
            ->assertDontSee('TEST_CVV')
            ->assertDontSee('TEST_VERIFICATION_CODE');

        $this->getJson(route('super_admin.dashboard.statuses'))
            ->assertOk()
            ->assertJsonPath('data.0.id', $activeRequest->id)
            ->assertJsonPath('data.0.status', 1)
            ->assertJsonPath('data.1.id', $inactiveRequest->id)
            ->assertJsonPath('data.1.status', 0);

        Event::fake([DashboardUpdated::class]);
        $activeRequest->update(['status' => 0]);

        Event::assertDispatched(DashboardUpdated::class, function (DashboardUpdated $event) use ($activeRequest): bool {
            return $event->eventType === 'insurance_request_status_updated'
                && $event->data === ['id' => $activeRequest->id, 'status' => 0]
                && $event->broadcastOn()[0]->name === 'private-dashboard';
        });

        $this->getJson(route('super_admin.dashboard.statuses'))
            ->assertOk()
            ->assertJsonPath('data.0.status', 0);
    }

    public function test_approval_actions_do_not_overwrite_the_active_status(): void
    {
        $insuranceRequest = $this->createInsuranceRequest(1);
        $this->withoutMiddleware();

        $this->postJson(route('super_admin.insurance_requests-approve', $insuranceRequest->id))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $insuranceRequest->id,
            'status' => 1,
            'request_status' => 'approved',
        ]);
    }

    private function createInsuranceRequest(int $status): InsuranceRequest
    {
        return InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => 1032312334,
            'applicant_name' => 'Dashboard Status Test',
            'full_name' => 'Dashboard Status Test',
            'phone' => '0501234567',
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Corolla',
            'status' => $status,
        ]);
    }
}
