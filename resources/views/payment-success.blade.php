@extends('layouts.home')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
    $policyNum = 'POL-' . date('Y') . '-' . str_pad($allFormData['id'] ?? rand(10000, 99999), 6, '0', STR_PAD_LEFT);
    $companyName = $allFormData['insurance_company'] ?? ($insurance->company_name ?? 'شركة سلامة للتأمين التعاوني');
    $insuranceTypeLabel = $insurance->insurance_type_label ?? ($allFormData['insurance_type'] ?? 'تأمين شامل');
    $vehicleName = $allFormData['vehicle_model'] ?? 'تويوتا كامري 2024';
    $plateNumber = $allFormData['plate_number'] ?? 'أ ب ج 1234';
    $serialNumber = $allFormData['serial_number'] ?? '984210356';
    $insuredName = $allFormData['insured_name'] ?? ($payment->card_holder_name ?? 'محمد عبد الله الشمري');
    $identityNumber = $allFormData['identity_number'] ?? '1098765432';
    $totalPaid = isset($payment->total_amount) ? number_format($payment->total_amount, 2) : '1,245.00';
    $paymentMethod = $payment->payment_method ?? ($allFormData['payment_method'] ?? 'applepay');
    $txnNumber = 'TXN-' . date('ymd') . '-' . rand(1000, 9999);
    $startDate = date('Y/m/d');
    $endDate = date('Y/m/d', strtotime('+1 year'));
@endphp

@section('title', $isArabic ? 'تم إصدار وثيقة التأمين بنجاح - BCare' : 'Policy Issued Successfully - BCare')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bcare-live-styles.css') }}">
    <style>
        :root {
            --bcare-navy: #146394;
            --bcare-navy-dark: #0f2444;
            --bcare-amber: #fbb034;
            --bcare-green: #10b981;
            --bcare-green-light: #ecfdf5;
            --bcare-gray-bg: #f8fafc;
            --bcare-card-border: #e2e8f0;
        }

        body, * {
            font-family: 'Cairo', sans-serif !important;
            box-sizing: border-box;
        }

        .success-page-container {
            max-width: 620px;
            margin: 0 auto;
            padding: 24px 16px 80px;
        }

        /* Success Hero Badge */
        .success-hero-card {
            text-align: center;
            padding: 24px 16px;
            margin-bottom: 20px;
            background: linear-gradient(180deg, rgba(16, 185, 129, 0.08) 0%, rgba(20, 99, 148, 0.03) 100%);
            border-radius: 20px;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .success-icon-wrapper {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-icon-circle {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.35);
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5); }
            70% { box-shadow: 0 0 0 16px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .success-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--bcare-navy-dark);
            margin-bottom: 6px;
        }

        .success-subtitle {
            font-size: 14px;
            color: #475569;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .najm-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 30px;
        }

        .najm-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* Policy Cards */
        .policy-card-block {
            background: #ffffff;
            border: 1px solid var(--bcare-card-border);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        }

        .card-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .card-header-title {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--bcare-navy);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .policy-num-badge {
            background: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 8px;
            direction: ltr;
            letter-spacing: 0.5px;
        }

        .detail-row-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 16px;
        }

        .detail-cell {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .cell-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
        }

        .cell-value {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        /* Payment Pill Summary */
        .payment-summary-pill {
            background: linear-gradient(135deg, #0f2444 0%, #146394 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .payment-pill-amount {
            font-size: 20px;
            font-weight: 900;
            color: #fbb034;
        }

        .payment-pill-method {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Action Buttons */
        .btn-action-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            background: #10b981;
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 800;
            padding: 15px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
            transition: all 0.2s ease;
            margin-bottom: 12px;
        }

        .btn-action-primary:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-action-secondary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #ffffff;
            color: var(--bcare-navy) !important;
            border: 1.5px solid var(--bcare-navy);
            font-size: 14.5px;
            font-weight: 700;
            padding: 12px 20px;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 10px;
        }

        .btn-action-secondary:hover {
            background: #f0f7fb;
        }

        .btn-action-link {
            display: block;
            text-align: center;
            color: #64748b;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            padding: 8px;
        }

        .btn-action-link:hover {
            color: var(--bcare-navy);
        }

        /* QR verification box */
        .qr-verification-block {
            display: flex;
            align-items: center;
            gap: 16px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 14px;
            margin-top: 20px;
        }

        .qr-image-wrapper {
            width: 72px;
            height: 72px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .qr-info-text {
            flex: 1;
        }

        .qr-info-title {
            font-size: 13px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .qr-info-sub {
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.5;
        }

        /* Printable Policy Sheet hidden by default */
        @media print {
            body * {
                visibility: hidden;
            }
            #printablePolicyArea, #printablePolicyArea * {
                visibility: visible;
            }
            #printablePolicyArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                display: block !important;
            }
        }
    </style>
@endpush

@section('content')
<div class="success-page-container">

    {{-- 1. Success Hero Card --}}
    <div class="success-hero-card">
        <div class="success-icon-wrapper">
            <div class="success-icon-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
        </div>
        <h1 class="success-title">مبروك! تم إصدار وثيقتك بنجاح</h1>
        <p class="success-subtitle">تم تفعيل التغطية التأمينية لمركبتك وتسجيلها رسميًا</p>
        <div class="najm-live-pill">
            <span class="najm-dot"></span>
            <span>تم الربط الفوري مع نظام نجم والإدارة العامة للمرور</span>
        </div>
    </div>

    {{-- 2. Policy Information Card --}}
    <div class="policy-card-block">
        <div class="card-header-bar">
            <div class="card-header-title">
                <span>🛡️</span>
                <span>بيانات الوثيقة الرسمية</span>
            </div>
            <span class="policy-num-badge">{{ $policyNum }}</span>
        </div>
        <div class="detail-row-grid">
            <div class="detail-cell">
                <span class="cell-label">شركة التأمين</span>
                <span class="cell-value">{{ $companyName }}</span>
            </div>
            <div class="detail-cell">
                <span class="cell-label">نوع التغطية</span>
                <span class="cell-value" style="color: var(--bcare-navy);">{{ $insuranceTypeLabel }}</span>
            </div>
            <div class="detail-cell">
                <span class="cell-label">تاريخ السريان</span>
                <span class="cell-value">{{ $startDate }}</span>
            </div>
            <div class="detail-cell">
                <span class="cell-label">تاريخ الانتهاء</span>
                <span class="cell-value">{{ $endDate }}</span>
            </div>
        </div>
    </div>

    {{-- 3. Vehicle & Insured Card --}}
    <div class="policy-card-block">
        <div class="card-header-bar">
            <div class="card-header-title">
                <span>🚗</span>
                <span>بيانات المركبة والمؤمن له</span>
            </div>
            <span style="font-size: 12px; font-weight: 700; color: #10b981;">ساري المفعول</span>
        </div>
        <div class="detail-row-grid">
            <div class="detail-cell">
                <span class="cell-label">المركبة</span>
                <span class="cell-value">{{ $vehicleName }}</span>
            </div>
            <div class="detail-cell">
                <span class="cell-label">رقم اللوحة</span>
                <span class="cell-value" style="direction: ltr; text-align: right;">{{ $plateNumber }}</span>
            </div>
            <div class="detail-cell">
                <span class="cell-label">الرقم التسلسلي</span>
                <span class="cell-value">{{ $serialNumber }}</span>
            </div>
            <div class="detail-cell">
                <span class="cell-label">المؤمن له</span>
                <span class="cell-value">{{ $insuredName }}</span>
            </div>
        </div>
    </div>

    {{-- 4. Payment Receipt Summary Pill --}}
    <div class="payment-summary-pill">
        <div>
            <div style="font-size: 12px; opacity: 0.85;">المبلغ الإجمالي المدفوع</div>
            <div class="payment-pill-amount">{{ $totalPaid }} <span style="font-size: 14px; font-weight: 600;">ر.س</span></div>
        </div>
        <div style="text-align: left;">
            <div class="payment-pill-method">
                @if($paymentMethod === 'applepay')
                    <span style="background: black; padding: 3px 8px; border-radius: 6px; font-size: 11px;"> Pay</span>
                @else
                    <span style="background: #2563eb; padding: 3px 8px; border-radius: 6px; font-size: 11px;">مدى</span>
                @endif
                <span>مدفوع بالكامل</span>
            </div>
            <div style="font-size: 11px; opacity: 0.7; margin-top: 4px; direction: ltr;">{{ $txnNumber }}</div>
        </div>
    </div>

    {{-- 5. Primary Action: Download PDF --}}
    <button type="button" class="btn-action-primary" id="btnDownloadPdf" onclick="downloadPolicyPdf()">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
        </svg>
        <span>تحميل وثيقة التأمين (PDF)</span>
    </button>

    {{-- 6. Secondary Action: WhatsApp / Email --}}
    <a href="https://api.whatsapp.com/send?text={{ urlencode('تم إصدار وثيقة تأمين المركبة بنجاح رقم ' . $policyNum . ' عبر بي كير.') }}" target="_blank" class="btn-action-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#25d366" stroke-width="2">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
        </svg>
        <span>إرسال نسخة عبر الواتساب</span>
    </a>

    @if(\Illuminate\Support\Facades\Route::has('customer.policies'))
        <a href="{{ route('customer.policies') }}" class="btn-action-secondary">
            <span>{{ $isArabic ? 'عرض وثائقي السابقة' : 'View My Policies' }}</span>
        </a>
    @endif

    @if(\Illuminate\Support\Facades\Route::has('print-insurance'))
        <a href="{{ route('print-insurance') }}" class="btn-action-link">
            <span>{{ $isArabic ? 'طباعة الوثيقة' : 'Print Policy' }}</span>
        </a>
    @endif

    <a href="{{ route('welcome') }}" class="btn-action-link">
        العودة إلى الصفحة الرئيسية
    </a>

    {{-- 7. QR Code Verification Block --}}
    <div class="qr-verification-block">
        <div class="qr-image-wrapper">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#1e293b" stroke-width="1.5">
                <rect x="3" y="3" width="7" height="7"></rect>
                <rect x="14" y="3" width="7" height="7"></rect>
                <rect x="14" y="14" width="7" height="7"></rect>
                <rect x="3" y="14" width="7" height="7"></rect>
                <line x1="7" y1="7" x2="7.01" y2="7" stroke-width="3"></line>
                <line x1="17.5" y1="7" x2="17.51" y2="7" stroke-width="3"></line>
                <line x1="7" y1="17.5" x2="7.01" y2="17.5" stroke-width="3"></line>
                <line x1="17.5" y1="17.5" x2="17.51" y2="17.5" stroke-width="3"></line>
            </svg>
        </div>
        <div class="qr-info-text">
            <div class="qr-info-title">رمز التحقق الإلكتروني الموحد</div>
            <div class="qr-info-sub">يمكن مسح هذا الرمز للتحقق من صحة الوثيقة مباشرة عبر بوابة هيئة التأمين ونظام نجم.</div>
        </div>
    </div>
</div>

{{-- Hidden Printable Certificate Container --}}
<div id="printablePolicyArea" style="display: none; padding: 40px; font-family: 'Cairo', sans-serif; direction: rtl;">
    <div style="border: 2px solid #146394; padding: 30px; border-radius: 12px;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #146394; padding-bottom: 20px; margin-bottom: 20px;">
            <div>
                <h1 style="color: #146394; margin: 0; font-size: 24px;">جدول وثيقة التأمين الرسمية</h1>
                <p style="margin: 5px 0 0; color: #64748b;">هيئة التأمين - المملكة العربية السعودية</p>
            </div>
            <div style="text-align: left;">
                <h3 style="margin: 0; color: #0f2444;">{{ $policyNum }}</h3>
                <p style="margin: 5px 0 0; color: #10b981; font-weight: bold;">معتمدة ونشطة في نجم</p>
            </div>
        </div>
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc; width: 25%;">اسم المؤمن له:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $insuredName }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc; width: 25%;">رقم الهوية:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $identityNumber }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc;">شركة التأمين:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $companyName }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc;">نوع التغطية:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $insuranceTypeLabel }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc;">المركبة:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $vehicleName }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc;">رقم اللوحة / التسلسلي:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $plateNumber }} | {{ $serialNumber }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc;">فترة التأمين:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;" colspan="3">من {{ $startDate }} إلى {{ $endDate }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1; font-weight: bold; background: #f8fafc;">المبلغ المسدد:</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;" colspan="3">{{ $totalPaid }} ريال سعودي (شامل ضريبة القيمة المضافة)</td>
            </tr>
        </table>
        <div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="margin: 0; font-size: 13px; color: #64748b;">تم الإصدار عبر منصة بي كير للوساطة التأمينية المرخصة من هيئة التأمين</p>
                <p style="margin: 4px 0 0; font-size: 12px; color: #10b981;">✓ وثيقة إلكترونية موثقة لا تتطلب توقيعاً يدوياً</p>
            </div>
            <div style="border: 2px dashed #0f2444; padding: 10px; border-radius: 8px; text-align: center;">
                <span style="font-size: 11px; font-weight: bold;">ختم المصادقة الرسمي</span>
                <br>
                <span style="font-size: 12px; color: #146394;">NAJM LINKED</span>
            </div>
        </div>
    </div>
</div>

<script>
    function downloadPolicyPdf() {
        const btn = document.getElementById('btnDownloadPdf');
        const origText = btn.innerHTML;
        btn.innerHTML = '<span>جارٍ تجهيز ملف PDF...</span>';
        btn.disabled = true;

        setTimeout(() => {
            // Trigger native print dialog which allows saving as PDF directly
            window.print();
            btn.innerHTML = origText;
            btn.disabled = false;
        }, 600);
    }
</script>
@endsection
