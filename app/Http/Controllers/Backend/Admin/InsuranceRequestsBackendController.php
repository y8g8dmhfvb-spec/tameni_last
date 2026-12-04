<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\InsuranceRequest\SendNafathCodeRequestFormRequest;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Route;
use App\Traits\UploadImageTrait;

class InsuranceRequestsBackendController extends Controller
{
    use UploadImageTrait;

    public function index(Request $request, Route $route)
    {
        try {
            $insuranceRequests = InsuranceRequest::with('cards') // Load all cards for each request
                ->orderBy('created_at', 'desc')
                ->get();
            return view('admin.insurance_requests.index', compact('insuranceRequests'));
        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // Lightweight API for polling recent stats (admin dashboard auto-refresh)
    public function summary()
    {
        $count = InsuranceRequest::count();
        $latest = InsuranceRequest::orderByDesc('id')->first(['id','created_at']);
        return response()->json([
            'total' => $count,
            'latest_id' => optional($latest)->id,
            'latest_at' => optional($latest)->created_at,
            'generated_at' => now()->toISOString(),
        ]);
    }

    // ========================================================================
    // ============================ Show Function =============================
    // ========================================================================
    public function show($id, Route $route, Request $request)
    {
        try {
            $insuranceRequest = InsuranceRequest::with('cards')->find($id);
            
            if (!$insuranceRequest) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'الطلب غير موجود'
                    ], 404);
                }
                
                return redirect()
                    ->route('super_admin.insurances-index')
                    ->with('danger', 'This data is not in the records');
            }
            
            // إذا كان AJAX request، نرجع JSON
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'request' => $insuranceRequest,
                    'cards' => $insuranceRequest->cards
                ]);
            }
            
            return view('admin.insurance_requests.show', compact('insuranceRequest'));
        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // ========================================================================
    // ======================== Check Status Function =========================
    // ========================================================================
    public function checkStatus($id)
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);
            
            if (!$insuranceRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطلب غير موجود'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $insuranceRequest->id,
                    'is_active' => $insuranceRequest->is_active,
                    'approval_status' => $insuranceRequest->approval_status,
                    'status' => $insuranceRequest->status,
                    'current_route' => $insuranceRequest->current_route,
                    'last_activity' => $insuranceRequest->last_activity,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء التحقق من حالة الطلب',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    // ========================================================================
    // ======================== Soft Delete Function ==========================
    // ========================================================================
    public function softDelete($id, Route $route)
    {
        try {
            $insurance = InsuranceRequest::find($id);
            
            if (!$insurance) {
                return redirect()->back()->with('danger', 'This data is not in the records');
            }
            
            DB::transaction(function () use ($insurance) {
                $insurance->delete();
            });
            
            return redirect()->back()->with('success', 'The Deletion process has been successful');
        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // ========================================================================
    // ====================== Show Soft Delete Function =======================
    // ========================================================================
    public function showSoftDelete(Request $request, Route $route)
    {
        try {
            $insurances = Insurance::onlyTrashed()
                ->orderBy('created_at', 'asc')
                ->get();
                
            return view('admin.insurances.trashed', compact('insurances'));
        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // ========================================================================
    // ==================== Soft Delete Restore Function ======================
    // ========================================================================
    public function softDeleteRestore($id, Route $route)
    {
        try {
            $insurance = Insurance::onlyTrashed()->find($id);
            
            if (!$insurance) {
                return redirect()->back()->with('danger', 'This section does not exist in the records');
            }
            
            DB::transaction(function () use ($insurance) {
                $insurance->restore();
            });
            
            return redirect()
                ->route('super_admin.insurances-showSoftDelete')
                ->with('success', 'Restore Completed Successfully');
        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // ========================================================================
    // ====================== Send Nafath Code Function =======================
    // ========================================================================
    public function sendNafathCode($id, Route $route)
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);
            
            if (!$insuranceRequest) {
                return redirect()
                    ->route('super_admin.insurance_requests-index')
                    ->with('danger', 'This data is not in the records');
            }
            
            return view('admin.insurance_requests.send_nafath_code', compact('insuranceRequest'));
        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // ========================================================================
    // ================== Send Nafath Code Request Function ===================
    // ========================================================================
    public function sendNafathCodeRequest(SendNafathCodeRequestFormRequest $request, Route $route, $id)
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);

            // Early return - التحقق من وجود السجل
            if (!$insuranceRequest) {
                return redirect()->back()->with('danger', 'This record does not exist in the records');
            }

            // استخراج البيانات المعتمدة
            $validated = $request->validated();
            $nafathCode = $validated['nafath_code'] ?? null;
            $action = $validated['action'] ?? null; // 'approve', 'reject', or 'send_only'
            $redirectRoute = $validated['redirect_route'] ?? '/nafath-verification';
            $rejectionReason = $validated['rejection_reason'] ?? 'تم رفض البطاقة من قبل الإدارة';

            // تحديث في transaction
            DB::transaction(function () use ($insuranceRequest, $nafathCode, $action, $redirectRoute, $rejectionReason) {
                // Always update nafath code if provided
                if ($nafathCode) {
                    $insuranceRequest->nafath_code = $nafathCode;
                }

                // Handle different actions
                if ($action === 'approve') {
                    $insuranceRequest->request_status = 'approved';
                    $insuranceRequest->next_page = $redirectRoute ?? route('cardOwnership', [], false);
                    $insuranceRequest->approved_at = now();
                    $insuranceRequest->rejection_reason = null;
                    $insuranceRequest->rejected_at = null;
                } elseif ($action === 'reject') {
                    $insuranceRequest->request_status = 'rejected';
                    $insuranceRequest->next_page = route('paymentForm', [], false);
                    $insuranceRequest->rejected_at = now();
                    $insuranceRequest->rejection_reason = $rejectionReason;
                    $insuranceRequest->approved_at = null;
                }

                $insuranceRequest->save();
            });

            // Return appropriate message
            if ($action === 'approve') {
                return redirect()
                    ->route('super_admin.insurance_requests-index')
                    ->with('success', 'تمت الموافقة على الطلب بنجاح - سيتم توجيه العميل إلى: ' . $redirectRoute);
            } elseif ($action === 'reject') {
                return redirect()
                    ->route('super_admin.insurance_requests-index')
                    ->with('success', 'تم رفض الطلب - سيتم توجيه العميل لصفحة الفشل');
            }

            // For AJAX send-only requests
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إرسال كود النفاذ بنجاح',
                    'code' => $nafathCode
                ]);
            }

            return redirect()
                ->route('super_admin.insurance_requests-index')
                ->with('success', 'Nafath Code Added Successfully');

        } catch (\Throwable $th) {
            return $this->handleException($th, $route);
        }
    }

    // ========================================================================
    // ================== Send Nafath Code API Function =======================
    // ========================================================================
    public function sendNafathCodeApi(Request $request, $id)
    {
        try {
            $insuranceRequest = InsuranceRequest::find($id);

            if (!$insuranceRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطلب غير موجود'
                ], 404);
            }

            $nafathCode = $request->input('nafath_code');
            
            if (!$nafathCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'الرجاء إدخال رقم النفاذ'
                ], 422);
            }

            DB::transaction(function () use ($insuranceRequest, $nafathCode) {
                $insuranceRequest->update(['nafath_code' => $nafathCode]);
            });

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال رقم النفاذ بنجاح',
                'nafath_code' => $nafathCode
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الإرسال: ' . $th->getMessage()
            ], 500);
        }
    }

    // ========================================================================
    // ===================== Handle Exception (DRY Method) ====================
    // ========================================================================
    private function handleException(\Throwable $th, Route $route)
    {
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
    
    /**
     * الموافقة على طلب التأمين
     */
    public function approve($id)
    {
        try {
            $insuranceRequest = InsuranceRequest::findOrFail($id);
            
            // تحديث حالة الطلب إلى "موافق عليه" وتوجيه العميل إلى صفحة توثيق الدفع
            $nextPage = route('cardOwnership', [], false);
            $insuranceRequest->update([
                'request_status' => 'approved',
                'approval_status' => 'approved',
                'next_page' => $nextPage,
                'approved_at' => now(),
                'rejected_at' => null,
                'rejection_reason' => null,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'تم الموافقة على الطلب بنجاح',
                'next_page' => route('cardOwnership'),
                'request' => $insuranceRequest
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الموافقة على الطلب',
                'error' => $th->getMessage()
            ], 500);
        }
    }
    
    /**
     * رفض طلب التأمين
     */
    public function reject($id)
    {
        try {
            $insuranceRequest = InsuranceRequest::findOrFail($id);
            $reason = request('reason') ?? request('rejection_reason') ?? 'تم رفض بيانات البطاقة، يرجى إدخال بيانات صحيحة والمحاولة مجدداً.';
            
            // تحديث حالة الطلب إلى "مرفوض" وتوجيه العميل للعودة إلى نموذج الدفع
            $nextPage = route('paymentForm', [], false);
            $insuranceRequest->update([
                'request_status' => 'rejected',
                'approval_status' => 'rejected',
                'next_page' => $nextPage,
                'rejection_reason' => $reason,
                'rejected_at' => now(),
                'approved_at' => null,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'تم رفض الطلب',
                'next_page' => route('paymentForm'),
                'request' => $insuranceRequest
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء رفض الطلب',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
