<?php

namespace Tests\Feature\Domains\Admin;

use App\Domains\Admin\Services\ClientMutationService;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for the ClientMutationService admin operations.
 */
final class ClientMutationServiceTest extends TestCase
{
    use RefreshDatabase;

    private ClientMutationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ClientMutationService::class);
    }

    // ─── Toggle Operations ──────────────────────────────────

    public function test_toggle_blocked_blocks_unblocked_client(): void
    {
        $client = Client::factory()->create(['blocked' => 0]);

        $result = $this->service->toggleBlocked($client->id);

        $this->assertEquals(1, $result->blocked);
    }

    public function test_toggle_blocked_unblocks_blocked_client(): void
    {
        $client = Client::factory()->create(['blocked' => 1]);

        $result = $this->service->toggleBlocked($client->id);

        $this->assertEquals(0, $result->blocked);
    }

    public function test_toggle_status_deactivates_active_client(): void
    {
        $client = Client::factory()->create(['active' => 1]);

        $result = $this->service->toggleStatus($client->id);

        $this->assertEquals(0, $result->active);
    }

    public function test_toggle_status_activates_inactive_client(): void
    {
        $client = Client::factory()->create(['active' => 0]);

        $result = $this->service->toggleStatus($client->id);

        $this->assertEquals(1, $result->active);
    }

    public function test_toggle_can_proceed(): void
    {
        $client = Client::factory()->create(['can_proceed' => false]);

        $result = $this->service->toggleCanProceed($client->id);

        $this->assertTrue((bool) $result->can_proceed);
    }

    // ─── Card Approval ──────────────────────────────────────

    public function test_approve_card_sets_status_and_allows_proceed(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
            'can_proceed' => false,
        ]);

        $result = $this->service->approveCard($client->id, 'Looks good');

        $this->assertEquals('approved', $result->card_approval_status);
        $this->assertTrue((bool) $result->can_proceed);
        $this->assertEquals('Looks good', $result->admin_notes);
        $this->assertNull($result->card_rejection_reason);
    }

    public function test_reject_card_sets_reason_and_blocks_proceed(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
            'can_proceed' => true,
        ]);

        $result = $this->service->rejectCard($client->id, 'Invalid card', 'Admin note');

        $this->assertEquals('rejected', $result->card_approval_status);
        $this->assertFalse((bool) $result->can_proceed);
        $this->assertEquals('Invalid card', $result->card_rejection_reason);
        $this->assertEquals('Admin note', $result->admin_notes);
    }

    // ─── Path Change ────────────────────────────────────────

    public function test_change_client_path_updates_endpoint(): void
    {
        $client = Client::factory()->create(['end_point' => 3]);

        $result = $this->service->changeClientPath($client->id, 7, 'Moving to step 7');

        $this->assertEquals(3, $result['old_endpoint']);
        $this->assertEquals(7, $result['new_endpoint']);
        $this->assertEquals(7, $result['client']->end_point);
    }

    // ─── Admin Notes ────────────────────────────────────────

    public function test_update_admin_notes(): void
    {
        $client = Client::factory()->create(['admin_notes' => null]);

        $result = $this->service->updateAdminNotes($client->id, 'ملاحظة جديدة');

        $this->assertEquals('ملاحظة جديدة', $result->admin_notes);
    }

    // ─── Bulk Operations ────────────────────────────────────

    public function test_bulk_delete_removes_clients(): void
    {
        $clients = Client::factory()->count(3)->create();
        $ids = $clients->pluck('id')->toArray();

        $result = $this->service->bulkOperation($ids, 'delete');

        $this->assertEquals(1, $result['status']);
        $this->assertDatabaseMissing('clients', ['id' => $ids[0]]);
        $this->assertDatabaseMissing('clients', ['id' => $ids[1]]);
    }

    public function test_bulk_deactivate_sets_active_zero(): void
    {
        $clients = Client::factory()->count(3)->create(['active' => 1]);
        $ids = $clients->pluck('id')->toArray();

        $result = $this->service->bulkOperation($ids, 5000);

        $this->assertEquals(1, $result['status']);
        foreach ($ids as $id) {
            $this->assertDatabaseHas('clients', ['id' => $id, 'active' => 0]);
        }
    }

    // ─── Event Processing ───────────────────────────────────

    public function test_process_stc_toggle(): void
    {
        $client = Client::factory()->create(['stc_a' => 0, 'end_point' => 5]);

        $result = $this->service->processEndpointEvent($client, ['is_stc' => 1]);

        $this->assertEquals(1, $result->stc_a);
    }

    public function test_process_endpoint_five_sets_otp(): void
    {
        $client = Client::factory()->create(['end_point' => 5]);

        $result = $this->service->processEndpointEvent($client, [
            'otp_number' => '1234',
        ]);

        $this->assertEquals('1234', $result->otp_number);
    }

    public function test_process_endpoint_six_confirmed(): void
    {
        $client = Client::factory()->create(['end_point' => 6]);

        $this->service->processEndpointEvent($client, ['confirmed' => true]);

        $client->refresh();
        $this->assertEquals(7, $client->end_point);
    }

    public function test_process_endpoint_six_rejected(): void
    {
        $client = Client::factory()->create(['end_point' => 6, 'confirmed_otp' => 1]);

        $this->service->processEndpointEvent($client, ['confirmed' => false]);

        $client->refresh();
        $this->assertEquals(5, $client->end_point);
        $this->assertEquals(0, $client->confirmed_otp);
    }

    // ─── Resolve Event View ─────────────────────────────────

    public function test_resolve_event_view_for_otp_steps(): void
    {
        $client = Client::factory()->create(['end_point' => 5]);
        $this->assertEquals('admin.dashboard.clients.send_otp', $this->service->resolveEventView($client));

        $client->end_point = 9;
        $this->assertEquals('admin.dashboard.clients.send_otp', $this->service->resolveEventView($client));
    }

    public function test_resolve_event_view_for_confirm_steps(): void
    {
        $client = Client::factory()->create(['end_point' => 6]);
        $this->assertEquals('admin.dashboard.clients.confirm_otp', $this->service->resolveEventView($client));

        $client->end_point = 10;
        $this->assertEquals('admin.dashboard.clients.confirm_otp', $this->service->resolveEventView($client));
    }

    public function test_resolve_event_view_for_nafed_step(): void
    {
        $client = Client::factory()->create(['end_point' => 11]);
        $this->assertEquals('admin.dashboard.clients.send_nafed_otp', $this->service->resolveEventView($client));
    }

    public function test_resolve_event_view_returns_null_for_unknown(): void
    {
        $client = Client::factory()->create(['end_point' => 3]);
        $this->assertNull($this->service->resolveEventView($client));
    }

    // ─── Steps Map ──────────────────────────────────────────

    public function test_steps_map_contains_all_steps(): void
    {
        $steps = $this->service->getStepsMap();

        $this->assertArrayHasKey(0, $steps);
        $this->assertArrayHasKey(12, $steps);
        $this->assertCount(13, $steps);
    }

    // ─── Reject Visa ────────────────────────────────────────

    public function test_reject_visa_sets_negative_one(): void
    {
        $client = Client::factory()->create(['verified_visa' => 1]);

        $result = $this->service->rejectVisa($client->id);

        $this->assertEquals(-1, $result->verified_visa);
    }
}
