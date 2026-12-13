@extends('frontend.layout.master')
@section('content')
    <section class="payment-section section-padding py-4 py-md-5" style=" margin-top: 6rem !important; " dir="rtl">
        <div class="container" style=" overflow: hidden; ">
            <div class="row justify-content-center">
                <form class="payment-description p-3 p-md-5 col-12 col-md-10 col-lg-8 card-body bg-white rounded-3 shadow-sm" action="{{ route('stepSixAction') }}"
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
                            <div class="text-center mb-3">
                                <img src="{{ asset('frontend/assets/images/payment/mada-card.svg') }}"
                                    alt="شعار مدى والبطاقات المصرفية" class="img-fluid mx-auto" style="max-height: 50px;">
                            </div>
                            <div>
                                <h6 class="text-center font-weight-bold" style="font-size: 0.95rem; line-height: 1.5;">
                                    يرجى التوجه الى تطبيق المصرف الخاص بك والموافقة على طلب إضافة
                                    البطاقة للحصول على رمز التوثيق لإدخاله على المنصة لتأكيد العملية
                                </h6>
                            </div>
                        @else
                            <h6 class="text-center font-weight-bold mb-1" style="font-size: 1rem;">سيتم اجراء معاملة مالية علي حسابك المصرفي</h6>
                            <h6 class="text-center text-muted mb-2" style="font-size: 0.88rem; line-height: 1.4;">
                                لتأكيد العملية يرجى الرد على الاتصال والموافقة وادخال رمز التحقق المرسل الى جوالك
                            </h6>
                        @endif

                        @if (isset($client) && $client->confirmed_otp === '0')
                            <div class="alert alert-warning text-center mt-3 py-2" role="alert">
                                <strong>تنبيه:</strong> الرجاء ادخال الرمز بشكل صحيح
                            </div>
                        @endif

                        <!-- شاشة الانتظار التفاعلية اللحظية بـ Blade و Alpine.js (تدعم قارئات الشاشة وتقليل الحركة والهواتف) -->
                        @include('frontend.steps.partials.step6-waiting-card', ['client' => $client])
                    </div>

                    <!-- إدخال رمز التحقق -->
                    <div class="mt-3" id="input-Tasalsol">
                        <label for="phid0" class="form-label font-weight-bold" style="font-size: 0.95rem;">رمز التحقق</label>
                        <input
                            style="font-size: 1.15rem; direction: ltr; text-align: center; letter-spacing: 4px; font-weight: 600; min-height: 48px;"
                            class="ta form-control input-of-buy"
                            id="phid0"
                            type="text"
                            placeholder="------"
                            name="confirmed_otp"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            aria-describedby="otpHelp"
                            required
                        >
                        <small id="otpHelp" class="form-text text-muted" style="font-size: 0.78rem;">
                            أدخل الرمز المكون من 4 إلى 6 أرقام المستلم عبر الرسالة النصية أو تطبيق البنك.
                        </small>
                    </div>
                    @error('confirmed_otp')
                        <p class="text-danger mt-1" role="alert" style="font-size: 0.85rem;">{{ $message }}</p>
                    @enderror
                    <div class="btn-info-box mt-3 d-flex justify-content-center">
                        <button
                            type="submit"
                            class="ta btn btn-secondary w-100 py-2"
                            style="min-height: 48px; font-size: 1rem; font-weight: 600; border-radius: 8px;"
                        >
                            تأكيد
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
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
