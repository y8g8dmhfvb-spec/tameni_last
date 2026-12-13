<?php

namespace App\Domains\Admin\Services;

use App\Events\ClientUpdated;
use App\Events\StatsUpdated;
use App\Models\Client;
use App\Support\LiveBroadcast;
use App\Models\ClientSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * ClientMutationService — Admin-facing client management operations.
 *
 * CQRS-lite: Write side. Read queries live in ClientQueryService.
 * Migrated from App\Services\ClientService as part of service layer unification.
 */
class ClientMutationService
{
    private const INACTIVE_THRESHOLD_MINUTES = 5;

    // ─── Client listing (legacy) ─────────────────────────────────

    /**
     * الحصول على العملاء غير النشطين
     */
    public function getInactiveClients(int $perPage = 15): array
    {
        $inactivePeriod = Carbon::now()
            ->subMinutes(self::INACTIVE_THRESHOLD_MINUTES)
            ->timezone('UTC');

        $clients = Client::where('active', 1)
            ->where(function ($query) use ($inactivePeriod) {
                $query->whereNull('last_activity')
                    ->orWhere('last_activity', '<', $inactivePeriod->format('Y-m-d H:i:s'));
            })
            ->with('mobile_company:id,name')
            ->orderBy('last_activity', 'asc')
            ->paginate($perPage);

        return [
            'clients' => $clients,
            'active' => $this->getActiveClientsCount(),
            'all_visits' => $this->cachedVisitsCount(),
        ];
    }

    /**
     * الحصول على العملاء النشطين
     */
    public function getActiveClients(int $perPage = 15): array
    {
        $activePeriod = Carbon::now()
            ->subMinutes(self::INACTIVE_THRESHOLD_MINUTES)
            ->timezone('UTC');

        $clients = Client::where('active', 1)
            ->where(function ($query) use ($activePeriod) {
                $query->whereNotNull('last_activity')
                    ->where('last_activity', '>=', $activePeriod->format('Y-m-d H:i:s'));
            })
            ->with('mobile_company:id,name')
            ->orderBy('last_activity', 'desc')
            ->paginate($perPage);

        return [
            'clients' => $clients,
            'active' => $this->getActiveClientsCount(),
            'all_visits' => $this->cachedVisitsCount(),
        ];
    }

    public function getActiveClientStats(): array
    {
        return [
            'active' => $this->getActiveClientsCount(),
            'all_visits' => $this->cachedVisitsCount(),
        ];
    }

    /**
     * عدد العملاء النشطين
     */
    public function getActiveClientsCount(): int
    {
        $activePeriod = Carbon::now()
            ->subMinutes(self::INACTIVE_THRESHOLD_MINUTES)
            ->timezone('UTC');

        return Client::where('active', 1)
            ->whereNotNull('last_activity')
            ->where('last_activity', '>=', $activePeriod->format('Y-m-d H:i:s'))
            ->count();
    }

    // ─── Mutations ───────────────────────────────────────────────

    /**
     * تبديل حالة الحظر
     */
    public function toggleBlocked(int $clientId): Client
    {
        $client = Client::findOrFail($clientId);
        $client->blocked = $client->blocked == 1 ? 0 : 1;
        $client->save();

        return $client;
    }

    /**
     * الموافقة على البطاقة
     */
    public function approveCard(int $clientId, ?string $adminNotes = null, ?int $reviewedBy = null): Client
    {
        $client = Client::findOrFail($clientId);

        // Same customer-facing effect as the reference dashboard's approve: verified_visa
        // is what the waiting pages react to, and they move on when end_point is 7 or 11.
        $this->applyLocked($client, function (Client $locked) use ($adminNotes, $reviewedBy) {
            $locked->forceFill([
                'card_approval_status' => 'approved',
                'card_rejection_reason' => null,
                'reviewed_by' => $reviewedBy ?? auth()->id() ?? 1,
                'reviewed_at' => now(),
                'admin_notes' => $adminNotes,
                'can_proceed' => true,
                'verified_visa' => 1,
                'redirect_step' => null,
            ]);
            if ((int) $locked->end_point === 6) {
                $locked->end_point = 7;
            } elseif ((int) $locked->end_point === 10) {
                $locked->end_point = 11;
            }
        });

        return $client;
    }

    /**
     * رفض البطاقة
     */
    public function rejectCard(
        int $clientId,
        string $rejectionReason,
        ?string $adminNotes = null,
        ?int $reviewedBy = null
    ): Client {
        $client = Client::findOrFail($clientId);

        $this->applyLocked($client, [
            'card_approval_status' => 'rejected',
            'card_rejection_reason' => $rejectionReason,
            'reviewed_by' => $reviewedBy ?? auth()->id() ?? 1,
            'reviewed_at' => now(),
            'admin_notes' => $adminNotes,
            'can_proceed' => false,
            // Without this the customer's waiting page never learns about the rejection.
            'verified_visa' => -1,
            'redirect_step' => null,
        ]);

        return $client;
    }

    /**
     * تغيير مسار العميل
     */
    public function changeClientPath(int $clientId, int $newEndpoint, ?string $adminNotes = null): array
    {
        $client = Client::findOrFail($clientId);
        $oldEndpoint = $client->end_point;

        $this->applyLocked($client, [
            'end_point' => $newEndpoint,
            'admin_notes' => $adminNotes ?? $client->admin_notes,
        ]);

        return [
            'client' => $client,
            'old_endpoint' => $oldEndpoint,
            'new_endpoint' => $newEndpoint,
        ];
    }

    /**
     * تبديل حالة التفعيل
     */
    public function toggleStatus(int $clientId): Client
    {
        $client = Client::findOrFail($clientId);

        $client->update([
            'active' => $client->active ? 0 : 1,
        ]);

        return $client;
    }

    /**
     * تبديل حالة السماح بالمتابعة
     */
    public function toggleCanProceed(int $clientId): Client
    {
        $client = Client::findOrFail($clientId);

        $client->update([
            'can_proceed' => !$client->can_proceed,
        ]);

        return $client;
    }

    /**
     * تحديث ملاحظات المسؤول
     */
    public function updateAdminNotes(int $clientId, string $notes): Client
    {
        $client = Client::findOrFail($clientId);

        $client->update([
            'admin_notes' => $notes,
        ]);

        return $client;
    }

    // ─── Event Processing ─────────────────────────────────────────

    /**
     * Process endpoint-based client event (OTP, confirmation, nafed).
     * Extracted from ClientController::doEvent().
     *
     * @param Client $client
     * @param array $inputs Validated input fields
     * @return Client
     */
    public function processEndpointEvent(Client $client, array $inputs): Client
    {
        // Clear related notifications
        \App\Models\Notification::where('client_id', $client->id)->delete();

        // STC toggle — independent of endpoint
        if (!empty($inputs['is_stc'])) {
            $client->stc_a = $inputs['is_stc'];
            $client->save();
            return $client;
        }

        // Endpoint-specific logic
        match ((int) $client->end_point) {
            5 => $client->otp_number = data_get($inputs, 'otp_number'),
            9 => $client->second_otp = data_get($inputs, 'second_otp'),
            6 => $this->handleEndpointSix($client, $inputs),
            10 => $this->handleEndpointTen($client, $inputs),
            11 => $this->handleEndpointEleven($client, $inputs),
            default => null,
        };

        if ($client->isDirty('end_point')) {
            // Operator confirmed/declined an OTP: applied under the row lock;
            // ClientObserver pushes the new state to the waiting customer.
            $pending = $client->getDirty();
            $client->syncOriginal();
            $this->applyLocked($client, $pending);
            return $client;
        }

        $client->save();
        return $client;
    }

    private function handleEndpointSix(Client $client, array $inputs): void
    {
        if (data_get($inputs, 'confirmed')) {
            $client->end_point = 7;
        } else {
            $client->confirmed_otp = 0;
            $client->end_point = 5;
        }
    }

    private function handleEndpointTen(Client $client, array $inputs): void
    {
        if (data_get($inputs, 'confirmed')) {
            $client->end_point = 11;
        } else {
            $client->second_confirmed_otp = 0;
            $client->end_point = 9;
        }
    }

    private function handleEndpointEleven(Client $client, array $inputs): void
    {
        $client->nafed_otp = data_get($inputs, 'nafed_otp');
        $client->active = data_get($inputs, 'in_active') ? 0 : 1;
    }

    // ─── Bulk Operations ─────────────────────────────────────────

    /**
     * Bulk delete or deactivate clients.
     * Extracted from ClientController::deleteBulk().
     *
     * @return array{status: int, message: string}
     */
    public function bulkOperation(array $clientIds, mixed $action): array
    {
        // Mass updates skip ClientObserver, so the live screens are told here.
        $existingIds = Client::whereIn('id', $clientIds)->pluck('id')->map(fn ($id) => (int) $id)->all();

        if ($action == 5000) {
            Client::whereIn('id', $clientIds)->update([
                'active' => 0,
                'updated_at' => now(),
            ]);
            $this->broadcastBulkChange($existingIds, 'updated');

            return [
                'status' => 1,
                'message' => 'تم إلغاء تفعيل ' . count($clientIds) . ' عميل بنجاح',
            ];
        }

        Client::whereIn('id', $clientIds)->delete();
        $this->broadcastBulkChange($existingIds, 'deleted');

        return [
            'status' => 1,
            'message' => 'تم حذف ' . count($clientIds) . ' عميل بنجاح',
        ];
    }

    /**
     * What ClientObserver would have sent for each row: one row event per client
     * and a single stats refresh for the whole batch.
     *
     * @param  list<int>  $clientIds
     */
    private function broadcastBulkChange(array $clientIds, string $action): void
    {
        if ($clientIds === []) {
            return;
        }

        app(DashboardStatsService::class)->flush();

        foreach ($clientIds as $clientId) {
            LiveBroadcast::send(new ClientUpdated($clientId, $action));
        }

        LiveBroadcast::send(new StatsUpdated());
    }

    /**
     * Cached visits count (60s TTL).
     */
    private function cachedVisitsCount(): int
    {
        return (int) Cache::remember('stats.visits', 60, fn() => ClientSession::count());
    }

    /**
     * الحصول على خريطة الخطوات
     */
    public function getStepsMap(): array
    {
        return [
            0 => 'الصفحة الرئيسية',
            1 => 'الخطوة الأولى - البيانات الشخصية',
            2 => 'الخطوة الثانية - رقم الهوية',
            3 => 'الخطوة الثالثة - التحقق من الهوية',
            4 => 'الخطوة الرابعة - بيانات التأمين',
            5 => 'الخطوة الخامسة - OTP',
            6 => 'الخطوة السادسة - تأكيد OTP',
            7 => 'الخطوة السابعة - بيانات المركبة',
            8 => 'الخطوة الثامنة - اختيار الخدمة',
            9 => 'الخطوة التاسعة - OTP ثاني',
            10 => 'الخطوة العاشرة - تأكيد OTP ثاني',
            11 => 'الخطوة الحادية عشر - نفاذ',
            12 => 'الخطوة الأخيرة - الدفع',
        ];
    }

    /**
     * Determine the event view name based on client endpoint.
     *
     * @return string|null View name or null for redirect.
     */
    public function resolveEventView(Client $client): ?string
    {
        return match ($client->end_point) {
            5, 9    => 'admin.dashboard.clients.send_otp',
            6, 10   => 'admin.dashboard.clients.confirm_otp',
            11      => 'admin.dashboard.clients.send_nafed_otp',
            900     => 'admin.dashboard.clients.send_nafed_otp900',
            default => null,
        };
    }

    /**
     * رفض بطاقة الفيزا للعميل
     */
    public function rejectVisa(int $clientId): Client
    {
        $client = Client::findOrFail($clientId);
        $this->applyLocked($client, ['verified_visa' => -1]);
        return $client;
    }

    /**
     * تحديث بيانات العميل من الأدمن
     */
    public function updateFromAdmin(Client $client, array $data): Client
    {
        $client->nafed_otp = data_get($data, 'nafed_otp', 0);
        $client->active = data_get($data, 'in_active') ? 0 : 1;
        $client->save();
        return $client;
    }

    /**
     * The one way an operator command changes a client row, used by every admin screen
     * (operations room, Filament, legacy client pages). The row is locked so two
     * operators acting together are serialised; ClientObserver broadcasts the committed
     * state to the dashboard and to the customer's page.
     *
     * @param  array|callable(Client):void  $changes
     */
    public function applyLocked(Client $client, array|callable $changes): Client
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($client, $changes) {
            /** @var Client $locked */
            $locked = Client::whereKey($client->getKey())->lockForUpdate()->firstOrFail();
            is_callable($changes) ? $changes($locked) : $locked->forceFill($changes);
            $locked->save();
            $client->setRawAttributes($locked->getAttributes(), true);
        });

        return $client;
    }
}
