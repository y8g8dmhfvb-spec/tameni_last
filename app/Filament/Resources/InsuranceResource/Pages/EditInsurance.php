<?php

namespace App\Filament\Resources\InsuranceResource\Pages;

use App\Filament\Resources\InsuranceResource;
use App\Services\InsuranceLogoService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class EditInsurance extends EditRecord
{
    protected static string $resource = InsuranceResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $oldLogoPath = $record->image;
        $newLogoPath = $data['image'] ?? null;

        try {
            $updatedRecord = DB::transaction(
                fn (): Model => parent::handleRecordUpdate($record, $data),
            );
        } catch (Throwable $exception) {
            if (is_string($newLogoPath) && $newLogoPath !== $oldLogoPath) {
                $this->discardFailedLogo($newLogoPath);
            }

            throw $exception;
        }

        if ($oldLogoPath !== $updatedRecord->image) {
            DB::afterCommit(
                fn () => app(InsuranceLogoService::class)->deleteIfUnused($oldLogoPath),
            );
        }

        return $updatedRecord;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    private function discardFailedLogo(string $path): void
    {
        try {
            app(InsuranceLogoService::class)->deleteIfUnused($path);
        } catch (Throwable $cleanupException) {
            report($cleanupException);
        }
    }
}
