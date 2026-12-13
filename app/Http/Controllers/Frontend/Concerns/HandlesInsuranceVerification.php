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
use App\Http\Requests\Frontend\CheckPhoneNumberRequestFormRequest;
use App\Http\Requests\Frontend\ConfirmPhoneNumberRequestFormRequest;
use App\Http\Requests\Frontend\NafathDocumentingRequestFormRequest;
use App\Http\Requests\Frontend\NafathLoginRequestFormRequest;

trait HandlesInsuranceVerification
{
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

}
