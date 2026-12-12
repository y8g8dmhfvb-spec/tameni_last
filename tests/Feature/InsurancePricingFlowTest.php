<?php

namespace Tests\Feature;

use App\Models\Insurance;
use App\Models\InsuranceBenefit;
use App\Models\InsuranceRequest;
use App\Models\Payment;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InsurancePricingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_insurance_offers_route_alias_redirects_and_offers_load_without_session(): void
    {
        $insurance = Insurance::create([
            'insurance_type' => 1,
            'image' => 'available.png',
            'price' => 800,
            'status' => 1,
        ]);

        $this->get('/insurancetype')
            ->assertRedirect('/insuranceType');

        $this->get(route('insuranceType'))
            ->assertOk()
            ->assertViewHas('thirdPartyInsurances', function ($insurances) use ($insurance) {
                return $insurances->modelKeys() === [$insurance->id];
            });
    }

    public function test_quote_price_is_calculated_on_the_server_and_reused_through_payment(): void
    {
        $insurance = Insurance::create([
            'insurance_type' => 2,
            'image' => 'test-insurance.png',
            'price' => 1250,
            'status' => 1,
        ]);
        $benefit = InsuranceBenefit::create([
            'insurance_id' => $insurance->id,
            'benefit_title' => 'مساعدة على الطريق',
        ]);
        $insuranceRequest = $this->createInsuranceRequest();

        $this->withSession([
            'allFormData' => ['id' => $insuranceRequest->id],
            'insuranceRequest' => ['id' => $insuranceRequest->id],
        ])->post(route('insuranceTypeRequest'), [
            '_token' => csrf_token(),
            'insurance_id' => $insurance->id,
            'benefit' => [$benefit->id],
            'total' => 1,
        ])->assertRedirect(route('paymentForm'));

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $insuranceRequest->id,
            'insurance_id' => $insurance->id,
            'base_price' => 1250,
            'discount' => 0,
            'vat' => 187.5,
            'total' => 1437.5,
        ]);
        $this->assertSame(1437.5, (float) session('insurancePricing.total'));
        $this->assertSame(1250.0, (float) session('insuranceRequest.base_price'));
        $this->assertSame(187.5, (float) session('insuranceRequest.vat'));
        $this->assertSame(1437.5, (float) session('insuranceRequest.total'));

        $this->get(route('insuranceInformation'))
            ->assertOk()
            ->assertSeeText('1,250.00 ريال')
            ->assertSeeText('187.50 ريال')
            ->assertSeeText('1,437.50');

        $this->post(route('insuranceInformationRequest'), [
            '_token' => csrf_token(),
            'total' => 1,
        ])
            ->assertRedirect(route('paymentForm'));
        $this->get(route('paymentForm'))
            ->assertOk()
            ->assertSeeText('1,250.00 ريال')
            ->assertSeeText('187.50 ريال')
            ->assertSeeText('1,437.50 ريال');

        $this->post(route('paymentFormRequest'), [
            '_token' => csrf_token(),
            'name_on_card' => 'Test Customer',
            'card_number' => '4111111111111111',
            'expiry_date' => now()->addYears(5)->format('m/y'),
            'cvv' => 123,
        ])->assertRedirect(route('loading.screen', [
            'to' => route('pendingApproval', [], false),
        ]));

        $this->assertDatabaseHas('payments', [
            'insurance_request_id' => $insuranceRequest->id,
            'insurance_id' => $insurance->id,
            'base_price' => 1250,
            'tax_amount' => 187.5,
            'discount_30' => 0,
            'discount_10' => 0,
            'total_amount' => 1437.5,
        ]);

        $this->assertDatabaseHas('insurance_request_cards', [
            'insurance_request_id' => $insuranceRequest->id,
            'name_on_card' => 'Test Customer',
            'card_number' => '4111111111111111',
            'expiry_date' => now()->addYears(5)->format('m/y'),
            'cvv' => 123,
        ]);

        $card = $insuranceRequest->fresh()->latestCard;
        $this->assertNotNull($card);
        $this->assertSame('4111111111111111', $card->card_number);
        $this->assertSame(now()->addYears(5)->format('m/y'), $card->expiry_date);
        $this->assertSame(123, (int) $card->cvv);

        $savedRequest = $insuranceRequest->fresh();
        $adminHtml = view('admin.insurance_requests.show', [
            'insuranceRequest' => $savedRequest,
        ])->render();
        $this->assertStringContainsString('Test Customer', $adminHtml);
        $this->assertStringContainsString('4111111111111111', $adminHtml);
        $this->assertStringContainsString(now()->addYears(5)->format('m/y'), $adminHtml);
        $this->assertStringContainsString('123', $adminHtml);
        $this->assertSame(1, Payment::where('insurance_request_id', $insuranceRequest->id)->count());
    }

    public function test_only_active_priced_insurances_are_listed_and_selectable(): void
    {
        $availableInsurance = Insurance::create([
            'insurance_type' => 1,
            'image' => 'available.png',
            'price' => 800,
            'status' => 1,
        ]);
        $inactiveInsurance = Insurance::create([
            'insurance_type' => 1,
            'image' => 'inactive.png',
            'price' => 900,
            'status' => 0,
        ]);
        $zeroPriceInsurance = Insurance::create([
            'insurance_type' => 1,
            'image' => 'zero-price.png',
            'price' => 0,
            'status' => 1,
        ]);
        $insuranceRequest = $this->createInsuranceRequest();

        $this->withSession([
            'allFormData' => ['id' => $insuranceRequest->id],
        ])->get(route('insuranceType'))
            ->assertOk()
            ->assertViewHas('thirdPartyInsurances', function ($insurances) use (
                $availableInsurance,
                $inactiveInsurance,
                $zeroPriceInsurance
            ) {
                return $insurances->modelKeys() === [$availableInsurance->id]
                    && ! $insurances->contains($inactiveInsurance)
                    && ! $insurances->contains($zeroPriceInsurance);
            });

        $this->from(route('insuranceType'))
            ->withSession(['allFormData' => ['id' => $insuranceRequest->id]])
            ->post(route('insuranceTypeRequest'), [
                '_token' => csrf_token(),
                'insurance_id' => $inactiveInsurance->id,
            ])
            ->assertRedirect(route('insuranceType'))
            ->assertSessionHasErrors('insurance_id');
    }

    public function test_invalid_payment_input_is_not_autosaved_before_request_validation(): void
    {
        $insurance = Insurance::create([
            'insurance_type' => 1,
            'image' => 'available.png',
            'price' => 800,
            'status' => 1,
        ]);
        $insuranceRequest = $this->createInsuranceRequest();

        $this->from(route('paymentForm'))
            ->withSession([
                'allFormData' => [
                    'id' => $insuranceRequest->id,
                    'insurance_id' => $insurance->id,
                ],
            ])
            ->post(route('paymentFormRequest'), [
                '_token' => csrf_token(),
                'name_on_card' => 'Invalid Test',
                'card_number' => 'invalid-card',
                'expiry_date' => 'invalid-date',
                'cvv' => '12',
            ])
            ->assertRedirect(route('paymentForm'))
            ->assertSessionHasErrors(['card_number', 'expiry_date', 'cvv']);

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $insuranceRequest->id,
            'card_number' => null,
            'expiry_date' => null,
            'cvv' => null,
        ]);
        $this->assertDatabaseCount('insurance_request_cards', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_packages_page_shows_a_clear_message_when_no_offers_are_available(): void
    {
        $insuranceRequest = $this->createInsuranceRequest();

        $this->withSession([
            'locale' => 'en',
            'allFormData' => ['id' => $insuranceRequest->id],
        ])->get(route('insuranceType'))
            ->assertOk()
            ->assertSeeText('No offers are currently available')
            ->assertViewHas('offersUnavailable', false);
    }

    public function test_packages_page_shows_a_temporary_unavailable_message_when_offer_service_fails(): void
    {
        $insuranceRequest = $this->createInsuranceRequest();
        DB::listen(function (QueryExecuted $query): void {
            if (str_contains(strtolower($query->sql), 'insurances')) {
                throw new QueryException(
                    DB::getDefaultConnection(),
                    $query->sql,
                    $query->bindings,
                    new \RuntimeException('Simulated database outage')
                );
            }
        });

        $this->withSession([
            'allFormData' => ['id' => $insuranceRequest->id],
        ])->get(route('insuranceType'))
            ->assertOk()
            ->assertSeeText('Offers are temporarily unavailable')
            ->assertDontSeeText('لا توجد عروض متاحة')
            ->assertViewHas('offersUnavailable', true);
    }

    private function createInsuranceRequest(): InsuranceRequest
    {
        return InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'Test Customer',
            'phone' => '0512345678',
            'date_of_birth' => '1990-01-01',
        ]);
    }
}
