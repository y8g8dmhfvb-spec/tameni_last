<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\InsuranceRequestStats;
use App\Filament\Widgets\LiveOperationsStats;
use App\Filament\Widgets\RecentInsuranceRequests;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\Widget;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'لوحة التحكم';

    protected static ?string $navigationLabel = 'نظرة عامة';

    protected static ?string $navigationIcon = 'heroicon-o-home';

    /**
     * @return array<class-string<Widget>>
     */
    public function getWidgets(): array
    {
        return [
            LiveOperationsStats::class,
            InsuranceRequestStats::class,
            RecentInsuranceRequests::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return 1;
    }
}
