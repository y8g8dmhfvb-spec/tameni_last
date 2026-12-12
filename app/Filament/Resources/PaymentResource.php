<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationLabel = 'المدفوعات';
    
    protected static ?string $modelLabel = 'دفعة';
    
    protected static ?string $pluralModelLabel = 'المدفوعات';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الدفع')
                    ->schema([
                        Forms\Components\TextInput::make('card_holder_name')
                            ->label('اسم حامل البطاقة')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('card_number_last4')
                            ->label('آخر 4 أرقام من البطاقة')
                            ->maxLength(4)
                            ->required(),
                        
                        Forms\Components\Select::make('payment_method')
                            ->label('طريقة الدفع')
                            ->options([
                                'credit_card' => 'بطاقة ائتمانية',
                                'debit_card' => 'بطاقة خصم',
                                'bank_transfer' => 'تحويل بنكي',
                            ])
                            ->required(),
                        
                        Forms\Components\TextInput::make('card_type')
                            ->label('نوع البطاقة')
                            ->maxLength(50),
                    ])->columns(2),
                
                Forms\Components\Section::make('معلومات التأمين')
                    ->schema([
                        Forms\Components\TextInput::make('policy_reference_number')
                            ->label('رقم مرجع البوليصة')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('insurance_type')
                            ->label('نوع التأمين')
                            ->maxLength(100),
                        
                        Forms\Components\TextInput::make('insurance_company')
                            ->label('شركة التأمين')
                            ->maxLength(255),
                        
                        Forms\Components\DatePicker::make('policy_start_date')
                            ->label('تاريخ بداية البوليصة'),
                        
                        Forms\Components\DatePicker::make('policy_end_date')
                            ->label('تاريخ انتهاء البوليصة'),
                    ])->columns(2),
                
                Forms\Components\Section::make('المبالغ المالية')
                    ->schema([
                        Forms\Components\TextInput::make('base_price')
                            ->label('السعر الأساسي')
                            ->numeric()
                            ->prefix('ر.س')
                            ->required(),
                        
                        Forms\Components\TextInput::make('tax_amount')
                            ->label('مبلغ الضريبة')
                            ->numeric()
                            ->prefix('ر.س'),
                        
                        Forms\Components\TextInput::make('discount_30')
                            ->label('خصم 30%')
                            ->numeric()
                            ->prefix('ر.س'),
                        
                        Forms\Components\TextInput::make('discount_10')
                            ->label('خصم 10%')
                            ->numeric()
                            ->prefix('ر.س'),
                        
                        Forms\Components\TextInput::make('total_amount')
                            ->label('المبلغ الإجمالي')
                            ->numeric()
                            ->prefix('ر.س')
                            ->required(),
                    ])->columns(2),
                
                Forms\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options([
                                'pending' => 'قيد الانتظار',
                                'completed' => 'مكتمل',
                                'failed' => 'فشل',
                                'refunded' => 'مسترد',
                            ])
                            ->default('pending')
                            ->required(),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),
                
                TextColumn::make('card_holder_name')
                    ->label('اسم العميل')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->icon('heroicon-m-user'),
                
                TextColumn::make('policy_reference_number')
                    ->label('رقم البوليصة')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('تم نسخ رقم البوليصة')
                    ->icon('heroicon-m-document-text'),
                
                TextColumn::make('insurance_type')
                    ->label('نوع التأمين')
                    ->searchable()
                    ->badge()
                    ->color('info'),
                
                TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'credit_card' => 'success',
                        'debit_card' => 'warning',
                        'bank_transfer' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'credit_card' => 'بطاقة ائتمانية',
                        'debit_card' => 'بطاقة خصم',
                        'bank_transfer' => 'تحويل بنكي',
                        default => $state,
                    }),
                
                TextColumn::make('total_amount')
                    ->label('المبلغ الإجمالي')
                    ->money('SAR')
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->color('success'),
                
                Tables\Columns\BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'completed',
                        'danger' => 'failed',
                        'info' => 'refunded',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'قيد الانتظار',
                        'completed' => 'مكتمل',
                        'failed' => 'فشل',
                        'refunded' => 'مسترد',
                        default => $state,
                    }),
                
                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'completed' => 'مكتمل',
                        'failed' => 'فشل',
                        'refunded' => 'مسترد',
                    ])
                    ->multiple(),
                
                SelectFilter::make('payment_method')
                    ->label('طريقة الدفع')
                    ->options([
                        'credit_card' => 'بطاقة ائتمانية',
                        'debit_card' => 'بطاقة خصم',
                        'bank_transfer' => 'تحويل بنكي',
                    ])
                    ->multiple(),
                
                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('من تاريخ'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
                
                Filter::make('today')
                    ->label('اليوم')
                    ->query(fn (Builder $query): Builder => $query->whereDate('created_at', today())),
                
                Filter::make('this_week')
                    ->label('هذا الأسبوع')
                    ->query(fn (Builder $query): Builder => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])),
                
                Filter::make('this_month')
                    ->label('هذا الشهر')
                    ->query(fn (Builder $query): Builder => $query->whereMonth('created_at', now()->month)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('عرض'),
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->label('تصدير المحدد')
                        ->exports([
                            ExcelExport::make()
                                ->fromTable()
                                ->withFilename(fn () => 'payments-' . date('Y-m-d-His'))
                                ->withWriterType(\Maatwebsite\Excel\Excel::XLSX)
                                ->withColumns([
                                    \pxlrbt\FilamentExcel\Columns\Column::make('id')->heading('رقم'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('card_holder_name')->heading('اسم العميل'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('policy_reference_number')->heading('رقم البوليصة'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('insurance_type')->heading('نوع التأمين'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('insurance_company')->heading('شركة التأمين'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('payment_method')->heading('طريقة الدفع'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('total_amount')->heading('المبلغ الإجمالي'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('الحالة'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('created_at')->heading('تاريخ الإنشاء'),
                                ]),
                        ]),
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ])
            ->emptyStateHeading('لا توجد مدفوعات')
            ->emptyStateDescription('سيتم عرض المدفوعات هنا عندما يتم إنشاؤها.')
            ->emptyStateIcon('heroicon-o-credit-card');
            // Live refresh: Reverb events via resources/js/filament-live.js ('live-refresh'),
            // with a 10 s refresh only while the socket is down.
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePayments::route('/'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 10 ? 'warning' : 'success';
    }
}
