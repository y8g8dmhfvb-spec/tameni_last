<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Card approve / reject, end to end over HTTP.
 *
 * An admin presses the button (POST through the real routes, middleware and gates), then the
 * customer's waiting page asks GET /getEndPoint/{id} from its own session, exactly as the
 * fallback poller does. The Reverb event carries the same ClientWaitStatus, so what this
 * endpoint answers is what the customer sees.
 *
 * Customer status codes (ClientWaitStatus): 0 wait, 1 proceed, 2 card rejected, 3 redirect, 4 blocked.
 *
 * Both dashboards are covered:
 *   POST /clients/{id}/approve-card | reject-card   client control page (ClientMutationService)
 *   POST /dashboard/approve-card | reject-card      live monitoring dashboard (ReferenceDashboardController)
 */
class CardApprovalFlowTest extends TestCase
{
    use RefreshDatabase;

    // ── helpers ─────────────────────────────────────────────────────────────

    private function admin(int $status = 1, int $type = 1): Admin
    {
        $admin = new Admin();
        $admin->forceFill([
            'name' => "Admin s{$status} t{$type}",
            'email' => Str::random(8).'@example.test',
            'phone' => '0500000000',
            'password' => bcrypt('secret'),
            'status' => $status,
            'type' => $type,
        ])->save();

        return $admin;
    }

    /** A customer waiting for the card decision on the given step. */
    private function waitingClient(int $endPoint, array $extra = []): Client
    {
        $client = new Client();
        $client->forceFill($extra + [
            'first_name' => 'Card',
            'last_name' => 'Test',
            'phone' => '05'.random_int(10000000, 99999999),
            'national_number' => '1'.random_int(100000000, 999999999),
            'end_point' => $endPoint,
            'verified_visa' => 0,
            'blocked' => 0,
            'card_approval_status' => 'pending',
        ])->save();

        return $client->fresh();
    }

    /** What the customer's waiting page gets back, polled from the customer's own session. */
    private function customerSees(Client $client): TestResponse
    {
        // A fresh app instance per call would drop the admin login; reset guards instead so
        // this request is anonymous, like the customer's browser.
        $this->app['auth']->forgetGuards();

        return $this->withSession(['current_client_id' => $client->id])
            ->getJson("/getEndPoint/{$client->id}");
    }

    private function asAdmin(?Admin $admin = null): static
    {
        return $this->actingAs($admin ?? $this->admin(), 'super_admin');
    }

    private function approveFromClientPage(Client $client): TestResponse
    {
        return $this->asAdmin()->post("/clients/{$client->id}/approve-card", ['admin_notes' => 'ok']);
    }

    private function rejectFromClientPage(Client $client, array $data = ['rejection_reason' => 'Card details do not match']): TestResponse
    {
        return $this->asAdmin()->post("/clients/{$client->id}/reject-card", $data);
    }

    private function approveFromDashboard(Client $client): TestResponse
    {
        return $this->asAdmin()->postJson('/dashboard/approve-card', ['visitor_id' => 0, 'client_id' => $client->id]);
    }

    private function rejectFromDashboard(Client $client): TestResponse
    {
        return $this->asAdmin()->postJson('/dashboard/reject-card', ['visitor_id' => 0, 'client_id' => $client->id]);
    }

    // ── client control page: approve ───────────────────────────────────────

    public function test_approve_on_step_6_moves_customer_to_step_7_and_lets_them_proceed(): void
    {
        $client = $this->waitingClient(6);
        $this->customerSees($client)->assertOk()->assertJson(['status' => 0, 'end_point' => 6]);

        $this->approveFromClientPage($client)->assertRedirect();

        $client->refresh();
        $this->assertSame(1, (int) $client->verified_visa);
        $this->assertSame(7, (int) $client->end_point);
        $this->assertSame('approved', $client->card_approval_status);
        $this->assertTrue((bool) $client->can_proceed);
        $this->assertNull($client->redirect_step);
        $this->customerSees($client)->assertOk()->assertExactJson(['status' => 1]);
    }

    public function test_approve_on_step_10_moves_customer_to_step_11_and_lets_them_proceed(): void
    {
        $client = $this->waitingClient(10);

        $this->approveFromClientPage($client)->assertRedirect();

        $client->refresh();
        $this->assertSame(1, (int) $client->verified_visa);
        $this->assertSame(11, (int) $client->end_point);
        $this->customerSees($client)->assertOk()->assertExactJson(['status' => 1]);
    }

    public function test_approve_outside_a_card_wait_step_does_not_move_the_customer(): void
    {
        $client = $this->waitingClient(8);

        $this->approveFromClientPage($client)->assertRedirect();

        $client->refresh();
        $this->assertSame(1, (int) $client->verified_visa);
        $this->assertSame(8, (int) $client->end_point);
        $this->customerSees($client)->assertOk()->assertJson(['status' => 0, 'end_point' => 8]);
    }

    public function test_approve_clears_a_pending_operator_redirect(): void
    {
        $client = $this->waitingClient(6, ['redirect_step' => 3]);
        $this->customerSees($client)->assertOk()->assertJson(['status' => 3]);

        $this->approveFromClientPage($client)->assertRedirect();

        $this->customerSees($client->refresh())->assertOk()->assertExactJson(['status' => 1]);
    }

    // ── client control page: reject ────────────────────────────────────────

    public function test_reject_sends_customer_back_to_card_entry(): void
    {
        $client = $this->waitingClient(6);

        $this->rejectFromClientPage($client)->assertRedirect();

        $client->refresh();
        $this->assertSame(-1, (int) $client->verified_visa);
        $this->assertSame('rejected', $client->card_approval_status);
        $this->assertSame('Card details do not match', $client->card_rejection_reason);
        $this->assertFalse((bool) $client->can_proceed);
        $this->assertSame(6, (int) $client->end_point, 'reject does not change the step number');
        $this->customerSees($client)->assertOk()->assertExactJson(['status' => 2]);
    }

    public function test_reject_wins_over_an_end_point_that_would_mean_proceed(): void
    {
        $client = $this->waitingClient(7);
        $this->customerSees($client)->assertOk()->assertExactJson(['status' => 1]);

        $this->rejectFromClientPage($client)->assertRedirect();

        $this->customerSees($client->refresh())->assertOk()->assertExactJson(['status' => 2]);
    }

    public function test_reject_clears_a_pending_operator_redirect(): void
    {
        $client = $this->waitingClient(6, ['redirect_step' => 3]);

        $this->rejectFromClientPage($client)->assertRedirect();

        $client->refresh();
        $this->assertNull($client->redirect_step);
        $this->customerSees($client)->assertOk()->assertExactJson(['status' => 2]);
    }

    public function test_reject_without_a_reason_changes_nothing(): void
    {
        $client = $this->waitingClient(6);

        $this->rejectFromClientPage($client, [])->assertSessionHasErrors('rejection_reason');

        $client->refresh();
        $this->assertSame(0, (int) $client->verified_visa);
        $this->assertSame('pending', $client->card_approval_status);
        $this->customerSees($client)->assertOk()->assertJson(['status' => 0, 'end_point' => 6]);
    }

    // ── authorization ──────────────────────────────────────────────────────

    public function test_disabled_admin_cannot_approve_or_reject(): void
    {
        $client = $this->waitingClient(6);
        $disabled = $this->admin(status: 0);

        $this->asAdmin($disabled)->post("/clients/{$client->id}/approve-card")->assertForbidden();
        $this->asAdmin($disabled)->post("/clients/{$client->id}/reject-card", ['rejection_reason' => 'x'])->assertForbidden();

        $client->refresh();
        $this->assertSame(0, (int) $client->verified_visa);
        $this->assertSame(6, (int) $client->end_point);
    }

    public function test_guest_cannot_approve_or_reject(): void
    {
        $client = $this->waitingClient(6);

        $this->post("/clients/{$client->id}/approve-card")->assertRedirect();
        $this->post("/clients/{$client->id}/reject-card", ['rejection_reason' => 'x'])->assertRedirect();

        $client->refresh();
        $this->assertSame(0, (int) $client->verified_visa);
        $this->assertSame('pending', $client->card_approval_status);
    }

    // ── parity: both dashboards give the customer the same result ──────────

    public function test_live_dashboard_approve_matches_client_page(): void
    {
        foreach ([6 => 7, 10 => 11] as $from => $to) {
            $client = $this->waitingClient($from);

            $this->approveFromDashboard($client)->assertOk()->assertJson(['success' => true]);

            $client->refresh();
            $this->assertSame(1, (int) $client->verified_visa);
            $this->assertSame($to, (int) $client->end_point);
            $this->customerSees($client)->assertOk()->assertExactJson(['status' => 1]);
        }
    }

    public function test_live_dashboard_reject_matches_client_page(): void
    {
        $client = $this->waitingClient(6, ['redirect_step' => 3]);

        $this->rejectFromDashboard($client)->assertOk()->assertJson(['success' => true]);

        $client->refresh();
        $this->assertSame(-1, (int) $client->verified_visa);
        $this->assertNull($client->redirect_step);
        $this->assertSame(6, (int) $client->end_point);
        $this->customerSees($client)->assertOk()->assertExactJson(['status' => 2]);
    }
}
