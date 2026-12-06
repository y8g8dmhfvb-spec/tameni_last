@extends('layouts.home')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
    $allFormData = session('allFormData', $allFormData ?? []);
    $status = $status ?? session('payment_status', 'unknown');
    if (empty($status)) {
        $status = 'unknown';
    }
    $isSuccess = in_array($status, ['success', 'completed', 'approved']);
    $orderId = data_get($allFormData, 'id', $payment?->id ?? rand(100000, 999999));
    $transactionId = 'TXN-' . date('Ymd') . '-' . rand(1000, 9999);
    $companyName = data_get($allFormData, 'insurance_company', $insurance?->company_name ?? ($isArabic ? 'شركة سلامة للتأمين التعاوني' : 'Salama Cooperative Insurance'));
    $insuranceType = data_get($allFormData, 'insurance_type', $insurance?->insurance_type_label ?? ($isArabic ? 'تأمين شامل' : 'Comprehensive Insurance'));
    $totalPaid = data_get($allFormData, 'total_price', data_get($allFormData, 'total', isset($payment->total_amount) ? number_format($payment->total_amount, 2) : '650.00'));
@endphp

@section('content')
<div class="container py-5 {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            @if($isSuccess)
                {{-- Payment Success Card --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 72px; height: 72px;">
                            <i class="fa-solid fa-check fs-2"></i>
                        </div>
                    </div>

                    <h2 class="fw-bold text-dark mb-2">{{ $isArabic ? 'تمت عملية الدفع بنجاح!' : 'Payment Successful!' }}</h2>
                    <p class="text-muted mb-4">{{ $isArabic ? 'تم تأكيد طلب التأمين وإصدار الفاتورة الإلكترونية الخاصة بك.' : 'Your insurance policy request has been confirmed and the invoice generated.' }}</p>

                    <div class="bg-light rounded-3 p-3 text-start mb-4" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">{{ $isArabic ? 'رقم المعاملة:' : 'Transaction ID:' }}</span>
                            <span class="fw-bold">{{ $transactionId }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">{{ $isArabic ? 'رقم الطلب:' : 'Order ID:' }}</span>
                            <span class="fw-bold">#{{ $orderId }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">{{ $isArabic ? 'شركة التأمين:' : 'Company:' }}</span>
                            <span class="fw-semibold">{{ $companyName }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted">{{ $isArabic ? 'نوع الوثيقة:' : 'Policy Type:' }}</span>
                            <span>{{ $insuranceType }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted fw-bold">{{ $isArabic ? 'المبلغ المدفوع:' : 'Amount Paid:' }}</span>
                            <span class="fw-bold text-success fs-5">{{ $totalPaid }} {{ $isArabic ? 'ريال' : 'SAR' }}</span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        @if(\Illuminate\Support\Facades\Route::has('customer.policies'))
                            <a href="{{ route('customer.policies') }}" class="btn btn-primary py-2 rounded-3" style="background-color: #146394; border: none;">
                                <i class="fa-solid fa-file-shield me-1"></i> {{ $isArabic ? 'عرض وثائقي التأمينية' : 'View My Policies' }}
                            </a>
                        @elseif(\Illuminate\Support\Facades\Route::has('print-insurance'))
                            <a href="{{ route('print-insurance') }}" class="btn btn-primary py-2 rounded-3" style="background-color: #146394; border: none;">
                                <i class="fa-solid fa-file-shield me-1"></i> {{ $isArabic ? 'طباعة الوثيقة' : 'Print Policy' }}
                            </a>
                        @endif

                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary py-2 rounded-3">
                            {{ $isArabic ? 'العودة للرئيسية' : 'Back to Home' }}
                        </a>
                    </div>
                </div>
            @else
                {{-- Payment Failure Card --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 72px; height: 72px;">
                            <i class="fa-solid fa-xmark fs-2"></i>
                        </div>
                    </div>

                    <h2 class="fw-bold text-dark mb-2">{{ $isArabic ? 'تعذر إتمام عملية الدفع' : 'Payment Failed' }}</h2>
                    <p class="text-muted mb-4">{{ $isArabic ? 'حدث خطأ أثناء معالجة العملية أو تم رفضها من قبل البنك المصدر.' : 'An error occurred during payment processing or the card was declined.' }}</p>

                    <div class="d-grid gap-2">
                        <a href="{{ route('insuranceType') }}" class="btn btn-primary py-2 rounded-3" style="background-color: #146394; border: none;">
                            <i class="fa-solid fa-rotate-right me-1"></i> {{ $isArabic ? 'العودة لعروض التأمين' : 'Return to Insurance Offers' }}
                        </a>
                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary py-2 rounded-3">
                            {{ $isArabic ? 'الرجوع للرئيسية' : 'Return Home' }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
