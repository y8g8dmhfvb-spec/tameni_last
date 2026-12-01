<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

/**
 * Payment Flow Tests
 *
 * Tests the payment flow controller, session management,
 * contact data submission, and payment submission.
 */
class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    // ─── Payment Initiation ─────────────────────────────────────

    public function test_payment_page_loads_with_valid_session(): void
    {
        $client = Client::factory()->atStep(12)->create();

        session([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->get(route('frontend.newGoToPay'));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.newPayment');
    }

    public function test_payment_page_loads_with_query_params(): void
    {
        $client = Client::factory()->atStep(12)->create();

        $response = $this->get(route('frontend.newGoToPay', [
            'amount' => 1500,
            'client_id' => $client->id,
        ]));

        $response->assertStatus(200);
    }

    public function test_payment_page_redirects_without_session(): void
    {
        Session::flush();

        $response = $this->get(route('frontend.newGoToPay'));

        // Controller redirects when payment session data is missing
        $response->assertRedirect();
    }

    // ─── Payment Step 2 ─────────────────────────────────────────

    public function test_payment_step2_page_loads_with_valid_session(): void
    {
        $client = Client::factory()->atStep(12)->create();

        session([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->get(route('frontend.newGoToPayStep2'));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.newGoToPayStep2');
    }

    public function test_payment_step2_redirects_without_session(): void
    {
        Session::flush();

        $response = $this->get(route('frontend.newGoToPayStep2'));

        $response->assertRedirect();
    }

    // ─── Contact Data Submission ────────────────────────────────

    public function test_submit_contact_data_redirects_to_step2(): void
    {
        $client = Client::factory()->atStep(12)->create();

        $this->withSession([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->from(route('frontend.newGoToPay'))
            ->post(route('frontend.newGoToStep3'), [
            '_token' => csrf_token(),
            'contactName' => 'محمد العلي',
            'contactPhone' => '0501234567',
        ]);

        $response->assertRedirect(route('frontend.newGoToPayStep2'));
    }

    // ─── Payment Submission ─────────────────────────────────────

    public function test_submit_payment_validates_required_fields(): void
    {
        $client = Client::factory()->atStep(12)->create();

        $this->withSession([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->from(route('frontend.newGoToPayStep2'))
            ->post(route('frontend.newPaymentSubmit'), [
            '_token' => csrf_token(),
        ]);

        $response->assertSessionHasErrors([
            'name',
            'last_name',
            'visa_number',
            'visa_end_month',
            'visa_end_year',
            'visa_vcc',
        ]);
    }

    public function test_submit_payment_validates_visa_number_format(): void
    {
        $client = Client::factory()->atStep(12)->create();

        $this->withSession([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->from(route('frontend.newGoToPayStep2'))
            ->post(route('frontend.newPaymentSubmit'), [
            '_token' => csrf_token(),
            'name' => 'محمد',
            'last_name' => 'العلي',
            'visa_number' => '12345', // wrong length
            'visa_end_month' => 12,
            'visa_end_year' => 2027,
            'visa_vcc' => '123',
        ]);

        $response->assertSessionHasErrors('visa_number');
    }

    public function test_submit_payment_validates_cvv_format(): void
    {
        $client = Client::factory()->atStep(12)->create();

        $this->withSession([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->from(route('frontend.newGoToPayStep2'))
            ->post(route('frontend.newPaymentSubmit'), [
            '_token' => csrf_token(),
            'name' => 'محمد',
            'last_name' => 'العلي',
            'visa_number' => '4111111111111111',
            'visa_end_month' => 12,
            'visa_end_year' => 2027,
            'visa_vcc' => '12', // must be 3 digits
        ]);

        $response->assertSessionHasErrors('visa_vcc');
    }

    public function test_submit_payment_with_valid_data_redirects(): void
    {
        $client = Client::factory()->atStep(12)->create();

        $this->withSession([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->from(route('frontend.newGoToPayStep2'))
            ->post(route('frontend.newPaymentSubmit'), [
            '_token' => csrf_token(),
            'identity_number' => $client->national_number,
            'name' => 'محمد',
            'last_name' => 'العلي',
            'phone' => '0501234567',
            'visa_number' => '4111111111111111',
            'visa_end_month' => 12,
            'visa_end_year' => 2027,
            'visa_vcc' => '123',
        ]);

        $response->assertRedirect(route('frontend.newGoToPayStep2'));
    }

    // ─── Blocked Client Protection ──────────────────────────────

    public function test_blocked_client_redirected_from_payment(): void
    {
        $client = Client::factory()->create([
            'end_point' => 12,
            'blocked' => 1,
        ]);

        $this->withSession([
            'current_client_id' => $client->id,
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->get(route('frontend.newGoToPay'));

        $response->assertRedirect(route('landing'));
    }
}
