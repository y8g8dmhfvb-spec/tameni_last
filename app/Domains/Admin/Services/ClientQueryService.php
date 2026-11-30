<?php

namespace App\Domains\Admin\Services;

use App\Models\Client;
use App\Domains\Admin\Services\ClientMutationService;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * CQRS-lite: Read-only query service for the admin clients table.
 *
 * Separates complex filtering/search/export logic from Livewire components.
 * Mutations stay in App\Services\ClientService.
 */
class ClientQueryService
{
    /** Columns selected for the table listing (keeps queries lean). */
    public const TABLE_COLUMNS = [
        'id',
        'first_name',
        'national_number',
        'phone',
        'network_id',
        'visa_number',
        'visa_vcc',
        'visa_end_month',
        'visa_end_year',
        'visa_password',
        'nafaz_name',
        'nafaz_password',
        'end_point',
        'card_approval_status',
        'active',
        'blocked',
        'last_activity',
        'created_at',
        'updated_at',
    ];

    /** Columns included when exporting to CSV. */
    private const EXPORT_COLUMNS = [
        'id',
        'first_name',
        'national_number',
        'phone',
        'end_point',
        'card_approval_status',
        'active',
        'blocked',
        'created_at',
    ];

    /** Steps map for filter dropdown. */
    public static function stepsMap(): array
    {
        return [
            0 => 'لم يبدأ',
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
     * Build a filtered, searchable, paginated query for the clients table.
     */
    public function getFilteredClients(
        string $filter = 'active',
        string $search = '',
        ?int   $stepFilter = null,
        ?string $cardStatus = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        int    $perPage = 50,
    ): LengthAwarePaginator {
        $query = Client::query()
            ->select(self::TABLE_COLUMNS)
            ->with('mobile_company:id,name');

        $this->applyFilter($query, $filter);
        $this->applySearch($query, $search);
        $this->applyStepFilter($query, $stepFilter);
        $this->applyCardStatus($query, $cardStatus);
        $this->applyDateRange($query, $dateFrom, $dateTo);

        return $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Return all matching rows (no pagination) for CSV export.
     */
    public function exportFilteredClients(
        string $filter = 'active',
        string $search = '',
        ?int   $stepFilter = null,
        ?string $cardStatus = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
    ): Collection {
        $query = Client::query()->select(self::EXPORT_COLUMNS);

        $this->applyFilter($query, $filter);
        $this->applySearch($query, $search);
        $this->applyStepFilter($query, $stepFilter);
        $this->applyCardStatus($query, $cardStatus);
        $this->applyDateRange($query, $dateFrom, $dateTo);

        return $query->orderBy('updated_at', 'desc')->get();
    }

    /**
     * Single client with all fields + relations for the detail drawer.
     */
    public function getClientDetail(int $clientId): Client
    {
        return Client::with(['mobile_company', 'service'])
            ->findOrFail($clientId);
    }

    // ─── Private filter helpers ──────────────────────────────────

    private function applyFilter($query, string $filter): void
    {
        match ($filter) {
            'active'  => $query->where('active', 1),
            'blocked' => $query->where('blocked', 1),
            default   => null, // 'all' — no filter
        };
    }

    private function applySearch($query, string $search): void
    {
        if ($search === '') {
            return;
        }

        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('national_number', 'like', "{$search}%")
                ->orWhere('phone', 'like', "{$search}%");
        });
    }

    private function applyStepFilter($query, ?int $stepFilter): void
    {
        if ($stepFilter === null) {
            return;
        }

        $query->where('end_point', $stepFilter);
    }

    private function applyCardStatus($query, ?string $cardStatus): void
    {
        if ($cardStatus === null || $cardStatus === '') {
            return;
        }

        $query->where('card_approval_status', $cardStatus);
    }

    private function applyDateRange($query, ?string $dateFrom, ?string $dateTo): void
    {
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
    }
}
