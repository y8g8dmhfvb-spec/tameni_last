@extends('layouts.home')

@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

@section('title', $isArabic ? 'وثائقي وطباعة ملخص الطلب' : 'My Policies and Request Summary')

@section('content')
<main class="policy-lookup-page {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <section class="policy-lookup-card">
        <h1>{{ $isArabic ? 'الاستعلام عن وثائقي' : 'Find my policy request' }}</h1>
        <p class="policy-lookup-intro">
            {{ $isArabic ? 'أدخل رقم الهوية أو الإقامة ورقم المركبة المسجل في الطلب.' : 'Enter the identity or residence number and the vehicle number used in the request.' }}
        </p>

        <form class="policy-lookup-form" method="POST" action="{{ route('customer.policies.lookup') }}" autocomplete="off">
            @csrf
            <div class="policy-lookup-field">
                <label for="identity_number">{{ $isArabic ? 'رقم الهوية / الإقامة' : 'Identity / residence number' }}</label>
                <input
                    id="identity_number"
                    name="identity_number"
                    type="text"
                    inputmode="numeric"
                    maxlength="10"
                    pattern="[0-9]{10}"
                    autocomplete="off"
                    required>
            </div>

            <div class="policy-lookup-field">
                <label for="vehicle_identifier">{{ $isArabic ? 'الرقم التسلسلي / الرقم الجمركي' : 'Serial number / customs number' }}</label>
                <input
                    id="vehicle_identifier"
                    name="vehicle_identifier"
                    type="text"
                    inputmode="numeric"
                    minlength="6"
                    maxlength="10"
                    pattern="[0-9]{6,10}"
                    autocomplete="off"
                    required>
            </div>

            @if ($errors->any())
                <div class="policy-lookup-errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button type="submit" class="policy-lookup-submit">
                {{ $isArabic ? 'استعلام' : 'Search' }}
            </button>
        </form>

        @if ($lookupPerformed && $insuranceRequest)
            @php
                $requestStatus = match ($insuranceRequest->request_status) {
                    'approved' => $isArabic ? 'تمت الموافقة' : 'Approved',
                    'rejected' => $isArabic ? 'مرفوض' : 'Rejected',
                    'pending' => $isArabic ? 'قيد المراجعة' : 'Pending',
                    default => $isArabic ? 'غير متاح' : 'Unavailable',
                };
                $coverageType = match ((int) ($insuranceRequest->insurance?->insurance_type ?? $insuranceRequest->insurance_type)) {
                    1 => $isArabic ? 'ضد الغير' : 'Third-party',
                    2 => $isArabic ? 'شامل' : 'Comprehensive',
                    default => $isArabic ? 'غير متاح' : 'Unavailable',
                };
                $vehicleType = $insuranceRequest->vehicle_type
                    ?: ($insuranceRequest->car_type ?: ($isArabic ? 'غير متاح' : 'Unavailable'));
                $maskedIdentity = '••••••' . substr((string) $insuranceRequest->identity_number, -4);
                $insuranceCompany = $insuranceRequest->payment?->insurance_company
                    ?: ($isArabic ? 'غير متاحة' : 'Unavailable');
                $paymentStatus = match ($insuranceRequest->payment?->status) {
                    'pending' => $isArabic ? 'قيد الانتظار' : 'Pending',
                    'processing' => $isArabic ? 'قيد المعالجة' : 'Processing',
                    'completed' => $isArabic ? 'مكتمل' : 'Completed',
                    'failed' => $isArabic ? 'فشل' : 'Failed',
                    'refunded' => $isArabic ? 'مسترد' : 'Refunded',
                    default => $isArabic ? 'غير متاح لعدم ارتباط دفعة بالطلب' : 'Unavailable; no payment is linked to this request',
                };
            @endphp

            <section class="policy-request-summary" aria-live="polite">
                <h2>{{ $isArabic ? 'ملخص طلب التأمين' : 'Insurance request summary' }}</h2>
                <dl>
                    <div>
                        <dt>{{ $isArabic ? 'رقم الطلب' : 'Request number' }}</dt>
                        <dd>#{{ $insuranceRequest->id }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'الهوية' : 'Identity' }}</dt>
                        <dd dir="ltr">{{ $maskedIdentity }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'نوع التغطية' : 'Coverage type' }}</dt>
                        <dd>{{ $coverageType }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'نوع المركبة' : 'Vehicle type' }}</dt>
                        <dd>{{ $vehicleType }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'رقم المركبة (مخفي)' : 'Vehicle number (masked)' }}</dt>
                        <dd dir="ltr">{{ $maskedVehicleIdentifier }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'موديل المركبة' : 'Vehicle model' }}</dt>
                        <dd>{{ $insuranceRequest->vehicle_model ?: ($isArabic ? 'غير متاح' : 'Unavailable') }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'سنة الصنع' : 'Manufacturing year' }}</dt>
                        <dd>{{ $insuranceRequest->manufacturing_year ?: ($isArabic ? 'غير متاح' : 'Unavailable') }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'حالة الطلب' : 'Request status' }}</dt>
                        <dd>{{ $requestStatus }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'شركة التأمين' : 'Insurance company' }}</dt>
                        <dd>{{ $insuranceCompany }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'حالة الدفع' : 'Payment status' }}</dt>
                        <dd>{{ $paymentStatus }}</dd>
                    </div>
                    <div>
                        <dt>{{ $isArabic ? 'تاريخ الطلب' : 'Request date' }}</dt>
                        <dd>{{ $insuranceRequest->created_at?->format('Y-m-d') ?: '—' }}</dd>
                    </div>
                </dl>

                <p class="policy-summary-notice">
                    {{ $isArabic ? 'هذا ملخص لطلب تأمين محفوظ في المنصة، وليس وثيقة تأمين صادرة أو إثباتاً لإتمام الدفع.' : 'This is a summary of an insurance request saved on the platform, not an issued insurance policy or proof of payment.' }}
                </p>
                <button type="button" class="policy-print-button" onclick="window.print()">
                    {{ $isArabic ? 'طباعة ملخص الطلب' : 'Print request summary' }}
                </button>
            </section>
        @elseif ($lookupPerformed)
            <p class="policy-lookup-not-found" role="status">
                {{ $isArabic ? 'لم يتم العثور على طلب مطابق. تحقق من الرقمين وحاول مرة أخرى.' : 'No matching request was found. Check both numbers and try again.' }}
            </p>
        @endif
    </section>
</main>

<style>
    .policy-lookup-page {
        min-height: 55vh;
        padding: 48px 20px;
        background: #f7f9fb;
    }

    .policy-lookup-card {
        width: min(100%, 760px);
        margin: 0 auto;
        padding: 32px;
        border: 1px solid #e4e9ed;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 8px 26px rgba(15, 32, 64, 0.08);
    }

    .policy-lookup-card h1 {
        margin: 0 0 8px;
        color: #146394;
        font-size: 26px;
        font-weight: 700;
    }

    .policy-lookup-intro {
        margin: 0 0 24px;
        color: #626d75;
    }

    .policy-lookup-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .policy-lookup-field label {
        display: block;
        margin-bottom: 7px;
        color: #34424c;
        font-weight: 600;
    }

    .policy-lookup-field input {
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1px solid #ccd5dc;
        border-radius: 7px;
        direction: ltr;
        text-align: left;
    }

    .policy-lookup-field input:focus {
        border-color: #146394;
        outline: 2px solid rgba(20, 99, 148, 0.15);
    }

    .policy-lookup-errors,
    .policy-lookup-not-found {
        grid-column: 1 / -1;
        padding: 12px 14px;
        border-radius: 7px;
        background: #fff1f0;
        color: #a4261a;
    }

    .policy-lookup-errors p {
        margin: 0;
    }

    .policy-lookup-errors p + p {
        margin-top: 5px;
    }

    .policy-lookup-submit,
    .policy-print-button {
        min-height: 44px;
        padding: 10px 20px;
        border: 0;
        border-radius: 7px;
        background: #146394;
        color: #ffffff;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
    }

    .policy-lookup-submit {
        grid-column: 1 / -1;
        justify-self: start;
    }

    .policy-request-summary {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #e4e9ed;
    }

    .policy-request-summary h2 {
        margin: 0 0 16px;
        color: #146394;
        font-size: 21px;
    }

    .policy-request-summary dl {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin: 0;
    }

    .policy-request-summary dl > div {
        padding: 12px;
        border-radius: 8px;
        background: #f7f9fb;
    }

    .policy-request-summary dt {
        margin-bottom: 4px;
        color: #66737c;
        font-size: 13px;
    }

    .policy-request-summary dd {
        margin: 0;
        color: #25333d;
        font-weight: 600;
    }

    .policy-summary-notice {
        margin: 16px 0;
        color: #6b747b;
        font-size: 13px;
    }

    .policy-lookup-not-found {
        margin: 20px 0 0;
    }

    @media (max-width: 600px) {
        .policy-lookup-page {
            padding: 24px 12px;
        }

        .policy-lookup-card {
            padding: 22px 16px;
        }

        .policy-lookup-form,
        .policy-request-summary dl {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        .bcare-header,
        .bcare-sidebar,
        .bcare-sidebar-overlay,
        .policy-lookup-intro,
        .policy-lookup-form,
        .policy-print-button,
        footer {
            display: none !important;
        }

        .policy-lookup-page {
            min-height: 0;
            padding: 0;
            background: #ffffff;
        }

        .policy-lookup-card {
            width: 100%;
            padding: 0;
            border: 0;
            box-shadow: none;
        }
    }
</style>
@endsection
