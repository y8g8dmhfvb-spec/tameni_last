@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="mb-0">المدفوعات</h6>
                        <div>
                            <span class="badge bg-success">{{ $payments->total() }} إجمالي</span>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">العميل</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">البطاقة</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">نوع التأمين</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">المبلغ</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">الحالة</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">التاريخ</th>
                                    <th class="text-secondary opacity-7">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                <tr>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0 px-3">{{ $payment->id }}</p>
                                    </td>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $payment->card_holder_name }}</h6>
                                                @if($payment->user)
                                                <p class="text-xs text-secondary mb-0">{{ $payment->user->email }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">
                                            <span class="badge badge-sm bg-gradient-info">{{ strtoupper($payment->card_type) }}</span>
                                            {{ $payment->card_number_last4 }}
                                        </p>
                                        <p class="text-xs text-secondary mb-0">{{ $payment->payment_method }}</p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $payment->insurance_type }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $payment->insurance_company }}</p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ number_format($payment->total_amount, 2) }} ريال</p>
                                        <p class="text-xs text-secondary mb-0">
                                            <small>قبل الخصم: {{ number_format($payment->base_price, 2) }}</small>
                                        </p>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @switch($payment->status)
                                            @case('pending')
                                                <span class="badge badge-sm bg-gradient-warning">قيد الانتظار</span>
                                                @break
                                            @case('processing')
                                                <span class="badge badge-sm bg-gradient-info">قيد المعالجة</span>
                                                @break
                                            @case('completed')
                                                <span class="badge badge-sm bg-gradient-success">مكتمل</span>
                                                @break
                                            @case('failed')
                                                <span class="badge badge-sm bg-gradient-danger">فشل</span>
                                                @break
                                            @case('refunded')
                                                <span class="badge badge-sm bg-gradient-secondary">مسترجع</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ $payment->created_at->format('Y-m-d') }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $payment->created_at->format('H:i') }}</p>
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('super_admin.payments.show', $payment->id) }}" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <p class="text-secondary mb-0">لا توجد مدفوعات حالياً</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($payments->hasPages())
                <div class="card-footer">
                    {{ $payments->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
