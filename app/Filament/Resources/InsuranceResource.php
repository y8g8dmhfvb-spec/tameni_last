<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InsuranceResource\Pages;
use App\Filament\Resources\InsuranceResource\RelationManagers;
use App\Models\Insurance;
use App\Services\InsuranceLogoResolver;
use App\Services\InsuranceLogoService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class InsuranceResource extends Resource
{
    protected static ?string $model = Insurance::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'باقات التأمين';

    protected static ?string $modelLabel = 'باقة تأمين';

    protected static ?string $pluralModelLabel = 'باقات التأمين';

    protected static ?string $navigationGroup = 'إدارة التأمين';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الباقة الأساسية')
                    ->schema([
                        Forms\Components\Select::make('insurance_type')
                            ->label('نوع التأمين')
                            ->required()
                            ->options([
                                1 => 'ضد الغير',
                                2 => 'شامل',
                            ])
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('price')
                            ->label('السعر (ريال)')
                            ->required()
                            ->numeric()
                            ->prefix('﷼')
                            ->minValue(0)
                            ->maxValue(99999)
                            ->step(0.01)
                            ->columnSpan(1),

                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->required()
                            ->options([
                                1 => 'نشط',
                                2 => 'غير نشط',
                            ])
                            ->native(false)
                            ->default(1)
                            ->columnSpan(1),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('الشعار')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('صورة الشعار')
                            ->required()
                            ->image()
                            ->disk(InsuranceLogoService::DISK)
                            ->directory(InsuranceLogoService::DIRECTORY)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->saveUploadedFileUsing(static function (
                                Forms\Components\FileUpload $component,
                                TemporaryUploadedFile $file,
                            ): ?string {
                                return app(InsuranceLogoService::class)->store($file);
                            })
                            ->deleteUploadedFileUsing(static function (
                                Forms\Components\FileUpload $component,
                                string|TemporaryUploadedFile $file,
                            ): void {
                                if (is_string($file)) {
                                    app(InsuranceLogoService::class)->deleteIfUnused($file);
                                }
                            })
                            ->getUploadedFileUsing(static function (
                                Forms\Components\FileUpload $component,
                                string $file,
                                string|array|null $storedFileNames,
                            ): array {
                                return app(InsuranceLogoResolver::class)
                                    ->filamentFileMetadata($file, $storedFileNames);
                            })
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->helperText('ارفع صورة PNG أو JPEG أو WebP (حد أقصى 2MB)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('الرقم')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ImageColumn::make('logo_url')
                    ->label('الشعار')
                    ->circular(),

                Tables\Columns\TextColumn::make('insurance_type')
                    ->label('نوع التأمين')
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        1 => 'warning',
                        2 => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (int $state): string => match ($state) {
                        1 => 'ضد الغير',
                        2 => 'شامل',
                        default => 'غير محدد',
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('السعر')
                    ->money('SAR')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('insuranceBenefits_count')
                    ->label('عدد المزايا')
                    ->counts('insuranceBenefits')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        1 => 'success',
                        2 => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (int $state): string => match ($state) {
                        1 => 'نشط',
                        2 => 'غير نشط',
                        default => 'غير محدد',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('insurance_type')
                    ->label('نوع التأمين')
                    ->options([
                        1 => 'ضد الغير',
                        2 => 'شامل',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        1 => 'نشط',
                        2 => 'غير نشط',
                    ])
                    ->native(false),

                Tables\Filters\TrashedFilter::make()
                    ->label('المحذوفات'),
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
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                    Tables\Actions\RestoreBulkAction::make()
                        ->label('استعادة المحدد'),
                    Tables\Actions\ForceDeleteBulkAction::make()
                        ->label('حذف نهائي'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\InsuranceBenefitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInsurances::route('/'),
            'create' => Pages\CreateInsurance::route('/create'),
            'view' => Pages\ViewInsurance::route('/{record}'),
            'edit' => Pages\EditInsurance::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
