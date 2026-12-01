<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkDeleteClientsRequest;
use App\Domains\Admin\Services\ClientMutationService;
use App\Models\Client;
use App\Models\InsuranceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * Handles admin control panel operations for clients.
 *
 * Split from ClientController to keep each controller under 150 lines.
 * Covers: admin control panel, card approval/rejection, path changes,
 * status toggles, notes, and bulk operations.
 */
class ClientAdminController extends Controller
{
    public function __construct(private ClientMutationService $clientService) {}

    /**
     * Display the full admin control panel for a client.
     */
    public function adminControl(int $client_id)
    {
        $client = Client::findOrFail($client_id);
        $insuranceRequest = $client->national_number
            ? InsuranceRequest::with(['latestCard', 'payment'])
                ->where(function ($query) use ($client) {
                    $query->where('identity_number', $client->national_number)
                        ->orWhere('seller_identity_number', $client->national_number);
                })
                ->latest('id')
                ->first()
            : null;
        $steps = $this->clientService->getStepsMap();

        return view('admin.dashboard.clients.admin_control', compact('client', 'insuranceRequest', 'steps'));
    }

    /**
     * Approve a client's card.
     */
    public function approveCard(Request $request, int $client_id)
    {
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $this->clientService->approveCard($client_id, $validated['admin_notes'] ?? null);

        Alert::success('تمت الموافقة', 'تم الموافقة على البطاقة بنجاح');
        return redirect()->back();
    }

    /**
     * Reject a client's card.
     */
    public function rejectCard(Request $request, int $client_id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $this->clientService->rejectCard(
            $client_id,
            $validated['rejection_reason'],
            $validated['admin_notes'] ?? null
        );

        Alert::success('تم الرفض', 'تم رفض البطاقة');
        return redirect()->back();
    }

    /**
     * Change a client's path (move to a specific step).
     */
    public function changeClientPath(Request $request, int $client_id)
    {
        $validated = $request->validate([
            'end_point' => 'required|integer|min:0|max:12',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $result = $this->clientService->changeClientPath(
            $client_id,
            $validated['end_point'],
            $validated['admin_notes'] ?? null
        );

        Alert::success(
            'تم التغيير',
            "تم نقل العميل من الخطوة {$result['old_endpoint']} إلى الخطوة {$result['new_endpoint']}"
        );

        return redirect()->back();
    }

    /**
     * Toggle client active/inactive status.
     */
    public function toggleClientStatus(int $client_id)
    {
        $client = $this->clientService->toggleStatus($client_id);

        $status = $client->active ? 'مفعل' : 'معطل';
        Alert::success('تم التحديث', "العميل الآن {$status}");

        return redirect()->back();
    }

    /**
     * Toggle whether a client can proceed in the flow.
     */
    public function toggleCanProceed(int $client_id)
    {
        $client = $this->clientService->toggleCanProceed($client_id);

        $status = $client->can_proceed ? 'يمكنه المتابعة' : 'لا يمكنه المتابعة';
        Alert::success('تم التحديث', "العميل {$status}");

        return redirect()->back();
    }

    /**
     * Update admin notes for a client.
     */
    public function updateAdminNotes(Request $request, int $client_id)
    {
        $validated = $request->validate([
            'admin_notes' => 'required|string|max:2000',
        ]);

        $this->clientService->updateAdminNotes($client_id, $validated['admin_notes']);

        Alert::success('تم الحفظ', 'تم حفظ الملاحظات بنجاح');
        return redirect()->back();
    }

    /**
     * Bulk delete or deactivate clients.
     *
     * SECURITY: Validates IDs, checks authorization, logs all actions.
     */
    public function deleteBulk(BulkDeleteClientsRequest $request)
    {
        $validated = $request->validated();
        $clientIds = $validated['clients_ids'];
        $action = $validated['type'] ?? 'delete';

        Log::info('Bulk client operation initiated', [
            'user_id' => auth()->id(),
            'user_email' => auth()->user()->email,
            'action' => $action,
            'client_ids' => $clientIds,
            'count' => count($clientIds),
            'ip' => request()->ip(),
        ]);

        try {
            $result = $this->clientService->bulkOperation($clientIds, $action);

            Log::info('Bulk client operation completed', [
                'user_id' => auth()->id(),
                'action' => $action,
                'count' => count($clientIds),
                'status' => 'success',
            ]);

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Bulk client operation failed', [
                'user_id' => auth()->id(),
                'action' => $action,
                'client_ids' => $clientIds,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 0,
                'message' => 'فشلت العملية: ' . $e->getMessage(),
            ], 500);
        }
    }
}
