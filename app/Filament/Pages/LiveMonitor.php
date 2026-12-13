<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\LiveOperationsStats;
use Filament\Pages\Page;

class LiveMonitor extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationLabel = 'المراقبة المباشرة';

    protected static ?string $title = 'غرفة العمليات والمراقبة المباشرة';

    protected static ?string $navigationGroup = 'التحكم اللحظي';

    protected static ?int $navigationSort = 0;

    protected static string $view = 'filament.pages.live-monitor';

    protected function getHeaderWidgets(): array
    {
        return [
            LiveOperationsStats::class,
        ];
    }

    public function getViewData(): array
    {
        return [
            'dashboardUrl' => url('/dashboard'),
            'cardsUrl' => url('/dashboard#cards'),
            'cardsPrintUrl' => url('/admin/cards-print'),
            'archiveUrl' => url('/dashboard#archive'),
        ];
    }
}
