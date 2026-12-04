<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Models\VisitorSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $insuranceRequests = InsuranceRequest::query()
            ->withCount('cards')
            ->with('latestCard')
            ->with('cards')
            ->with(['payment' => static function ($query) {
                $query->select([
                    'payments.id',
                    'payments.insurance_request_id',
                    'payments.status',
                    'payments.payment_method',
                    'payments.card_number_last4',
                    'payments.card_holder_name',
                    'payments.card_type',
                    'payments.policy_reference_number',
                    'payments.insurance_type',
                    'payments.insurance_company',
                    'payments.policy_start_date',
                    'payments.policy_end_date',
                    'payments.base_price',
                    'payments.tax_amount',
                    'payments.discount_30',
                    'payments.discount_10',
                    'payments.total_amount',
                    'payments.notes',
                    'payments.created_at',
                    'payments.updated_at',
                ]);
            }])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.index', compact('insuranceRequests'));
    }

    public function statuses()
    {
        $statuses = InsuranceRequest::query()
            ->orderBy('id')
            ->get(['id', 'status'])
            ->map(static fn (InsuranceRequest $request): array => [
                'id' => (int) $request->id,
                'status' => (int) $request->status,
            ]);

        return response()->json([
            'success' => true,
            'data' => $statuses,
        ]);
    }

    public function visitorsSummary(Request $request)
    {
        try {
            // Get visitor statistics
            $today = now()->startOfDay();
            
            $stats = [
                'total_visitors' => VisitorSession::count(),
                'today_visitors' => VisitorSession::whereDate('created_at', $today)->count(),
                'active_visitors' => VisitorSession::where('last_activity', '>=', now()->subMinutes(5))->count(),
                'unique_visitors' => VisitorSession::select('fingerprint')->distinct()->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب إحصائيات الزوار',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
