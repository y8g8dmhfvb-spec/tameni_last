<?php

namespace App\Filament\Resources\InsuranceResource\Pages;

use App\Filament\Resources\InsuranceResource;
use App\Services\InsuranceLogoService;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class CreateInsurance extends CreateRecord
{
    protected static string $resource = InsuranceResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $logoPath = $data['image'] ?? null;

        try {
            return DB::transaction(fn (): Model => parent::handleRecordCreation($data));
        } catch (Throwable $exception) {
            $this->discardFailedLogo($logoPath);

            throw $exception;
        }
    }

    private function discardFailedLogo(mixed $path): void
    {
        if (! is_string($path)) {
            return;
        }

        try {
            app(InsuranceLogoService::class)->deleteIfUnused($path);
        } catch (Throwable $cleanupException) {
            report($cleanupException);
        }
    }
}
