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
trait HandlesApprovalFlow
{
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


}
