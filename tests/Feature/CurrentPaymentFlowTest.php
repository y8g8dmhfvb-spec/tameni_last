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
 * success, failure, cancellation, and missing/unknown status states with
 * appropriate details, correct routing, and safe navigation links,
 * while preventing unintended exposure of legacy payment data collection forms.
 */
class CurrentPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('ar');
        $this->withHeader('Accept-Language', 'ar-SA,ar;q=0.9');
        $this->withSession(['locale' => 'ar']);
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

    // ─── 4. Missing & Unknown Status Tests ─────────────────────────

    /**
     * Test process payment request routes to paymentResult with unknown status when status is omitted.
     */
    public function test_process_payment_request_routes_to_payment_result_when_status_is_missing(): void
    {
        $response = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
        ]);

        // Must NOT falsely redirect to payment-success
        $response->assertRedirect(route('paymentResult', ['status' => 'unknown']));
    }

    /**
     * Test process payment request routes to paymentResult when status is empty string or null.
     */
    public function test_process_payment_request_routes_to_payment_result_when_status_is_empty(): void
    {
        $response = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => '',
        ]);

        $response->assertRedirect(route('paymentResult', ['status' => 'unknown']));
    }

    /**
     * Test process payment request routes to paymentResult with unrecognized/unknown status values.
     */
    public function test_process_payment_request_routes_to_payment_result_when_status_is_unknown_or_pending(): void
    {
        // Unknown status
        $responseUnknown = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => 'unknown',
        ]);
        $responseUnknown->assertRedirect(route('paymentResult', ['status' => 'unknown']));

        // Pending status
        $responsePending = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => 'pending',
        ]);
        $responsePending->assertRedirect(route('paymentResult', ['status' => 'pending']));

        // Custom unrecognized status
        $responseOther = $this->post(route('processPayment.request'), [
            '_token' => csrf_token(),
            'status' => 'under_review',
        ]);
        $responseOther->assertRedirect(route('paymentResult', ['status' => 'under_review']));
    }

    /**
     * Test paymentResult endpoint does not default to success when status parameter is missing.
     */
    public function test_payment_result_endpoint_renders_safely_when_status_is_missing(): void
    {
        $response = $this->get(route('paymentResult'));

        $response->assertOk();
        $response->assertViewIs('paymentResult');

        // Must NOT display payment success indicator
        $response->assertDontSee('تمت عملية الدفع بنجاح!');

        // Must display failure / unconfirmed payment notice
        $response->assertSee('تعذر إتمام عملية الدفع');

        // Must display safe recovery and navigation links
        $response->assertSee(route('insuranceType'));
        $response->assertSee(route('welcome'));

        // Must NEVER render payment card collection forms
        $response->assertDontSee('name="visa_number"', false);
        $response->assertDontSee('name="visa_vcc"', false);
        $response->assertDontSee('name="card_number"', false);
    }

    /**
     * Test paymentResult endpoint renders safely with unknown status without redirecting to success.
     */
    public function test_payment_result_endpoint_renders_safely_when_status_is_unknown(): void
    {
        $response = $this->get(route('paymentResult', ['status' => 'unknown']));

        $response->assertOk();
        $response->assertViewIs('paymentResult');

        // Verify unverified/failed payment state
        $response->assertSee('تعذر إتمام عملية الدفع');
        $response->assertDontSee('تمت عملية الدفع بنجاح!');

        // Verify return links
        $response->assertSee(route('insuranceType'));
        $response->assertSee(route('welcome'));

        // Ensure no card inputs
        $response->assertDontSee('name="visa_number"', false);
        $response->assertDontSee('name="card_number"', false);
    }

    /**
     * Test paymentResult endpoint renders safely for pending or unrecognized status parameters.
     */
    public function test_payment_result_endpoint_renders_safely_for_pending_or_unrecognized_status(): void
    {
        // Pending status
        $responsePending = $this->get(route('paymentResult', ['status' => 'pending']));
        $responsePending->assertOk();
        $responsePending->assertViewIs('paymentResult');
        $responsePending->assertDontSee('تمت عملية الدفع بنجاح!');
        $responsePending->assertSee(route('insuranceType'));
        $responsePending->assertSee(route('welcome'));

        // Unrecognized status string
        $responseCustom = $this->get(route('paymentResult', ['status' => 'some_custom_unrecognized_status']));
        $responseCustom->assertOk();
        $responseCustom->assertViewIs('paymentResult');
        $responseCustom->assertDontSee('تمت عملية الدفع بنجاح!');
        $responseCustom->assertSee(route('insuranceType'));
        $responseCustom->assertSee(route('welcome'));
    }

    // ─── 5. Payment Processing Simulation Screen ─────────────────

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

    // ─── 6. Payment Result Template Direct Rendering ─────────────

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

    /**
     * Test direct rendering of paymentResult template with unknown status.
     */
    public function test_payment_result_view_renders_unknown_status_with_safe_return_links(): void
    {
        $view = $this->view('paymentResult', [
            'status' => 'unknown',
            'allFormData' => [],
            'locale' => 'ar',
        ]);

        // Verifies fallback to unverified/failed state
        $view->assertSee('تعذر إتمام عملية الدفع');
        $view->assertDontSee('تمت عملية الدفع بنجاح!');

        // Safe recovery links
        $view->assertSee(route('insuranceType'));
        $view->assertSee(route('welcome'));

        // No card data collection inputs
        $view->assertDontSee('name="visa_number"', false);
        $view->assertDontSee('name="card_number"', false);
    }

    /**
     * Test direct rendering of paymentResult template when status is null.
     */
    public function test_payment_result_view_renders_null_status_safely_as_non_success(): void
    {
        $view = $this->view('paymentResult', [
            'status' => null,
            'allFormData' => [],
            'locale' => 'ar',
        ]);

        $view->assertSee('تعذر إتمام عملية الدفع');
        $view->assertDontSee('تمت عملية الدفع بنجاح!');
        $view->assertSee(route('insuranceType'));
        $view->assertSee(route('welcome'));
        $view->assertDontSee('name="visa_number"', false);
    }
}
