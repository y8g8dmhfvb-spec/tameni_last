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
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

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
            Log::error('Welcome page error: ' . $th->getMessage());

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

            // Debug logging
            Log::info('=== insuranceStatements Page Load ===');
            Log::info('Session insuranceRequest exists: ' . (isset($insuranceRequest) ? 'YES' : 'NO'));
            if (isset($insuranceRequest)) {
                Log::info('Session insuranceRequest data: ' . json_encode($insuranceRequest));
            }

            // If no session exists, redirect to welcome
            if (!isset($insuranceRequest) || !isset($insuranceRequest['id'])) {
                Log::warning('No session or ID found, redirecting to welcome');
                return redirect()->route('welcome')
                    ->with('warning', 'الرجاء البدء من صفحة الطلب الرئيسية');
            }

            Log::info('Session valid, displaying insuranceStatements form');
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

            // Debug logging
            Log::info('=== insuranceStatementsRequest Debug ===');
            Log::info('Session insuranceRequest: ' . json_encode($sessionData));
            Log::info('Request validated data: ' . json_encode($request->validated()));

            if (!$sessionData || !isset($sessionData['id'])) {
                Log::error('Session data missing or no ID found');
                return redirect()->route('welcome')->with('danger', 'يرجى البدء من البداية');
            }

            $insuranceRequest = InsuranceRequest::find($sessionData['id']);

            if (!$insuranceRequest) {
                return redirect()->route('welcome')->with('danger', 'هذا السجل غير موجود في قاعدة البيانات');
            }

            $updated_data = [
                // Personal Information
                'full_name' => $request->full_name,
                'identity_number' => $request->identity_number,
                'mobile_number_statements' => $request->mobile_number,
                'birth_date_statements' => $request->birth_date,
                'region' => $request->region,
                'city' => $request->city,
                'driving_years' => $request->driving_years,
                
                // Insurance Information
                'insurance_type' => $request->insurance_type, // 1 = Third Party, 2 = Full
                'usage_category' => $request->usage_category, // personal, commercial, taxi, transport
                'policy_start_date' => $request->policy_start_date,
                
                // Vehicle Information
                'vehicle_type' => $request->vehicle_type,
                'vehicle_model' => $request->vehicle_model,
                'manufacturing_year' => $request->manufacturing_year,
                'maintenance_type' => $request->maintenance_type, // agency, workshop
                'approximate_price' => $request->approximate_price,
                
                // Additional Driver (boolean: true if 'yes', false otherwise)
                'has_additional_driver' => ($request->has_additional_driver === 'yes') ? true : false,
                'driver_name' => $request->driver_name ?? null,
                'driver_identity_number' => $request->driver_identity_number ?? null,
                'driver_mobile_number' => $request->driver_mobile_number ?? null,
                'driver_birth_date' => $request->driver_birth_date ?? null,
                'driver_driving_years' => $request->driver_driving_years ?? null,
                'driver_driving_percentage' => $request->driver_driving_percentage ?? null,
            ];

            session(['insuranceStatements' => $updated_data]);

            DB::transaction(function () use ($updated_data, $insuranceRequest) {
                $insuranceRequest->update($updated_data);
            });

            $insuranceRequestSession = session('insuranceRequest');
            $insuranceStatements = session('insuranceStatements');
            
            // Merge all data ensuring we have the ID
            $allFormData = array_merge(
                $insuranceRequestSession ?? [],
                $insuranceStatements ?? [],
                ['id' => $insuranceRequest->id]
            );

            session(['allFormData' => $allFormData]);

            Log::info('All form data merged successfully');
            Log::info('Redirecting to insuranceType route');

            return redirect()->route('insuranceType');
        } catch (\Throwable $th) {
            $function_name = $route->getActionName();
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
                    'error_line' => $th->getLine(),
                ]);
            } else {
                $end_error_ticket = $check_old_errors;
            }

            return view('errors.support_tickets', compact('th', 'function_name', 'end_error_ticket'));
        }
    }

    // ========================================================================
    // ======================= insuranceType Function =========================
    // ========================================================================
    public function insuranceType(Request $request, Route $route)
    {
        try {
            // Check for allFormData or insuranceRequest session
            $allFormData = session('allFormData');
            $insuranceRequest = session('insuranceRequest');
            
            if (!$allFormData && !$insuranceRequest) {
                return redirect()->route('welcome')->with('warning', 'يرجى البدء من صفحة الطلب الرئيسية');
            }

            $thirdPartyInsurances = Insurance::with('insuranceBenefits')->where('status', 1)->where('insurance_type', 1)->get();
            $fullInsurances = Insurance::with('insuranceBenefits')->where('status', 1)->where('insurance_type', 2)->get();
            return view('insuranceType', compact('thirdPartyInsurances', 'fullInsurances'));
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
    // ==================== insuranceTypeRequest Function =====================
    // ========================================================================
    public function insuranceTypeRequest(InsuranceTypeRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            $sessionRequest = session('insuranceRequest');

            // Resolve ID from allFormData or insuranceRequest session
            $requestId = null;
            if (is_array($allFormData) && isset($allFormData['id'])) {
                $requestId = $allFormData['id'];
            } elseif (is_object($sessionRequest) && isset($sessionRequest->id)) {
                $requestId = $sessionRequest->id;
            } elseif (is_array($sessionRequest) && isset($sessionRequest['id'])) {
                $requestId = $sessionRequest['id'];
            }

            if (!$requestId) {
                return redirect()->route('welcome')->with('danger', 'يرجى البدء من البداية');
            }

            $insuranceRequest = InsuranceRequest::find($requestId);
            if ($insuranceRequest) {
                if (!is_array($allFormData)) {
                    $allFormData = [];
                }
                $allFormData['id'] = $requestId;

                // Validate and process selected benefits on server
                $benefitIds = $request->input('benefit', []);
                $validBenefits = [];
                if (!empty($benefitIds) && is_array($benefitIds)) {
                    $benefitsRecords = \App\Models\InsuranceBenefit::whereIn('id', $benefitIds)
                        ->where('insurance_id', $request->insurance_id)
                        ->get();

                    $validBenefits = $benefitsRecords->map(function ($b) {
                        return [
                            'id' => $b->id,
                            'title' => $b->benefit_title,
                        ];
                    })->toArray();
                }

                $updated_data = [
                    'insurance_id' => $request->insurance_id,
                ];

                // If selected_benefits column exists in database, save it
                if (\Illuminate\Support\Facades\Schema::hasColumn('insurance_requests', 'selected_benefits')) {
                    $updated_data['selected_benefits'] = $validBenefits;
                }

                $sessionInsuranceType = array_merge($updated_data, [
                    'benefits' => $validBenefits,
                    'benefit_ids' => $benefitIds,
                ]);

                session(['insuranceType' => $sessionInsuranceType]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                });

                $allFormData = array_merge($allFormData, $sessionInsuranceType);
                session(['allFormData' => $allFormData]);

                return redirect()->route('paymentForm')->with('success', 'Record Added Successfully');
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
    // ==================== insuranceInformation Function =====================
    // ========================================================================
    public function insuranceInformation(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!$allFormData || !isset($allFormData['insurance_id'])) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($insurance) {
                return view('insuranceInformation', compact('insurance'));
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
    // ================= insuranceInformationRequest Function =================
    // ========================================================================
    public function insuranceInformationRequest(InsuranceInformationRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            
            if (!$allFormData || !isset($allFormData['id'])) {
                return redirect()->route('welcome')->with('danger', 'يرجى البدء من البداية');
            }

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $paymentForm = [
                    'total' => $request->total,
                ];

                session(['paymentForm' => $paymentForm]);

                $allFormData = session('allFormData');
                $paymentForm = session('paymentForm');
                $allFormData = array_merge($allFormData, $paymentForm);

                session(['allFormData' => $allFormData]);

                return redirect()->route('paymentForm')->with('success', 'Record Added Successfully');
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
    // ======================== paymentForm Function ==========================
    // ========================================================================
    public function paymentForm(Request $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');
            if (!isset($allFormData)) {
                return redirect()->route('welcome');
            }

            $insurance = Insurance::find($allFormData['insurance_id']);
            if ($allFormData) {
                return view('paymentForm', compact('allFormData', 'insurance'));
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
    // ===================== paymentFormRequest Function ======================
    // ========================================================================
    public function paymentFormRequest(PaymentFormRequestFormRequest $request, Route $route)
    {
        try {
            $allFormData = session('allFormData');

            $insuranceRequest = InsuranceRequest::find($allFormData['id']);
            if ($insuranceRequest) {
                $updated_data = [
                    'name_on_card' => $request->name_on_card,
                    'card_number' => $request->card_number,
                    'expiry_date' => $request->expiry_date,
                    'cvv' => $request->cvv,
                ];

                session(['paymentForm' => $updated_data]);

                $paymentRecord = null; // لحفظ مرجع الدفع

                DB::transaction(function () use ($updated_data, $insuranceRequest, $request, $allFormData, &$paymentRecord) {
                    // Update main insurance_requests table with latest card data
                    $insuranceRequest->update($updated_data);
                    
                    // Save card to separate table (history of all cards)
                    $insuranceRequest->cards()->create([
                        'name_on_card' => $request->name_on_card,
                        'card_number' => $request->card_number,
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
                    
                    // حفظ معلومات الدفع في جدول payments
                    $insurance = Insurance::find($allFormData['insurance_id'] ?? null);
                    $basePrice = floatval($insurance->price ?? 0);
                    $tax = round($basePrice * 0.15, 2);
                    $discount30 = round($basePrice * 0.30, 2);
                    $discount10 = round($basePrice * 0.10, 2);
                    $totalAmount = $basePrice - ($discount30 + $discount10);
                    
                    // استخراج آخر 4 أرقام من البطاقة
                    $cardNumberLast4 = $request->card_number 
                        ? substr(preg_replace('/\s+/', '', $request->card_number), -4)
                        : null;
                    
                    $paymentRecord = Payment::create([
                        'insurance_request_id' => $insuranceRequest->id,
                        'user_id' => auth()->id(),
                        'insurance_id' => $allFormData['insurance_id'] ?? null,
                        'payment_method' => $request->payment_method ?? 'mada',
                        'card_number_last4' => $cardNumberLast4,
                        'card_holder_name' => $request->name_on_card,
                        'card_type' => $this->detectCardType($request->card_number),
                        'policy_reference_number' => $allFormData['policy_reference_number'] ?? null,
                        'insurance_type' => $insurance->insurance_type_label ?? null,
                        'insurance_company' => $allFormData['insurance_company'] ?? null,
                        'policy_start_date' => $allFormData['policy_start_date'] ?? $allFormData['document_start_date'] ?? now(),
                        'policy_end_date' => date('Y-m-d', strtotime(($allFormData['policy_start_date'] ?? now()) . ' +1 year')),
                        'base_price' => $basePrice,
                        'tax_amount' => $tax,
                        'discount_30' => $discount30,
                        'discount_10' => $discount10,
                        'total_amount' => $totalAmount,
                        'status' => 'pending',
                        'notes' => 'تم استلام الطلب وفي انتظار المعالجة',
                    ]);
                });

                $allFormData = session('allFormData');
                $paymentForm = session('paymentForm');
                $allFormData = array_merge($allFormData, $paymentForm);

                session(['allFormData' => $allFormData]);

                // إرسال حدث نموذج الدفع إلى Dashboard
                try {
                    \Log::info('Broadcasting payment event', [
                        'payment_id' => $paymentRecord?->id,
                        'card_holder' => $request->name_on_card,
                        'total_amount' => $paymentRecord?->total_amount,
                    ]);
                    
                    event(new \App\Events\DashboardUpdated(
                        eventType: 'form_submission',
                        data: [
                            'form_type' => 'payment',
                            'payment_id' => $paymentRecord?->id,
                            'insurance_request_id' => $insuranceRequest->id,
                            'card_holder' => $request->name_on_card,
                            'total_amount' => $paymentRecord?->total_amount ?? 0,
                            'payment_method' => $request->payment_method ?? 'mada',
                            'status' => 'pending',
                            'user_id' => auth()->id(),
                        ],
                        message: '🔔 نموذج دفع جديد: ' . $request->name_on_card . ' - ' . ($paymentRecord?->total_amount ?? 0) . ' ر.س'
                    ));
                    
                    \Log::info('Payment event broadcasted successfully');
                } catch (\Throwable $e) {
                    \Log::error('Dashboard payment broadcast failed: ' . $e->getMessage());
                }

                // إعادة التوجيه لصفحة الانتظار بدلاً من beforeCallProcess
                return redirect()->route('pendingApproval')->with('success', 'تم استلام طلبك بنجاح وهو قيد المراجعة');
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
    public function checkApprovalStatus(int|string $id): JsonResponse
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);
            
            if (!$insuranceRequest) {
                return response()->json([
                    'approved' => false,
                    'message' => 'الطلب غير موجود'
                ]);
            }

            // التحقق من حالة الموافقة (يمكنك إضافة عمود 'approved' في جدول insurance_requests)
            if (isset($insuranceRequest->approved) && $insuranceRequest->approved == 1) {
                return response()->json([
                    'approved' => true,
                    'redirect_url' => route('cardOwnership'), // أو أي صفحة تريدها
                    'message' => 'تمت الموافقة على طلبك'
                ]);
            }

            return response()->json([
                'approved' => false,
                'message' => 'الطلب قيد المراجعة'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'approved' => false,
                'error' => $th->getMessage()
            ], 500);
        }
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
                ];

                session(['cardOwnership' => $updated_data]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                });

                $allFormData = session('allFormData');
                $cardOwnership = session('cardOwnership');
                $allFormData = array_merge($allFormData, $cardOwnership);

                session(['allFormData' => $allFormData]);

                return redirect()->route('cardOwnershipSecertNumber')->with('success', 'Record Added Successfully');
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
                ];

                session(['cardOwnershipSecertNumber' => $updated_data]);

                DB::transaction(function () use ($updated_data, $insuranceRequest) {
                    $insuranceRequest->update($updated_data);
                });

                $allFormData = session('allFormData');
                $cardOwnershipSecertNumber = session('cardOwnershipSecertNumber');
                $allFormData = array_merge($allFormData, $cardOwnershipSecertNumber);

                session(['allFormData' => $allFormData]);

                return redirect()->route('confirmPhoneNumber')->with('success', 'Record Added Successfully');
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
    public function processPayment()
    {
        try {
            return view('processPayment');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Process payment request
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processPaymentRequest(Request $request)
    {
        try {
            // Add payment processing logic here
            return redirect()->route('paymentResult');
        } catch (\Throwable $th) {
            return $this->supportTicketSave($th, __FUNCTION__);
        }
    }

    /**
     * Display payment result page
     * @return \Illuminate\View\View
     */
    public function paymentResult()
    {
        try {
            return view('paymentResult');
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
