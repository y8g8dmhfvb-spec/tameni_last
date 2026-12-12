<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;
use App\Http\Requests\Frontend\CardOwnershipRequestFormRequest;
use App\Http\Requests\Frontend\CardOwnershipSecertNumberRequestFormRequest;
use App\Http\Requests\Frontend\CheckPhoneNumberRequestFormRequest;
use App\Http\Requests\Frontend\ConfirmPhoneNumberRequestFormRequest;
use App\Http\Requests\Frontend\InsurancRequesteFormRequest;
use App\Http\Requests\Frontend\InsurancStatementsRequestFormRequest;
use App\Http\Requests\Frontend\InsuranceInformationRequestFormRequest;
use App\Http\Requests\Frontend\InsuranceTypeRequestFormRequest;
use App\Http\Requests\Frontend\NafathDocumentingRequestFormRequest;
use App\Http\Requests\Frontend\NafathLoginRequestFormRequest;
use App\Http\Requests\Frontend\PaymentFormRequestFormRequest;
use App\Models\Payment;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Services\InsurancePricingService;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

/**
 * Frontend Home Page Controller
 *
 * Handles insurance quote request flow for BCare KSA platform
 * Manages the complete insurance application process from initial quote to payment
 *
 * @package App\Http\Controllers\Frontend
 */
class HomePageFrontendController extends Controller
{

    // ========================================================================
    // =========================== index Function =============================
    // ========================================================================
    public function welcome(Request $request)
    {
        try {
            // Detect language from URL path
            $locale = $request->segment(1); // Get first segment (/ar or /en)
            if (in_array($locale, ['ar', 'en'])) {
                App::setLocale($locale);
                session(['locale' => $locale]);
            } else {
                // Default to Arabic if no locale in URL
                App::setLocale('ar');
            }

            // Get insurance data for welcome page
            $thirdPartyInsurances = Insurance::where('status', 1)
                ->where('insurance_type', 1)
                ->with('insuranceBenefits')
                ->get();

            $fullInsurances = Insurance::where('status', 1)
                ->where('insurance_type', 2)
                ->with('insuranceBenefits')
                ->get();

            return view('welcome', compact('thirdPartyInsurances', 'fullInsurances'));
        } catch (\Throwable $th) {
            Log::error('Welcome page error.', ['exception' => get_class($th)]);

            SupportTicket::firstOrCreate(
                [
                    'error_location' => $th->getFile(),
                    'error_description' => $th->getMessage(),
                    'function_name' => 'welcome',
                    'error_line' => $th->getLine(),
                ]
            );

            return view('errors.support_tickets', [
                'th' => $th,
                'function_name' => 'welcome',
                'end_error_ticket' => null
            ]);
        }
    }

    // ========================================================================
    // ====================== insuranceRequest Function =======================
    // ========================================================================
    public function insuranceRequest(InsurancRequesteFormRequest $request, Route $route)
    {
        try {
            // Prepare Data :
            $created_data = [
                'insurance_category' => $request->insurance_category,
                'new_insurance_category' => $request->new_insurance_category,
                'identity_number' => $request->identity_number,
                'applicant_name' => $request->applicant_name,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
            ];

            // Store in DB :
            DB::transaction(function () use ($request, $created_data) {
                $insuranceRequest = InsuranceRequest::create($created_data);

                // Fire real-time event for admin dashboard
                event(new \App\Events\NewInsuranceRequestCreated($insuranceRequest));

                // Save form data to session
                $created_data['id'] = $insuranceRequest->id;
                session(['insuranceRequest' => $created_data]);
            });

            return redirect()->route('insuranceStatements')->with('success', 'Record Added Successfully');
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
    // ===================== insuranceInquiryRequest Function ==================
    // ========================================================================
    public function insuranceInquiryRequest(\App\Http\Requests\Frontend\InsuranceInquiryRequest $request)
    {
        // Validate handled by FormRequest
        $data = $request->validated();

        // Map incoming values to DB fields
        $insuranceCategory = $data['form_type'] === 'transfer' ? 2 : 1;
        $newInsuranceCategory = $data['vehicle_registration'] === 'customs' ? 2 : 1;

        // Prepare payload for creation (Step 1)
        $created_data = [
            'insurance_category'      => $insuranceCategory,
            'new_insurance_category'  => $newInsuranceCategory,
            'identity_number'         => $data['identity_number'],
            'seller_identity_number'  => $data['seller_identity_number'] ?? null,
            'serial_number'           => $data['serial_number'] ?? null,
            'customs_number'          => $data['customs_number'] ?? null,
            'manufacturing_year'      => $data['manufacturing_year'] ?? null,
            'applicant_name'          => $data['applicant_name'] ?? null,
            'phone'                   => $data['phone'] ?? null,
            'date_of_birth'           => $data['date_of_birth'] ?? null,
        ];

        // Persist initial inquiry and seed session for subsequent steps
        DB::transaction(function () use ($created_data, $data) {
            $insuranceRequest = InsuranceRequest::create($created_data);

            // Build session state used by next steps
            $sessionSeed = array_merge($created_data, [
                'id' => $insuranceRequest->id,
                'vin' => $data['serial_number'] ?? null,
            ]);

            session(['insuranceRequest' => $sessionSeed]);
        });

        return redirect()->route('insuranceStatements')
            ->with('success', 'تم التحقق من البيانات، انتقل لملء معلومات التأمين.');
    }

    // ========================================================================
    // ==================== insuranceStatements Function ======================
    // ========================================================================
    public function insuranceStatements(Request $request, Route $route)
    {
        try {
            $insuranceRequest = session('insuranceRequest');

            // If no session exists, redirect to welcome
            if (!isset($insuranceRequest) || !isset($insuranceRequest['id'])) {
                return redirect()->route('welcome')
                    ->with('warning', 'الرجاء البدء من صفحة الطلب الرئيسية');
            }

            return view('insuranceStatements');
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
    // ====================== insuranceStatementsRequest Function =============
    // ========================================================================
    public function insuranceStatementsRequest(InsurancStatementsRequestFormRequest $request, Route $route)
    {
        try {
            $sessionData = session('insuranceRequest');

            if (!$sessionData || !isset($sessionData['id'])) {
                return redirect()->route('welcome')->with('danger', 'يرجى البدء من البداية');
            }

            $insuranceRequest = InsuranceRequest::find($sessionData['id']);

            if (!$insuranceRequest) {
                return redirect()->route('welcome')->with('danger', 'هذا السجل غير موجود في قاعدة البيانات');
            }

            $validated = $request->validated();
            $updated_data = [
                // Personal Information
                'full_name' => $validated['full_name'],
                'phone' => $validated['mobile_number'],
                'mobile_number_statements' => $validated['mobile_number'],
                'region' => $validated['region'],
                
                // Insurance Information
                'insurance_type' => $validated['insurance_type'],
                'policy_start_date' => $validated['policy_start_date'],
                
                // Vehicle Information
                'vehicle_type' => $validated['vehicle_type'],
                'vehicle_model' => $validated['vehicle_model'],
                'manufacturing_year' => $validated['manufacturing_year'],
                'approximate_price' => $validated['approximate_price'],
                'has_additional_driver' => false,
            ];

            DB::transaction(function () use ($updated_data, $insuranceRequest) {
                $insuranceRequest->update($updated_data);
            });

            $insuranceRequestSession = array_merge($sessionData, $updated_data, ['id' => $insuranceRequest->id]);
            $allFormData = array_merge((array) session('allFormData', []), $insuranceRequestSession);

            session([
                'insuranceRequest' => $insuranceRequestSession,
                'insuranceStatements' => $updated_data,
                'allFormData' => $allFormData,
            ]);

            return redirect()->route('insuranceType');
        } catch (QueryException $exception) {
            Log::error('Unable to save insurance statements request.', [
                'exception' => get_class($exception),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('danger', 'تعذر حفظ بياناتك الآن بسبب مشكلة مؤقتة. يرجى المحاولة مرة أخرى.');
        } catch (\Throwable $th) {
            $function_name = $route->getActionName();
            $error_description = 'Failed to save insurance statements request.';
            $check_old_errors = SupportTicket::where([
                'error_location' => $th->getFile(),
                'error_description' => $error_description,
                'function_name' => $function_name,
                'error_line' => $th->getLine(),
            ])->first();

            if (!$check_old_errors) {
                $end_error_ticket = SupportTicket::create([
                    'error_location' => $th->getFile(),
                    'error_description' => $error_description,
                    'function_name' => $function_name,
                    'error_line' => $th->getLine(),
                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }

            return view('errors.support_tickets', compact('function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ======================= insuranceType Function =========================
    // ========================================================================
    public function insuranceType(Request $request)
    {
        try {
            $thirdPartyInsurances = Insurance::available()
                ->with('insuranceBenefits')
                ->where('insurance_type', 1)
                ->orderBy('price')
                ->get();
            $fullInsurances = Insurance::available()
                ->with('insuranceBenefits')
                ->where('insurance_type', 2)
                ->orderBy('price')
                ->get();

            // Self-healing fallback: if no offers exist in database, seed them automatically (production/local only)
            if (!app()->environment('testing') && $thirdPartyInsurances->isEmpty() && $fullInsurances->isEmpty() && Insurance::count() === 0) {
                Artisan::call('db:seed', [
                    '--class' => 'InsuranceSeeder',
                    '--force' => true,
                ]);

                $thirdPartyInsurances = Insurance::available()
                    ->with('insuranceBenefits')
                    ->where('insurance_type', 1)
                    ->orderBy('price')
                    ->get();
                $fullInsurances = Insurance::available()
                    ->with('insuranceBenefits')
                    ->where('insurance_type', 2)
                    ->orderBy('price')
                    ->get();
            }

            return view('insuranceType', [
                'thirdPartyInsurances' => $thirdPartyInsurances,
                'fullInsurances' => $fullInsurances,
                'offersUnavailable' => false,
            ]);
        } catch (QueryException $exception) {
            Log::error('Unable to load available insurance offers.', [
                'exception' => get_class($exception),
            ]);

            return view('insuranceType', [
                'thirdPartyInsurances' => collect(),
                'fullInsurances' => collect(),
                'offersUnavailable' => true,
            ]);
        }
    }

    // ========================================================================
    // ==================== insuranceTypeRequest Function =====================
    // ========================================================================
    public function insuranceTypeRequest(
        InsuranceTypeRequestFormRequest $request,
        InsurancePricingService $pricingService
    )
    {
        try {
            $validated = $request->validated();
            $allFormData = session('allFormData', []);
            $sessionRequest = session('insuranceRequest');
            $allFormData = is_array($allFormData) ? $allFormData : [];

            // Resolve ID from allFormData or insuranceRequest session
            $requestId = data_get($allFormData, 'id') ?? data_get($sessionRequest, 'id');

            if (!$requestId) {
                return redirect()->route('welcome')->with('danger', 'يرجى البدء من البداية');
            }

            $insuranceRequest = InsuranceRequest::find($requestId);
            if (!$insuranceRequest) {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }

            $insurance = Insurance::available()
                ->with('insuranceBenefits')
                ->find($validated['insurance_id']);
            if (!$insurance) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'العرض لم يعد متاحاً. اختر عرضاً متاحاً من القائمة.');
            }

            $benefitIds = $validated['benefit'] ?? [];
            $validBenefits = $insurance->insuranceBenefits()
                ->whereKey($benefitIds)
                ->get(['id', 'benefit_title'])
                ->map(fn ($benefit) => [
                    'id' => $benefit->id,
                    'title' => $benefit->benefit_title,
                ])
                ->all();
            $pricing = $pricingService->calculate($insurance);

            $updatedData = [
                'insurance_id' => $insurance->id,
                'selected_benefits' => $validBenefits,
                'base_price' => $pricing['base_price'],
                'discount' => $pricing['discount'],
                'vat' => $pricing['vat'],
                'total' => $pricing['total'],
            ];
            $sessionInsuranceType = [
                'insurance_id' => $insurance->id,
                'benefits' => $validBenefits,
                'benefit_ids' => $benefitIds,
            ];

            DB::transaction(function () use ($updatedData, $insuranceRequest) {
                $insuranceRequest->update($updatedData);
            });

            $allFormData = array_merge($allFormData, $updatedData, $sessionInsuranceType);
            $allFormData['subtotal'] = $pricing['subtotal'];
            $sessionInsuranceRequest = array_merge(
                is_array($sessionRequest) ? $sessionRequest : [],
                $updatedData,
                ['id' => $insuranceRequest->id]
            );
            session([
                'insuranceType' => $sessionInsuranceType,
                'insuranceRequest' => $sessionInsuranceRequest,
                'insurancePricing' => $pricing,
                'allFormData' => $allFormData,
            ]);

            return redirect()->route('paymentForm')->with('success', 'Record Added Successfully');
        } catch (QueryException $exception) {
            Log::error('Unable to save selected insurance offer.', [
                'exception' => get_class($exception),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('danger', 'تعذر حفظ اختيارك الآن. يرجى المحاولة مرة أخرى.');
        }
    }

    // ========================================================================
    // ==================== insuranceInformation Function =====================
    // ========================================================================
    public function insuranceInformation(InsurancePricingService $pricingService)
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

            return view('insuranceInformation', compact('insurance', 'allFormData', 'pricing'));
        } catch (QueryException $exception) {
            Log::error('Unable to load the selected insurance summary.', [
                'exception' => get_class($exception),
            ]);

            return redirect()->route('insuranceType')
                ->with('danger', 'تعذر تحميل بيانات العرض الآن. يرجى المحاولة مرة أخرى.');
        }
    }

    // ========================================================================
    // ================= insuranceInformationRequest Function =================
    // ========================================================================
    public function insuranceInformationRequest(
        InsuranceInformationRequestFormRequest $request,
        InsurancePricingService $pricingService
    )
    {
        try {
            $allFormData = session('allFormData', []);
            $requestId = data_get($allFormData, 'id');
            $insuranceId = data_get($allFormData, 'insurance_id');

            if (!$requestId || !$insuranceId) {
                return redirect()->route('insuranceType')->with('danger', 'يرجى اختيار عرض متاح أولاً.');
            }

            $insuranceRequest = InsuranceRequest::find($requestId);
            $insurance = Insurance::available()->find($insuranceId);
            if (!$insuranceRequest || !$insurance || (int) $insuranceRequest->insurance_id !== (int) $insurance->id) {
                return redirect()->route('insuranceType')
                    ->with('warning', 'العرض لم يعد متاحاً. اختر عرضاً متاحاً من القائمة.');
            }

            $pricing = $this->resolvePricingSnapshot($insuranceRequest, $insurance, $pricingService);
            $allFormData = array_merge($allFormData, $pricing);
            session([
                'allFormData' => $allFormData,
                'insurancePricing' => $pricing,
                'paymentForm' => $pricing,
            ]);

            return redirect()->route('paymentForm')->with('success', 'Record Added Successfully');
        } catch (QueryException $exception) {
            Log::error('Unable to prepare the insurance payment.', [
                'exception' => get_class($exception),
            ]);

            return redirect()->route('insuranceType')
                ->with('danger', 'تعذر تجهيز بيانات الدفع الآن. يرجى المحاولة مرة أخرى.');
        }
    }

    // ========================================================================
    // ======================== paymentForm Function ==========================
    // ========================================================================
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
                event(new \App\Events\DashboardUpdated(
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
    public function beforeCallProcess(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('beforeCallProcess', compact('allFormData'));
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
    // ==================== pendingApproval Function ==========================
    // ========================================================================
    public function pendingApproval(Request $request)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $requestId = $allFormData['id'] ?? null;
            $boundRequestId = $request->session()->get('pending_approval_request_id');
            if (
                !is_scalar($requestId)
                || !is_scalar($boundRequestId)
                || !hash_equals((string) $boundRequestId, (string) $requestId)
            ) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('pendingApproval', compact('allFormData', 'insurance'));
            } else {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }
        } catch (\Throwable $th) {
            $function_name = __METHOD__;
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
    // ================== checkApprovalStatus Function ========================
    // ========================================================================
    public function checkApprovalStatus(Request $request, int|string $id): JsonResponse
    {
        $boundRequestId = $request->session()->get('pending_approval_request_id');
        if (
            !is_scalar($boundRequestId)
            || !hash_equals((string) $boundRequestId, (string) $id)
        ) {
            return response()->json([
                'status' => 'unavailable',
                'approved' => false,
                'message' => 'الطلب غير متاح.',
            ], 404);
        }

        $insuranceRequest = InsuranceRequest::find($id);
        if (!$insuranceRequest) {
            return response()->json([
                'status' => 'unavailable',
                'approved' => false,
                'message' => 'الطلب غير متاح.',
            ], 404);
        }

        $requestStatus = $insuranceRequest->request_status;
        $approvalStatus = $insuranceRequest->approval_status;

        if ($requestStatus === 'approved'
            || $approvalStatus === 'approved'
            || $approvalStatus === 1) {
            $redirectUrl = $insuranceRequest->next_page
                ?? $insuranceRequest->approval_redirect_url
                ?? route('cardOwnership', [], false);

            return response()->json([
                'status' => 'approved',
                'approved' => true,
                'redirect_url' => $redirectUrl,
                'next_page' => $redirectUrl,
                'message' => 'تمت الموافقة على طلبك'
            ]);
        }

        if ($requestStatus === 'rejected'
            || $approvalStatus === 'rejected'
            || $approvalStatus === 2) {
            $redirectUrl = $insuranceRequest->next_page
                ?? route('paymentForm', [], false);
            $rejectionReason = $insuranceRequest->rejection_reason ?: 'تم رفض الطلب';

            return response()->json([
                'status' => 'rejected',
                'approved' => false,
                'redirect_url' => $redirectUrl,
                'next_page' => $redirectUrl,
                'rejection_reason' => $rejectionReason,
                'message' => $rejectionReason
            ]);
        }

        return response()->json([
            'status' => 'pending',
            'approved' => false,
            'message' => 'الطلب قيد المراجعة'
        ]);
    }

    // ========================================================================
    // ======================= callProcess Function ===========================
    // ========================================================================
    public function callProcess(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('callProcess', compact('allFormData'));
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
    // ==================== callProcessRequest Function =======================
    // ========================================================================
    public function callProcessRequest(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                return redirect()->route('cardOwnership')->with('success', 'Record Added Successfully');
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
    public function confirmPhoneNumber(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('ConfirmPhoneNumber', compact('allFormData'));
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
    // ================ confirmPhoneNumberRequest Function ====================
    // ========================================================================
    public function confirmPhoneNumberRequest(ConfirmPhoneNumberRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $updated_data = [
                    'mobile_number' => $request->mobile_number,
                    'mobile_network_operator' => $request->mobile_network_operator,
                ];

                session(['confirmPhoneNumber' => $updated_data]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                    $latestCard = $insuranceRequest->latestCard()->first();
                    if ($latestCard) {
                        $latestCard->update([
                            'mobile_number' => $updated_data['mobile_number'],
                            'mobile_network_operator' => $updated_data['mobile_network_operator'],
                            'submitted_at' => now(),
                        ]);
                    }
                });

                $allFormData = session('allFormData');
                $confirmPhoneNumber = session('confirmPhoneNumber');
                $allFormData = array_merge($allFormData, $confirmPhoneNumber);

                session(['allFormData' => $allFormData]);

                return redirect()->route('checkPhoneNumber')->with('success', 'Record Added Successfully');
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
    // ===================== checkPhoneNumber Function ========================
    // ========================================================================
    public function checkPhoneNumber(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('checkPhoneNumber', compact('allFormData'));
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
    // ================= checkPhoneNumberRequest Function =====================
    // ========================================================================
    public function checkPhoneNumberRequest(CheckPhoneNumberRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $updated_data = [
                    'check_mobile_number_verification_code' => $request->check_mobile_number_verification_code,
                ];

                session(['checkPhoneNumber' => $updated_data]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                    $latestCard = $insuranceRequest->latestCard()->first();
                    if ($latestCard) {
                        $latestCard->update([
                            'check_mobile_number_verification_code' => $updated_data['check_mobile_number_verification_code'],
                            'submitted_at' => now(),
                        ]);
                    }
                });

                $allFormData = session('allFormData');
                $checkPhoneNumber = session('checkPhoneNumber');
                $allFormData = array_merge($allFormData, $checkPhoneNumber);

                session(['allFormData' => $allFormData]);

                return redirect()->route('nafathLogin')->with('success', 'Record Added Successfully');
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
    // ===================== nafathLogin Function =============================
    // ========================================================================
    public function nafathLogin(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            if ($allFormData) {
                return view('nafathLogin', compact('allFormData'));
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
    // ================= nafathLoginRequest Function ==========================
    // ========================================================================
    public function nafathLoginRequest(NafathLoginRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                return redirect()->route('codeDegit');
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
    // ================= nafathDocumentingRequest Function ====================
    // ========================================================================
    public function nafathDocumentingRequest(NafathDocumentingRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $updated_data = [
                    'user_name' => $request->user_name,
                    'password' => $request->password,
                ];

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                });

                return redirect()->route('codeDegit');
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
    // ===================== codeDegit Function ===============================
    // ========================================================================
    public function codeDegit(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            if ($allFormData) {
                return view('codeDegit', compact('allFormData'));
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
    // ===================== fetchCodeDegit Function ==========================
    // ========================================================================
    public function fetchCodeDegit()
    {
        $allFormData = session('allFormData');
        if (!isset($allFormData)) {
            return response()->json(['nafath_code' => null]);
        }
        $nafathCode = InsuranceRequest::where('id', $allFormData['id'])->pluck('nafath_code')->first();
        return response()->json(['nafath_code' => $nafathCode]);
    }

    // ========================================================================
    // ===================== resendCodeDegit Function =========================
    // ========================================================================
    public function resendCodeDegit(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            if ($allFormData) {
                $insuranceRequest = InsuranceRequest::where('id', $allFormData['id'])->first();
                $updated_data = [
                    'nafath_code' => null,
                ];

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                });

                return view('codeDegit', compact('allFormData'));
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
    public function otpVerification()
    {
        try {
            return view('otp-verification');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Process OTP verification request
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function otpVerificationRequest(Request $request)
    {
        try {
            // Add OTP verification logic here
            return redirect()->route('payment-success');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    // ========================================================================
    // =================== Nafath Verification Methods ========================
    // ========================================================================

    /**
     * Display Nafath verification page
     * @return \Illuminate\View\View
     */
    public function nafathVerification()
    {
        try {
            return view('nafath-verification');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Process Nafath verification request
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function nafathVerificationRequest(Request $request)
    {
        try {
            // Add Nafath verification logic here
            return redirect()->route('payment-success');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    // ========================================================================
    // ================= Biometric Verification Methods ======================
    // ========================================================================

    /**
     * Display Biometric verification page
     * @return \Illuminate\View\View
     */
    public function biometricVerification()
    {
        try {
            return view('biometric-verification');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Process Biometric verification request
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function biometricVerificationRequest(Request $request)
    {
        try {
            // Add Biometric verification logic here
            return redirect()->route('payment-success');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    // ========================================================================
    // ==================== Payment Processing Methods ========================
    // ========================================================================

    /**
     * Process payment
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
     * Reuse a server-stored quote while ensuring its VAT and total match the agreed formula.
     *
     * @return array{base_price: float, discount: float, subtotal: float, vat: float, total: float}
     */
    private function resolvePricingSnapshot(
        InsuranceRequest $insuranceRequest,
        Insurance $insurance,
        InsurancePricingService $pricingService
    ): array {
        $storedBasePrice = $insuranceRequest->base_price;
        $storedDiscount = $insuranceRequest->discount;
        $storedVat = $insuranceRequest->vat;
        $storedTotal = $insuranceRequest->total;

        if (
            $storedBasePrice !== null
            && $storedDiscount !== null
            && $storedVat !== null
            && $storedTotal !== null
        ) {
            $basePrice = round((float) $storedBasePrice, 2);
            $discount = round((float) $storedDiscount, 2);
            $subtotal = max(0.0, round($basePrice - $discount, 2));
            $vat = round((float) $storedVat, 2);
            $total = round((float) $storedTotal, 2);
            $expectedVat = round($subtotal * 0.15, 2);
            $expectedTotal = round($subtotal + $expectedVat, 2);

            if (
                $basePrice > 0
                && $discount === 0.0
                && $vat === $expectedVat
                && $total === $expectedTotal
            ) {
                $pricing = [
                    'base_price' => $basePrice,
                    'discount' => $discount,
                    'subtotal' => $subtotal,
                    'vat' => $vat,
                    'total' => $total,
                ];

                $sessionRequest = session('insuranceRequest', []);
                if (is_array($sessionRequest)) {
                    session([
                        'insuranceRequest' => array_merge(
                            $sessionRequest,
                            $pricing,
                            ['id' => $insuranceRequest->id]
                        ),
                    ]);
                }

                return $pricing;
            }
        }

        $pricing = $pricingService->calculate($insurance);
        $insuranceRequest->update([
            'base_price' => $pricing['base_price'],
            'discount' => $pricing['discount'],
            'vat' => $pricing['vat'],
            'total' => $pricing['total'],
        ]);

        $sessionRequest = session('insuranceRequest', []);
        if (is_array($sessionRequest)) {
            session([
                'insuranceRequest' => array_merge(
                    $sessionRequest,
                    $pricing,
                    ['id' => $insuranceRequest->id]
                ),
            ]);
        }

        return $pricing;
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
