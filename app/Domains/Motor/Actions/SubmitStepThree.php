<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\InsuranceType;
use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Addon;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Step 3: Select insurance provider / service.
 */
class SubmitStepThree
{
    public function execute(Client $client, array $validated): Client
    {
        return DB::transaction(function () use ($client, $validated) {
            $insuranceType = InsuranceType::fromLegacy($client->insurance_type ?? 1);
            $priceColumn = $insuranceType->priceColumn();
            $service = Service::query()
                ->whereKey($validated['service_id'])
                ->where('id', '!=', 16)
                ->whereNotNull($priceColumn)
                ->where($priceColumn, '>', 0)
                ->first();

            if (!$service) {
                throw ValidationException::withMessages([
                    'service_id' => 'العرض المختار غير متاح لنوع التأمين الحالي.',
                ]);
            }

            $submittedAddonIds = data_get($validated, 'addon_ids', []);
            if (!is_array($submittedAddonIds)) {
                throw ValidationException::withMessages([
                    'addon_ids' => 'قائمة الإضافات المختارة غير صالحة.',
                ]);
            }

            $addonIds = array_values(array_unique(array_map('intval', $submittedAddonIds)));
            if ($addonIds && Addon::active()->whereIn('id', $addonIds)->count() !== count($addonIds)) {
                throw ValidationException::withMessages([
                    'addon_ids' => 'إحدى الإضافات المختارة لم تعد متاحة.',
                ]);
            }

            $client->end_point = QuoteStep::SELECT_PROVIDER->value;
            $client->service_id = $service->id;
            $client->save();
            $client->addons()->sync($addonIds);

            event(new QuoteStepCompleted($client, 3, $validated));

            return $client;
        });
    }

    /**
     * Load available services for the step-3 view.
     * Features are filtered by insurance type (TPL/Comprehensive/shared).
     */
    public function getAvailableServices(Client $client): Collection
    {
        $excludeId = 16;
        $insuranceType = InsuranceType::fromLegacy($client->insurance_type ?? 1);
        $priceColumn = $insuranceType->priceColumn();
        $cacheKey = 'services.step3.' . $insuranceType->value;

        return Cache::remember($cacheKey, 300, function () use ($priceColumn, $excludeId, $insuranceType) {
            return Service::select('id', 'name', 'image', "{$priceColumn} as price")
                ->with(['features' => function ($query) use ($insuranceType) {
                    $query->where(function ($q) use ($insuranceType) {
                        $q->where('insurance_type', $insuranceType->value)
                            ->orWhereNull('insurance_type');
                    })->orderBy('sort_order');
                }])
                ->where('id', '!=', $excludeId)
                ->whereNotNull($priceColumn)
                ->where($priceColumn, '>', 0)
                ->get();
        });
    }
}
