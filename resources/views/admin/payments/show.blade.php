@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header pb-0">
                    <h6 class="mb-0">تفاصيل الدفعة #{{ $payment->id }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-xs font-weight-bolder mb-2">معلومات العميل</h6>
                            <ul class="list-group">
                                <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong>الاسم على البطاقة:</strong> {{ $payment->card_holder_name }}</li>
                                @if($payment->user)
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>البريد الإلكتروني:</strong> {{ $payment->user->email }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>رقم الهاتف:</strong> {{ $payment->user->phone ?? 'غير متوفر' }}</li>
                                @endif
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-xs font-weight-bolder mb-2">معلومات الدفع</h6>
                            <ul class="list-group">
                                <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong>طريقة الدفع:</strong> {{ $payment->payment_method }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>نوع البطاقة:</strong> {{ strtoupper($payment->card_type) }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>رقم البطاقة:</strong> {{ $payment->card_number_last4 }}</li>
                            </ul>
                        </div>
                    </div>

                    <hr class="horizontal dark">

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-xs font-weight-bolder mb-2">تفاصيل الوثيقة</h6>
                            <ul class="list-group">
                                <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong>الرقم المرجعي:</strong> {{ $payment->policy_reference_number }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>نوع التأمين:</strong> {{ $payment->insurance_type }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>شركة التأمين:</strong> {{ $payment->insurance_company }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>تاريخ البدء:</strong> {{ $payment->policy_start_date?->format('Y-m-d') }}</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>تاريخ الانتهاء:</strong> {{ $payment->policy_end_date?->format('Y-m-d') }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-xs font-weight-bolder mb-2">التفاصيل المالية</h6>
                            <ul class="list-group">
                                <li class="list-group-item border-0 ps-0 pt-0 text-sm"><strong>سعر الباقة:</strong> {{ number_format($payment->base_price, 2) }} ريال</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>الضريبة 15%:</strong> {{ number_format($payment->tax_amount, 2) }} ريال</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>خصم 30%:</strong> -{{ number_format($payment->discount_30, 2) }} ريال</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong>خصم 10%:</strong> -{{ number_format($payment->discount_10, 2) }} ريال</li>
                                <li class="list-group-item border-0 ps-0 text-sm"><strong class="text-success">المبلغ النهائي:</strong> <strong class="text-success">{{ number_format($payment->total_amount, 2) }} ريال</strong></li>
                            </ul>
                        </div>
                    </div>

                    @if($payment->notes)
                    <hr class="horizontal dark">
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-uppercase text-xs font-weight-bolder mb-2">ملاحظات</h6>
                            <p class="text-sm">{{ $payment->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header pb-0">
                    <h6 class="mb-0">تحديث الحالة</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('super_admin.payments.updateStatus', $payment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-3">
                            <label class="form-label">الحالة الحالية:</label>
                            <p class="text-sm font-weight-bold">
                                @switch($payment->status)
                                    @case('pending') قيد الانتظار @break
                                    @case('processing') قيد المعالجة @break
                                    @case('completed') مكتمل @break
                                    @case('failed') فشل @break
                                    @case('refunded') مسترجع @break
                                @endswitch
                            </p>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">تغيير الحالة</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                <option value="processing" {{ $payment->status == 'processing' ? 'selected' : '' }}>قيد المعالجة</option>
                                <option value="completed" {{ $payment->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                                <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>فشل</option>
                                <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>مسترجع</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ $payment->notes }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100">تحديث الحالة</button>
                    </form>

                    <hr class="horizontal dark">

                    <div>
                        <p class="text-xs text-secondary mb-1"><strong>تاريخ الإنشاء:</strong> {{ $payment->created_at->format('Y-m-d H:i') }}</p>
                        <p class="text-xs text-secondary mb-0"><strong>آخر تحديث:</strong> {{ $payment->updated_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('super_admin.payments.index') }}" class="btn btn-secondary btn-sm">← العودة للقائمة</a>
        </div>
    </div>
</div>
@endsection
