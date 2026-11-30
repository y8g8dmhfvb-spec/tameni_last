@extends('layouts.home')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
    $companyName = $allFormData['insurance_company'] ?? ($insurance->company_name ?? 'شركة سلامة للتأمين التعاوني');
    $insuranceTypeLabel = $insurance->insurance_type_label ?? ($allFormData['insurance_type'] ?? 'تأمين شامل');
    $totalAmount = isset($payment->total_amount) ? number_format($payment->total_amount, 2) : '1,245.00';
@endphp

@section('title', $isArabic ? 'فشلت عملية الدفع - BCare' : 'Payment Failed - BCare')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bcare-live-styles.css') }}">
    <style>
        :root {
            --bcare-navy: #146394;
            --bcare-navy-dark: #0f2444;
            --bcare-amber: #fbb034;
            --bcare-red: #ef4444;
        }

        body, * {
            font-family: 'Cairo', sans-serif !important;
            box-sizing: border-box;
        }

        .failed-page-container {
            max-width: 580px;
            margin: 0 auto;
            padding: 24px 16px 80px;
        }

        .failed-hero-card {
            text-align: center;
            padding: 24px 16px;
            margin-bottom: 20px;
            background: linear-gradient(180deg, rgba(239, 68, 68, 0.08) 0%, rgba(20, 99, 148, 0.02) 100%);
            border-radius: 20px;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .failed-icon-circle {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            margin: 0 auto 16px;
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.35);
        }

        .failed-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--bcare-navy-dark);
            margin-bottom: 6px;
        }

        .failed-subtitle {
            font-size: 14px;
            color: #dc2626;
            margin-bottom: 14px;
            font-weight: 600;
            line-height: 1.5;
        }

        .error-reason-box {
            background: #ffffff;
            border-right: 4px solid #ef4444;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            color: #475569;
            text-align: right;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        .summary-card-block {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 20px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #f1f5f9;
            font-size: 13.5px;
        }

        .summary-row:last-child {
            border-bottom: none;
            padding-top: 12px;
            font-weight: 800;
            font-size: 15px;
        }

        .btn-retry-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            background: #fbb034;
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 800;
            padding: 15px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(251, 176, 52, 0.35);
            transition: all 0.2s ease;
            margin-bottom: 12px;
        }

        .btn-retry-primary:hover {
            background: #e59e2b;
            transform: translateY(-2px);
        }

        .btn-retry-secondary {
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

        .btn-retry-secondary:hover {
            background: #f0f7fb;
        }

        .btn-support-link {
            display: block;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-top: 14px;
        }
    </style>
@endpush

@section('content')
<div class="failed-page-container">

    {{-- 1. Failed Hero Card --}}
    <div class="failed-hero-card">
        <div class="failed-icon-circle">
            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </div>
        <h1 class="failed-title">تعذر إتمام عملية الدفع</h1>
        <p class="failed-subtitle">تم رفض العملية من قبل البنك المصدر للبطاقة</p>
        
        <div class="error-reason-box">
            <strong>السبب المحتمل:</strong>
            رمز الخطأ (05) - قد يكون الرصيد غير كافٍ، أو أن خاصية الشراء عبر الإنترنت غير مفعلة للبطاقة من خلال تطبيق البنك الخاص بك.
        </div>
    </div>

    {{-- 2. Attempt Summary --}}
    <div class="summary-card-block">
        <div class="summary-row">
            <span style="color: #64748b;">شركة التأمين:</span>
            <span style="font-weight: 700; color: #1e293b;">{{ $companyName }}</span>
        </div>
        <div class="summary-row">
            <span style="color: #64748b;">نوع التغطية:</span>
            <span style="font-weight: 700; color: var(--bcare-navy);">{{ $insuranceTypeLabel }}</span>
        </div>
        <div class="summary-row">
            <span style="color: #64748b;">المبلغ المطلوب سداده:</span>
            <span style="color: var(--bcare-navy); font-size: 16px;">{{ $totalAmount }} ريال</span>
        </div>
    </div>

    {{-- 3. Action Buttons --}}
    <a href="{{ route('paymentForm') }}" class="btn-retry-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="1 4 1 10 7 10"></polyline>
            <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
        </svg>
        <span>إعادة المحاولة ببطاقة أخرى</span>
    </a>

    <a href="{{ route('insuranceType') }}" class="btn-retry-secondary">
        <span>تغيير شركة التأمين أو الباقة</span>
    </a>

    <a href="https://api.whatsapp.com/send?phone=966920000000&text={{ urlencode('مرحباً، واجهت مشكلة في الدفع عبر بي كير وأحتاج إلى مساعدة.') }}" target="_blank" class="btn-support-link">
        💬 هل تحتاج إلى مساعدة؟ تواصل مع الدعم الفني عبر الواتساب
    </a>
</div>
@endsection
