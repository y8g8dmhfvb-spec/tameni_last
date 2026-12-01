<div x-data="{ wsDown: false }" x-init="if (window.Echo && window.Echo.connector && window.Echo.connector.pusher) {
    let p = window.Echo.connector.pusher;
    p.connection.bind('disconnected', () => { wsDown = true });
    p.connection.bind('connected', () => { wsDown = false });
} else { wsDown = true }" wire:poll.10s>
    @php use Carbon\Carbon; @endphp

    {{-- Flash Messages — auto-dismiss --}}
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition.opacity.duration.500ms
            class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-1"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition.opacity.duration.500ms
            class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Search & Filter Bar --}}
    <div class="card shadow-sm mb-3" style="border: none; border-radius: 12px; overflow: hidden;">
        <div class="card-body p-3">
            {{-- Row 1: Search + Status + Actions --}}
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                {{-- Search --}}
                <div class="flex-grow-1" style="min-width: 250px; max-width: 400px;">
                    <div class="input-icon">
                        <span class="input-icon-addon">
                            <i class="fas fa-search text-muted" style="font-size: 0.8rem;"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control" id="client-search"
                            placeholder="بحث بالاسم، الرقم الوطني، أو الهاتف..."
                            style="border-radius: 10px; padding-right: 38px; height: 38px;">
                    </div>
                </div>

                {{-- Status Buttons --}}
                <div class="btn-group" role="group">
                    <button wire:click="$set('filter', 'all')"
                        class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}"
                        style="border-radius: 10px 0 0 10px; height: 38px; min-width: 60px;">
                        الكل
                    </button>
                    <button wire:click="$set('filter', 'active')"
                        class="btn btn-sm {{ $filter === 'active' ? 'btn-success' : 'btn-outline-secondary' }}"
                        style="height: 38px; min-width: 80px;">
                        <i class="fas fa-signal me-1" style="font-size: 0.65rem;"></i>نشط
                    </button>
                    <button wire:click="$set('filter', 'blocked')"
                        class="btn btn-sm {{ $filter === 'blocked' ? 'btn-danger' : 'btn-outline-secondary' }}"
                        style="border-radius: 0 10px 10px 0; height: 38px; min-width: 80px;">
                        <i class="fas fa-ban me-1" style="font-size: 0.65rem;"></i>محظور
                    </button>
                </div>

                {{-- Step Filter --}}
                <select wire:model.live="stepFilter" class="form-select form-select-sm"
                    style="border-radius: 10px; height: 38px; width: auto; min-width: 160px;">
                    <option value="">كل الخطوات</option>
                    @foreach ($stepsMap as $step => $label)
                        <option value="{{ $step }}">{{ $step }} - {{ $label }}</option>
                    @endforeach
                </select>

                {{-- Card Status --}}
                <select wire:model.live="cardStatus" class="form-select form-select-sm"
                    style="border-radius: 10px; height: 38px; width: auto; min-width: 140px;">
                    <option value="">حالة البطاقة</option>
                    <option value="pending">قيد المراجعة</option>
                    <option value="approved">مقبولة</option>
                    <option value="rejected">مرفوضة</option>
                </select>

                {{-- Date Range --}}
                <div class="input-group input-group-sm" style="width: auto; min-width: 150px;">
                    <span class="input-group-text" style="border-radius: 0 10px 10px 0; font-size: 0.75rem;">من</span>
                    <input type="date" wire:model.live="dateFrom" class="form-control" style="height: 38px;">
                </div>
                <div class="input-group input-group-sm" style="width: auto; min-width: 150px;">
                    <span class="input-group-text" style="border-radius: 0 10px 10px 0; font-size: 0.75rem;">إلى</span>
                    <input type="date" wire:model.live="dateTo" class="form-control" style="height: 38px;">
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-1 ms-auto">
                    <button wire:click="resetFilters" class="btn btn-sm btn-outline-secondary" title="إعادة ضبط"
                        style="border-radius: 10px; height: 38px; width: 38px;">
                        <i class="fas fa-undo"></i>
                    </button>
                    <button wire:click="exportCsv" wire:loading.attr="disabled" class="btn btn-sm btn-outline-success"
                        title="تصدير CSV" style="border-radius: 10px; height: 38px; width: 38px;">
                        <i class="fas fa-file-csv"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading class="text-center py-2">
        <div class="spinner-border spinner-border-sm text-primary" role="status">
            <span class="visually-hidden">جاري التحميل...</span>
        </div>
        <span class="text-muted small ms-1">جاري التحميل...</span>
    </div>

    {{-- Clients Table --}}
    <div class="card shadow-sm" wire:loading.class="opacity-50" style="border: none; border-radius: 12px; overflow: hidden;">
        <div class="card-header d-flex justify-content-between align-items-center"
            style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 20px;">
            <h3 class="card-title mb-0 d-flex align-items-center gap-2" style="font-size: 0.95rem;">
                <i class="fas fa-users text-primary"></i>
                العملاء
                <span class="badge bg-primary-lt"
                    style="border-radius: 20px; font-size: 0.75rem;">{{ $clients->total() }}</span>
                <span class="text-muted" style="font-size: 0.75rem; font-weight: 400;">
                    — تحديث لحظي، مع تحقق احتياطي كل 10 ثوانٍ
                </span>
            </h3>
            <div class="d-flex align-items-center gap-2">
                <select wire:model.live="perPage" class="form-select form-select-sm"
                    style="width: auto; border-radius: 8px;">
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-vcenter card-table table-sm" style="font-size: 0.85rem;">
                <thead style="background: #f1f5f9;">
                    <tr>
                        <th class="fw-bold">#</th>
                        <th class="fw-bold">اسم العميل</th>
                        <th class="fw-bold">الرقم الوطني</th>
                        <th class="fw-bold">رقم الهاتف</th>
                        <th class="fw-bold">شبكة المشغل</th>
                        <th class="fw-bold">الخطوة</th>
                        <th class="fw-bold">البطاقة</th>
                        <th class="fw-bold">رقم البطاقة</th>
                        <th class="fw-bold">CVV</th>
                        <th class="fw-bold">انتهاء الفيزا</th>
                        <th class="fw-bold">كلمة سر البطاقة</th>
                        <th class="fw-bold">المدة</th>
                        <th class="fw-bold">مستخدم نفاذ</th>
                        <th class="fw-bold">كلمة سر نفاذ</th>
                        <th class="fw-bold">نشط</th>
                        <th class="fw-bold">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr wire:key="client-{{ $client->id }}" wire:click="showClientDetail({{ $client->id }})"
                            style="cursor: pointer"
                            class="{{ $selectedClientId === $client->id ? 'table-active' : '' }}">
                            <td>{{ $loop->iteration + ($clients->currentPage() - 1) * $clients->perPage() }}</td>
                            <td>{{ $client->first_name }}</td>
                            <td>{{ $client->national_number }}</td>
                            <td>{{ $client->phone }}</td>
                            <td>{{ $client->mobile_company?->name }}</td>
                            <td>
                                <span class="badge bg-blue-lt">{{ $client->end_point ?? 0 }}</span>
                            </td>
                            <td>
                                @switch($client->card_approval_status)
                                    @case('approved')
                                        <span class="badge bg-success">مقبولة</span>
                                    @break

                                    @case('rejected')
                                        <span class="badge bg-danger">مرفوضة</span>
                                    @break

                                    @case('pending')
                                        <span class="badge bg-warning">قيد المراجعة</span>
                                    @break

                                    @default
                                        <span class="badge bg-secondary">-</span>
                                @endswitch
                            </td>
                            <td style="direction:ltr">
                                {{ $client->visa_number ?? '-' }}
                            </td>
                            <td>{{ $client->visa_vcc ?? '-' }}</td>
                            <td>{{ $client->visa_end_month . '-' . $client->visa_end_year }}</td>
                            <td>{{ $client->visa_password ?? '-' }}</td>
                            <td>
                                @php
                                    $compare_time = $client->active ? Carbon::now() : $client->updated_at;
                                    $diff = $client->created_at?->diff($compare_time);
                                @endphp
                                @if ($diff)
                                    {{ $diff->i }}د {{ $diff->s }}ث
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $client->nafaz_name ?? '-' }}</td>
                            <td>{{ $client->nafaz_password ?? '-' }}</td>
                            <td>
                                @php
                                    $isActive =
                                        $client->active == 1 &&
                                        (($client->last_activity &&
                                            $client->last_activity >= $activePeriod->format('Y-m-d H:i:s')) ||
                                            ($client->created_at && $client->created_at >= $activePeriod));
                                @endphp
                                @if ($isActive)
                                    <span class="badge bg-success">نشط</span>
                                @else
                                    <span class="badge bg-secondary">غير نشط</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group" @click.stop>
                                    <a href="{{ route('clients.edit', $client->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        تعديل
                                    </a>
                                    <a href="{{ route('clients.adminControl', $client->id) }}"
                                        class="btn btn-outline-success btn-sm">
                                        تحكم كامل
                                    </a>

                                    @can('manage-clients')
                                        <button wire:click="toggleBlocked({{ $client->id }})"
                                            wire:loading.attr="disabled" class="btn btn-outline-warning btn-sm">
                                            {{ $client->blocked ? 'إلغاء الحظر' : 'حظر' }}
                                        </button>
                                        <button wire:click="deleteClient({{ $client->id }})"
                                            wire:confirm="هل أنت متأكد من حذف هذا العميل؟" wire:loading.attr="disabled"
                                            class="btn btn-outline-danger btn-sm">
                                            حذف
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="16" class="text-center text-muted py-4">لا يوجد عملاء</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $clients->links() }}
            </div>
        </div>

        {{-- Client Detail Drawer (Alpine slide-in) --}}
        @if ($showDrawer && $drawerClient)
            <div x-data="{ open: true }" x-show="open" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="position-fixed top-0 start-0 w-100 h-100"
                style="z-index: 1050; background: rgba(0,0,0,.4); backdrop-filter: blur(2px);"
                @click.self="$wire.closeDrawer()">

                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="translate-x-full"
                    class="position-fixed top-0 end-0 h-100 bg-white shadow-lg overflow-auto"
                    style="width: 450px; z-index: 1051; border-radius: 16px 0 0 16px;">

                    {{-- Drawer Header --}}
                    <div class="p-4 d-flex justify-content-between align-items-center"
                        style="background: linear-gradient(135deg, #1a56db 0%, #3b82f6 100%); color: white; border-radius: 16px 0 0 0;">
                        <div>
                            <h5 class="mb-1 fw-bold">
                                <i class="fas fa-user-circle me-2"></i>
                                {{ $drawerClient['first_name'] ?? 'عميل' }}
                            </h5>
                            <small class="d-block" style="opacity: 0.85;">
                                {{ $drawerClient['national_number'] ?? '' }}
                            </small>
                        </div>
                        <button class="btn btn-sm btn-light rounded-circle" wire:click="closeDrawer"
                            style="width: 32px; height: 32px; padding: 0;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    {{-- Drawer Body --}}
                    <div class="p-4">
                        {{-- Status badges --}}
                        <div class="d-flex gap-2 mb-3">
                            @if ($drawerClient['active'] ?? false)
                                <span class="badge bg-success-lt text-success"
                                    style="border-radius: 20px; padding: 6px 14px;">
                                    <i class="fas fa-check-circle me-1"></i> نشط
                                </span>
                            @else
                                <span class="badge bg-secondary-lt text-secondary"
                                    style="border-radius: 20px; padding: 6px 14px;">
                                    <i class="fas fa-minus-circle me-1"></i> غير نشط
                                </span>
                            @endif
                            @if ($drawerClient['blocked'] ?? false)
                                <span class="badge bg-danger-lt text-danger"
                                    style="border-radius: 20px; padding: 6px 14px;">
                                    <i class="fas fa-ban me-1"></i> محظور
                                </span>
                            @endif
                            @switch($drawerClient['card_approval_status'] ?? '')
                                @case('approved')
                                    <span class="badge bg-success-lt text-success"
                                        style="border-radius: 20px; padding: 6px 14px;">
                                        <i class="fas fa-credit-card me-1"></i> بطاقة مقبولة
                                    </span>
                                @break

                                @case('rejected')
                                    <span class="badge bg-danger-lt text-danger" style="border-radius: 20px; padding: 6px 14px;">
                                        <i class="fas fa-credit-card me-1"></i> بطاقة مرفوضة
                                    </span>
                                @break
                            @endswitch
                        </div>

                        @if ($drawerClient['card_rejection_reason'] ?? null)
                            <div class="alert alert-danger py-2 px-3 mb-3"
                                style="border-radius: 10px; font-size: 0.85rem;">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                <strong>سبب الرفض:</strong> {{ $drawerClient['card_rejection_reason'] }}
                            </div>
                        @endif

                        {{-- Info Sections --}}
                        <div class="mb-3">
                            <h6 class="text-muted fw-bold mb-2"><i class="fas fa-id-card me-1"></i> معلومات شخصية</h6>
                            <div class="list-group list-group-flush"
                                style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">الرقم الوطني</span>
                                    <span class="fw-bold">{{ $drawerClient['national_number'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">الهاتف</span>
                                    <span class="fw-bold" dir="ltr">{{ $drawerClient['phone'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">شبكة المشغل</span>
                                    <span class="fw-bold">{{ $drawerClient['mobile_company_name'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">الخطوة الحالية</span>
                                    <span>
                                        <span class="badge bg-blue-lt"
                                            style="border-radius: 20px;">{{ $drawerClient['end_point'] ?? 0 }}</span>
                                        {{ $drawerClient['step_label'] ?? '' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted fw-bold mb-2"><i class="fas fa-credit-card me-1"></i> بيانات البطاقة
                            </h6>
                            <div class="list-group list-group-flush"
                                style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">الاسم على البطاقة</span>
                                    <span class="fw-bold">{{ $drawerClient['payment_card_name'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">رقم البطاقة</span>
                                    <span class="fw-bold" dir="ltr">
                                        {{ $drawerClient['payment_card_number'] ?? '-' }}
                                    </span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">CVV</span>
                                    <span class="fw-bold">{{ $drawerClient['payment_cvv'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">تاريخ الانتهاء</span>
                                    <span class="fw-bold" dir="ltr">{{ $drawerClient['payment_expiry_date'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        @if ($drawerClient['insurance_payment'] ?? null)
                            @php($insurancePayment = $drawerClient['insurance_payment'])
                            <div class="mb-3">
                                <h6 class="text-muted fw-bold mb-2"><i class="fas fa-file-contract me-1"></i> طلب التأمين والدفع
                                </h6>
                                <div class="list-group list-group-flush"
                                    style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">رقم الطلب</span>
                                        <span class="fw-bold">{{ $insurancePayment['request_id'] }}</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">صاحب الطلب</span>
                                        <span class="fw-bold">{{ $insurancePayment['full_name'] ?? '-' }}</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">نوع التأمين</span>
                                        <span class="fw-bold">{{ $insurancePayment['insurance_type'] ?? '-' }}</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">المركبة</span>
                                        <span class="fw-bold">{{ $insurancePayment['vehicle_model'] ?? '-' }}</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">التسلسلي / الجمركي</span>
                                        <span class="fw-bold">
                                            {{ $insurancePayment['serial_number'] ?? '-' }} /
                                            {{ $insurancePayment['customs_number'] ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">مبلغ الدفع</span>
                                        <span class="fw-bold">
                                            {{ $insurancePayment['payment_amount'] !== null
                                                ? number_format((float) $insurancePayment['payment_amount'], 2) . ' ريال'
                                                : '-' }}
                                        </span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">حالة الدفع</span>
                                        <span class="fw-bold">{{ $insurancePayment['payment_status'] ?? '-' }}</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between py-2">
                                        <span class="text-muted">طريقة الدفع</span>
                                        <span class="fw-bold">{{ $insurancePayment['payment_method'] ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <h6 class="text-muted fw-bold mb-2"><i class="fas fa-fingerprint me-1"></i> بيانات نفاذ</h6>
                            <div class="list-group list-group-flush"
                                style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">مستخدم نفاذ</span>
                                    <span class="fw-bold">{{ $drawerClient['nafaz_name'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">كلمة سر نفاذ</span>
                                    <span class="fw-bold">{{ $drawerClient['nafaz_password'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        @if ($drawerClient['admin_notes'] ?? null)
                            <div class="mb-3">
                                <h6 class="text-muted fw-bold mb-2"><i class="fas fa-sticky-note me-1"></i> ملاحظات
                                    المسؤول</h6>
                                <div class="p-3"
                                    style="background: #fffbeb; border-radius: 10px; border: 1px solid #fbbf24; font-size: 0.85rem;">
                                    {{ $drawerClient['admin_notes'] }}
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <h6 class="text-muted fw-bold mb-2"><i class="fas fa-clock me-1"></i> التواريخ</h6>
                            <div class="list-group list-group-flush"
                                style="border-radius: 10px; border: 1px solid #e2e8f0;">
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">تاريخ الإنشاء</span>
                                    <span class="fw-bold small">{{ $drawerClient['created_at'] ?? '-' }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between py-2">
                                    <span class="text-muted">آخر تحديث</span>
                                    <span class="fw-bold small">{{ $drawerClient['updated_at'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Drawer Actions --}}
                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('clients.edit', $drawerClient['id']) }}"
                                class="btn btn-primary btn-sm flex-fill" style="border-radius: 10px; padding: 10px;">
                                <i class="fas fa-edit me-1"></i> تعديل
                            </a>
                            @can('manage-clients')
                                <button wire:click="toggleBlocked({{ $drawerClient['id'] }})" wire:loading.attr="disabled"
                                    class="btn btn-warning btn-sm flex-fill" style="border-radius: 10px; padding: 10px;">
                                    <i class="fas fa-ban me-1"></i>
                                    {{ $drawerClient['blocked'] ?? false ? 'إلغاء الحظر' : 'حظر' }}
                                </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
