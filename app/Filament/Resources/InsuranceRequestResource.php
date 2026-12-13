<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InsuranceRequestResource\Pages;
use App\Models\InsuranceRequest;
use App\Models\Insurance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Client;
use App\Domains\Admin\Services\ClientMutationService;

class InsuranceRequestResource extends Resource
{
    protected static ?string $model = InsuranceRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'طلبات التأمين';

    protected static ?string $modelLabel = 'طلب تأمين';

    protected static ?string $pluralModelLabel = 'طلبات التأمين';

    protected static ?string $navigationGroup = 'إدارة التأمين';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الطلب الأساسية')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('identity_number')
                                    ->label('رقم الهوية')
                                    ->required()
                                    ->numeric()
                                    ->maxLength(10),

                                Forms\Components\TextInput::make('full_name')
                                    ->label('الاسم الكامل')
                                    ->maxLength(191),

                                Forms\Components\TextInput::make('phone')
                                    ->label('رقم الجوال')
                                    ->tel()
                                    ->maxLength(191),
                            ]),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\DatePicker::make('birth_date')
                                    ->label('تاريخ الميلاد'),

                                Forms\Components\Select::make('region')
                                    ->label('المنطقة')
                                    ->options(collect(config('saudi_regions', []))
                                        ->mapWithKeys(fn ($region, $key) => [$key => $region['label']])
                                        ->all())
                                    ->live()
                                    ->afterStateUpdated(fn (Forms\Set $set) => $set('city', null)),

                                Forms\Components\Select::make('city')
                                    ->label('المدينة')
                                    ->options(fn (Forms\Get $get) => config('saudi_regions.' . $get('region') . '.cities', []))
                                    ->searchable(),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('driving_years')
                                    ->label('سنوات القيادة')
                                    ->options([
                                        '1' => 'سنة واحدة',
                                        '2' => 'سنتان',
                                        '3' => 'ثلاث سنوات',
                                        '5' => 'أكثر من خمس سنوات',
                                        '10' => 'عشر سنوات',
                                        '10+' => 'أكثر من عشر سنوات',
                                    ])
                                    ->native(false),
                            ]),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('insurance_id')
                                    ->label('باقة التأمين')
                                    ->relationship('insurance', 'id')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => "باقة #{$record->id} - " . ($record->insurance_type == 1 ? 'ضد الغير' : 'شامل') . " - {$record->price} ريال")
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\Select::make('insurance_type')
                                    ->label('نوع التأمين')
                                    ->options([
                                        1 => 'ضد الغير',
                                        2 => 'شامل',
                                    ])
                                    ->native(false),

                                Forms\Components\Select::make('request_status')
                                    ->label('حالة الطلب')
                                    ->options([
                                        'pending' => 'قيد الانتظار',
                                        'approved' => 'مُوافق عليه',
                                        'rejected' => 'مرفوض',
                                        'completed' => 'مكتمل',
                                    ])
                                    ->required()
                                    ->native(false)
                                    ->default('pending'),
                            ]),

                        Forms\Components\Grid::make(4)
                            ->schema([
                                Forms\Components\TextInput::make('base_price')
                                    ->label('السعر الأساسي')
                                    ->prefix('﷼')
                                    ->disabled()
                                    ->dehydrated(false),

                                Forms\Components\TextInput::make('discount')
                                    ->label('الخصم المسجل')
                                    ->prefix('﷼')
                                    ->disabled()
                                    ->dehydrated(false),

                                Forms\Components\TextInput::make('vat')
                                    ->label('ضريبة القيمة المضافة')
                                    ->prefix('﷼')
                                    ->disabled()
                                    ->dehydrated(false),

                                Forms\Components\TextInput::make('total')
                                    ->label('الإجمالي')
                                    ->prefix('﷼')
                                    ->disabled()
                                    ->dehydrated(false),
                            ]),
                    ]),

                Forms\Components\Section::make('معلومات المركبة')
                    ->schema([
                        Forms\Components\Grid::make(4)
                            ->schema([
                                Forms\Components\Select::make('vehicle_type')
                                    ->label('نوع المركبة')
                                    ->options([
                                        'sedan' => 'سيدان',
                                        'suv' => 'SUV',
                                        'truck' => 'شاحنة',
                                        'van' => 'فان',
                                        'coupe' => 'كوبيه',
                                        'hatchback' => 'هاتشباك',
                                    ])
                                    ->native(false),

                                Forms\Components\TextInput::make('vehicle_model')
                                    ->label('طراز المركبة')
                                    ->maxLength(191),

                                Forms\Components\TextInput::make('manufacturing_year')
                                    ->label('سنة الصنع')
                                    ->numeric(),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('car_plate_number_ar')
                                    ->label('أرقام لوحة السيارة')
                                    ->maxLength(4),

                                Forms\Components\TextInput::make('car_plate_text_ar')
                                    ->label('أحرف لوحة السيارة')
                                    ->maxLength(3),
                            ]),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('serial_number')
                                    ->label('الرقم التسلسلي')
                                    ->maxLength(191),

                                Forms\Components\TextInput::make('customs_number')
                                    ->label('الرقم الجمركي')
                                    ->maxLength(10),

                                Forms\Components\Select::make('maintenance_type')
                                    ->label('نوع الصيانة')
                                    ->options([
                                        'agency' => 'الوكالة',
                                        'workshop' => 'الورشة',
                                    ])
                                    ->native(false),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('car_estimated_value')
                                    ->label('القيمة التقديرية')
                                    ->numeric()
                                    ->prefix('﷼'),

                                Forms\Components\DatePicker::make('document_start_date')
                                    ->label('تاريخ بداية الوثيقة'),
                            ]),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('السائق الإضافي')
                    ->schema([
                        Forms\Components\Toggle::make('has_additional_driver')
                            ->label('هل يوجد سائق إضافي؟'),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('driver_name')
                                    ->label('اسم السائق')
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('driver_identity_number')
                                    ->label('رقم هوية السائق')
                                    ->maxLength(10),

                                Forms\Components\TextInput::make('driver_mobile_number')
                                    ->label('جوال السائق')
                                    ->tel()
                                    ->maxLength(10),

                                Forms\Components\DatePicker::make('driver_birth_date')
                                    ->label('تاريخ ميلاد السائق'),

                                Forms\Components\TextInput::make('driver_driving_years')
                                    ->label('سنوات قيادة السائق')
                                    ->maxLength(10),

                                Forms\Components\TextInput::make('driver_driving_percentage')
                                    ->label('نسبة قيادة السائق')
                                    ->numeric()
                                    ->suffix('%'),
                            ]),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('معلومات الموافقة')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('approval_status')
                                    ->label('حالة الموافقة')
                                    ->options([
                                        0 => 'في الانتظار',
                                        1 => 'تمت الموافقة',
                                        2 => 'مرفوض',
                                    ])
                                    ->required()
                                    ->default(0)
                                    ->native(false),

                                Forms\Components\Select::make('approved_by')
                                    ->label('تمت الموافقة بواسطة')
                                    ->relationship('approvedBy', 'name')
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\DateTimePicker::make('approved_at')
                                    ->label('تاريخ الموافقة'),
                            ]),

                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('سبب الرفض')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('user_ip')
                                    ->label('عنوان IP')
                                    ->maxLength(45),

                                Forms\Components\TextInput::make('submission_count')
                                    ->label('عدد المحاولات')
                                    ->numeric()
                                    ->default(0),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('نشط')
                                    ->default(true),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DateTimePicker::make('first_submission_at')
                                    ->label('أول محاولة'),

                                Forms\Components\DateTimePicker::make('last_submission_at')
                                    ->label('آخر محاولة'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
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

                Tables\Columns\TextColumn::make('identity_number')
                    ->label('رقم الهوية')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-identification'),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('الاسم')
                    ->searchable()
                    ->icon('heroicon-m-user')
                    ->limit(30),

                Tables\Columns\TextColumn::make('phone')
                    ->label('الجوال')
                    ->searchable()
                    ->icon('heroicon-m-phone')
                    ->copyable(),

                Tables\Columns\TextColumn::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('region')
                    ->label('المنطقة')
                    ->formatStateUsing(fn ($state) => config("saudi_regions.{$state}.label", $state))
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('city')
                    ->label('المدينة')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('driving_years')
                    ->label('سنوات القيادة')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('insurance_type')
                    ->label('نوع التأمين')
                    ->badge()
                    ->color(fn ($state) => match ((int) $state) {
                        1 => 'warning',
                        2 => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ((int) $state) {
                        1 => 'ضد الغير',
                        2 => 'شامل',
                        default => '-',
                    }),

                Tables\Columns\TextColumn::make('base_price')
                    ->label('السعر الأساسي')
                    ->money('SAR')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('discount')
                    ->label('الخصم')
                    ->money('SAR')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('vat')
                    ->label('الضريبة')
                    ->money('SAR')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('total')
                    ->label('الإجمالي')
                    ->money('SAR')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('vehicle_type')
                    ->label('نوع المركبة')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'sedan' => 'سيدان',
                        'suv' => 'SUV',
                        'truck' => 'شاحنة',
                        'van' => 'فان',
                        'coupe' => 'كوبيه',
                        'hatchback' => 'هاتشباك',
                        default => $state,
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('vehicle_model')
                    ->label('موديل المركبة')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('car_plate_number_ar')
                    ->label('لوحة السيارة')
                    ->formatStateUsing(fn ($state, InsuranceRequest $record) => trim(
                        ($record->car_plate_number_ar ?? '') . ' ' . ($record->car_plate_text_ar ?? '')
                    ) ?: '-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('serial_number')
                    ->label('الرقم التسلسلي')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('customs_number')
                    ->label('الرقم الجمركي')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('manufacturing_year')
                    ->label('سنة الصنع')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('has_additional_driver')
                    ->label('سائق إضافي')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('driver_name')
                    ->label('اسم السائق الإضافي')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('request_status')
                    ->label('حالة الطلب')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'completed' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'قيد الانتظار',
                        'approved' => 'مُوافق عليه',
                        'rejected' => 'مرفوض',
                        'completed' => 'مكتمل',
                        default => 'غير معروف',
                    }),

                Tables\Columns\TextColumn::make('nafath_code')
                    ->label('رمز نفاذ')
                    ->badge()
                    ->color(fn ($state) => $state ? 'warning' : 'gray')
                    ->formatStateUsing(fn ($state) => $state ? (string) $state : '—')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),

                Tables\Columns\TextColumn::make('submission_count')
                    ->label('المحاولات')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('approved_at')
                    ->label('تاريخ الموافقة')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('request_status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'approved' => 'مُوافق عليه',
                        'rejected' => 'مرفوض',
                        'completed' => 'مكتمل',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('approval_status')
                    ->label('حالة الموافقة')
                    ->options([
                        0 => 'في الانتظار',
                        1 => 'تمت الموافقة',
                        2 => 'مرفوض',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('insurance_type')
                    ->label('نوع التأمين')
                    ->options([
                        1 => 'ضد الغير',
                        2 => 'شامل',
                    ])
                    ->native(false),

                Tables\Filters\TrashedFilter::make()
                    ->label('المحذوفات'),
            ])
            ->actions([
                Tables\Actions\Action::make('sendNafathCode')
                    ->label('طلب نفاذ')
                    ->icon('heroicon-o-shield-check')
                    ->color('warning')
                    ->modalHeading(fn (InsuranceRequest $record) => 'إرسال طلب نفاذ للعميل: ' . ($record->full_name ?: '#' . $record->id))
                    ->modalDescription('أدخل رمز التحقق (رقمين 00-99) لإرساله فوراً إلى صفحة العميل عبر WebSocket وتوجيهه لتطبيق نفاذ.')
                    ->modalSubmitActionLabel('إرسال الرمز')
                    ->modalIcon('heroicon-o-shield-check')
                    ->modalWidth('md')
                    ->form([
                        Forms\Components\TextInput::make('nafath_code')
                            ->label('رمز نفاذ (رقمين)')
                            ->placeholder('مثال: 42')
                            ->required()
                            ->length(2)
                            ->regex('/^[0-9]{2}$/')
                            ->validationMessages([
                                'regex' => 'رمز نفاذ يجب أن يتكون من رقمين فقط (00-99).',
                                'length' => 'رمز نفاذ يجب أن يكون رقمين بالضبط.',
                                'required' => 'يرجى إدخال رمز نفاذ.',
                            ])
                            ->default(fn (InsuranceRequest $record) => $record->nafath_code ? str_pad((string) $record->nafath_code, 2, '0', STR_PAD_LEFT) : '')
                            ->helperText('الرمز المعروض للعميل لمطابقته في تطبيق نفاذ الوطني.'),

                        Forms\Components\Select::make('action')
                            ->label('إجراء التوجيه')
                            ->options([
                                'to_nafath' => 'توجيه العميل إلى خطوة نفاذ والانتظار (مستحسن)',
                                'send_only' => 'إرسال الرمز فقط دون تغيير المسار الحالي',
                                'approve' => 'اعتماد الطلب وتوجيهه لنفاذ',
                            ])
                            ->default('to_nafath')
                            ->native(false)
                            ->required(),

                        Forms\Components\Textarea::make('admin_note')
                            ->label('ملاحظات المشرف')
                            ->rows(2)
                            ->placeholder('ملاحظات اختيارية تدون في سجل العميل...'),
                    ])
                    ->action(function (InsuranceRequest $record, array $data) {
                        Gate::authorize('update', $record);

                        $code = str_pad((string) $data['nafath_code'], 2, '0', STR_PAD_LEFT);
                        $action = $data['action'] ?? 'to_nafath';

                        $updateData = [
                            'nafath_code' => $code,
                            'last_activity' => now(),
                        ];

                        if ($action === 'to_nafath') {
                            $updateData['next_page'] = 'nafath';
                        } elseif ($action === 'approve') {
                            $updateData['request_status'] = 'approved';
                            $updateData['approval_status'] = 1;
                            $updateData['approved_by'] = Auth::id();
                            $updateData['approved_at'] = now();
                            $updateData['next_page'] = 'nafath';
                        }

                        $record->update($updateData);

                        // مزامنة مع سجل العميل في جدول clients وبث التحديث عبر WebSocket
                        $client = $record->findLinkedClient();
                        if ($client) {
                            /** @var ClientMutationService $clientMutationService */
                            $clientMutationService = app(ClientMutationService::class);
                            $clientMutationService->applyLocked($client, function (Client $locked) use ($code, $action, $data) {
                                $locked->nafed_otp = $code;
                                $locked->last_activity = now();
                                if (!empty($data['admin_note'])) {
                                    $locked->admin_notes = $data['admin_note'];
                                }
                                if ($action === 'to_nafath' || $action === 'approve') {
                                    $locked->end_point = 11;
                                    $locked->redirect_step = 12;
                                    $locked->can_proceed = true;
                                }
                            });
                        }

                        Notification::make()
                            ->success()
                            ->title('تم إرسال رمز نفاذ بنجاح')
                            ->body("تم إرسال الرمز ({$code}) إلى العميل " . ($record->full_name ?: '#' . $record->id))
                            ->send();
                    })
                    ->visible(fn (InsuranceRequest $record) => Gate::allows('update', $record)),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('عرض'),

                    Tables\Actions\Action::make('approve')
                        ->label('موافقة')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('الموافقة على الطلب')
                        ->modalDescription('هل أنت متأكد من الموافقة على هذا الطلب؟')
                        ->modalSubmitActionLabel('موافقة')
                        ->form([
                            Forms\Components\Textarea::make('admin_note')
                                ->label('ملاحظات الإدارة')
                                ->rows(3),
                        ])
                        ->action(function (InsuranceRequest $record, array $data) {
                            Gate::authorize('update', $record);

                            $record->update([
                                'request_status' => 'approved',
                                'approval_status' => 1,
                                'approved_by' => Auth::id(),
                                'approved_at' => now(),
                            ]);

                            // Broadcast Event (سنضيفه لاحقاً)
                            // event(new InsuranceRequestApproved($record));

                            Notification::make()
                                ->success()
                                ->title('تمت الموافقة')
                                ->body("تمت الموافقة على طلب {$record->full_name}")
                                ->send();
                        })
                        ->visible(fn (InsuranceRequest $record) => Gate::allows('update', $record)
                            && $record->request_status === 'pending'),

                    Tables\Actions\Action::make('reject')
                        ->label('رفض')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('رفض الطلب')
                        ->modalDescription('يرجى تحديد سبب الرفض')
                        ->modalSubmitActionLabel('رفض')
                        ->form([
                            Forms\Components\Textarea::make('rejection_reason')
                                ->label('سبب الرفض')
                                ->required()
                                ->rows(3),
                        ])
                        ->action(function (InsuranceRequest $record, array $data) {
                            Gate::authorize('update', $record);

                            $record->update([
                                'request_status' => 'rejected',
                                'approval_status' => 2,
                                'rejection_reason' => $data['rejection_reason'],
                                'rejected_at' => now(),
                            ]);

                            // Broadcast Event (سنضيفه لاحقاً)
                            // event(new InsuranceRequestRejected($record));

                            Notification::make()
                                ->danger()
                                ->title('تم الرفض')
                                ->body("تم رفض طلب {$record->full_name}")
                                ->send();
                        })
                        ->visible(fn (InsuranceRequest $record) => Gate::allows('update', $record)
                            && $record->request_status === 'pending'),

                    Tables\Actions\Action::make('complete')
                        ->label('اكتمل')
                        ->icon('heroicon-o-check-badge')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(function (InsuranceRequest $record) {
                            Gate::authorize('update', $record);

                            $record->update([
                                'request_status' => 'completed',
                            ]);

                            Notification::make()
                                ->info()
                                ->title('اكتمل الطلب')
                                ->body("تم تعليم طلب {$record->full_name} كمكتمل")
                                ->send();
                        })
                        ->visible(fn (InsuranceRequest $record) => Gate::allows('update', $record)
                            && $record->request_status === 'approved'),

                    Tables\Actions\EditAction::make()
                        ->label('تعديل'),

                    Tables\Actions\DeleteAction::make()
                        ->label('حذف'),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('approve_all')
                        ->label('الموافقة على الكل')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each(fn (InsuranceRequest $record) => Gate::authorize('update', $record));

                            $records->each(function ($record) {
                                if ($record->request_status === 'pending') {
                                    $record->update([
                                        'request_status' => 'approved',
                                        'approval_status' => 1,
                                        'approved_by' => Auth::id(),
                                        'approved_at' => now(),
                                    ]);
                                }
                            });

                            Notification::make()
                                ->success()
                                ->title('تمت الموافقة')
                                ->body('تمت الموافقة على الطلبات المحددة')
                                ->send();
                        }),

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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInsuranceRequests::route('/'),
            'create' => Pages\CreateInsuranceRequest::route('/create'),
            'edit' => Pages\EditInsuranceRequest::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('request_status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
