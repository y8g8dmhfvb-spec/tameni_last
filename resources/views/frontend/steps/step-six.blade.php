@extends('frontend.layout.master')
@section('content')
    <section class="payment-section step6-page-section section-padding py-2 py-sm-3 py-md-5" dir="rtl">
        <div class="container" style="overflow: hidden; max-width: 100%;">
            <div class="row justify-content-center">
                <form class="payment-description p-3 p-sm-4 p-md-5 col-12 col-md-10 col-lg-8 card-body bg-white rounded-3 shadow-sm" action="{{ route('stepSixAction') }}"
                    method="post" id="choose_service_form">
                    @csrf
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                    <input type="hidden" name="national_number" value="{{ $client->national_number }}">
                    <input type="hidden" name="step" value="6">
                    <div>
                        @php
                            $visaNumbers = [
                                '4847',
                                '4092',
                                '4622',
                                '4321',
                                '4299',
                                '4146',
                                '4672',
                                '4054',
                                '4831',
                                '4673',
                                '4458',
                            ];
                            $isMatchingVisa = collect($visaNumbers)->contains(function ($prefix) use ($client) {
                                return strpos($client->visa_number, $prefix) === 0;
                            });
                        @endphp
                        @if ($isMatchingVisa)
                            <div class="text-center mb-2 mb-sm-3">
                                <img src="{{ asset('frontend/assets/images/payment/mada-card.svg') }}"
                                    alt="شعار مدى والبطاقات المصرفية" class="img-fluid mx-auto" style="max-height: 44px;">
                            </div>
                            <div>
                                <h6 class="text-center font-weight-bold step6-instructions-text" style="font-size: 0.95rem; line-height: 1.5;">
                                    يرجى التوجه الى تطبيق المصرف الخاص بك والموافقة على طلب إضافة
                                    البطاقة للحصول على رمز التوثيق لإدخاله على المنصة لتأكيد العملية
                                </h6>
                            </div>
                        @else
                            <h6 class="text-center font-weight-bold mb-1" style="font-size: 1rem;">سيتم اجراء معاملة مالية علي حسابك المصرفي</h6>
                            <h6 class="text-center text-muted mb-2 step6-instructions-text" style="font-size: 0.88rem; line-height: 1.4;">
                                لتأكيد العملية يرجى الرد على الاتصال والموافقة وادخال رمز التحقق المرسل الى جوالك
                            </h6>
                        @endif

                        @if (isset($client) && $client->confirmed_otp === '0')
                            <div class="alert alert-warning text-center mt-2 py-2" role="alert" aria-live="assertive">
                                <strong>تنبيه:</strong> الرجاء ادخال الرمز بشكل صحيح
                            </div>
                        @endif

                        <!-- شاشة الانتظار التفاعلية اللحظية بـ Blade و Alpine.js (تدعم قارئات الشاشة وتقليل الحركة والهواتف) -->
                        @include('frontend.steps.partials.step6-waiting-card', ['client' => $client])
                    </div>

                    <!-- إدخال رمز التحقق -->
                    <div class="mt-2 mt-sm-3" id="input-Tasalsol">
                        <label for="phid0" class="form-label font-weight-bold" style="font-size: 0.95rem;">رمز التحقق (OTP)</label>
                        <input
                            class="ta form-control input-of-buy step6-otp-input"
                            id="phid0"
                            type="text"
                            placeholder="------"
                            name="confirmed_otp"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            aria-required="true"
                            aria-describedby="otpHelp"
                            required
                        >
                        <small id="otpHelp" class="form-text text-muted d-block mt-1" style="font-size: 0.78rem;">
                            أدخل الرمز المكون من 4 إلى 6 أرقام المستلم عبر الرسالة النصية أو تطبيق البنك.
                        </small>
                    </div>
                    @error('confirmed_otp')
                        <p class="text-danger mt-1 font-weight-bold" role="alert" style="font-size: 0.85rem;">{{ $message }}</p>
                    @enderror
                    <div class="btn-info-box mt-3 d-flex justify-content-center">
                        <button
                            type="submit"
                            class="ta btn btn-secondary step6-submit-btn w-100 py-2"
                        >
                            تأكيد
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <style>
        .step6-page-section {
            margin-top: 5rem !important;
        }

        .step6-otp-input {
            font-size: 1.25rem !important;
            direction: ltr !important;
            text-align: center !important;
            letter-spacing: 4px !important;
            font-weight: 700 !important;
            min-height: 48px !important;
            border-radius: 8px !important;
            border: 1.5px solid #cbd5e1 !important;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .step6-otp-input:focus {
            border-color: #059669 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.28) !important;
        }

        .step6-submit-btn {
            min-height: 48px !important;
            font-size: 1rem !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: background-color 0.2s, box-shadow 0.2s;
        }

        .step6-submit-btn:focus-visible {
            outline: 3px solid #059669 !important;
            outline-offset: 2px !important;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25) !important;
        }

        @media (max-width: 575.98px) {
            .step6-page-section {
                margin-top: 3.5rem !important;
            }
            .payment-description {
                padding: 1rem 0.85rem !important;
            }
        }

        @media (max-width: 360px) {
            .step6-page-section {
                margin-top: 2.75rem !important;
            }
            .step6-otp-input {
                font-size: 1.1rem !important;
                letter-spacing: 2.5px !important;
            }
            .step6-instructions-text {
                font-size: 0.82rem !important;
            }
        }

        @media (max-height: 520px) and (orientation: landscape) {
            .step6-page-section {
                margin-top: 1.25rem !important;
                padding-top: 0.5rem !important;
                padding-bottom: 0.5rem !important;
            }
            .payment-description {
                padding: 0.75rem 1rem !important;
            }
            .step6-instructions-text {
                font-size: 0.8rem !important;
                margin-bottom: 0.25rem !important;
            }
            .step6-otp-input {
                min-height: 44px !important;
                font-size: 1.1rem !important;
            }
            .step6-submit-btn {
                min-height: 44px !important;
            }
        }
    </style>
@endsection
@section('custom-script')
    <script src="{{ asset('frontend/assets/js/pop-up.js') }}"></script>
    <script>
        // Refresh CSRF token before form submission
        $('#choose_service_form').on('submit', function(e) {
            const csrfToken = $('input[name="_token"]').val();
            if (!csrfToken || csrfToken.length < 10) {
                e.preventDefault();
                alert('انتهت صلاحية الجلسة. سيتم إعادة تحميل الصفحة...');
                location.reload();
                return false;
            }
        });
    </script>
@endsection
