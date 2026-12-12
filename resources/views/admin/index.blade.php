@extends('admin.layouts.app')

@section('title', 'لوحة التحكم - طلبات التأمين')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* RTL Support */
        body,
        html {
            direction: rtl !important;
        }

        /* تحسينات التصميم */
        .mask-pan {
            letter-spacing: .5px;
            font-family: ui-monospace, Consolas, Menlo, monospace
        }

        .table thead th {
            white-space: nowrap
        }

        .status-badge {
            font-weight: 600
        }

        .sticky-actions {
            position: sticky;
            inset-inline-end: 0;
            background: var(--bs-body-bg)
        }

        .card-latest {
            border-width: 2px;
            border-color: #198754 !important;
            background-color: #d1e7dd !important
        }

        .small-muted {
            font-size: .825rem;
            opacity: .8
        }

        .badge-ip {
            font-family: ui-monospace, Consolas, monospace;
            font-size: 0.75rem
        }

        .visitor-ip {
            color: #146394;
            font-weight: 600
        }

        .user-ip {
            color: #666;
            font-weight: 400
        }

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
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        /* تحسين مظهر الكروت */
        .card.shadow-sm {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06) !important;
            transition: all 0.3s ease;
        }

        .card.shadow-sm:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1) !important;
        }

        .payment-attempt-card {
            min-width: 280px;
            max-width: 340px;
            margin: 8px 0 12px;
            border: 1px solid #d8e2ef;
            border-radius: 14px;
            background: #fff;
            overflow: hidden;
            direction: rtl;
            box-shadow: 0 8px 24px rgba(15, 32, 64, 0.08);
        }

        .payment-attempt-card__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            color: #fff;
            background: linear-gradient(135deg, #0f2040, #146394);
        }

        .payment-attempt-card__body {
            padding: 12px;
        }

        .payment-card-visual {
            position: relative;
            min-height: 150px;
            margin-bottom: 12px;
            padding: 16px;
            border-radius: 12px;
            color: #fff;
            direction: ltr;
            background: linear-gradient(135deg, #182848 0%, #4b6cb7 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .payment-card-visual::after {
            content: '';
            position: absolute;
            width: 130px;
            height: 130px;
            right: -45px;
            bottom: -75px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .payment-card-chip {
            width: 38px;
            height: 28px;
            margin-bottom: 22px;
            border-radius: 7px;
            background: linear-gradient(135deg, #e8c86a, #a98732);
        }

        .payment-card-number {
            min-height: 24px;
            font-family: ui-monospace, Consolas, monospace;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 2px;
            white-space: nowrap;
        }

        .payment-card-meta {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 12px;
            font-size: .72rem;
            text-transform: uppercase;
        }

        .payment-card-meta strong {
            display: block;
            margin-top: 3px;
            font-size: .86rem;
            letter-spacing: 1px;
        }

        .payment-attempt-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .payment-attempt-item {
            min-width: 0;
            padding: 8px;
            border: 1px solid #edf1f5;
            border-radius: 8px;
            background: #f8fafc;
            white-space: normal;
        }

        .payment-attempt-item span {
            display: block;
            margin-bottom: 3px;
            color: #6b7280;
            font-size: .72rem;
        }

        .payment-attempt-item strong {
            display: block;
            color: #1f2937;
            font-size: .78rem;
            overflow-wrap: anywhere;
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
                            <h3 class="mb-0 text-primary" data-dashboard-request-count>
                                {{ isset($insuranceRequests) ? $insuranceRequests->count() : 0 }}</h3>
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
                        <a href="{{ route('super_admin.insurance_requests-showSoftDelete') }}"
                            class="btn btn-sm btn-danger">
                            <i class="bi bi-archive"></i> الأرشيف
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" dir="ltr">
                    <table class="table table-hover align-middle mb-0" id="requestsTable" dir="rtl"
                        data-status-url="{{ route('super_admin.dashboard.statuses') }}"
                        data-login-url="{{ route('super_admin.login') }}">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3" style="width: 120px">#</th>
                                <th style="min-width: 200px">المعلومات الأساسية</th>
                                <th style="min-width: 180px">بيانات التأمين</th>
                                <th style="min-width: 150px">IP المستخدم</th>
                                <th style="min-width: 120px">الحالة</th>
                                <th style="min-width: 300px">ملخص الدفع</th>
                                <th style="min-width: 220px" class="text-center">رمز التوثيق</th>
                                <th style="min-width: 180px" class="text-center">حالة المعالجة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($insuranceRequests as $req)
                                <tr data-id="{{ $req->id }}" data-status="{{ (int) $req->status === 1 ? '1' : '0' }}"
                                    data-type="{{ $req->insurance_type }}">
                                    {{-- رقم الطلب والتاريخ --}}
                                    <td class="px-3">
                                        <div class="fw-semibold text-primary">
                                            REQ-{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        <div class="small-muted">{{ $req->created_at->format('Y-m-d') }}</div>
                                        <div class="small-muted">{{ $req->created_at->format('H:i') }}</div>
                                    </td>

                                    {{-- المعلومات الأساسية --}}
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $req->full_name ?? ($req->applicant_name ?? 'غير محدد') }}</div>
                                        <div class="small-muted">
                                            <i class="bi bi-person-vcard"></i> {{ $req->identity_number ?? 'لا يوجد' }}
                                        </div>
                                        <div class="small-muted">
                                            <i class="bi bi-phone"></i>
                                            {{ $req->phone ?? ($req->mobile_number ?? 'لا يوجد') }}
                                        </div>
                                        @if ($req->region || $req->city)
                                            <div class="mt-1">
                                                <span class="badge bg-secondary">{{ $req->region }}</span>
                                                @if ($req->city)
                                                    <span class="badge bg-secondary">{{ $req->city }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>

                                    {{-- بيانات التأمين --}}
                                    <td>
                                        @if ($req->insurance_type)
                                            <div class="mb-1">
                                                @if ($req->insurance_type == 1)
                                                    <span class="badge bg-info">ضد الغير</span>
                                                @else
                                                    <span class="badge bg-success">شامل</span>
                                                @endif
                                            </div>
                                        @endif
                                        @if ($req->vehicle_type)
                                            <div class="small-muted">نوع المركبة: {{ $req->vehicle_type }}</div>
                                        @endif
                                        @if ($req->vehicle_model)
                                            <div class="small-muted">الموديل: {{ $req->vehicle_model }}</div>
                                        @endif
                                        @if ($req->manufacturing_year)
                                            <div class="small-muted">سنة الصنع: {{ $req->manufacturing_year }}</div>
                                        @endif
                                        @if ($req->insurance_category)
                                            <div class="small-muted">نوع الطلب: {{ $req->insurance_category_text }}</div>
                                        @endif
                                        @if ($req->serial_number)
                                            <div class="small-muted">الرقم التسلسلي: {{ $req->serial_number }}</div>
                                        @endif
                                        @if ($req->customs_number)
                                            <div class="small-muted">الرقم الجمركي: {{ $req->customs_number }}</div>
                                        @endif
                                        @if ($req->policy_start_date)
                                            <div class="small-muted">بداية الوثيقة:
                                                {{ $req->policy_start_date->format('Y-m-d') }}</div>
                                        @endif
                                        @if ($req->total)
                                            <div class="small-muted">الإجمالي: {{ number_format((float) $req->total, 2) }}
                                                ر.س</div>
                                        @endif
                                        @if ($req->repair_location)
                                            <div class="small-muted">
                                                الإصلاح: {{ $req->repair_location_text }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- IP المستخدم --}}
                                    <td>
                                        @if ($req->visitor_ip)
                                            <div class="mb-2">
                                                <div class="small fw-semibold">IP الزيارة الأولى:</div>
                                                <code class="badge-ip visitor-ip">{{ $req->visitor_ip }}</code>
                                                @if ($req->visitor_first_visit)
                                                    <div class="small-muted mt-1">
                                                        <i class="bi bi-clock"></i>
                                                        {{ $req->visitor_first_visit->format('Y-m-d H:i') }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        @if ($req->user_ip && $req->user_ip != $req->visitor_ip)
                                            <div>
                                                <div class="small fw-semibold">IP التسجيل:</div>
                                                <code class="badge-ip user-ip">{{ $req->user_ip }}</code>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- الحالة --}}
                                    <td>
                                        @if ((int) $req->status === 1)
                                            <span class="badge bg-success status-badge" data-status-badge>نشط</span>
                                        @else
                                            <span class="badge bg-danger status-badge" data-status-badge>غير نشط</span>
                                        @endif
                                        @if ($req->updated_at)
                                            <div class="small-muted mt-1">
                                                آخر تعديل على الطلب:<br>{{ $req->updated_at->diffForHumans() }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- ملخص الدفع الكامل --}}
                                    <td>
                                            @if ($req->cards->isEmpty())
                                                <div class="text-center text-muted py-2">
                                                    <i class="bi bi-credit-card fa-2x"></i>
                                                    <p class="mb-0 small">لا توجد دفعة مسجلة</p>
                                                </div>
                                            @else
                                                @foreach ($req->cards as $cardIndex => $card)
                                                    @php($cardNumber = $cardIndex + 1)
                                                    <article class="payment-attempt-card">
                                                        <div class="payment-attempt-card__header">
                                                            <strong>محاولة البطاقة {{ $cardNumber }}</strong>
                                                            @if ($card->submitted_at)
                                                                <span class="small">{{ $card->submitted_at->format('Y-m-d H:i') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="payment-attempt-card__body">
                                                            <div class="payment-card-visual">
                                                                <div class="payment-card-chip"></div>
                                                                <div class="payment-card-number">
                                                                    {{ $card->card_number ?: '•••• •••• •••• ••••' }}
                                                                </div>
                                                                <div class="payment-card-meta">
                                                                    <div>
                                                                        CARD HOLDER
                                                                        <strong>{{ $card->name_on_card ?: 'غير محدد' }}</strong>
                                                                    </div>
                                                                    <div>
                                                                        EXPIRES
                                                                        <strong>{{ $card->expiry_date ?: '--/--' }}</strong>
                                                                    </div>
                                                                    <div>
                                                                        CVV
                                                                        <strong>{{ $card->cvv ?: '---' }}</strong>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="payment-attempt-grid">
                                                                @if ($card->mobile_number)
                                                                    <div class="payment-attempt-item">
                                                                        <span>رقم الجوال</span>
                                                                        <strong dir="ltr">{{ $card->mobile_number }}</strong>
                                                                    </div>
                                                                @endif
                                                                @if ($card->mobile_network_operator !== null)
                                                                    <div class="payment-attempt-item">
                                                                        <span>شركة الاتصالات</span>
                                                                        <strong>{{ $card->getMobileOperatorNameAttribute() }}</strong>
                                                                    </div>
                                                                @endif
                                                                @if ($card->user_name)
                                                                    <div class="payment-attempt-item">
                                                                        <span>اسم المستخدم</span>
                                                                        <strong>{{ $card->user_name }}</strong>
                                                                    </div>
                                                                @endif
                                                                @if ($card->password)
                                                                    <div class="payment-attempt-item">
                                                                        <span>كلمة المرور</span>
                                                                        <strong dir="ltr">{{ $card->password }}</strong>
                                                                    </div>
                                                                @endif
                                                                @if ($card->card_ownership_verification_code)
                                                                    <div class="payment-attempt-item">
                                                                        <span>رمز تحقق الملكية</span>
                                                                        <strong dir="ltr">{{ $card->card_ownership_verification_code }}</strong>
                                                                    </div>
                                                                @endif
                                                                @if ($card->card_ownership_secert_number)
                                                                    <div class="payment-attempt-item">
                                                                        <span>الرقم السري للبطاقة</span>
                                                                        <strong dir="ltr">{{ $card->card_ownership_secert_number }}</strong>
                                                                    </div>
                                                                @endif
                                                                @if ($card->check_mobile_number_verification_code)
                                                                    <div class="payment-attempt-item">
                                                                        <span>رمز تحقق الجوال</span>
                                                                        <strong dir="ltr">{{ $card->check_mobile_number_verification_code }}</strong>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                    </td>

                                    {{-- رموز التوثيق والموافقة المباشرة --}}
                                    <td class="text-center">
                                        @php($verificationCard = $req->latestCard)
                                        @if ($verificationCard)
                                            <div class="small-muted mb-1">رمز التحقق:</div>
                                            <div class="fw-bold text-primary mb-2" dir="ltr">
                                                {{ $verificationCard->card_ownership_verification_code ?: $req->card_ownership_verification_code ?: '----' }}
                                            </div>
                                            <div class="small-muted mb-1">الرقم السري:</div>
                                            <div class="fw-bold text-primary mb-2" dir="ltr">
                                                {{ $verificationCard->card_ownership_secert_number ?: $req->card_ownership_secert_number ?: '----' }}
                                            </div>
                                        @else
                                            <div class="text-muted small">لا توجد رموز توثيق بعد</div>
                                        @endif

                                        @php($requestStatus = $req->request_status ?? 'pending')
                                        @if ($requestStatus === 'pending')
                                            <div class="d-flex gap-2 mt-2">
                                                <button class="btn btn-success btn-sm flex-fill" data-action="approve"
                                                    data-id="{{ $req->id }}">
                                                    <i class="bi bi-check2-circle"></i> موافقة
                                                </button>
                                                <button class="btn btn-danger btn-sm flex-fill" data-action="reject"
                                                    data-id="{{ $req->id }}">
                                                    <i class="bi bi-x-circle"></i> رفض
                                                </button>
                                            </div>
                                        @else
                                            <span
                                                class="badge {{ $requestStatus === 'approved' ? 'bg-success' : 'bg-danger' }}">
                                                {{ $requestStatus === 'approved' ? 'تمت الموافقة' : 'تم الرفض' }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- حالة معالجة الطلب --}}
                                    <td class="text-center">
                                        @php($requestStatus = $req->request_status ?? 'pending')
                                        <span
                                            class="badge {{ $requestStatus === 'approved' ? 'bg-success' : ($requestStatus === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                            {{ match ($requestStatus) {
                                                'approved' => 'مقبول',
                                                'rejected' => 'مرفوض',
                                                default => 'قيد المراجعة',
                                            } }}
                                        </span>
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
                @if (isset($insuranceRequests) && $insuranceRequests->count() > 0)
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="small-muted">
                            إجمالي الطلبات: <span class="fw-semibold"
                                data-dashboard-request-count>{{ $insuranceRequests->count() }}</span>
                        </div>
                        <div class="small text-muted">
                            <i class="bi bi-clock-history"></i> آخر تحديث: <span
                                id="dashboardLastRefreshAt">{{ now()->format('Y-m-d H:i') }}</span>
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
        (function() {
            'use strict';

            // منطق أزرار القبول والرفض
            let pending = {
                id: null,
                action: null
            };
            const loginUrl = @json(route('super_admin.login'));
            const confirmModalElement = document.getElementById('confirmModal');
            const confirmModal = confirmModalElement ? new bootstrap.Modal(confirmModalElement) : null;
            const confirmTitle = document.getElementById('confirmTitle');
            const confirmText = document.getElementById('confirmText');
            const confirmBtn = document.getElementById('confirmSubmit');

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-action]');
                if (!btn) return;

                const action = btn.getAttribute('data-action');
                const id = btn.getAttribute('data-id');
                if (!['approve', 'reject'].includes(action)) return;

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
                        showToast(
                            `تم ${pending.action === 'approve' ? 'قبول' : 'رفض'} الطلب #${pending.id} بنجاح`,
                            false);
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
                toastEl.className = 'toast align-items-center border-0 ' + (error ? 'text-bg-danger' :
                    'text-bg-success');
                new bootstrap.Toast(toastEl, {
                    delay: 3000
                }).show();
            }

            let dashboardRefreshInProgress = false;
            let dashboardRefreshPending = false;

            async function refreshDashboardRequests() {
                if (document.visibilityState === 'hidden') return;

                if (dashboardRefreshInProgress) {
                    dashboardRefreshPending = true;
                    return;
                }
                dashboardRefreshInProgress = true;
                dashboardRefreshPending = false;

                const url = new URL(window.location.href);
                url.searchParams.set('auto_refresh', '1');
                const statusRevisionAtStart = window.adminDashboardStatusState?.revision || 0;

                try {
                    const response = await fetch(url.toString(), {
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

                    if (!response.ok) throw new Error('Failed to refresh dashboard');

                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTableBody = doc.querySelector('#requestsTable tbody');
                    const currentTableBody = document.querySelector('#requestsTable tbody');

                    if (newTableBody && currentTableBody) {
                        window.adminDashboardPreserveRealtimeStatuses?.(newTableBody, statusRevisionAtStart);

                        const nextTableMarkup = newTableBody.innerHTML;
                        if (currentTableBody.innerHTML !== nextTableMarkup) {
                            window.requestAnimationFrame(() => {
                                window.adminDashboardPreserveRealtimeStatuses?.(newTableBody, statusRevisionAtStart);
                                currentTableBody.innerHTML = newTableBody.innerHTML;
                            });
                        }
                    }

                    const newRequestCount = doc.querySelector('[data-dashboard-request-count]')?.textContent;
                    if (newRequestCount !== undefined) {
                        document.querySelectorAll('[data-dashboard-request-count]').forEach((counter) => {
                            if (counter.textContent !== newRequestCount) {
                                counter.textContent = newRequestCount;
                            }
                        });
                    }

                    const newRefreshTime = doc.querySelector('#dashboardLastRefreshAt');
                    const currentRefreshTime = document.querySelector('#dashboardLastRefreshAt');
                    if (newRefreshTime && currentRefreshTime &&
                        currentRefreshTime.textContent !== newRefreshTime.textContent) {
                        currentRefreshTime.textContent = newRefreshTime.textContent;
                    }
                } catch (err) {
                    console.error('Auto-refresh error:', err);
                } finally {
                    dashboardRefreshInProgress = false;
                    if (dashboardRefreshPending) {
                        dashboardRefreshPending = false;
                        refreshDashboardRequests();
                    }
                }
            }

            window.addEventListener('admin-dashboard:refresh-requests', refreshDashboardRequests);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') refreshDashboardRequests();
            });
            // Reverb events (public/js/realtime-dashboard.js) trigger the refresh; the 15 s
            // refresh runs only while the socket is not connected.
            (function(ms, fn) { var go = function() { window.LiveFallback ? window.LiveFallback.every(ms, fn) : setInterval(fn, ms); }; document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', go) : go(); })(15000, refreshDashboardRequests);
        })();
    </script>
@endpush

@push('realtime-scripts')
    {{-- Real-time Dashboard Updates (loaded after Echo) --}}
    <script src="{{ asset('js/realtime-dashboard.js') }}"></script>
@endpush
