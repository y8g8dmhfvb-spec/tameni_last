@extends('layouts.payment')

@section('content')
<div class="bcare-result-screen-wrapper" dir="rtl">
    <div class="result-mobile-container">
        
        {{-- Top Status Header Card --}}
        <div class="result-status-card status-cancelled">
            <div class="status-icon-circle cancel-pulse">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h1 class="status-main-title" style="color: #92400e;">تم إلغاء عملية الدفع</h1>
            <p class="status-subtitle">
                تم إلغاء عملية الدفع بناءً على طلبك أو بسبب إغلاق نافذة المصادقة. لم يتم خصم أي مبلغ من حسابك أو بطاقتك.
            </p>
            
            <div class="cancellation-badge">
                <span>الحالة: ملغاة من قبل المستخدم</span>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="order-summary-card">
            <div class="summary-head">
                <span class="head-title">بيانات الطلب المحفوظ</span>
                <span class="badge-saved">جاهز للمتابعة</span>
            </div>
            
            <div class="summary-item-row">
                <span class="row-label">شركة التأمين:</span>
                <span class="row-value">{{ $insurance->company_name ?? 'شركة سلامة للتأمين التعاوني' }}</span>
            </div>
            <div class="summary-item-row">
                <span class="row-label">نوع الوثيقة:</span>
                <span class="row-value">{{ ($insurance->type ?? 'tpl') == 'comprehensive' ? 'تأمين شامل' : 'تأمين ضد الغير' }}</span>
            </div>
            <div class="summary-item-row">
                <span class="row-label">قيمة الوثيقة:</span>
                <span class="row-value" style="font-weight: 800; color: #146394;">{{ number_format($insurance->price ?? 850, 2) }} ر.س</span>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="result-actions-column">
            <a href="{{ route('paymentForm') }}" class="btn-action-primary" style="background: #146394;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="1 4 1 10 7 10"></polyline>
                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                </svg>
                <span>إعادة محاولة الدفع الآن</span>
            </a>
            
            <a href="{{ route('insuranceType') }}" class="btn-action-outline">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                <span>العودة لمقارنة عروض الأسعار</span>
            </a>
            
            <a href="https://wa.me/966920000000" target="_blank" class="btn-action-whatsapp">
                <span>💬 المساعدة عبر واتساب بي كير</span>
            </a>
        </div>

        {{-- Support Footer --}}
        <div class="result-help-footer">
            <p>هل واجهتك مشكلة أثناء الدفع؟ فريق خدمة العملاء متاح 24/7 لمساعدتك فوراً عبر الرقم الموحد <strong>920000000</strong></p>
        </div>
    </div>
</div>

<style>
.bcare-result-screen-wrapper {
    min-height: 100vh;
    background: #f8fafc;
    padding: 24px 14px 40px;
    font-family: 'Cairo', sans-serif !important;
}

.result-mobile-container {
    max-width: 460px;
    margin: 0 auto;
}

.result-status-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 28px 18px 22px;
    text-align: center;
    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
    margin-bottom: 16px;
    border: 1px solid #fef3c7;
}

.status-icon-circle {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fef3c7;
}

.status-main-title {
    font-size: 1.35rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.status-subtitle {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.6;
    margin-bottom: 16px;
}

.cancellation-badge {
    display: inline-block;
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 20px;
}

.order-summary-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.02);
}

.summary-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px dashed #e2e8f0;
    padding-bottom: 10px;
    margin-bottom: 12px;
}

.head-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
}

.badge-saved {
    background: #e0f2fe;
    color: #0369a1;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 10px;
}

.summary-item-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    font-size: 13px;
}

.row-label {
    color: #64748b;
}

.row-value {
    color: #1e293b;
    font-weight: 600;
}

.result-actions-column {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
}

.btn-action-primary, .btn-action-outline, .btn-action-whatsapp {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px;
    border-radius: 14px;
    font-size: 14.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: transform 0.15s ease;
}

.btn-action-primary {
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(20, 99, 148, 0.25);
}

.btn-action-outline {
    background: #ffffff;
    color: #146394 !important;
    border: 1px solid #146394;
}

.btn-action-whatsapp {
    background: #25D366;
    color: #ffffff !important;
    font-weight: 700;
}

.result-help-footer {
    text-align: center;
    font-size: 12px;
    color: #94a3b8;
    line-height: 1.5;
}
</style>
@endsection
