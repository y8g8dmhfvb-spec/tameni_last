<?php

namespace Tests\Feature;

use App\Models\InsuranceRequest;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPolicyLookupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('ar');
    }

    public function test_customer_can_find_a_request_by_identity_and_serial_number(): void
    {
        $insuranceRequest = $this->createRequest([
            'serial_number' => '1234564321',
        ]);

        $this->post(route('customer.policies.lookup'), [
            'identity_number' => '1234567890',
            'vehicle_identifier' => '1234564321',
        ])
            ->assertOk()
            ->assertSee('#' . $insuranceRequest->id)
            ->assertSee('••••••7890')
            ->assertSee('••••••4321')
            ->assertDontSee('Test Applicant');
    }

    public function test_customer_can_find_a_request_by_identity_and_customs_number(): void
    {
        $insuranceRequest = $this->createRequest([
            'serial_number' => null,
            'customs_number' => '9876543210',
        ]);

        $this->post(route('customer.policies.lookup'), [
            'identity_number' => '1234567890',
            'vehicle_identifier' => '9876543210',
        ])
            ->assertOk()
            ->assertSee('#' . $insuranceRequest->id);
    }

    public function test_lookup_shows_payment_and_insurer_only_from_a_linked_payment(): void
    {
        $insuranceRequest = $this->createRequest([
            'serial_number' => '1234564321',
        ]);

        Payment::create([
            'insurance_request_id' => $insuranceRequest->id,
            'payment_method' => 'mada',
            'card_number_last4' => '1234',
            'card_holder_name' => 'Test payer',
            'insurance_company' => 'Test insurer',
            'status' => 'completed',
        ]);

        $this->post(route('customer.policies.lookup'), [
            'identity_number' => '1234567890',
            'vehicle_identifier' => '1234564321',
        ])
            ->assertOk()
            ->assertSeeText('Test insurer')
            ->assertSeeText('Completed');
    }

    public function test_lookup_requires_both_identifiers_to_match_the_same_request(): void
    {
        $insuranceRequest = $this->createRequest([
            'serial_number' => '1234567890',
        ]);

        $this->post(route('customer.policies.lookup'), [
            'identity_number' => '1098765432',
            'vehicle_identifier' => '1234567890',
        ])
            ->assertOk()
            ->assertSeeText('No matching request was found')
            ->assertDontSee('Test model');
    }

    public function test_lookup_validates_both_identifier_fields_without_flashing_them(): void
    {
        $this->post(route('customer.policies.lookup'), [
            'identity_number' => '123',
            'vehicle_identifier' => 'abc',
        ])
            ->assertUnprocessable()
            ->assertSeeText('Enter a 10-digit identity or residence number.')
            ->assertSessionMissing('_old_input');
    }

    private function createRequest(array $attributes): InsuranceRequest
    {
        return InsuranceRequest::create(array_merge([
            'insurance_category' => 1,
            'new_insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'Test Applicant',
            'phone' => '501234567',
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_type' => 'Sedan',
            'vehicle_model' => 'Test model',
            'manufacturing_year' => 2024,
            'request_status' => 'pending',
        ], $attributes));
    }
}
