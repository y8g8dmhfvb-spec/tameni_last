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
use App\Http\Requests\Frontend\InsurancRequesteFormRequest;
use App\Http\Requests\Frontend\InsurancStatementsRequestFormRequest;
use App\Http\Requests\Frontend\InsuranceInformationRequestFormRequest;
use App\Http\Requests\Frontend\InsuranceTypeRequestFormRequest;
use App\Http\Requests\Frontend\InsuranceInquiryRequest;

trait HandlesInsuranceQuotes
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

                // The admin dashboard is notified by InsuranceRequestObserver after commit.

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


}
