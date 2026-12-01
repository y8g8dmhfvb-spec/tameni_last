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
            ->with(['payment' => static function ($query) {
                $query->select([
                    'payments.id',
                    'payments.insurance_request_id',
                    'payments.status',
                    'payments.total_amount',
                    'payments.payment_method',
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
