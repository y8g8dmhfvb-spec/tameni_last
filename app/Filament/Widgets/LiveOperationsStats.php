<?php

namespace App\Filament\Widgets;

use App\Domains\Admin\Services\DashboardStatsService;
use App\Models\Client;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LiveOperationsStats extends StatsOverviewWidget
{
    protected ?string $heading = 'مؤشرات غرفة العمليات اللحظية';

    protected static ?int $sort = 0;

    // Real-time listener triggered via Reverb Echo in resources/js/filament-live.js
    protected $listeners = ['live-refresh' => '$refresh'];

    protected function getStats(): array
    {
        /** @var DashboardStatsService $statsService */
        $statsService = app(DashboardStatsService::class);

        $activeClients = $statsService->active();
        $pendingApproval = $statsService->pendingApproval();
        $totalClients = $statsService->total();

        $approvedCards = Client::where('card_approval_status', 'approved')->count();
        $conversionRate = $totalClients > 0
            ? round(($approvedCards / $totalClients) * 100, 1)
            : 0.0;

        $todayClients = $statsService->todayClients();

        return [
            Stat::make('الجلسات النشطة الآن', number_format($activeClients))
                ->description('عملاء متصلون خلال الـ 5 دقائق الماضية')
                ->descriptionIcon('heroicon-m-signal')
                ->color($activeClients > 0 ? 'success' : 'gray'),

            Stat::make('بطاقات معلقة بانتظار المشرف', number_format($pendingApproval))
                ->description($pendingApproval > 0 ? 'تتطلب مراجعة وقراراً فورياً' : 'لا توجد بطاقات معلقة حالياً')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color($pendingApproval > 0 ? 'danger' : 'success'),

            Stat::make('معدل التحويل التراكمي', "{$conversionRate}%")
                ->description("{$approvedCards} بطاقة معتمدة من أصل {$totalClients} عميل")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color($conversionRate >= 20 ? 'success' : ($conversionRate >= 10 ? 'warning' : 'primary')),

            Stat::make('عملاء اليوم', number_format($todayClients))
                ->description('إجمالي العملاء المسجلين اليوم')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }

    protected function getPollingInterval(): ?string
    {
        // Fallback polling interval when WebSocket is offline
        return '10s';
    }
}
