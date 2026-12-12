<?php

namespace App\Filament\Widgets;

use App\Models\InsuranceRequest;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentInsuranceRequests extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    // Refreshed by resources/js/filament-live.js on Reverb events (and every 10 s while offline).
    protected $listeners = ['live-refresh' => '$refresh'];

    public function table(Table $table): Table
    {
        return $table
            ->heading('أحدث طلبات التأمين')
            ->query(
                InsuranceRequest::query()->select([
                    'id',
                    'insurance_type',
                    'request_status',
                    'created_at',
                ]),
            )
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('رقم الطلب')
                    ->sortable(),
                Tables\Columns\TextColumn::make('insurance_type')
                    ->label('نوع التأمين')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ((int) $state) {
                        1 => 'ضد الغير',
                        2 => 'شامل',
                        default => 'غير محدد',
                    })
                    ->color(fn ($state): string => match ((int) $state) {
                        1 => 'info',
                        2 => 'primary',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('request_status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'قيد المراجعة',
                        'approved' => 'معتمد',
                        'rejected' => 'مرفوض',
                        'completed' => 'مكتمل',
                        default => 'غير محدد',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'completed' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 25])
            ->emptyStateHeading('لا توجد طلبات بعد')
            ->emptyStateDescription('ستظهر الطلبات الجديدة هنا.');
    }
}
