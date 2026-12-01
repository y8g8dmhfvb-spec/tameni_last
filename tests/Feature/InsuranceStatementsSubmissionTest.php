<?php

namespace Tests\Feature;

use App\Http\Controllers\Dashboard\ClientAdminController;
use App\Models\Client;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

        $response = $this->from(route('insuranceStatements'))
            ->withSession([
            'insuranceRequest' => [
                'id' => $request->id,
                'insurance_id' => $insurance->id,
                'identity_number' => '1234567890',
                'serial_number' => 'SERIAL-123',
                'customs_number' => '1234567890',
            ],
            ])->post(route('insuranceStatementsRequest'), $this->validPayload());

        if (! $response->isRedirect()) {
            $message = $response->isView()
                ? $response->viewData('th')?->getMessage()
                : $response->getContent();

            $this->fail($message ?? 'Expected the validated request to redirect.');
        }

        $response->assertSessionHasNoErrors()->assertRedirect(route('insuranceType'));

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $request->id,
            'full_name' => 'اسم العميل للاختبار',
            'identity_number' => '1234567890',
            'phone' => '0512345678',
            'birth_date' => '1990-02-03',
            'birth_date_statements' => '1990-02-03',
            'region' => 'riyadh',
            'city' => 'الرياض',
            'driving_years' => '10+',
            'insurance_type' => 2,
            'vehicle_type' => 'sedan',
            'vehicle_model' => 'كامري',
            'car_plate_number_ar' => '١٢٣٤',
            'car_plate_text_ar' => 'أ ب ج',
            'serial_number' => 'SERIAL-123',
            'customs_number' => '1234567890',
            'manufacturing_year' => 2020,
            'has_additional_driver' => true,
            'driver_name' => 'سائق إضافي',
            'driver_identity_number' => '2234567890',
            'driver_mobile_number' => '0512345679',
            'driver_birth_date' => '1990-04-05',
            'driver_driving_years' => '6-10',
            'driver_driving_percentage' => 25,
        ]);

        $this->assertSame('١٢٣٤', session('insuranceRequest.car_plate_number_ar'));
        $this->assertSame('أ ب ج', session('insuranceRequest.car_plate_text_ar'));
        $this->assertSame(true, session('insuranceRequest.has_additional_driver'));
        $this->assertSame('SERIAL-123', session('allFormData.serial_number'));

        $this->get(route('insuranceInformation'))
            ->assertOk()
            ->assertSeeText('اسم العميل للاختبار')
            ->assertSeeText('0512345678')
            ->assertSeeText('1990-02-03')
            ->assertSeeText('الرياض')
            ->assertSeeText('10+')
            ->assertSeeText('شامل')
            ->assertSeeText('شخصي')
            ->assertSeeText('كامري')
            ->assertSeeText('لوحة السيارة')
            ->assertSeeText('١٢٣٤ أ ب ج')
            ->assertSeeText('الرقم التسلسلي / الهيكل')
            ->assertSeeText('SERIAL-123')
            ->assertSeeText('1234567890')
            ->assertSeeText('2020')
            ->assertSeeText('سائق إضافي');

        $savedRequest = $request->fresh();
        $adminHtml = view('admin.insurance_requests.show', [
            'insuranceRequest' => $savedRequest,
        ])->render();
        $this->assertStringContainsString('اسم العميل للاختبار', $adminHtml);
        $this->assertStringContainsString('شامل', $adminHtml);
        $this->assertStringContainsString('١٢٣٤ أ ب ج', $adminHtml);
        $this->assertStringContainsString('سائق إضافي', $adminHtml);
        $this->assertStringContainsString('2234567890', $adminHtml);

        $client = Client::create([
            'first_name' => 'اسم العميل',
            'last_name' => 'للاختبار',
            'national_number' => '1234567890',
        ]);
        $this->actingAs(User::factory()->create());
        $dashboardResponse = app(ClientAdminController::class)->adminControl($client->id);
        $this->assertSame($savedRequest->id, $dashboardResponse->getData()['insuranceRequest']->id);
        $dashboardHtml = $dashboardResponse->render();
        $this->assertStringContainsString('SERIAL-123', $dashboardHtml);
        $this->assertStringContainsString('١٢٣٤ أ ب ج', $dashboardHtml);
        $this->assertStringContainsString('2234567890', $dashboardHtml);
    }

    public function test_city_must_belong_to_the_selected_region_and_plate_parts_must_be_valid(): void
    {
        $request = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => '1234567890',
            'applicant_name' => 'اختبار العميل',
            'phone' => '0511111111',
            'date_of_birth' => '1990-01-01',
        ]);
        $payload = $this->validPayload();
        $payload['city'] = 'جدة';
        $payload['car_plate_number_ar'] = '1234';

        $this->from(route('insuranceStatements'))
            ->withSession(['insuranceRequest' => ['id' => $request->id]])
            ->post(route('insuranceStatementsRequest'), $payload)
            ->assertRedirect(route('insuranceStatements'))
            ->assertSessionHasErrors(['city', 'car_plate_number_ar']);

        $this->assertDatabaseHas('insurance_requests', [
            'id' => $request->id,
            'region' => null,
            'car_plate_number_ar' => null,
        ]);
    }

    private function validPayload(): array
    {
        return [
            'full_name' => 'اسم العميل للاختبار',
            'identity_number' => '1234567890',
            'mobile_number' => '0512345678',
            'birth_date' => '1990-02-03',
            'region' => 'riyadh',
            'city' => 'الرياض',
            'driving_years' => '10+',
            'insurance_type' => '2',
            'usage_category' => 'personal',
            'policy_start_date' => now()->addDays(3)->toDateString(),
            'vehicle_type' => 'sedan',
            'vehicle_model' => 'كامري',
            'car_plate_number_ar' => '١٢٣٤',
            'car_plate_text_ar' => 'أ ب ج',
            'manufacturing_year' => 2020,
            'maintenance_type' => 'agency',
            'approximate_price' => 30000,
            'has_additional_driver' => 'yes',
            'driver_name' => 'سائق إضافي',
            'driver_identity_number' => '2234567890',
            'driver_mobile_number' => '0512345679',
            'driver_birth_date' => '1990-04-05',
            'driver_driving_years' => '6-10',
            'driver_driving_percentage' => 25,
        ];
    }
}
