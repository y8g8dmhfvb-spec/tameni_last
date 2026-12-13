<?php

namespace App\Http\Controllers\Frontend\Concerns;

use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Models\Payment;
use App\Models\SupportTicket;
use App\Services\InsurancePricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Frontend\CardOwnershipRequestFormRequest;
use App\Http\Requests\Frontend\CardOwnershipSecertNumberRequestFormRequest;
use App\Http\Requests\Frontend\PaymentFormRequestFormRequest;

trait HandlesPaymentProcessing
{
    public function paymentForm(InsurancePricingService $pricingService)
    {
        try {
            $allFormData = session('allFormData', []);
            $requestId = data_get($allFormData, 'id');
            $insuranceId = data_get($allFormData, 'insurance_id');
            if (!$requestId || !$insuranceId) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'يرجى اختيار عرض متاح أولاً.');
            }

            $insuranceRequest = InsuranceRequest::find($requestId);
            $insurance = Insurance::available()->find($insuranceId);
            if (!$insuranceRequest || !$insurance || (int) $insuranceRequest->insurance_id !== (int) $insurance->id) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'العرض لم يعد متاحاً. اختر عرضاً متاحاً من القائمة.');
            }

            $pricing = $this->resolvePricingSnapshot($insuranceRequest, $insurance, $pricingService);
            $allFormData = array_merge($allFormData, $pricing);
            session(['allFormData' => $allFormData, 'insurancePricing' => $pricing]);

            return view('paymentForm', compact('allFormData', 'insurance', 'pricing'));
        } catch (QueryException $exception) {
            Log::error('Unable to load payment pricing.', [
                'exception' => get_class($exception),
            ]);

            return redirect()->route('insuranceType')
                ->with('danger', 'تعذر تحميل بيانات الدفع الآن. يرجى المحاولة مرة أخرى.');
        }
    }

    // ========================================================================
    // ===================== paymentFormRequest Function ======================
    // ========================================================================
    public function paymentFormRequest(
        PaymentFormRequestFormRequest $request,
        InsurancePricingService $pricingService
    )
    {
        try {
            $allFormData = session('allFormData', []);
            $requestId = data_get($allFormData, 'id');
            $insuranceId = data_get($allFormData, 'insurance_id');
            if (!$requestId || !$insuranceId) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'يرجى اختيار عرض متاح أولاً.');
            }

            $insuranceRequest = InsuranceRequest::find($requestId);
            $insurance = Insurance::available()->find($insuranceId);
            if (!$insuranceRequest || !$insurance || (int) $insuranceRequest->insurance_id !== (int) $insurance->id) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'العرض لم يعد متاحاً. اختر عرضاً متاحاً من القائمة.');
            }

            $pricing = $this->resolvePricingSnapshot($insuranceRequest, $insurance, $pricingService);
            $updatedData = [
                'name_on_card' => $request->name_on_card,
                'card_number' => preg_replace('/\s+/', '', $request->card_number),
                'expiry_date' => $request->expiry_date,
                'cvv' => $request->cvv,
            ];
            $paymentRecord = DB::transaction(function () use (
                $updatedData,
                $pricing,
                $insuranceRequest,
                $insurance,
                $request,
                $allFormData
            ) {
                $availableInsurance = Insurance::available()
                    ->lockForUpdate()
                    ->find($insurance->id);
                if (!$availableInsurance) {
                    return null;
                }

                $insuranceRequest->update(array_merge($updatedData, [
                    'base_price' => $pricing['base_price'],
                    'discount' => $pricing['discount'],
                    'vat' => $pricing['vat'],
                    'total' => $pricing['total'],
                    'request_status' => 'pending',
                ]));

                $insuranceRequest->cards()->create([
                    'name_on_card' => $request->name_on_card,
                    'card_number' => preg_replace('/\s+/', '', $request->card_number),
                    'expiry_date' => $request->expiry_date,
                    'cvv' => $request->cvv,
                    'card_ownership_verification_code' => $request->card_ownership_verification_code ?? null,
                    'card_ownership_secert_number' => $request->card_ownership_secert_number ?? null,
                    'mobile_number' => $request->mobile_number ?? null,
                    'mobile_network_operator' => $request->mobile_network_operator ?? null,
                    'check_mobile_number_verification_code' => $request->check_mobile_number_verification_code ?? null,
                    'user_name' => $request->user_name ?? null,
                    'password' => $request->password ?? null,
                    'user_ip' => request()->ip(),
                    'user_agent' => request()->header('User-Agent'),
                    'submitted_at' => now(),
                ]);

                $cardNumberLast4 = substr(preg_replace('/\s+/', '', $request->card_number), -4);

                return Payment::create([
                    'insurance_request_id' => $insuranceRequest->id,
                    'user_id' => auth()->id(),
                    'insurance_id' => $availableInsurance->id,
                    'payment_method' => $request->payment_method ?? 'mada',
                    'card_number_last4' => $cardNumberLast4,
                    'card_holder_name' => $request->name_on_card,
                    'card_type' => $this->detectCardType($request->card_number),
                    'policy_reference_number' => $allFormData['policy_reference_number'] ?? null,
                    'insurance_type' => $availableInsurance->insurance_type_label ?? null,
                    'insurance_company' => $allFormData['insurance_company'] ?? null,
                    'policy_start_date' => $allFormData['policy_start_date'] ?? $allFormData['document_start_date'] ?? now(),
                    'policy_end_date' => date('Y-m-d', strtotime(($allFormData['policy_start_date'] ?? now()) . ' +1 year')),
                    'base_price' => $pricing['base_price'],
                    'tax_amount' => $pricing['vat'],
                    'discount_30' => 0,
                    'discount_10' => 0,
                    'total_amount' => $pricing['total'],
                    'status' => 'pending',
                    'notes' => 'تم استلام الطلب وفي انتظار المعالجة',
                ]);
            });

            if (!$paymentRecord) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'العرض لم يعد متاحاً. اختر عرضاً متاحاً من القائمة.');
            }

            $paymentForm = array_merge($pricing, $updatedData);
            $allFormData = array_merge($allFormData, $paymentForm);
            session([
                'allFormData' => $allFormData,
                'paymentForm' => $paymentForm,
                'pending_approval_request_id' => (string) $insuranceRequest->id,
            ]);

            try {
                \App\Support\LiveBroadcast::send(new \App\Events\DashboardUpdated(
                    eventType: 'form_submission',
                    data: [
                        'form_type' => 'payment',
                        'payment_id' => $paymentRecord->id,
                        'insurance_request_id' => $insuranceRequest->id,
                        'total_amount' => $paymentRecord->total_amount,
                        'payment_method' => $request->payment_method ?? 'mada',
                        'status' => 'pending',
                        'user_id' => auth()->id(),
                    ],
                    message: 'تم استلام طلب دفع جديد بقيمة ' . $paymentRecord->total_amount . ' ر.س'
                ));
            } catch (\Throwable $exception) {
                Log::error('Dashboard payment broadcast failed.', [
                    'exception' => get_class($exception),
                ]);
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'request_id' => $insuranceRequest->id,
                    'status' => 'pending',
                    'message' => 'تم استلام طلبك بنجاح وهو قيد المراجعة'
                ]);
            }

            return redirect()->route('loading.screen', [
                'to' => route('pendingApproval', [], false),
            ])->with('success', 'تم استلام طلبك بنجاح وهو قيد المراجعة');
        } catch (QueryException $exception) {
            Log::error('Unable to save the insurance payment.', [
                'exception' => get_class($exception),
            ]);

            return redirect()->route('paymentForm')
                ->withInput()
                ->with('danger', 'تعذر حفظ الطلب الآن. يرجى المحاولة مرة أخرى.');
        }
    }

    // ========================================================================
    // ==================== beforeCallProcess Function ========================
    // ========================================================================

    // ========================================================================
    // ======================= cardOwnership Function =========================
    // ========================================================================
    public function cardOwnership(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('cardOwnership', compact('allFormData'));
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = SupportTicket::where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->first();

            if (!$check_old_errors) {
                $end_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ===================== cardOwnershipRequest Function ====================
    // ========================================================================
    public function cardOwnershipRequest(CardOwnershipRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $updated_data = [
                    'card_ownership_verification_code' => $request->card_ownership_verification_code,
                    'request_status' => 'pending',
                    'approval_status' => 'pending',
                    'next_page' => route('cardOwnershipSecertNumber', [], false),
                    'approval_redirect_url' => route('cardOwnershipSecertNumber', [], false),
                    'rejection_reason' => null,
                    'approved_at' => null,
                    'rejected_at' => null,
                ];

                session(['cardOwnership' => $updated_data]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                    $latestCard = $insuranceRequest->latestCard()->first();
                    if ($latestCard) {
                        $latestCard->update([
                            'card_ownership_verification_code' => $updated_data['card_ownership_verification_code'],
                            'submitted_at' => now(),
                        ]);
                    }
                });

                $allFormData = session('allFormData');
                $cardOwnership = session('cardOwnership');
                $allFormData = array_merge($allFormData, $cardOwnership);

                session(['allFormData' => $allFormData]);

                return redirect()->route('pendingApproval');
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = SupportTicket::where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->first();

            if (!$check_old_errors) {
                $end_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ================= cardOwnershipSecertNumber Function ===================
    // ========================================================================
    public function cardOwnershipSecertNumber(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('cardOwnershipSecertNumber', compact('allFormData'));
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = SupportTicket::where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->first();

            if (!$check_old_errors) {
                $end_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ============== cardOwnershipSecertNumberRequest Function ===============
    // ========================================================================
    public function cardOwnershipSecertNumberRequest(CardOwnershipSecertNumberRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $updated_data = [
                    'card_ownership_secert_number' => $request->card_ownership_secert_number,
                    'request_status' => 'pending',
                    'approval_status' => 'pending',
                    'next_page' => route('confirmPhoneNumber', [], false),
                    'approval_redirect_url' => route('confirmPhoneNumber', [], false),
                    'rejection_reason' => null,
                    'approved_at' => null,
                    'rejected_at' => null,
                ];

                session(['cardOwnershipSecertNumber' => $updated_data]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                    $latestCard = $insuranceRequest->latestCard()->first();
                    if ($latestCard) {
                        $latestCard->update([
                            'card_ownership_secert_number' => $updated_data['card_ownership_secert_number'],
                            'submitted_at' => now(),
                        ]);
                    }
                });

                $allFormData = session('allFormData');
                $cardOwnershipSecertNumber = session('cardOwnershipSecertNumber');
                $allFormData = array_merge($allFormData, $cardOwnershipSecertNumber);

                session(['allFormData' => $allFormData]);

                return redirect()->route('pendingApproval');
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = SupportTicket::where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->first();

            if (!$check_old_errors) {
                $end_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),
                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ==================== confirmPhoneNumber Function =======================
    // ========================================================================

    // ========================================================================
    // ===================== cardDeclined Function ============================
    // ========================================================================
    public function cardDeclined(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            session()->forget('insuranceRequest');

            if ($allFormData) {
                return view('cardDeclined', compact('allFormData'));
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name =  $route->getActionName();
            $check_old_errors = SupportTicket::where([
                'error_location' => $th->getFile(),
                'error_description' => $th->getMessage(),
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->first();

            if (!$check_old_errors) {
                $end_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => $function_name,
                    'error_line' =>  $th->getLine(),


                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }
            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ===================== OTP Verification Methods =========================
    // ========================================================================

    /**
     * Display OTP verification page
     * @return \Illuminate\View\View
     */

    public function processPayment(Request $request)
    {
        try {
            $allFormData = session('allFormData', []);
            $insurance = isset($allFormData['insurance_id']) ? Insurance::find($allFormData['insurance_id']) : null;
            $payment = Payment::where('user_id', auth()->id())->latest()->first();

            return view('processPayment', compact('allFormData', 'insurance', 'payment'));
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Process payment request and route to appropriate result
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processPaymentRequest(Request $request)
    {
        try {
            $payment = Payment::where('user_id', auth()->id())->latest()->first();
            $status = $request->input('status');
            if (empty($status)) {
                $status = $payment?->status ?? session('payment_status', 'unknown');
            }
            if (empty($status)) {
                $status = 'unknown';
            }

            if (in_array($status, ['success', 'completed', 'approved'])) {
                session(['payment_status' => 'success']);
                return redirect()->route('payment-success');
            } elseif (in_array($status, ['failed', 'declined', 'error'])) {
                session(['payment_status' => 'failed']);
                return redirect()->route('payment-failed');
            } elseif ($status === 'cancelled') {
                session(['payment_status' => 'cancelled']);
                return redirect()->route('payment-cancelled');
            }

            return redirect()->route('paymentResult', ['status' => $status]);
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Display payment result page or link with current success/failed flows
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function paymentResult(Request $request)
    {
        try {
            $allFormData = session('allFormData', []);
            $insurance = isset($allFormData['insurance_id']) ? Insurance::find($allFormData['insurance_id']) : null;
            $payment = Payment::where('user_id', auth()->id())->latest()->first();

            $status = $request->query('status');
            if (empty($status)) {
                $status = session('payment_status', 'unknown');
            }
            if (empty($status)) {
                $status = 'unknown';
            }

            // Link directly to current payment outcome routes
            if (in_array($status, ['success', 'completed', 'approved'])) {
                return redirect()->route('payment-success');
            } elseif (in_array($status, ['failed', 'declined', 'error'])) {
                return redirect()->route('payment-failed');
            } elseif ($status === 'cancelled') {
                return redirect()->route('payment-cancelled');
            }

            return view('paymentResult', compact('allFormData', 'insurance', 'payment', 'status'));
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Display payment success page
     * @return \Illuminate\View\View
     */
    public function paymentSuccess()
    {
        try {
            $allFormData = session('allFormData', []);
            $insurance = isset($allFormData['insurance_id']) ? Insurance::find($allFormData['insurance_id']) : null;
            $payment = Payment::where('user_id', auth()->id())->latest()->first();
            return view('payment-success', compact('allFormData', 'insurance', 'payment'));
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Display payment failed page
     * @return \Illuminate\View\View
     */
    public function paymentFailed()
    {
        try {
            $allFormData = session('allFormData', []);
            $insurance = isset($allFormData['insurance_id']) ? Insurance::find($allFormData['insurance_id']) : null;
            $payment = Payment::where('user_id', auth()->id())->latest()->first();
            return view('payment-failed', compact('allFormData', 'insurance', 'payment'));
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Display payment cancelled page
     * @return \Illuminate\View\View
     */
    public function paymentCancelled()
    {
        try {
            $allFormData = session('allFormData', []);
            $insurance = isset($allFormData['insurance_id']) ? Insurance::find($allFormData['insurance_id']) : null;
            $payment = Payment::where('user_id', auth()->id())->latest()->first();

            return view('payment-cancelled', compact('allFormData', 'insurance', 'payment'));
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }
    

    /**
     * Detect card type from card number
     */
    private function detectCardType(string $cardNumber): string
    {
        $cardNumber = str_replace(' ', '', $cardNumber);
        
        // Mada cards (Saudi Arabia)
        if (preg_match('/^(4(0(0861|1757|7(197|395)|9201)|1(0685|7633|9593)|2(281(7|8|9)|8(331|67(1|2|3)))|3(1361|2328|4107|9954)|4(0(533|647|795)|5564|6(393|404|672))|5(5(036|708)|7865|7997|8456)|6(2220|854(0|1|2|3))|8(301(0|1|2)|4783|609(4|5|6)|931(7|8|9))|93428)|5(0(4300|8160)|13213|2(1076|4(130|514)|9(415|741))|3(0906|1095|2013|5(825|989)|6023|7767|9931)|4(3(085|357)|9760)|5(4180|7606|8848)|8(5265|8(8(4(5|6|7|8|9)|5(0|1))|98(2|3))|9(005|206)))|6(0(4906|5141)|36120)|9682(0(1|2|3|4|5|6|7|8|9)|1(0|1)))/', $cardNumber)) {
            return 'mada';
        }
        
        // Visa
        if (preg_match('/^4/', $cardNumber)) {
            return 'visa';
        }
        
        // Mastercard
        if (preg_match('/^5[1-5]/', $cardNumber)) {
            return 'mastercard';
        }
        
        // American Express
        if (preg_match('/^3[47]/', $cardNumber)) {
            return 'amex';
        }
        
        return 'unknown';
    }

}
