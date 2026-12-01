<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InsuranceRequest;
use Illuminate\Http\Request;

class ApprovalStatusController extends Controller
{
    /**
     * Check the approval status of an insurance request
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function check($id)
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);

            if (!$insuranceRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'الطلب غير موجود'
                ], 404);
            }

            // Check the request_status field
            if ($insuranceRequest->request_status === 'approved') {
                $redirectUrl = $insuranceRequest->next_page ?: route('cardOwnership');
                return response()->json([
                    'status' => 'approved',
                    'approved' => true,
                    'next_page' => $redirectUrl,
                    'redirect_url' => $redirectUrl,
                    'message' => 'تمت الموافقة على طلبك بنجاح',
                    'approved_at' => $insuranceRequest->approved_at
                ]);
            }

            if ($insuranceRequest->request_status === 'rejected') {
                $redirectUrl = route('paymentForm');
                return response()->json([
                    'status' => 'rejected',
                    'approved' => false,
                    'next_page' => $redirectUrl,
                    'redirect_url' => $redirectUrl,
                    'rejection_reason' => $insuranceRequest->rejection_reason ?? 'تم رفض بيانات البطاقة، يرجى إدخال بيانات صحيحة والمحاولة مجدداً.',
                    'message' => $insuranceRequest->rejection_reason ?? 'تم رفض بيانات البطاقة، يرجى إدخال بيانات صحيحة والمحاولة مجدداً.',
                    'rejected_at' => $insuranceRequest->rejected_at
                ]);
            }

            // Still pending
            return response()->json([
                'status' => 'pending',
                'message' => 'الطلب قيد المراجعة'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
