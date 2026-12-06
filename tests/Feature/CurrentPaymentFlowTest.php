<?php

namespace Tests\Feature;

use App\Models\Insurance;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Current Payment Flow Tests
 *
 * Verifies that the current payment flow endpoints properly handle
 * success, failure, and cancellation states with appropriate details and navigation links,
 * while preventing unintended exposure of legacy payment data collection forms.
 */
class CurrentPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('ar');
    }

    // ─── 1. Success Outcome Tests ─────────────────────────────────

    /**
     * Test that the payment success screen renders complete policy details and links.
     */
    public function test_payment_success_screen_renders_with_policy_details_and_links(): void
    {
        $allFormData = [
            'id' => 78541,
            'insurance_company' => 'شركة سلامة للتأمين التعاوني',
            'insurance_type' => 'تأمين شامل',
            'vehicle_model' => 'تويوتا كامري 2024',
            'plate_number' => 'أ ب ج 1234',
            'serial_number' => '984210356',
            'insured_name' => 'محمد عبد الله الشمري',
            'identity_number' => '1023456789',
            'total_price' => '1250.00',
        ];

        $response = $this->withSession([
            'allFormData' => $allFormData,
            'payment_status' => 'success',
        ])->get(route('payment-success'));

        $response->assertOk();
        $response->assertViewIs('payment-success');

        // Verify policy and transaction details are displayed
        $response->assertSee('POL-');
        $response->assertSee('شركة سلامة للتأمين التعاوني');
        $response->assertSee('تأمين شامل');
        $response->assertSee('تويوتا كامري 2024');
        $response->assertSee('محمد عبد الله الشمري');

        // Verify appropriate navigation links exist
        $response->assertSee(route('welcome'));
        if (\Illuminate\Support\Facades\Route::has('customer.policies')) {
            $response->assertSee(route('customer.policies'));
        }
        if (\Illuminate\Support\Facades\Route::has('print-insurance')) {
            $response->assertSee(route('print-insurance'));
        }
    }

    /**
     * Test process payment request submission redirects to payment-success on success.
     */
    public function test_process_payment_request_routes_to_payment_success_on_success_status(): void
    {
        $response = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => 'success',
        ]);

        $response->assertRedirect(route('payment-success'));
        $response->assertSessionHas('payment_status', 'success');
    }

    /**
     * Test paymentResult endpoint redirects success status to payment-success.
     */
    public function test_payment_result_endpoint_redirects_success_to_payment_success(): void
    {
        $response = $this->get(route('paymentResult', ['status' => 'success']));

        $response->assertRedirect(route('payment-success'));
    }

    // ─── 2. Failure Outcome Tests ─────────────────────────────────

    /**
     * Test that the payment failed screen renders error details and safe retry links.
     */
    public function test_payment_failed_screen_renders_with_details_and_safe_links(): void
    {
        $allFormData = [
            'insurance_company' => 'شركة سلامة للتأمين التعاوني',
            'insurance_type' => 'تأمين ضد الغير',
        ];

        $response = $this->withSession([
            'allFormData' => $allFormData,
            'payment_status' => 'failed',
        ])->get(route('payment-failed'));

        $response->assertOk();
        $response->assertViewIs('payment-failed');

        // Verify failure indicators
        $response->assertSee('فشلت عملية الدفع');

        // Verify safe return links (quotes/offers and home)
        $response->assertSee(route('insuranceType'));
        $response->assertSee(route('welcome'));

        // Verify it NEVER collects sensitive card data on failure screen
        $response->assertDontSee('name="visa_number"', false);
        $response->assertDontSee('name="visa_vcc"', false);
        $response->assertDontSee('name="card_number"', false);
    }

    /**
     * Test process payment request submission redirects to payment-failed on failure.
     */
    public function test_process_payment_request_routes_to_payment_failed_on_failed_status(): void
    {
        $response = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => 'failed',
        ]);

        $response->assertRedirect(route('payment-failed'));
        $response->assertSessionHas('payment_status', 'failed');
    }

    /**
     * Test paymentResult endpoint redirects failed status to payment-failed.
     */
    public function test_payment_result_endpoint_redirects_failed_to_payment_failed(): void
    {
        $response = $this->get(route('paymentResult', ['status' => 'failed']));

        $response->assertRedirect(route('payment-failed'));
    }

    // ─── 3. Cancellation Outcome Tests ───────────────────────────

    /**
     * Test that the payment cancelled screen renders cancellation notice and return links.
     */
    public function test_payment_cancelled_screen_renders_with_cancellation_details_and_links(): void
    {
        $response = $this->withSession([
            'payment_status' => 'cancelled',
        ])->get(route('payment-cancelled'));

        $response->assertOk();
        $response->assertViewIs('payment-cancelled');

        // Verify cancellation notice
        $response->assertSee('تم إلغاء عملية الدفع');

        // Verify return link
        $response->assertSee(route('insuranceType'));
    }

    /**
     * Test process payment request submission redirects to payment-cancelled on cancellation.
     */
    public function test_process_payment_request_routes_to_payment_cancelled_on_cancelled_status(): void
    {
        $response = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => 'cancelled',
        ]);

        $response->assertRedirect(route('payment-cancelled'));
        $response->assertSessionHas('payment_status', 'cancelled');
    }

    /**
     * Test paymentResult endpoint redirects cancelled status to payment-cancelled.
     */
    public function test_payment_result_endpoint_redirects_cancelled_to_payment_cancelled(): void
    {
        $response = $this->get(route('paymentResult', ['status' => 'cancelled']));

        $response->assertRedirect(route('payment-cancelled'));
    }

    // ─── 4. Payment Processing Simulation Screen ─────────────────

    /**
     * Test that the process payment screen renders order summary and confirmation form.
     */
    public function test_process_payment_screen_renders_order_summary_and_secure_form(): void
    {
        $allFormData = [
            'id' => 54321,
            'insurance_company' => 'شركة سلامة للتأمين التعاوني',
            'insurance_type' => 'تأمين شامل',
            'total_price' => '850.00',
        ];

        $response = $this->withSession([
            'allFormData' => $allFormData,
        ])->get(route('processPayment'));

        $response->assertOk();
        $response->assertViewIs('processPayment');

        // Verify processing title and order details
        $response->assertSee('جارٍ معالجة وتأكيد الدفع');
        $response->assertSee('#54321');
        $response->assertSee('شركة سلامة للتأمين التعاوني');
        $response->assertSee('850.00');

        // Verify form points to processPayment.request
        $response->assertSee(route('processPayment.request'));
        $response->assertSee('name="_token"', false);
    }

    // ─── 5. Payment Result Template Direct Rendering ─────────────

    /**
     * Test direct rendering of paymentResult template in success state.
     */
    public function test_payment_result_view_renders_success_state_with_details_and_links(): void
    {
        $view = $this->view('paymentResult', [
            'status' => 'success',
            'allFormData' => [
                'id' => 99123,
                'insurance_company' => 'شركة سلامة للتأمين التعاوني',
                'insurance_type' => 'تأمين شامل',
                'total_price' => '650.00',
            ],
            'locale' => 'ar',
        ]);

        $view->assertSee('تمت عملية الدفع بنجاح!');
        $view->assertSee('#99123');
        $view->assertSee('شركة سلامة للتأمين التعاوني');
        $view->assertSee('650.00');
        $view->assertSee(route('welcome'));
    }

    /**
     * Test direct rendering of paymentResult template in failure state.
     */
    public function test_payment_result_view_renders_failure_state_with_safe_return_links(): void
    {
        $view = $this->view('paymentResult', [
            'status' => 'failed',
            'allFormData' => [],
            'locale' => 'ar',
        ]);

        $view->assertSee('تعذر إتمام عملية الدفع');
        $view->assertSee(route('insuranceType'));
        $view->assertSee(route('welcome'));

        // Ensure no card details collection form
        $view->assertDontSee('name="visa_number"', false);
        $view->assertDontSee('name="visa_vcc"', false);
    }
}
