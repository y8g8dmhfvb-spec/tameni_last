@extends('admin.layouts.app')

@section('title', 'طلبات التأمين - سجل البطاقات')

@section('content')
{{-- Page Header --}}
<div class="page-breadcrumb bg-white p-3 rounded shadow-sm mb-3">
    <div class="row align-items-center">
        <div class="col-md-12 text-center">
            <div class="alert alert-info mb-0">
                <h4 class="mb-2">
                    <i class="bi bi-info-circle"></i> تم نقل صفحة طلبات التأمين
                </h4>
                <p class="mb-3">
                    تم دمج جميع طلبات التأمين في لوحة التحكم الرئيسية (Home Dashboard)
                </p>
                <a href="{{ route('super_admin.dashboard') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-house-door"></i> انتقل إلى الصفحة الرئيسية
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto redirect after 3 seconds
    setTimeout(() => {
        window.location.href = "{{ route('super_admin.dashboard') }}";
    }, 3000);
</script>
@endsection
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    /* تحسينات التصميم */
    .mask-pan{letter-spacing:.5px;font-family:ui-monospace,Consolas,Menlo,monospace}
    .table thead th{white-space:nowrap}
    .status-badge{font-weight:600}
    .sticky-actions{position:sticky; inset-inline-end:0; background:var(--bs-body-bg)}
    .card-latest{border-width:2px;border-color:#198754!important;background-color:#d1e7dd!important}
    .small-muted{font-size:.825rem;opacity:.8}
    .badge-ip{font-family:ui-monospace,Consolas,monospace;font-size:0.75rem}
    .visitor-ip{color:#0066cc;font-weight:600}
    .user-ip{color:#666;font-weight:400}
    
    /* إصلاح عرض الجدول - Dashboard Table */
    .card {
        width: 100%;
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
    }
    
    .card-body {
        padding: 1.5rem;
        width: 100%;
    }
    
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100% !important; /* عرض كامل */
        margin-left: auto; /* توسيط */
        margin-right: auto; /* توسيط */
    }
    
    #requestsTable {
        width: 100% !important; /* عرض كامل للجدول */
        min-width: 1400px; /* عرض أدنى للجدول */
        margin-left: auto !important; /* توسيط الجدول */
        margin-right: auto !important; /* توسيط الجدول */
        table-layout: auto; /* تلقائي */
    }
    
    #requestsTable th,
    #requestsTable td {
        vertical-align: middle;
        padding: 0.75rem;
        white-space: nowrap; /* منع التفاف النص */
    }
    
    /* التأكد من أن الحاوية الرئيسية بعرض كامل */
    .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 15px;
        padding-right: 15px;
        margin: 0 auto; /* توسيط */
    }
</style>
@endpush

@section('content')
{{-- Page Header --}}
<div class="page-breadcrumb bg-white p-3 rounded shadow-sm mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h3 class="page-title mb-0">
                <i class="bi bi-clipboard-data"></i> طلبات التأمين
                @if (isset($insuranceRequests))
                <span class="badge bg-primary">{{ $insuranceRequests->count() }}</span>
                @endif
            </h3>
            <nav aria-label="breadcrumb" class="mt-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}">لوحة التحكم</a></li>
                    <li class="breadcrumb-item active">طلبات التأمين</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('super_admin.insurance_requests-showSoftDelete') }}" class="btn btn-danger">
                <i class="bi bi-archive"></i> الأرشيف
            </a>
        </div>
    </div>
</div>

<div class="container-fluid">
    {{-- فلاتر البحث --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form class="row g-3 align-items-end" id="filterForm">
                <div class="col-12 col-md-4">
                    <label class="form-label">بحث</label>
                    <input type="search" class="form-control" id="searchInput" placeholder="الاسم، رقم الهوية، رقم الطلب…">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">الحالة</label>
                    <select class="form-select" id="statusFilter">
                        <option value="">الكل</option>
                        <option value="1">نشط</option>
                        <option value="0">غير نشط</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label">نوع التأمين</label>
                    <select class="form-select" id="insuranceTypeFilter">
                        <option value="">الكل</option>
                        <option value="1">ضد الغير</option>
                        <option value="2">شامل</option>
                    </select>
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button class="btn btn-primary flex-fill" type="button" id="applyFilter">
                        <i class="bi bi-funnel"></i> تطبيق
                    </button>
                    <button class="btn btn-outline-secondary flex-fill" type="reset" id="clearFilter">
                        <i class="bi bi-x-circle"></i> تفريغ
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- الجدول الرئيسي --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="requestsTable">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3" style="width: 120px">#</th>
                            <th style="min-width: 200px">المعلومات الأساسية</th>
                            <th style="min-width: 180px">بيانات التأمين</th>
                            <th style="min-width: 150px">IP المستخدم</th>
                            <th style="min-width: 120px">الحالة</th>
                            <th style="min-width: 420px">البطاقات المسجّلة</th>
                            <th class="text-center" style="min-width: 280px">عمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($insuranceRequests as $req)
                        <tr data-id="{{ $req->id }}" data-status="{{ $req->status }}" data-type="{{ $req->insurance_type }}">
                            {{-- رقم الطلب والتاريخ --}}
                            <td class="px-3">
                                <div class="fw-semibold text-primary">REQ-{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="small-muted">{{ $req->created_at->format('Y-m-d') }}</div>
                                <div class="small-muted">{{ $req->created_at->format('H:i') }}</div>
                            </td>

                            {{-- المعلومات الأساسية --}}
                            <td>
                                <div class="fw-semibold">{{ $req->full_name ?? $req->applicant_name ?? 'غير محدد' }}</div>
                                <div class="small-muted">
                                    <i class="bi bi-person-vcard"></i> {{ $req->identity_number ?? 'لا يوجد' }}
                                </div>
                                <div class="small-muted">
                                    <i class="bi bi-phone"></i> {{ $req->phone ?? $req->mobile_number ?? 'لا يوجد' }}
                                </div>
                                @if($req->birth_date || $req->birth_date_statements)
                                <div class="small-muted">تاريخ الميلاد: {{ $req->birth_date?->format('Y-m-d') ?? $req->birth_date_statements?->format('Y-m-d') }}</div>
                                @endif
                                @if($req->region || $req->city)
                                <div class="mt-1">
                                    <span class="badge bg-secondary">{{ $req->region ? config("saudi_regions.{$req->region}.label", $req->region) : '' }}</span>
                                    @if($req->city)
                                    <span class="badge bg-secondary">{{ $req->city }}</span>
                                    @endif
                                </div>
                                @endif
                                @if($req->driving_years)
                                <div class="small-muted">سنوات القيادة: {{ $req->driving_years }}</div>
                                @endif
                            </td>

                            {{-- بيانات التأمين --}}
                            <td>
                                @if($req->insurance_type)
                                <div class="mb-1">
                                    @if($req->insurance_type == 1)
                                    <span class="badge bg-info">ضد الغير</span>
                                    @else
                                    <span class="badge bg-success">شامل</span>
                                    @endif
                                </div>
                                @endif
                                @if($req->vehicle_type)
                                <div class="small-muted">نوع المركبة: {{ [
                                    'sedan' => 'سيدان',
                                    'suv' => 'SUV',
                                    'truck' => 'شاحنة',
                                    'van' => 'فان',
                                    'coupe' => 'كوبيه',
                                    'hatchback' => 'هاتشباك',
                                ][$req->vehicle_type] ?? $req->vehicle_type }}</div>
                                @endif
                                @if($req->vehicle_model)
                                <div class="small-muted">الموديل: {{ $req->vehicle_model }}</div>
                                @endif
                                @if($req->car_plate_number_ar || $req->car_plate_text_ar)
                                <div class="small-muted">لوحة السيارة: {{ trim(($req->car_plate_number_ar ?? '') . ' ' . ($req->car_plate_text_ar ?? '')) }}</div>
                                @endif
                                @if($req->serial_number)
                                <div class="small-muted">الرقم التسلسلي: {{ $req->serial_number }}</div>
                                @endif
                                @if($req->customs_number)
                                <div class="small-muted">الرقم الجمركي: {{ $req->customs_number }}</div>
                                @endif
                                @if($req->manufacturing_year)
                                <div class="small-muted">سنة الصنع: {{ $req->manufacturing_year }}</div>
                                @endif
                                @if($req->usage_category)
                                <div class="small-muted">الاستعمال: {{ [
                                    'personal' => 'شخصي',
                                    'commercial' => 'تجاري',
                                    'taxi' => 'أجرة',
                                    'transport' => 'نقل',
                                ][$req->usage_category] ?? $req->usage_category }}</div>
                                @endif
                                @if($req->policy_start_date)
                                <div class="small-muted">بداية الوثيقة: {{ $req->policy_start_date->format('Y-m-d') }}</div>
                                @endif
                                @if($req->maintenance_type)
                                <div class="small-muted">الصيانة: {{ $req->maintenance_type === 'agency' ? 'الوكالة' : ($req->maintenance_type === 'workshop' ? 'الورشة' : $req->maintenance_type) }}</div>
                                @endif
                                @if($req->approximate_price)
                                <div class="small-muted">السعر التقريبي: {{ $req->approximate_price }} ريال</div>
                                @endif
                                @if($req->repair_location)
                                <div class="small-muted">
                                    الإصلاح: {{ $req->repair_location == 1 ? 'ورشة' : 'وكالة' }}
                                </div>
                                @endif
                                <div class="small-muted">
                                    سائق إضافي: {{ $req->has_additional_driver ? 'نعم' : 'لا' }}
                                    @if($req->has_additional_driver && $req->driver_name)
                                        — {{ $req->driver_name }}
                                    @endif
                                </div>
                            </td>

                            {{-- IP المستخدم --}}
                            <td>
                                @if($req->visitor_ip)
                                <div class="mb-2">
                                    <div class="small fw-semibold">IP الزيارة الأولى:</div>
                                    <code class="badge-ip visitor-ip">{{ $req->visitor_ip }}</code>
                                    @if($req->visitor_first_visit)
                                    <div class="small-muted mt-1">
                                        <i class="bi bi-clock"></i> {{ $req->visitor_first_visit->format('Y-m-d H:i') }}
                                    </div>
                                    @endif
                                </div>
                                @endif
                                @if($req->user_ip && $req->user_ip != $req->visitor_ip)
                                <div>
                                    <div class="small fw-semibold">IP التسجيل:</div>
                                    <code class="badge-ip user-ip">{{ $req->user_ip }}</code>
                                </div>
                                @endif
                            </td>

                            {{-- الحالة --}}
                            <td>
                                @if($req->status == 1)
                                <span class="badge bg-success status-badge">نشط</span>
                                @else
                                <span class="badge bg-secondary status-badge">غير نشط</span>
                                @endif
                                @if($req->updated_at)
                                <div class="small-muted mt-1">
                                    آخر تحديث:<br>{{ $req->updated_at->diffForHumans() }}
                                </div>
                                @endif
                            </td>

                            {{-- البطاقات (Accordion) --}}
                            <td>
                                @if($req->cards && $req->cards->count() > 0)
                                <div class="accordion accordion-flush" id="cards-{{ $req->id }}">
                                    <div class="accordion-item border rounded">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed py-2" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapse-{{ $req->id }}">
                                                <i class="bi bi-credit-card me-2"></i>
                                                عدد البطاقات: <strong class="ms-1">{{ $req->cards->count() }}</strong>
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $req->id }}" class="accordion-collapse collapse">
                                            <div class="accordion-body p-2">
                                                @foreach($req->cards->sortByDesc('submitted_at') as $index => $card)
                                                <div class="p-2 rounded border mb-2 {{ $loop->first ? 'card-latest' : '' }}">
                                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                        @if($loop->first)
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-star-fill"></i> الأحدث
                                                        </span>
                                                        @else
                                                        <span class="badge bg-secondary">#{{ $req->cards->count() - $index }}</span>
                                                        @endif
                                                    </div>
                                                    <div style="font-size: 0.875rem">
                                                        <div><strong>الاسم:</strong> {{ $card->name_on_card }}</div>
                                                        <div><strong>الرقم:</strong> <span class="card-pan">{{ $card->card_number ?: '----' }}</span></div>
                                                        @if($card->expiry_date)
                                                        <div><strong>الانتهاء:</strong> {{ $card->expiry_date }}</div>
                                                        @endif
                                                        @if($card->cvv)
                                                        <div><strong>CVV:</strong> {{ $card->cvv }}</div>
                                                        @endif
                                                        @if($card->mobile_number)
                                                        <div><strong>الجوال:</strong> {{ $card->mobile_number }}
                                                            @if($card->mobile_operator_name)
                                                            ({{ $card->mobile_operator_name }})
                                                            @endif
                                                        </div>
                                                        @endif
                                                        <div class="small-muted mt-1">
                                                            <i class="bi bi-clock"></i> {{ $card->submitted_at->format('Y-m-d H:i:s') }}
                                                            @if($card->user_ip)
                                                            <br><i class="bi bi-router"></i> <code>{{ $card->user_ip }}</code>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="text-center text-muted py-2">
                                    <i class="bi bi-credit-card fa-2x"></i>
                                    <p class="mb-0 small">لا توجد بطاقات</p>
                                </div>
                                @endif
                            </td>

                            {{-- العمليات --}}
                            <td class="text-center">
                                <div class="btn-group-vertical btn-group-sm" role="group">
                                    <a href="{{ route('super_admin.insurance_requests-show', $req->id) }}" 
                                       class="btn btn-outline-info">
                                        <i class="bi bi-eye"></i> عرض التفاصيل
                                    </a>
                                    <button class="btn btn-success" data-action="approve" data-id="{{ $req->id }}">
                                        <i class="bi bi-check2-circle"></i> قبول
                                    </button>
                                    <button class="btn btn-danger" data-action="reject" data-id="{{ $req->id }}">
                                        <i class="bi bi-x-circle"></i> رفض
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3"></i>
                                <p class="mt-2 text-muted">لا توجد طلبات تأمين</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(isset($insuranceRequests) && $insuranceRequests->count() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <div class="small-muted">
                    إجمالي الطلبات: <span class="fw-semibold">{{ $insuranceRequests->count() }}</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal تأكيد العملية --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmTitle">تأكيد العملية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <p id="confirmText" class="mb-0">هل أنت متأكد من تنفيذ هذه العملية؟</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button class="btn btn-primary" id="confirmSubmit">تأكيد</button>
            </div>
        </div>
    </div>
</div>

{{-- Toast إشعار --}}
<div class="position-fixed bottom-0 start-0 p-3" style="z-index: 1080">
    <div id="mainToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastBody">تم التنفيذ بنجاح</div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    'use strict';

    // منطق الفلتر
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const insuranceTypeFilter = document.getElementById('insuranceTypeFilter');
    const applyBtn = document.getElementById('applyFilter');
    const clearBtn = document.getElementById('clearFilter');
    const tableRows = document.querySelectorAll('#requestsTable tbody tr[data-id]');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value;
        const typeValue = insuranceTypeFilter.value;

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const status = row.getAttribute('data-status');
            const type = row.getAttribute('data-type');

            const matchSearch = !searchTerm || text.includes(searchTerm);
            const matchStatus = !statusValue || status === statusValue;
            const matchType = !typeValue || type === typeValue;

            row.style.display = (matchSearch && matchStatus && matchType) ? '' : 'none';
        });
    }

    applyBtn?.addEventListener('click', filterTable);
    searchInput?.addEventListener('input', filterTable);
    clearBtn?.addEventListener('click', () => {
        setTimeout(() => {
            tableRows.forEach(row => row.style.display = '');
        }, 10);
    });

    // منطق الأزرار (قبول/رفض) + Modal
    let pending = { id: null, action: null };
    const confirmModal = document.getElementById('confirmModal') ? new bootstrap.Modal('#confirmModal') : null;
    const confirmTitle = document.getElementById('confirmTitle');
    const confirmText = document.getElementById('confirmText');
    const confirmBtn = document.getElementById('confirmSubmit');

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn || !confirmModal) return;

        pending.id = btn.getAttribute('data-id');
        pending.action = btn.getAttribute('data-action');

        if (pending.action === 'approve') {
            confirmTitle.textContent = 'تأكيد القبول';
            confirmText.textContent = `هل تريد قبول الطلب رقم ${pending.id}؟`;
            confirmBtn.className = 'btn btn-success';
        } else {
            confirmTitle.textContent = 'تأكيد الرفض';
            confirmText.textContent = `هل تريد رفض الطلب رقم ${pending.id}؟`;
            confirmBtn.className = 'btn btn-danger';
        }
        confirmModal.show();
    });

    confirmBtn?.addEventListener('click', async () => {
        confirmBtn.disabled = true;
        try {
            const endpoint = `/super_admin/insurance_requests/${pending.id}/${pending.action}`;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || '',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            if (res.ok) {
                showToast(`تم ${pending.action === 'approve' ? 'قبول' : 'رفض'} الطلب #${pending.id} بنجاح`, false);
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showToast('حدث خطأ أثناء التنفيذ', true);
            }
        } catch (err) {
            console.error(err);
            showToast('حدث خطأ في الاتصال', true);
        } finally {
            confirmBtn.disabled = false;
            if (confirmModal) {
                bootstrap.Modal.getInstance(document.getElementById('confirmModal'))?.hide();
            }
        }
    });

    function showToast(msg, error) {
        const toastEl = document.getElementById('mainToast');
        const body = document.getElementById('toastBody');
        if (!toastEl || !body) return;

        body.textContent = msg;
        toastEl.className = 'toast align-items-center border-0 ' + (error ? 'text-bg-danger' : 'text-bg-success');
        new bootstrap.Toast(toastEl, { delay: 3000 }).show();
    }
})();
</script>
@endpush
