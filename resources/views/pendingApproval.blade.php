@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'قيد المراجعة والانتظار - BCare Insurance' : 'Pending Review - BCare Insurance')

@section('content')
<x-sweet-alerts />

<div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 15px; background: #f8fafc;">
    <div style="background: #ffffff; border-radius: 24px; max-width: 540px; width: 100%; padding: 45px 35px; text-align: center; box-shadow: 0 20px 45px -10px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
        <div id="pendingSpinnerBlock">
            <div style="position: relative; width: 90px; height: 90px; margin: 0 auto 28px;">
                <div style="width: 90px; height: 90px; border: 4px solid #e0f2fe; border-top-color: #0284c7; border-radius: 50%; animation: pendingSpin 1s linear infinite;"></div>
                <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                    💳
                </div>
            </div>

            <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 12px;">جاري مراجعة وتأكيد عملية الدفع...</h2>
            <p style="font-size: 14.5px; color: #64748b; line-height: 1.7; margin-bottom: 25px;">
                يرجى الانتظار، جاري التحقق من صحة بيانات البطاقة والعملية المصرفية من قبل الإدارة لاستكمال الطلب.
            </p>

            <div style="background: #f1f5f9; border-radius: 14px; padding: 14px 18px; display: flex; align-items: center; gap: 12px; font-size: 13px; color: #475569; text-align: right; margin-bottom: 10px;">
                <span style="font-size: 18px;">⏳</span>
                <span>تنبيه: يُرجى عدم تحديث أو إغلاق هذه الصفحة لتجنب إلغاء العملية.</span>
            </div>
        </div>

        <div id="pendingSuccessBlock" style="display: none;">
            <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; color: #16a34a; font-size: 40px;">
                ✓
            </div>
            <h2 style="font-size: 22px; font-weight: 800; color: #166534; margin-bottom: 10px;">تمت الموافقة بنجاح!</h2>
            <p style="font-size: 14.5px; color: #64748b; line-height: 1.7;">جاري تحويلك تلقائياً لصفحة إدخال رمز توثيق الدفع...</p>
        </div>
    </div>
</div>

<style>
@keyframes pendingSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusUrl = @json(isset($allFormData['id']) ? route('check-approval-status', ['id' => $allFormData['id']]) : null);
    const approvedUrl = @json(route('cardOwnership'));
    const rejectedUrl = @json(route('paymentForm'));
    if (!statusUrl) return;

    async function pollApprovalStatus() {
        try {
            const response = await fetch(statusUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                cache: 'no-store'
            });
            if (!response.ok) return;

            const data = await response.json();
            if (data.status === 'approved' || data.approved === true) {
                window.clearInterval(pollInterval);
                document.getElementById('pendingSpinnerBlock').style.display = 'none';
                document.getElementById('pendingSuccessBlock').style.display = 'block';
                window.setTimeout(() => {
                    window.location.assign(data.redirect_url || data.next_page || approvedUrl);
                }, 1000);
            } else if (data.status === 'rejected') {
                window.clearInterval(pollInterval);
                Swal.fire({
                    icon: 'error',
                    title: 'تم رفض العملية',
                    text: data.rejection_reason || data.message || 'تم رفض بيانات البطاقة، يرجى إدخال بيانات صحيحة والمحاولة مجدداً.',
                    confirmButtonText: 'العودة لنموذج الدفع',
                    confirmButtonColor: '#ef4444'
                }).then(() => {
                    window.location.assign(data.redirect_url || data.next_page || rejectedUrl);
                });
            }
        } catch (error) {
            console.error('Polling error:', error);
        }
    }

    const pollInterval = window.setInterval(pollApprovalStatus, 2000);
    pollApprovalStatus();
});
</script>
@endpush
