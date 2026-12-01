<?php

namespace Tests\Feature;

use App\Http\Controllers\Dashboard\ClientAdminController;
use App\Models\Client;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InsuranceStatementsSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_statements_submission_is_persisted_and_shown_in_customer_and_admin_views(): void
    {
        $insurance = Insurance::create([
            'insurance_type' => 2,
            'image' => 'test-insurance.png',
            'price' => 18000,
            'status' => 1,
        ]);
        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'new_insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'اختبار العميل',
            'phone' => '0511111111',
            'date_of_birth' => '1990-01-01',
            'insurance_id' => $insurance->id,
            'serial_number' => 'SERIAL-123',
            'customs_number' => '1234567890',
        ]);

        $payload = $this->validPayload();
        $payload['insurance_id'] = 999;
        $payload['total'] = 1;

        $this->from(route('insuranceStatements'))
            ->withSession([
            'insuranceRequest' => [
                'id' => $request->id,
                'insurance_id' => $insurance->id,
                'identity_number' => '1234567890',
                'serial_number' => 'SERIAL-123',
                'customs_number' => '1234567890',
            ],
            ]);
        $payload['_token'] = csrf_token();
        $response = $this->post(route('insuranceStatementsRequest'), $payload);

        if (! $response->isRedirect()) {
            $message = $response->isView()
                ? $response->viewData('th')?->getMessage()
                : $response->getContent();

            $this->fail($message ?? 'Expected the validated request to redirect.');
        }

        $response->assertSessionHasNoErrors()->assertRedirect(route('insuranceType'));
        $this->assertDatabaseCount('insurance_requests', 1);

        $this->get(route('insuranceType'))->assertOk();
        $this->get(route('insuranceType'))->assertOk();
        $this->get(route('insuranceStatements'))
            ->assertOk()
            ->assertSee('id="insuranceForm"', false);

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $request->id,
            'full_name' => 'اسم العميل للاختبار',
            'identity_number' => '1234567890',
            'phone' => '0512345678',
            'region' => 'riyadh',
            'insurance_type' => 2,
            'vehicle_type' => 'sedan',
            'vehicle_model' => 'كامري',
            'serial_number' => 'SERIAL-123',
            'customs_number' => '1234567890',
            'manufacturing_year' => 2020,
            'insurance_id' => $insurance->id,
            'total' => null,
        ]);

        $this->assertFalse(session('insuranceRequest.has_additional_driver'));
        $this->assertSame('SERIAL-123', session('allFormData.serial_number'));

        $this->get(route('insuranceInformation'))
            ->assertOk()
            ->assertSeeText('اسم العميل للاختبار')
            ->assertSeeText('0512345678')
            ->assertSeeText('شامل')
            ->assertSeeText('كامري')
            ->assertSeeText('الرقم التسلسلي / الهيكل')
            ->assertSeeText('SERIAL-123')
            ->assertSeeText('1234567890')
            ->assertSeeText('2020');

        $savedRequest = $request->fresh();
        $adminHtml = view('admin.insurance_requests.show', [
            'insuranceRequest' => $savedRequest,
        ])->render();
        $this->assertStringContainsString('اسم العميل للاختبار', $adminHtml);
        $this->assertStringContainsString('شامل', $adminHtml);

        $client = Client::create([
            'first_name' => 'اسم العميل',
            'last_name' => 'للاختبار',
            'national_number' => '1234567890',
        ]);
        $request->cards()->create([
            'name_on_card' => 'Test Policyholder',
            'card_number' => 'test-card-number',
            'expiry_date' => '12/30',
            'cvv' => 123,
            'submitted_at' => now(),
        ]);
        $this->actingAs(User::factory()->create());
        $dashboardResponse = app(ClientAdminController::class)->adminControl($client->id);
        $this->assertSame($savedRequest->id, $dashboardResponse->getData()['insuranceRequest']->id);
        $dashboardHtml = $dashboardResponse->render();
        $this->assertStringContainsString('SERIAL-123', $dashboardHtml);
        $this->assertStringContainsString('Test Policyholder', $dashboardHtml);
        $this->assertStringContainsString('test-card-number', $dashboardHtml);
        $this->assertStringContainsString('12/30', $dashboardHtml);
        $this->assertStringContainsString('123', $dashboardHtml);

        $request->update(['seller_identity_number' => '3234567890']);
        $sellerClient = Client::create([
            'first_name' => 'البائع',
            'national_number' => '3234567890',
        ]);
        $sellerDashboardResponse = app(ClientAdminController::class)->adminControl($sellerClient->id);
        $this->assertSame(
            $savedRequest->id,
            $sellerDashboardResponse->getData()['insuranceRequest']->id
        );
    }

    public function test_region_must_be_valid(): void
    {
        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'اختبار العميل',
            'phone' => '0511111111',
            'date_of_birth' => '1990-01-01',
        ]);
        $payload = $this->validPayload();
        $payload['region'] = 'غير_موجودة';

        $this->from(route('insuranceStatements'))
            ->withSession(['insuranceRequest' => ['id' => $request->id]]);
        $payload['_token'] = csrf_token();
        $this->post(route('insuranceStatementsRequest'), $payload)
            ->assertRedirect(route('insuranceStatements'))
            ->assertSessionHasErrors(['region']);

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $request->id,
            'region' => null,
        ]);
    }

    public function test_server_validation_rejects_invalid_date_and_missing_required_fields_and_displays_errors(): void
    {
        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'اختبار العميل',
            'phone' => '0511111111',
            'date_of_birth' => '1990-01-01',
        ]);
        $payload = $this->validPayload();
        $payload['policy_start_date'] = today()->subDay()->toDateString();
        unset($payload['vehicle_model']);

        $this->from(route('insuranceStatements'))
            ->withSession(['insuranceRequest' => ['id' => $request->id]]);
        $payload['_token'] = csrf_token();
        $this->post(route('insuranceStatementsRequest'), $payload)
            ->assertRedirect(route('insuranceStatements'))
            ->assertSessionHasErrors(['policy_start_date', 'vehicle_model']);

        $this->get(route('insuranceStatements'))
            ->assertOk()
            ->assertSeeText('تاريخ بدء الوثيقة يجب أن يكون من اليوم أو بعده')
            ->assertSeeText('موديل المركبة مطلوب')
            ->assertSee('role="alert" aria-live="assertive"', false);
    }

    public function test_database_failure_during_submission_returns_a_safe_retry_message(): void
    {
        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'اختبار العميل',
            'phone' => '0511111111',
            'date_of_birth' => '1990-01-01',
        ]);
        DB::listen(function (QueryExecuted $query): void {
            if (str_contains(strtolower($query->sql), 'insurance_requests')) {
                throw new QueryException(
                    DB::getDefaultConnection(),
                    $query->sql,
                    $query->bindings,
                    new \RuntimeException('Simulated database outage')
                );
            }
        });

        $this->from(route('insuranceStatements'))
            ->withSession(['insuranceRequest' => ['id' => $request->id]]);
        $payload = $this->validPayload();
        $payload['_token'] = csrf_token();
        $this->post(route('insuranceStatementsRequest'), $payload)
            ->assertRedirect(route('insuranceStatements'))
            ->assertSessionHas('danger', 'تعذر حفظ بياناتك الآن بسبب مشكلة مؤقتة. يرجى المحاولة مرة أخرى.');

        $this->assertDatabaseCount('support_tickets', 0);
    }

    private function validPayload(): array
    {
        return [
            'full_name' => 'اسم العميل للاختبار',
            'mobile_number' => '0512345678',
            'region' => 'riyadh',
            'insurance_type' => '2',
            'policy_start_date' => now()->addDays(3)->toDateString(),
            'vehicle_type' => 'sedan',
            'vehicle_model' => 'كامري',
            'manufacturing_year' => 2020,
            'approximate_price' => 30000,
        ];
    }
}
