{{-- Payment Information Modal --}}
<div x-show="openPayment" x-cloak
    style="position:fixed; inset:0; z-index:9999; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.6)">
    <div @click.away="openPayment = false"
        style="background:rgb(15,23,42); border:1px solid rgba(99,102,241,0.3); border-radius:16px; width:100%; max-width:600px; max-height:80vh; overflow-y:auto">

        <div
            style="display:flex; justify-content:space-between; align-items:center; padding:20px 24px; border-bottom:1px solid rgba(255,255,255,0.08)">
            <h3 style="margin:0; font-size:18px; color:rgb(226,232,240)">
                <i class="fa fa-credit-card"></i> معلومات الدفع
            </h3>
            <button @click="openPayment = false" class="ta-btn ta-btn-ghost" style="padding:6px 10px">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div style="padding:24px">
            <table style="width:100%; border-collapse:collapse">
                <tbody>
                    @if ($client->payment_amount)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06)">
                            <td style="padding:10px; color:rgb(148,163,184); width:40%">المبلغ</td>
                            <td style="padding:10px; color:rgb(226,232,240)">
                                {{ number_format($client->payment_amount, 2) }} ريال</td>
                        </tr>
                    @endif

                    @if ($client->payment_status)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06)">
                            <td style="padding:10px; color:rgb(148,163,184)">حالة الدفع</td>
                            <td style="padding:10px">
                                @if ($client->payment_status === 'paid')
                                    <span style="color:rgb(34,197,94)">✅ مدفوع</span>
                                @elseif($client->payment_status === 'pending')
                                    <span style="color:rgb(234,179,8)">⏳ قيد الانتظار</span>
                                @else
                                    <span style="color:rgb(239,68,68)">❌ {{ $client->payment_status }}</span>
                                @endif
                            </td>
                        </tr>
                    @endif

                    @if ($client->transaction_id)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06)">
                            <td style="padding:10px; color:rgb(148,163,184)">رقم المعاملة</td>
                            <td style="padding:10px; color:rgb(226,232,240); font-family:monospace">
                                {{ $client->transaction_id }}</td>
                        </tr>
                    @endif

                    @if ($client->payment_date)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.06)">
                            <td style="padding:10px; color:rgb(148,163,184)">تاريخ الدفع</td>
                            <td style="padding:10px; color:rgb(226,232,240)">{{ $client->payment_date }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            @if (!$client->payment_amount && !$client->payment_status)
                <div style="text-align:center; padding:40px 20px; color:rgb(148,163,184)">
                    <i class="fa fa-info-circle" style="font-size:32px; margin-bottom:12px; display:block"></i>
                    لا توجد بيانات دفع لهذا العميل
                </div>
            @endif
        </div>

        <div style="padding:16px 24px; border-top:1px solid rgba(255,255,255,0.08); text-align:start">
            <button @click="openPayment = false" class="ta-btn ta-btn-ghost">
                إغلاق
            </button>
        </div>
    </div>
</div>
