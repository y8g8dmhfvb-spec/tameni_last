@extends('layouts.payment')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
    $allFormData = session('allFormData', $allFormData ?? []);
    $orderId = data_get($allFormData, 'id', $payment?->id ?? session('pending_approval_request_id', rand(100000, 999999)));
    $companyName = data_get($allFormData, 'insurance_company', $insurance?->company_name ?? ($isArabic ? 'شركة سلامة للتأمين التعاوني' : 'Salama Cooperative Insurance'));
    $insuranceType = data_get($allFormData, 'insurance_type', $insurance?->insurance_type_label ?? ($isArabic ? 'تأمين شامل' : 'Comprehensive Insurance'));
    $totalPrice = data_get($allFormData, 'total_price', data_get($allFormData, 'total', isset($payment->total_amount) ? number_format($payment->total_amount, 2) : '650.00'));
@endphp

@push('styles')
<style>
.payment-processing-wrapper {
    min-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 15px;
    background: #f8fafc;
}
.processing-card {
    background: #ffffff;
    border-radius: 24px;
    max-width: 520px;
    width: 100%;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(20, 99, 148, 0.08);
    border: 1px solid #e2e8f0;
}
.spinner-pulse-ring {
    width: 90px;
    height: 90px;
    margin: 0 auto 25px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}
.pulse-circle {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(20, 99, 148, 0.12);
    animation: ripple 1.8s infinite ease-in-out;
}
.pulse-inner {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: #146394;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    box-shadow: 0 4px 12px rgba(20, 99, 148, 0.3);
    z-index: 2;
}
@keyframes ripple {
    0% { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(1.4); opacity: 0; }
}
.processing-title {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 10px;
}
.processing-desc {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 25px;
    line-height: 1.6;
}
.order-summary-box {
    background: #f1f5f9;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 25px;
    text-align: {{ $isArabic ? 'right' : 'left' }};
}
.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    padding: 6px 0;
    color: #334155;
}
.summary-row.total {
    border-top: 1px dashed #cbd5e1;
    margin-top: 8px;
    padding-top: 10px;
    font-weight: 800;
    color: #146394;
    font-size: 16px;
}
.security-badges {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
    opacity: 0.75;
    font-size: 12px;
    color: #64748b;
}
</style>
@endpush

@section('content')
<div class="payment-processing-wrapper" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="processing-card">
        <div class="spinner-pulse-ring">
            <div class="pulse-circle"></div>
            <div class="pulse-inner">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
        </div>

        <h1 class="processing-title">
            {{ $isArabic ? 'جارٍ معالجة وتأكيد الدفع...' : 'Processing Payment...' }}
        </h1>
        <p class="processing-desc">
            {{ $isArabic 
                ? 'يرجى الانتظار، نحن نتحقق من أمان العملية والتواصل مع البوابة المصرفية المعتمدة.' 
                : 'Please wait while we verify transaction security and contact the payment gateway.' }}
        </p>

        <div class="order-summary-box">
            <div class="summary-row">
                <span>{{ $isArabic ? 'رقم الطلب:' : 'Order ID:' }}</span>
                <strong>#{{ $orderId }}</strong>
            </div>
            <div class="summary-row">
                <span>{{ $isArabic ? 'شركة التأمين:' : 'Insurance Company:' }}</span>
                <span>{{ $companyName }}</span>
            </div>
            <div class="summary-row">
                <span>{{ $isArabic ? 'نوع التغطية:' : 'Coverage:' }}</span>
                <span>{{ $insuranceType }}</span>
            </div>
            <div class="summary-row total">
                <span>{{ $isArabic ? 'المبلغ الإجمالي:' : 'Total Amount:' }}</span>
                <span>{{ $totalPrice }} {{ $isArabic ? 'ريال' : 'SAR' }}</span>
            </div>
        </div>

        <form id="processPaymentForm" method="POST" action="{{ route('processPayment.request') }}">
            @csrf
            <input type="hidden" name="request_id" value="{{ $orderId }}">
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background: #146394; border: none; border-radius: 10px;">
                {{ $isArabic ? 'المتابعة لتفاصيل النتيجة' : 'Proceed to Payment Result' }}
            </button>
        </form>

        <div class="security-badges">
            <span><i class="fa-solid fa-lock text-success"></i> 256-bit SSL</span>
            <span><i class="fa-solid fa-check-circle text-primary"></i> PCI-DSS Compliant</span>
            <span><i class="fa-brands fa-cc-visa"></i> <i class="fa-brands fa-cc-mastercard"></i> mada</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Automatically submit form after 3 seconds to complete verification seamlessly
    setTimeout(function() {
        const form = document.getElementById('processPaymentForm');
        if (form) {
            form.submit();
        }
    }, 3000);
});
</script>
@endpush
