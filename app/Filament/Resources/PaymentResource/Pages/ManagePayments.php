<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Notifications\Notification;

class ManagePayments extends ManageRecords
{
    protected static string $resource = PaymentResource::class;
    
    // Refreshed by resources/js/filament-live.js on Reverb events (and every 10 s while offline).
    protected $listeners = ['refreshPaymentTable' => '$refresh', 'live-refresh' => '$refresh'];

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إنشاء دفعة جديدة'),
        ];
    }
    
    public function refreshPaymentTable(): void
    {
        // This method is called via Livewire.dispatch('refreshPaymentTable')
        // The $refresh will automatically update the table
        
        Notification::make()
            ->title('تم التحديث')
            ->body('تم تحديث جدول المدفوعات بنجاح')
            ->success()
            ->send();
    }
    
    protected function getHeaderWidgets(): array
    {
        return [];
    }
    
    public function getTitle(): string
    {
        return 'إدارة المدفوعات';
    }
}
