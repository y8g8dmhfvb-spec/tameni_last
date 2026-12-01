@extends('admin.layouts.app')

@section('title', 'لوحة التحكم - طلبات التأمين')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    /* RTL Support */
    body, html {
        direction: rtl !important;
    }
    
    /* تحسينات التصميم */
    .mask-pan{letter-spacing:.5px;font-family:ui-monospace,Consolas,Menlo,monospace}
    .table thead th{white-space:nowrap}
    .status-badge{font-weight:600}
    .sticky-actions{position:sticky; inset-inline-end:0; background:var(--bs-body-bg)}
    .card-latest{border-width:2px;border-color:#198754!important;background-color:#d1e7dd!important}
    .small-muted{font-size:.825rem;opacity:.8}
    .badge-ip{font-family:ui-monospace,Consolas,monospace;font-size:0.75rem}
    .visitor-ip{color:#146394;font-weight:600}
    .user-ip{color:#666;font-weight:400}
    
    /* إصلاح عرض الجدول - FULL WIDTH على سطح المكتب */
    .card {
        width: 100%;
        max-width: 100%;
        margin-left: 0;
        margin-right: 0;
    }
    
    .card-body {
        padding: 1.5rem;
        width: 100%;
    }
    
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        width: 100% !important;
        margin: 0 !important;
        direction: ltr !important;
        text-align: left !important;
    }
    
    /* تأكيد LTR للجدول المستجيب */
    div.table-responsive {
        direction: ltr !important;
    }
    
    #requestsTable {
        width: 100% !important;
        min-width: 1400px;
        margin: 0 !important;
        table-layout: auto;
        direction: rtl !important;
        text-align: right !important;
    }
    
    /* محتوى الجدول RTL للعربية */
    #requestsTable th,
    #requestsTable td {
        vertical-align: middle;
        padding: 0.75rem;
        white-space: nowrap;
        direction: rtl !important;
        text-align: right !important;
    }
    
    .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin: 0 !important;
    }
    
    /* جعل page-wrapper بعرض كامل */
    .page-wrapper {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
    }
    
    /* Container داخلي بـ padding جميل */
    .inner-container {
        max-width: 95%;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    /* الجدول فقط full width داخل الـ inner-container */
    .table-card {
        margin-left: 0;
        margin-right: 0;
        border-radius: 0.375rem;
    }
    
    .table-card .card-header,
    .table-card .card-body {
        padding-left: 20px;
        padding-right: 20px;
    }
    
    @media (min-width: 1200px) {
        .inner-container {
            padding: 0 30px;
        }
        
        .table-card .card-header,
        .table-card .card-body {
            padding-left: 30px;
            padding-right: 30px;
        }
    }
    
    /* Dashboard Header Styling */
    .dashboard-header {
        background: linear-gradient(135deg, #0F2040 0%, #146394 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.15);
        text-align: right;
    }
    
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }
    
    /* تحسين مظهر الكروت */
    .card.shadow-sm {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06) !important;
        transition: all 0.3s ease;
    }
    
    .card.shadow-sm:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.1) !important;
    }

</style>
@endpush

@section('content')
{{-- WebSocket Connection Status Indicator --}}
<div class="alert alert-info mb-2" style="padding: 0.5rem 1rem;">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <strong><i class="bi bi-broadcast"></i> WebSocket:</strong>
            <span id="websocket-status" class="badge bg-warning">🟡 جاري الاتصال...</span>
        </div>
        <small id="last-activity" class="text-muted"></small>
    </div>
</div>

{{-- Main Container - Full Width للصفحة --}}

<div class="container-fluid px-0 py-0">
    {{-- Inner Container - للـ Header والفلاتر فقط --}}
    <div class="inner-container">
        {{-- Dashboard Header --}}
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2">
                        <i class="bi bi-speedometer2"></i> لوحة التحكم الرئيسية
                    </h2>
                    <p class="mb-0 opacity-75">مرحباً بك في لوحة إدارة طلبات التأمين</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="stat-card d-inline-block me-3">
                        <div class="small text-muted">المدفوعات</div>
                        <h3 class="mb-0 text-success" id="payments-count" data-counter="payments">0</h3>
                    </div>
                    <div class="stat-card d-inline-block">
                        <div class="small text-muted">إجمالي الطلبات</div>
                        <h3 class="mb-0 text-primary">{{ isset($insuranceRequests) ? $insuranceRequests->count() : 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Inner Container --}}

    {{-- الجدول الرئيسي - Full Width --}}
    <div class="card shadow-sm table-card">
        <div class="card-header bg-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clipboard-data"></i> جميع طلبات التأمين
                    </h5>
                </div>
                <div class="col-md-6 text-start">
                    <a href="{{ route('super_admin.insurance_requests-showSoftDelete') }}" class="btn btn-sm btn-danger">
                        <i class="bi bi-archive"></i> الأرشيف
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive" dir="ltr">
                <table class="table table-hover align-middle mb-0" id="requestsTable" dir="rtl">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3" style="width: 120px">#</th>
                            <th style="min-width: 200px">المعلومات الأساسية</th>
                            <th style="min-width: 180px">بيانات التأمين</th>
                            <th style="min-width: 150px">IP المستخدم</th>
                            <th style="min-width: 120px">الحالة</th>
                            <th style="min-width: 420px">البطاقات المسجّلة</th>
                            <th style="min-width: 200px" class="text-center">رقم النفاذ الوطني</th>
                            <th class="text-center" style="min-width: 150px">تفاصيل</th>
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
                                @if($req->region || $req->city)
                                <div class="mt-1">
                                    <span class="badge bg-secondary">{{ $req->region }}</span>
                                    @if($req->city)
                                    <span class="badge bg-secondary">{{ $req->city }}</span>
                                    @endif
                                </div>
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
                                <div class="small-muted">نوع المركبة: {{ $req->vehicle_type }}</div>
                                @endif
                                @if($req->vehicle_model)
                                <div class="small-muted">الموديل: {{ $req->vehicle_model }}</div>
                                @endif
                                @if($req->manufacturing_year)
                                <div class="small-muted">سنة الصنع: {{ $req->manufacturing_year }}</div>
                                @endif
                                @if($req->repair_location)
                                <div class="small-muted">
                                    الإصلاح: {{ $req->repair_location == 1 ? 'ورشة' : 'وكالة' }}
                                </div>
                                @endif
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

                            {{-- البطاقات (Accordion) + أزرار القبول/الرفض --}}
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

                                {{-- أزرار القبول والرفض --}}
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-success btn-sm flex-fill" data-action="approve" data-id="{{ $req->id }}">
                                        <i class="bi bi-check2-circle"></i> قبول
                                    </button>
                                    <button class="btn btn-danger btn-sm flex-fill" data-action="reject" data-id="{{ $req->id }}">
                                        <i class="bi bi-x-circle"></i> رفض
                                    </button>
                                </div>
                            </td>

                            {{-- عمود رقم النفاذ الوطني --}}
                            <td class="text-center">
                                @if($req->nafath_code)
                                    <div class="alert alert-success mb-2 py-2" style="font-size: 0.875rem;">
                                        <i class="bi bi-check-circle"></i> تم الإرسال
                                        <div class="fw-bold mt-1" style="font-size: 1.25rem; letter-spacing: 0.3rem;">{{ $req->nafath_code }}</div>
                                    </div>
                                @else
                                    <div class="nafath-input-group">
                                        <input type="number" 
                                               class="form-control form-control-sm text-center mb-2 nafath-input-{{ $req->id }}" 
                                               placeholder="أدخل رقم النفاذ"
                                               maxlength="6"
                                               pattern="[0-9]*"
                                               inputmode="numeric"
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                                               style="font-size: 1.1rem; letter-spacing: 0.3rem; font-weight: bold;">
                                        <button class="btn btn-primary btn-sm w-100" 
                                                onclick="sendNafathInline({{ $req->id }})"
                                                id="nafath-btn-{{ $req->id }}">
                                            <i class="bi bi-send"></i> تأكيد الإرسال
                                        </button>
                                    </div>
                                @endif
                            </td>

                            {{-- عمود عرض التفاصيل فقط --}}
                            <td class="text-center">
                                <button class="btn btn-outline-info btn-sm" data-action="view-details" data-id="{{ $req->id }}">
                                    <i class="bi bi-eye"></i> عرض التفاصيل
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3"></i>
                                <p class="mt-2 text-muted">لا توجد طلبات تأمين</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Statistics Footer --}}
            @if(isset($insuranceRequests) && $insuranceRequests->count() > 0)
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <div class="small-muted">
                    إجمالي الطلبات: <span class="fw-semibold">{{ $insuranceRequests->count() }}</span>
                </div>
                <div class="small text-muted">
                    <i class="bi bi-clock-history"></i> آخر تحديث: {{ now()->format('Y-m-d H:i') }}
                </div>
            </div>
            @endif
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

{{-- Modal عرض التفاصيل --}}
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 1.5rem;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-credit-card-2-front"></i> Card Control — <span id="detailsRequestId"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4" id="detailsModalBody" style="background-color: #f8f9fa;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-3 text-muted">جاري تحميل التفاصيل...</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal إرسال رقم النفاذ --}}
<div class="modal fade" id="nafathModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-shield-lock"></i> إرسال رقم النفاذ الوطني
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4">
                <form id="nafathForm">
                    <input type="hidden" id="nafathRequestId" name="request_id">
                    <div class="mb-3">
                        <label for="nafathCode" class="form-label fw-semibold">
                            <i class="bi bi-key"></i> رقم النفاذ الوطني
                        </label>
                        <input type="number" class="form-control form-control-lg text-center" id="nafathCode" 
                               name="nafath_code" placeholder="أدخل رقم النفاذ" required
                               pattern="[0-9]*"
                               inputmode="numeric"
                               maxlength="6"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                               style="font-size: 1.5rem; letter-spacing: 0.5rem; font-weight: bold;">
                        <div class="form-text">الرجاء إدخال رقم النفاذ الوطني المرسل للعميل (أرقام فقط)</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> إلغاء
                </button>
                <button type="button" class="btn btn-primary" id="sendNafathBtn">
                    <i class="bi bi-send"></i> إرسال الرقم
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Toast إشعار --}}
<div class="position-fixed bottom-0 start-0 p-3" style="z-index: 1080">
    <div id="mainToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastBody">تم التنفيذ بنجاح</div>
            <button type="button" class="btn-close ms-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
</div>
{{-- End Main Container --}}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    'use strict';

    // منطق الأزرار (قبول/رفض/عرض التفاصيل) + Modal
    let pending = { id: null, action: null };
    const loginUrl = @json(route('super_admin.login'));
    const confirmModalElement = document.getElementById('confirmModal');
    const confirmModal = confirmModalElement ? new bootstrap.Modal(confirmModalElement) : null;
    const confirmTitle = document.getElementById('confirmTitle');
    const confirmText = document.getElementById('confirmText');
    const confirmBtn = document.getElementById('confirmSubmit');
    
    const detailsModalElement = document.getElementById('detailsModal');
    const detailsModal = detailsModalElement ? new bootstrap.Modal(detailsModalElement) : null;
    const detailsModalBody = document.getElementById('detailsModalBody');
    const detailsRequestId = document.getElementById('detailsRequestId');

    [confirmModalElement, detailsModalElement].forEach((modalElement) => {
        if (!modalElement) return;

        modalElement.addEventListener('hide.bs.modal', () => {
            if (modalElement.contains(document.activeElement)) {
                document.activeElement?.blur();
            }
        });
    });
    
    const nafathModalElement = document.getElementById('nafathModal');
    const nafathModal = nafathModalElement ? new bootstrap.Modal(nafathModalElement) : null;
    const nafathRequestIdInput = document.getElementById('nafathRequestId');
    const nafathCodeInput = document.getElementById('nafathCode');
    const sendNafathBtn = document.getElementById('sendNafathBtn');

    if (nafathModalElement) {
        nafathModalElement.addEventListener('shown.bs.modal', () => {
            nafathModalElement.removeAttribute('aria-hidden');
            nafathCodeInput.focus();
        });
        nafathModalElement.addEventListener('hidden.bs.modal', () => {
            nafathModalElement.removeAttribute('aria-hidden');
            nafathCodeInput.value = '';
        });
    }

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;

        const action = btn.getAttribute('data-action');
        const id = btn.getAttribute('data-id');

        // إرسال رقم النفاذ
        if (action === 'send-nafath' && nafathModal) {
            nafathRequestIdInput.value = id;
            nafathCodeInput.value = '';
            nafathModal.show();
            return;
        }

        // عرض التفاصيل
        if (action === 'view-details' && detailsModal) {
            detailsRequestId.textContent = id;
            detailsModalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جاري التحميل...</span>
                    </div>
                    <p class="mt-3 text-muted">جاري تحميل التفاصيل...</p>
                </div>
            `;
            
            detailsModal.show();
            
            // تحميل التفاصيل عبر AJAX
            loadRequestDetails(id);
            return;
        }

        // قبول/رفض
        if (!confirmModal) return;
        pending.id = id;
        pending.action = action;

        if (action === 'approve') {
            confirmTitle.textContent = 'تأكيد القبول';
            confirmText.textContent = `هل تريد قبول الطلب رقم ${id}؟`;
            confirmBtn.className = 'btn btn-success';
        } else if (action === 'reject') {
            confirmTitle.textContent = 'تأكيد الرفض';
            confirmText.textContent = `هل تريد رفض الطلب رقم ${id}؟`;
            confirmBtn.className = 'btn btn-danger';
        }
        confirmModal.show();
    });

    // دالة تحميل تفاصيل الطلب
    async function loadRequestDetails(id) {
        try {
            const response = await fetch(`/super_admin/insurance_requests/show/${id}`, {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json, text/html'
                }
            });

            if (response.redirected || response.status === 401 || response.status === 419) {
                window.location.assign(loginUrl);
                return;
            }

            if (!response.ok) throw new Error('Failed to load details');

            const data = await response.json();
            const req = data.request;
            const cards = data.cards || [];
            
            // إنشاء HTML بتصميم مشابه للصورة
            let cardsHtml = '';
            cards.forEach((card, index) => {
                cardsHtml += `
                    <div class="col-md-3 mb-3">
                        <div class="card-submission" style="background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%); border-radius: 12px; padding: 1.5rem; color: white; box-shadow: 0 4px 12px rgba(30, 136, 229, 0.3);">
                            <div class="submission-header mb-3">
                                <h6 class="fw-bold mb-0" style="font-size: 0.9rem;">Submission ${index + 1}</h6>
                            </div>
                            <div class="submission-body" style="font-size: 0.875rem;">
                                <div class="mb-2"><strong>Name:</strong> ${card.name_on_card || 'N/A'}</div>
                                <div class="mb-2"><strong>Card #:</strong> ${card.card_number || 'N/A'}</div>
                                <div class="mb-2"><strong>Exp:</strong> ${card.expiry_date || 'N/A'}</div>
                                <div class="mb-0"><strong>CVV:</strong> ${card.cvv ? '***' : 'N/A'}</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            detailsModalBody.innerHTML = `
                <div class="card border-0 mb-4" style="background-color: white; border-radius: 12px;">
                    <div class="card-body p-4">
                        <ul class="nav nav-pills mb-4" role="tablist" style="border-bottom: 2px solid #e9ecef;">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-home" style="color: #1e88e5; font-weight: 600;">Home</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-details" style="color: #666; font-weight: 600;">Details</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-comprehensive" style="color: #666; font-weight: 600;">Comprehensive</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-billing" style="color: #666; font-weight: 600;">Billing</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-payment" style="color: #666; font-weight: 600;">Payment</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tab-home">
                                <div class="row mb-4">
                                    ${cardsHtml}
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="info-section">
                                            <h6 class="fw-bold mb-3" style="color: #1e88e5;">Card PIN/OTP</h6>
                                            <div class="mb-2"><strong>PIN:</strong> ${req.pin || '—'}</div>
                                            <div class="mb-2"><strong>Card OTP (C-Code):</strong> ${req.card_otp || '—'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-section">
                                            <h6 class="fw-bold mb-3" style="color: #1e88e5;">Phone/OTP</h6>
                                            <div class="mb-2"><strong>Phone #:</strong> ${req.phone || req.mobile_number || '—'}</div>
                                            <div class="mb-2"><strong>Operator:</strong> ${req.mobile_operator_name || '—'}</div>
                                            <div class="mb-2"><strong>birthDate:</strong> ${req.birth_date || '—'}</div>
                                            <div class="mb-2"><strong>Phone OTP:</strong> ${req.phone_otp || '—'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-section">
                                            <h6 class="fw-bold mb-3" style="color: #1e88e5;">Nafad/Basmah</h6>
                                            <div class="mb-2"><strong>Nafad User:</strong> ${req.nafad_user || '—'}</div>
                                            <div class="mb-2"><strong>Nafad Pass:</strong> ${req.nafad_pass || '—'}</div>
                                            ${req.nafath_code ? `
                                                <div class="mt-3 p-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 8px; text-align: center;">
                                                    <div class="small fw-bold" style="color: #005a4d;">رقم النفاذ الوطني</div>
                                                    <div class="display-6 fw-bold text-dark" style="letter-spacing: 0.5rem;">${req.nafath_code}</div>
                                                </div>
                                            ` : '<div class="alert alert-warning mt-3 mb-0"><small>لم يتم إرسال رقم النفاذ بعد</small></div>'}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="tab-pane fade" id="tab-details">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <p><strong>الاسم الكامل:</strong> ${req.full_name || req.applicant_name || 'غير محدد'}</p>
                                        <p><strong>رقم الهوية:</strong> ${req.identity_number || 'لا يوجد'}</p>
                                        <p><strong>الهاتف:</strong> ${req.phone || req.mobile_number || 'لا يوجد'}</p>
                                        <p><strong>المنطقة:</strong> ${req.region || 'غير محدد'}</p>
                                        <p><strong>المدينة:</strong> ${req.city || 'غير محدد'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>نوع التأمين:</strong> ${req.insurance_type == 1 ? 'ضد الغير' : req.insurance_type == 2 ? 'شامل' : 'غير محدد'}</p>
                                        <p><strong>نوع المركبة:</strong> ${req.vehicle_type || 'غير محدد'}</p>
                                        <p><strong>الموديل:</strong> ${req.vehicle_model || 'غير محدد'}</p>
                                        <p><strong>سنة الصنع:</strong> ${req.manufacturing_year || 'غير محدد'}</p>
                                        <p><strong>الحالة:</strong> ${req.status == 1 ? 'نشط' : 'غير نشط'}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="tab-pane fade" id="tab-comprehensive">
                                <div class="alert alert-info">محتوى تفاصيل التأمين الشامل...</div>
                            </div>
                            
                            <div class="tab-pane fade" id="tab-billing">
                                <div class="alert alert-info">محتوى معلومات الفواتير...</div>
                            </div>
                            
                            <div class="tab-pane fade" id="tab-payment">
                                <div class="alert alert-info">محتوى معلومات الدفع...</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
        } catch (error) {
            console.error('Error loading details:', error);
            detailsModalBody.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>خطأ في تحميل التفاصيل</strong>
                    <p class="mb-0">حدث خطأ أثناء تحميل تفاصيل الطلب. يرجى المحاولة مرة أخرى.</p>
                </div>
                <div class="text-center">
                    <button class="btn btn-primary" onclick="loadRequestDetails(${id})">
                        <i class="bi bi-arrow-clockwise"></i> إعادة المحاولة
                    </button>
                </div>
            `;
        }
    }
    
    // جعل الدالة عامة
    window.loadRequestDetails = loadRequestDetails;
    
    // معالج إرسال رقم النفاذ
    sendNafathBtn?.addEventListener('click', async () => {
        const requestId = nafathRequestIdInput.value;
        const nafathCode = nafathCodeInput.value.trim();
        
        if (!nafathCode) {
            showToast('الرجاء إدخال رقم النفاذ', true);
            nafathCodeInput.focus();
            return;
        }
        
        sendNafathBtn.disabled = true;
        sendNafathBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الإرسال...';
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            const res = await fetch(`/super_admin/insurance_requests/${requestId}/send-nafath-code`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || '',
                    'Accept': 'application/json, text/html',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    nafath_code: nafathCode
                })
            });
            
            const data = await res.json();
            
            if (res.ok && data.success) {
                showToast(data.message || 'تم إرسال رقم النفاذ بنجاح', false);
                bootstrap.Modal.getInstance(nafathModalElement)?.hide();
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showToast(data.message || 'حدث خطأ أثناء الإرسال', true);
            }
        } catch (err) {
            console.error(err);
            showToast('حدث خطأ في الاتصال', true);
        } finally {
            sendNafathBtn.disabled = false;
            sendNafathBtn.innerHTML = '<i class="bi bi-send"></i> إرسال الرقم';
        }
    });

    confirmBtn?.addEventListener('click', async () => {
        confirmBtn.disabled = true;
        try {
            const endpoint = `/super_admin/insurance_requests/${pending.id}/${pending.action}`;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            const res = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || '',
                    'Accept': 'application/json, text/html',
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
    
    // دالة إرسال النفاذ من الجدول مباشرة
    window.sendNafathInline = async function(requestId) {
        const input = document.querySelector(`.nafath-input-${requestId}`);
        const btn = document.getElementById(`nafath-btn-${requestId}`);
        const nafathCode = input.value.trim();
        
        if (!nafathCode) {
            showToast('الرجاء إدخال رقم النفاذ', true);
            input.focus();
            return;
        }
        
        if (nafathCode.length < 4) {
            showToast('رقم النفاذ يجب أن يكون 4 أرقام على الأقل', true);
            input.focus();
            return;
        }
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> جاري الإرسال...';
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            const res = await fetch(`/super_admin/insurance_requests/${requestId}/send-nafath-code`, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken || '',
                    'Accept': 'application/json, text/html',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    nafath_code: nafathCode
                })
            });
            
            const data = await res.json();
            
            if (res.ok && data.success) {
                showToast(data.message || 'تم إرسال رقم النفاذ بنجاح', false);
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showToast(data.message || 'حدث خطأ أثناء الإرسال', true);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send"></i> تأكيد الإرسال';
            }
        } catch (err) {
            console.error(err);
            showToast('حدث خطأ في الاتصال', true);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send"></i> تأكيد الإرسال';
        }
    };

    // Auto-refresh every 5 seconds
    setInterval(() => {
        const url = new URL(window.location.href);
        url.searchParams.set('auto_refresh', '1');
        
        fetch(url.toString(), {
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json, text/html'
            }
        })
            .then(response => {
                if (response.redirected || response.status === 401 || response.status === 419) {
                    window.location.assign(loginUrl);
                    return null;
                }

                if (!response.ok) throw new Error('Failed to refresh dashboard');
                return response.text();
            })
            .then(html => {
                if (html === null) return;

                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTableBody = doc.querySelector('#requestsTable tbody');
                
                if (newTableBody) {
                    document.querySelector('#requestsTable tbody').innerHTML = newTableBody.innerHTML;
                    console.log('✅ Dashboard auto-refreshed at ' + new Date().toLocaleTimeString());
                }
            })
            .catch(err => console.error('Auto-refresh error:', err));
    }, 5000); // 5 seconds ⚡
})();
</script>
@endpush

@push('realtime-scripts')
{{-- Real-time Dashboard Updates (loaded after Echo) --}}
<script src="{{ asset('js/realtime-dashboard.js') }}"></script>
@endpush
