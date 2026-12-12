<?php

namespace App\Filament\Widgets;

use App\Models\InsuranceRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InsuranceRequestStats extends StatsOverviewWidget
{
    protected ?string $heading = 'ملخص الطلبات';

    // No timer of its own: refreshed by resources/js/filament-live.js on Reverb events
    // (and every 10 s while the socket is down).
    protected static ?string $pollingInterval = null;

    protected $listeners = ['live-refresh' => '$refresh'];

    protected function getStats(): array
    {
        return [
            Stat::make('إجمالي الطلبات', InsuranceRequest::query()->count())
                ->description('طلبات التأمين المسجلة')
                ->color('primary')
                ->icon('heroicon-o-document-text'),
            Stat::make('قيد المراجعة', InsuranceRequest::query()->where('request_status', 'pending')->count())
                ->description('تحتاج إلى مراجعة')
                ->color('warning')
                ->icon('heroicon-o-clock'),
            Stat::make('المعتمدة', InsuranceRequest::query()->where('request_status', 'approved')->count())
                ->description('تمت الموافقة عليها')
                ->color('success')
                ->icon('heroicon-o-check-circle'),
            Stat::make('المكتملة', InsuranceRequest::query()->where('request_status', 'completed')->count())
                ->description('تم إكمالها')
                ->color('info')
                ->icon('heroicon-o-clipboard-document-check'),
        ];
    }

    protected function getPollingInterval(): ?string
    {
        return '30s';
    }
}
