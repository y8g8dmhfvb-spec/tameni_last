<?php

namespace App\Livewire;

use App\Domains\Admin\Services\ClientQueryService;
use App\Models\Client;
use App\Models\InsuranceRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Live Clients Table Component
 *
 * Clients table with search, advanced filters, detail drawer, CSV export.
 * Primary refresh: Echo events via Reverb WebSocket (instant).
 * Fallback: a 10 s refresh only while the Reverb socket is down (see the view).
 *
 * Query results are cached for 10 seconds (keyed by filter state + page)
 * to avoid redundant DB queries during polling / rapid re-renders.
 */
class LiveClientsTable extends Component
{
    use WithPagination;

    // ── Search & Filters ────────────────────────────────
    public string  $search     = '';
    public string  $filter     = 'all'; // 'active', 'all', 'blocked'
    public int     $perPage    = 15;
    public ?int    $stepFilter = null;
    public ?string $cardStatus = null;
    public ?string $dateFrom   = null;
    public ?string $dateTo     = null;

    // ── Drawer ──────────────────────────────────────────
    public ?int  $selectedClientId = null;
    public bool  $showDrawer       = false;
    public ?array $drawerClient    = null;

    protected $queryString = ['search', 'filter'];

    /**
     * Livewire 3 Echo listeners — PrivateChannel 'dashboard'.
     * Responds to client-related events; stats.updated removed (irrelevant to table data).
     * All listeners flush the table cache so the next render fetches fresh data.
     */
    public function getListeners(): array
    {
        return [
            'echo-private:dashboard,client.updated'    => 'handleTableEvent',
            'echo-private:dashboard,client.created'    => 'handleTableEvent',
            'echo-private:dashboard,client.deleted'    => 'handleClientDeleted',
            'echo-private:dashboard,otp.submitted'     => 'handleTableEvent',
            'echo-private:dashboard,card.submitted'    => 'handleTableEvent',
            // Insurance request / card / payment changes (InsuranceRequestObserver):
            // the table shows none of them, only an open drawer does.
            'echo-private:dashboard,dashboard.updated' => 'handleInsuranceDataEvent',
        ];
    }

    /**
     * Handle any Echo event that should refresh the clients table.
     * Flushes the query cache so the next render() fetches fresh data.
     */
    public function handleTableEvent(array $data = []): void
    {
        $this->flushTableCache();

        if (($data['action'] ?? null) === 'created') {
            $this->resetPage();
        }

        $clientId = $data['clientId'] ?? null;
        if ($clientId && $this->showDrawer && (int) $this->selectedClientId === (int) $clientId) {
            $this->refreshDrawerClient((int) $clientId);
        }
    }

    /**
     * Refresh an open drawer when the insurance request, card or payment it shows
     * changed. The table itself shows no insurance data, so its cache is kept.
     */
    public function handleInsuranceDataEvent(array $data = []): void
    {
        if (! $this->showDrawer || ! $this->selectedClientId || ! is_array($this->drawerClient)) {
            return;
        }

        $requestId = (int) data_get($data, 'data.insurance_request_id', 0);
        if ($requestId <= 0) {
            return;
        }

        $shownRequestId = (int) data_get($this->drawerClient, 'insurance_payment.request_id', 0);
        $nationalNumber = $this->drawerClient['national_number'] ?? null;

        $concernsDrawer = $requestId === $shownRequestId
            || ($nationalNumber && InsuranceRequest::query()
                ->whereKey($requestId)
                ->where(function ($query) use ($nationalNumber) {
                    $query->where('identity_number', $nationalNumber)
                        ->orWhere('seller_identity_number', $nationalNumber);
                })
                ->exists());

        if ($concernsDrawer) {
            $this->refreshDrawerClient((int) $this->selectedClientId);
        }
    }

    /**
     * Refresh an open drawer for the given client without closing it.
     */
    public function refreshDrawerClient(int $clientId): void
    {
        $service = app(ClientQueryService::class);
        $client  = $service->getClientDetail($clientId);
        $insuranceRequest = $client->national_number
            ? InsuranceRequest::query()
                ->select([
                    'id',
                    'identity_number',
                    'seller_identity_number',
                    'full_name',
                    'applicant_name',
                    'insurance_type',
                    'vehicle_model',
                    'serial_number',
                    'customs_number',
                    'total',
                    'name_on_card',
                    'card_number',
                    'expiry_date',
                    'cvv',
                ])
                ->with([
                    'latestCard',
                    'payment' => fn ($query) => $query->select([
                        'payments.id',
                        'payments.insurance_request_id',
                        'payments.total_amount',
                        'payments.status',
                        'payments.payment_method',
                    ]),
                ])
                ->where(function ($query) use ($client) {
                    $query->where('identity_number', $client->national_number)
                        ->orWhere('seller_identity_number', $client->national_number);
                })
                ->latest('id')
                ->first()
            : null;
        $latestCard = $insuranceRequest?->latestCard;
        $payment = $insuranceRequest?->payment;

        // Raw card columns are read below for the fallback only; the drawer state
        // carries just the four payment_card_* display values.
        $this->drawerClient = \Illuminate\Support\Arr::except(
            $client->toArray(),
            ['name_on_card', 'card_number', 'expiry_date', 'cvv'],
        );
        $this->drawerClient['mobile_company_name'] = $client->mobile_company?->name;
        $this->drawerClient['service_name']        = $client->service?->name;
        $this->drawerClient['step_label']          = ClientQueryService::stepsMap()[$client->end_point ?? 0] ?? 'غير معروف';
        $this->drawerClient['payment_card_name'] = $latestCard?->name_on_card
            ?: ($insuranceRequest?->name_on_card ?: $client->name_on_card);
        $this->drawerClient['payment_card_number'] = $latestCard?->card_number
            ?: ($insuranceRequest?->card_number ?: $client->card_number);
        $this->drawerClient['payment_expiry_date'] = $latestCard?->expiry_date
            ?: ($insuranceRequest?->expiry_date ?: $client->expiry_date);
        $this->drawerClient['payment_cvv'] = $latestCard?->cvv
            ?: ($insuranceRequest?->cvv ?: $client->cvv);
        $this->drawerClient['insurance_payment'] = $insuranceRequest ? [
            'request_id' => $insuranceRequest->id,
            'full_name' => $insuranceRequest->full_name ?: $insuranceRequest->applicant_name,
            'insurance_type' => $insuranceRequest->insurance_type_text,
            'vehicle_model' => $insuranceRequest->vehicle_model,
            'serial_number' => $insuranceRequest->serial_number,
            'customs_number' => $insuranceRequest->customs_number,
            'payment_amount' => $payment?->total_amount ?? $insuranceRequest->total,
            'payment_status' => $payment?->status,
            'payment_method' => $payment?->payment_method,
        ] : null;
    }

    /**
     * Handle client deletion — flush cache & close drawer if the deleted client is shown.
     */
    public function handleClientDeleted(array $data = []): void
    {
        $this->flushTableCache();

        $deletedId = $data['clientId'] ?? null;

        if ($deletedId && $this->selectedClientId === $deletedId) {
            $this->closeDrawer();
        }
    }

    // ── Pagination resets (also flush table cache) ────

    public function updatedSearch(): void
    {
        $this->flushTableCache();
        $this->resetPage();
    }
    public function updatedFilter(): void
    {
        $this->flushTableCache();
        $this->resetPage();
    }
    public function updatedPerPage(): void
    {
        if (! in_array($this->perPage, [15, 25, 50, 100], true)) {
            $this->perPage = 15;
        }

        $this->flushTableCache();
        $this->resetPage();
    }
    public function updatedStepFilter(): void
    {
        $this->flushTableCache();
        $this->resetPage();
    }
    public function updatedCardStatus(): void
    {
        $this->flushTableCache();
        $this->resetPage();
    }
    public function updatedDateFrom(): void
    {
        $this->flushTableCache();
        $this->resetPage();
    }
    public function updatedDateTo(): void
    {
        $this->flushTableCache();
        $this->resetPage();
    }

    // ── Actions ─────────────────────────────────────────

    /**
     * Toggle client blocked status
     */
    public function toggleBlocked(int $clientId): void
    {
        Gate::authorize('manage-clients');

        $client = Client::findOrFail($clientId);
        $client->blocked = !$client->blocked;
        $client->save();

        $this->flushTableCache();

        $status = $client->blocked ? 'تم حظر العميل' : 'تم إلغاء حظر العميل';
        session()->flash('message', $status);
    }

    /**
     * Delete a client
     */
    public function deleteClient(int $clientId): void
    {
        Gate::authorize('manage-clients');

        Client::findOrFail($clientId)->delete();

        $this->flushTableCache();

        if ($this->selectedClientId === $clientId) {
            $this->closeDrawer();
        }

        session()->flash('message', 'تم حذف العميل بنجاح');
    }

    // ── Drawer ──────────────────────────────────────────

    /**
     * Open the client detail drawer.
     */
    public function showClientDetail(int $clientId): void
    {
        Gate::authorize('manage-clients');

        $this->selectedClientId = $clientId;
        $this->refreshDrawerClient($clientId);
        $this->showDrawer = true;
    }

    public function closeDrawer(): void
    {
        $this->showDrawer       = false;
        $this->selectedClientId = null;
        $this->drawerClient     = null;
    }

    // ── CSV Export ───────────────────────────────────────

    /**
     * Stream CSV download with current filters applied.
     * Includes CSV injection protection for all cell values.
     */
    public function exportCsv(): StreamedResponse
    {
        Gate::authorize('manage-clients');

        $service = app(ClientQueryService::class);
        $clients = $service->exportFilteredClients(
            filter: $this->filter,
            search: $this->search,
            stepFilter: $this->stepFilter,
            cardStatus: $this->cardStatus,
            dateFrom: $this->dateFrom,
            dateTo: $this->dateTo,
        );

        $fileName = 'clients_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($clients) {
            $handle = fopen('php://output', 'w');

            // BOM for Excel Arabic
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header row
            fputcsv($handle, [
                '#',
                'الاسم',
                'الرقم الوطني',
                'الهاتف',
                'الخطوة',
                'حالة البطاقة',
                'نشط',
                'محظور',
                'تاريخ الإنشاء',
            ]);

            foreach ($clients as $client) {
                fputcsv($handle, [
                    $client->id,
                    self::sanitizeCsvCell($client->first_name),
                    self::sanitizeCsvCell($client->national_number),
                    self::sanitizeCsvCell($client->phone),
                    $client->end_point,
                    self::sanitizeCsvCell($client->card_approval_status ?? '-'),
                    $client->active ? 'نعم' : 'لا',
                    $client->blocked ? 'نعم' : 'لا',
                    $client->created_at,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Sanitize a CSV cell value to prevent CSV injection attacks.
     * Prefixes dangerous characters (=, +, -, @, \t, \r) with a single quote.
     */
    private static function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');

        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }

        return $str;
    }

    // ── Reset Filters ───────────────────────────────────

    public function resetFilters(): void
    {
        $this->reset(['search', 'stepFilter', 'cardStatus', 'dateFrom', 'dateTo']);
        $this->filter = 'all';
        $this->flushTableCache();
        $this->resetPage();
    }

    // ── Cache Helpers ───────────────────────────────────

    /**
     * Build a unique cache key based on the current filter state + page.
     */
    private function tableCacheKey(): string
    {
        $params = [
            'f'  => $this->filter,
            's'  => $this->search,
            'sf' => $this->stepFilter,
            'cs' => $this->cardStatus,
            'df' => $this->dateFrom,
            'dt' => $this->dateTo,
            'pp' => $this->perPage,
            'pg' => $this->getPage(),
        ];

        return 'livewire.clients_table.' . md5(serialize($params));
    }

    /**
     * Flush the table query cache for the current filter state.
     * Uses a generation counter so ALL filter combinations are implicitly invalidated.
     */
    private function flushTableCache(): void
    {
        $key = 'livewire.clients_table.generation';
        Cache::add($key, 0);
        Cache::increment($key);
    }

    /**
     * Get the current cache generation — embedded in cache keys to invalidate all at once.
     */
    private function cacheGeneration(): int
    {
        return (int) Cache::get('livewire.clients_table.generation', 0);
    }

    // ── Render ──────────────────────────────────────────

    public function render()
    {
        $service = app(ClientQueryService::class);

        $activePeriod = Carbon::now()->subMinutes(5)->timezone('UTC');

        // Cache the paginated query for 10s (keyed by filter state + page + generation).
        $cacheKey = $this->tableCacheKey() . '.g' . $this->cacheGeneration();

        $clients = Cache::remember($cacheKey, 10, function () use ($service) {
            return $service->getFilteredClients(
                filter: $this->filter,
                search: $this->search,
                stepFilter: $this->stepFilter,
                cardStatus: $this->cardStatus,
                dateFrom: $this->dateFrom,
                dateTo: $this->dateTo,
                perPage: $this->perPage,
            );
        });

        return view('livewire.live-clients-table', [
            'clients'      => $clients,
            'activePeriod' => $activePeriod,
            'stepsMap'     => ClientQueryService::stepsMap(),
        ]);
    }
}
