@extends('admin.dashboard.layout.master')

@section('custom-style')
    <style>
        /* Admin UI Dark Glass Theme - تأمين المركبات */
        body {
            background: rgb(11, 18, 32);
            color: rgb(226, 232, 240);
        }

        /* Override default container */
        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid" x-data="{
        openPayment: false,
        activeTab: 'overview',
        showApproval: true,
        showPath: true,
        showNotes: true
    }">

        {{-- Page Header --}}
        <div style="margin-bottom:24px">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px">
                <div>
                    <h1 class="ta-title" style="font-size:28px; margin-bottom:8px">
                        🛡️ لوحة التحكم - {{ $client->first_name }} {{ $client->last_name }}
                    </h1>
                    <div class="ta-sub" style="display:flex; gap:20px; align-items:center">
                        <span class="ta-chip">
                            <i class="fa fa-id-card"></i> {{ $client->national_number }}
                        </span>
                        <span class="ta-chip" style="background:rgba(99,102,241,0.12); color:rgb(99,102,241)">
                            <i class="fa fa-phone"></i> {{ $client->phone }}
                        </span>
                        @if ($client->ip)
                            <span class="ta-chip" style="background:rgba(56,189,248,0.12); color:rgb(56,189,248)">
                                <i class="fa fa-globe"></i> {{ $client->ip }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Quick Stats & Actions Row --}}
                <div class="ta-grid-3" style="margin-bottom:24px">

                    {{-- Status Card --}}
                    <div class="ta-card" :class="{ 'ta-glow-success': {{ $client->active ? 'true' : 'false' }} }">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px">
                            <div class="ta-sub">حالة التفعيل</div>
                            @if ($client->active)
                                <span class="ta-badge ta-badge-success">✓ نشط</span>
                            @else
                                <span class="ta-badge ta-badge-danger">✗ معطل</span>
                            @endif
                        </div>
                        <form action="{{ route('clients.toggleStatus', $client->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="ta-btn {{ $client->active ? 'ta-btn-danger' : 'ta-btn-success' }}"
                                style="width:100%">
                                {{ $client->active ? '⏸️ تعطيل' : '▶️ تفعيل' }}
                            </button>
                        </form>
                    </div>

                    {{-- Journey Step Card --}}
                    <div class="ta-card ta-glow-indigo">
                        <div class="ta-sub" style="margin-bottom:8px">الخطوة الحالية</div>
                        <div style="font-size:32px; font-weight:900; color:rgb(var(--admin-indigo)); margin-bottom:8px">
                            {{ $client->end_point ?? 0 }}
                        </div>
                        <div style="font-size:13px; line-height:1.4">
                            {{ $steps[$client->end_point ?? 0] }}
                        </div>
                    </div>

                    {{-- Approval Status Card --}}
                    <div class="ta-card">
                        <div class="ta-sub" style="margin-bottom:12px">حالة الموافقة</div>
                        @if ($client->card_approval_status === 'approved')
                            <span class="ta-badge ta-badge-success" style="width:100%; justify-content:center">✓
                                معتمدة</span>
                        @elseif($client->card_approval_status === 'rejected')
                            <span class="ta-badge ta-badge-danger" style="width:100%; justify-content:center">✗
                                مرفوضة</span>
                        @else
                            <span class="ta-badge ta-badge-warning" style="width:100%; justify-content:center">⏳ قيد
                                المراجعة</span>
                        @endif

                        @if ($client->reviewed_at)
                            <div
                                style="margin-top:12px; font-size:11px; color:rgb(var(--admin-text-muted)); text-align:center">
                                <i class="fa fa-clock"></i> {{ $client->reviewed_at->diffForHumans() }}
                            </div>
                        @endif
                    </div>

                </div>

                {{-- Action Buttons Row --}}
                <div style="display:flex; gap:12px; margin-bottom:24px; flex-wrap:wrap">

                    <button @click="openPayment = true" class="ta-btn ta-btn-primary">
                        💳 عرض تفاصيل الدفع
                    </button>

                    <button @click="showApproval = !showApproval" class="ta-btn ta-btn-success">
                        <i class="fa fa-check"></i> الموافقة/الرفض
                    </button>

                    <button @click="showPath = !showPath" class="ta-btn ta-btn-ghost">
                        <i class="fa fa-route"></i> تغيير المسار
                    </button>

                    <form action="{{ route('clients.toggleCanProceed', $client->id) }}" method="POST"
                        style="display:inline">
                        @csrf
                        <button type="submit"
                            class="ta-btn {{ $client->can_proceed ? 'ta-btn-ghost' : 'ta-btn-success' }}">
                            {{ $client->can_proceed ? '⏸️ منع المتابعة' : '▶️ السماح بالمتابعة' }}
                        </button>
                    </form>

                    <button @click="showNotes = !showNotes" class="ta-btn ta-btn-ghost">
                        <i class="fa fa-sticky-note"></i> الملاحظات
                    </button>

                </div>

                {{-- Current Step Info --}}
                <div class="ta-summary" style="margin-bottom:20px">
                    <p><strong>المرحلة الحالية:</strong> الخطوة {{ $client->end_point ?? 0 }} —
                        {{ $steps[$client->end_point ?? 0] ?? 'غير محدد' }}</p>
                </div>

                {{-- Main Content Grid --}}
                <div class="row">

                    {{-- Right Column: Client Info & Warnings --}}
                    <div class="col-md-4">

                        {{-- Client Data Summary --}}
                        <div class="ta-panel" style="margin-bottom:20px">
                            <div class="ta-head">
                                <div class="ta-title">بيانات العميل</div>
                            </div>
                            <div style="padding:20px">
                                <div style="display:grid; gap:12px; font-size:13px">
                                    <div>
                                        <div class="ta-sub">الاسم الكامل</div>
                                        <div style="font-weight:800">
                                            {{ $client->first_name }} {{ $client->last_name }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="ta-sub">رقم الهوية</div>
                                        <div style="font-weight:800; font-family:monospace">
                                            {{ $client->national_number }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="ta-sub">الهاتف</div>
                                        <div style="font-weight:800; direction:ltr; text-align:right">
                                            {{ $client->phone ?? '—' }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="ta-sub">تاريخ الميلاد</div>
                                        <div style="font-weight:800">
                                            {{ $client->birth_date ?? 'غير متوفر' }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="ta-sub">نوع التأمين</div>
                                        <div style="font-weight:800">
                                            {{ $client->tameenAsString() ?? 'غير محدد' }}
                                        </div>
                                    </div>

                                    <div class="ta-divider" style="margin:8px 0"></div>

                                    <div>
                                        <div class="ta-sub">رقم الفيزا</div>
                                        <div style="font-weight:800">
                                            {{ $client->visa_number ?? 'غير متوفر' }}
                                            @if ($client->verified_visa)
                                                <span class="ta-badge ta-badge-success" style="margin-right:8px">✓</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($client->car_type)
                                        <div>
                                            <div class="ta-sub">نوع السيارة</div>
                                            <div style="font-weight:800">
                                                {{ $client->car_type }} ({{ $client->car_made_at ?? '—' }})
                                            </div>
                                        </div>
                                    @endif

                                    <div class="ta-divider" style="margin:8px 0"></div>

                                    <div>
                                        <div class="ta-sub">آخر نشاط</div>
                                        <div style="font-size:11px">
                                            @if ($client->last_activity)
                                                {{ \Carbon\Carbon::parse($client->last_activity)->diffForHumans() }}
                                            @else
                                                لا يوجد نشاط مسجل
                                            @endif
                                        </div>
                                    </div>

                                    <div>
                                        <div class="ta-sub">تاريخ التسجيل</div>
                                        <div style="font-size:11px">
                                            {{ $client->created_at->format('Y-m-d H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($insuranceRequest)
                            @php
                                $requestPlate = trim(
                                    ($insuranceRequest->car_plate_number_ar ?? '') . ' ' . ($insuranceRequest->car_plate_text_ar ?? '')
                                );
                                $requestRegion = $insuranceRequest->region
                                    ? config("saudi_regions.{$insuranceRequest->region}.label", $insuranceRequest->region)
                                    : null;
                                $requestVehicleType = match ($insuranceRequest->vehicle_type) {
                                    'sedan' => 'سيدان',
                                    'suv' => 'SUV',
                                    'truck' => 'شاحنة',
                                    'van' => 'فان',
                                    'coupe' => 'كوبيه',
                                    'hatchback' => 'هاتشباك',
                                    default => $insuranceRequest->vehicle_type ?? 'غير متوفر',
                                };
                                $requestUsageCategory = match ($insuranceRequest->usage_category) {
                                    'personal' => 'شخصي',
                                    'commercial' => 'تجاري',
                                    'taxi' => 'أجرة',
                                    'transport' => 'نقل',
                                    default => $insuranceRequest->usage_category ?? 'غير متوفر',
                                };
                                $requestMaintenanceType = match ($insuranceRequest->maintenance_type) {
                                    'agency' => 'الوكالة',
                                    'workshop' => 'الورشة',
                                    default => $insuranceRequest->maintenance_type ?? 'غير متوفر',
                                };
                            @endphp
                            <div class="ta-panel" style="margin-bottom:20px">
                                <div class="ta-head">
                                    <div class="ta-title">بيانات طلب التأمين</div>
                                </div>
                                <div style="padding:20px; display:grid; gap:12px; font-size:13px">
                                    <div><div class="ta-sub">الاسم الكامل</div><strong>{{ $insuranceRequest->full_name ?? $insuranceRequest->applicant_name ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">رقم الجوال</div><strong dir="ltr">{{ $insuranceRequest->phone ?? $insuranceRequest->mobile_number_statements ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">تاريخ الميلاد</div><strong>{{ $insuranceRequest->birth_date?->format('Y-m-d') ?? $insuranceRequest->birth_date_statements?->format('Y-m-d') ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">المنطقة والمدينة</div><strong>{{ trim(($requestRegion ?? '') . ' ' . ($insuranceRequest->city ?? '')) ?: 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">سنوات القيادة</div><strong>{{ $insuranceRequest->driving_years ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">نوع التأمين</div><strong>{{ $insuranceRequest->insurance_type_text }}</strong></div>
                                    <div><div class="ta-sub">المركبة</div><strong>{{ $requestVehicleType }} — {{ $insuranceRequest->vehicle_model ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">لوحة السيارة</div><strong>{{ $requestPlate ?: 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">الرقم التسلسلي / الجمركي</div><strong>{{ $insuranceRequest->serial_number ?? 'غير متوفر' }} / {{ $insuranceRequest->customs_number ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">سنة الصنع</div><strong>{{ $insuranceRequest->manufacturing_year ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">الاستعمال / بداية الوثيقة</div><strong>{{ $requestUsageCategory }} / {{ $insuranceRequest->policy_start_date?->format('Y-m-d') ?? 'غير متوفر' }}</strong></div>
                                    <div><div class="ta-sub">الصيانة / السعر التقريبي</div><strong>{{ $requestMaintenanceType }} / {{ $insuranceRequest->approximate_price ?? 'غير متوفر' }} ريال</strong></div>
                                    <div><div class="ta-sub">سائق إضافي</div><strong>{{ $insuranceRequest->has_additional_driver ? 'نعم' : 'لا' }}</strong></div>
                                    @if ($insuranceRequest->has_additional_driver)
                                        <div><div class="ta-sub">بيانات السائق الإضافي</div><strong>{{ $insuranceRequest->driver_name }} — {{ $insuranceRequest->driver_identity_number }} — {{ $insuranceRequest->driver_mobile_number }}</strong></div>
                                        <div><div class="ta-sub">ميلاد السائق / سنوات القيادة / نسبة القيادة</div><strong>{{ $insuranceRequest->driver_birth_date?->format('Y-m-d') ?? 'غير متوفر' }} — {{ $insuranceRequest->driver_driving_years ?? 'غير متوفر' }} — {{ $insuranceRequest->driver_driving_percentage ?? 'غير متوفر' }}%</strong></div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- Warnings & Alerts --}}
                        @if ($client->blocked)
                            <div class="ta-summary ta-summary-danger" style="margin-bottom:20px">
                                <div style="font-weight:800; display:flex; align-items:center; gap:8px">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    <span>العميل محظور</span>
                                </div>
                                @if ($client->blocked_reason)
                                    <div style="margin-top:8px; font-size:12px">
                                        {{ $client->blocked_reason }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if ($client->card_rejection_reason)
                            <div class="ta-summary ta-summary-danger" style="margin-bottom:20px">
                                <div style="font-weight:800; margin-bottom:8px; color:rgb(var(--admin-danger))">
                                    سبب رفض البطاقة
                                </div>
                                <div style="font-size:12px; line-height:1.5">
                                    {{ $client->card_rejection_reason }}
                                </div>
                            </div>
                        @endif

                        @if (!$client->can_proceed)
                            <div class="ta-summary ta-summary-danger" style="margin-bottom:20px">
                                <div style="font-weight:800; display:flex; align-items:center; gap:8px">
                                    <i class="fa fa-ban"></i>
                                    <span>العميل ممنوع من المتابعة</span>
                                </div>
                            </div>
                        @endif

                    </div>

                    {{-- Left Column: Actions --}}
                    <div class="col-md-8">

                        {{-- Approval/Rejection Section --}}
                        <div x-show="showApproval" x-cloak class="ta-panel" style="margin-bottom:20px">
                            <div class="ta-head">
                                <div class="ta-title">الموافقة/الرفض على البطاقة</div>
                                <button @click="showApproval = false" class="ta-btn ta-btn-ghost"
                                    style="padding:6px 10px">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <div class="ta-grid-2" style="padding:20px">

                                {{-- Approve Form --}}
                                <div class="ta-card" style="border-color:rgba(16,185,129,0.3)">
                                    <h5 style="font-weight:800; color:rgb(var(--admin-success)); margin-bottom:16px">
                                        <i class="fa fa-check-circle"></i> الموافقة
                                    </h5>
                                    <form action="{{ route('clients.approveCard', $client->id) }}" method="POST">
                                        @csrf
                                        <div style="margin-bottom:12px">
                                            <label class="ta-sub" style="display:block; margin-bottom:6px">
                                                ملاحظات (اختياري)
                                            </label>
                                            <textarea name="admin_notes" rows="3" placeholder="ملاحظات عن الموافقة..."
                                                style="width:100%; padding:10px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgb(var(--admin-border)); color:rgb(var(--admin-text)); font-size:13px"></textarea>
                                        </div>
                                        <button type="submit" class="ta-btn ta-btn-success" style="width:100%"
                                            {{ $client->card_approval_status == 'approved' ? 'disabled' : '' }}>
                                            <i class="fa fa-thumbs-up"></i> الموافقة على البطاقة
                                        </button>
                                    </form>
                                </div>

                                {{-- Reject Form --}}
                                <div class="ta-card" style="border-color:rgba(239,68,68,0.3)">
                                    <h5 style="font-weight:800; color:rgb(var(--admin-danger)); margin-bottom:16px">
                                        <i class="fa fa-times-circle"></i> الرفض
                                    </h5>
                                    <form action="{{ route('clients.rejectCard', $client->id) }}" method="POST">
                                        @csrf
                                        <div style="margin-bottom:12px">
                                            <label class="ta-sub" style="display:block; margin-bottom:6px">
                                                سبب الرفض <span class="ta-text-danger">*</span>
                                            </label>
                                            <textarea name="rejection_reason" rows="2" placeholder="اكتب سبب الرفض..." required
                                                style="width:100%; padding:10px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgb(var(--admin-border)); color:rgb(var(--admin-text)); font-size:13px"></textarea>
                                        </div>
                                        <div style="margin-bottom:12px">
                                            <label class="ta-sub" style="display:block; margin-bottom:6px">
                                                ملاحظات إضافية (اختياري)
                                            </label>
                                            <textarea name="admin_notes" rows="1" placeholder="ملاحظات..."
                                                style="width:100%; padding:10px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgb(var(--admin-border)); color:rgb(var(--admin-text)); font-size:13px"></textarea>
                                        </div>
                                        <button type="submit" class="ta-btn ta-btn-danger" style="width:100%"
                                            {{ $client->card_approval_status == 'rejected' ? 'disabled' : '' }}>
                                            <i class="fa fa-thumbs-down"></i> رفض البطاقة
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>

                        {{-- Change Path Section --}}
                        <div x-show="showPath" x-cloak class="ta-panel" style="margin-bottom:20px">
                            <div class="ta-head">
                                <div class="ta-title">تغيير مسار العميل</div>
                                <button @click="showPath = false" class="ta-btn ta-btn-ghost" style="padding:6px 10px">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <div style="padding:20px">
                                <form action="{{ route('clients.changeClientPath', $client->id) }}" method="POST">
                                    @csrf

                                    <div class="ta-summary" style="margin-bottom:16px">
                                        <i class="fa fa-info-circle"></i>
                                        يمكنك نقل العميل إلى أي خطوة. العميل حاليًا في
                                        <strong>الخطوة {{ $client->end_point ?? 0 }}</strong>
                                    </div>

                                    <div style="margin-bottom:16px">
                                        <label class="ta-sub" style="display:block; margin-bottom:8px">
                                            اختر الخطوة المطلوبة
                                        </label>
                                        <select name="end_point" required
                                            style="width:100%; padding:12px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgb(var(--admin-border)); color:rgb(var(--admin-text)); font-size:14px; font-weight:600">
                                            @foreach ($steps as $stepNum => $stepName)
                                                <option value="{{ $stepNum }}"
                                                    {{ $client->end_point == $stepNum ? 'selected' : '' }}
                                                    style="background:rgb(var(--admin-panel))">
                                                    {{ $stepNum }} - {{ $stepName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div style="margin-bottom:16px">
                                        <label class="ta-sub" style="display:block; margin-bottom:8px">
                                            سبب التغيير / ملاحظات
                                        </label>
                                        <textarea name="admin_notes" rows="3" placeholder="اكتب سبب نقل العميل لهذه الخطوة..."
                                            style="width:100%; padding:10px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgb(var(--admin-border)); color:rgb(var(--admin-text)); font-size:13px"></textarea>
                                    </div>

                                    <button type="submit" class="ta-btn ta-btn-primary" style="width:100%">
                                        <i class="fa fa-exchange-alt"></i> تغيير المسار
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Admin Notes Section --}}
                        <div x-show="showNotes" x-cloak class="ta-panel" style="margin-bottom:20px">
                            <div class="ta-head">
                                <div class="ta-title">ملاحظات المسؤول</div>
                                <button @click="showNotes = false" class="ta-btn ta-btn-ghost" style="padding:6px 10px">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <div style="padding:20px">
                                <form action="{{ route('clients.updateAdminNotes', $client->id) }}" method="POST">
                                    @csrf
                                    <div style="margin-bottom:12px">
                                        <label class="ta-sub" style="display:block; margin-bottom:8px">
                                            تحديث الملاحظات
                                        </label>
                                        <textarea name="admin_notes" rows="5" placeholder="اكتب ملاحظاتك عن هذا العميل..."
                                            style="width:100%; padding:10px; border-radius:8px; background:rgba(255,255,255,0.05); border:1px solid rgb(var(--admin-border)); color:rgb(var(--admin-text)); font-size:13px">{{ $client->admin_notes }}</textarea>
                                    </div>
                                    <button type="submit" class="ta-btn ta-btn-success" style="width:100%">
                                        <i class="fa fa-save"></i> حفظ الملاحظات
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div> {{-- end col-md-8 --}}
                </div> {{-- end row --}}

                {{-- Back Button --}}
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="{{ route('clients.activeClients') }}" class="btn btn-lg btn-primary">
                            <i class="fa fa-arrow-right"></i> العودة لقائمة العملاء
                        </a>
                    </div>
                </div>

                {{-- Payment Modal --}}
                @include('admin.dashboard.clients.modals.payment', [
                    'client' => $client,
                    'insuranceRequest' => $insuranceRequest,
                ])

            </div> {{-- end container-fluid --}}
        @endsection

        @section('custom-script')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(function() {
                        const alerts = document.querySelectorAll('.alert-success, .alert-info');
                        alerts.forEach(function(alert) {
                            if (alert.style.display !== 'none') {
                                alert.style.transition = 'opacity 0.5s';
                                alert.style.opacity = '0';
                                setTimeout(function() {
                                    alert.remove();
                                }, 500);
                            }
                        });
                    }, 5000);
                });
            </script>
        @endsection
