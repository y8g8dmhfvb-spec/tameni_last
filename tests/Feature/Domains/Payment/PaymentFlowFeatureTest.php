<?php

namespace Tests\Feature\Domains\Payment;

use App\Domains\Payment\Services\PaymentFlowService;
use App\Exceptions\MissingPaymentSessionException;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * Feature tests for the payment flow controller and service integration.
 */
final class PaymentFlowFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_initiate_payment_stores_session_data(): void
    {
        $client = Client::factory()->create();

        $response = $this->get(route('frontend.newGoToPay', [
            'amount' => 1500.00,
            'client_id' => $client->id,
        ]));

        $response->assertStatus(200);
        $this->assertEquals(1500.00, session('payment.amount'));
        $this->assertEquals($client->id, session('payment.client_id'));
    }

    public function test_payment_step2_requires_session_data(): void
    {
        $this->expectException(MissingPaymentSessionException::class);

        $service = new PaymentFlowService();
        $service->preparePaymentStep2Data();
    }

    public function test_payment_step2_with_valid_session(): void
    {
        $client = Client::factory()->create();

        session([
            'payment.amount' => 2000.00,
            'payment.client_id' => $client->id,
        ]);

        $response = $this->get(route('frontend.newGoToPayStep2'));
        $response->assertStatus(200);
    }

    public function test_submit_contact_data_stores_in_session(): void
    {
        $this->withSession([]);
        $this->from(route('frontend.newGoToPay'))
            ->post(route('frontend.newGoToStep3'), [
            '_token' => csrf_token(),
            'contactName' => 'أحمد',
            'contactEmail' => 'ahmed@test.com',
            'contactPhone' => '0501234567',
            'contactAddress' => 'الرياض',
        ]);

        $this->assertEquals('أحمد', session('payment.contact.contactName'));
    }

    public function test_clear_payment_session_removes_all_data(): void
    {
        session([
            'payment.amount' => 1500.00,
            'payment.client_id' => 1,
            'payment.contact' => ['name' => 'test'],
        ]);

        $service = new PaymentFlowService();
        $service->clearPaymentSession();

        $this->assertNull(session('payment.amount'));
        $this->assertNull(session('payment.client_id'));
        $this->assertNull(session('payment.contact'));
    }

    public function test_calculate_discounted_amount(): void
    {
        $service = new PaymentFlowService();

        // Default 25% discount
        $this->assertEquals(1125.00, $service->calculateDiscountedAmount(1500.00));

        // Custom 10% discount
        $this->assertEquals(1350.00, $service->calculateDiscountedAmount(1500.00, 0.10));

        // No discount
        $this->assertEquals(1500.00, $service->calculateDiscountedAmount(1500.00, 0.0));
    }

    public function test_process_payment_client_creates_new_client(): void
    {
        $service = new PaymentFlowService();

        $client = $service->processPaymentClient('1234567890', [
            'name' => 'أحمد',
            'last_name' => 'محمد',
            'phone' => '0501234567',
            'visa_number' => '4111111111111111',
            'visa_end_month' => '12',
            'visa_end_year' => '2028',
            'visa_vcc' => '123',
        ], []);

        $this->assertDatabaseHas('clients', [
            'national_number' => '1234567890',
            'first_name' => 'أحمد',
            'last_name' => 'محمد',
        ]);
    }

    public function test_process_payment_client_updates_existing_client(): void
    {
        $existing = Client::factory()->create([
            'national_number' => '9876543210',
            'first_name' => 'قديم',
        ]);

        $service = new PaymentFlowService();

        $client = $service->processPaymentClient('9876543210', [
            'name' => 'جديد',
            'last_name' => 'الاسم',
            'phone' => '0509876543',
            'visa_number' => '4111111111111111',
            'visa_end_month' => '06',
            'visa_end_year' => '2027',
            'visa_vcc' => '456',
        ], []);

        $this->assertEquals($existing->id, $client->id);
        $this->assertEquals('جديد', $client->first_name);
    }
}
