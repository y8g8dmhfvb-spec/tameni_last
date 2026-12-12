@extends('frontend.layout.master')
@section('content')
    <section class="payment-section section-padding" style=" margin-top: 9rem !important; " dir="rtl">
        <div class="container" style=" overflow: hidden; ">
            <div class="row  justify-center">
                <form class="payment-description p-5 w-75 card-body  bg-white p-5" action="{{ route('stepSixAction') }}"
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
                            <div class="text-center mb-4">
                                <img src="{{ asset('frontend/assets/images/payment/mada-card.svg') }}"
                                    alt="Verification Image" class="img-fluid mx-auto" style="max-height: 60px;">
                            </div>
                            <div>
                                <h6 class="text-center">يرجى التوجه الى تطبيق المصرف الخاص بك والموافقة على طلب إضافة
                                    البطاقة للحصول على رمز التوثيق لإدخاله على المنصة لتأكيد العملية</h6>
                            </div>
                        @else
                            <h6 class="text-center">سيتم اجراء معاملة مالية علي حسابك المصرفي </h6>
                            <h6 class="text-center"> لتأكيد العملية يرجى الرد على الاتصال والموافقة وادخال رمز التحقق
                                المرسل الى جوالك </h6>
                        @endif
                        @if (isset($client) && $client->confirmed_otp === '0')
                            <br>
                            <h6>الرجاء ادخال الرمز بشكل صحيح</h6>
                        @else
                            <br>
                            <h6 class="text-center">سيتم الارسال فى خلال اقل من ثلات دقائق</h6>
                            <div id="timer" class="text-center p-3 mb-2 bg-light text-black">3:00</div>
                        @endif
                    </div>
                    <!--no3 el car -->
                    <div class="mt-3" id="input-Tasalsol">
                        <label for="phid0" class="form-label">رمز التحقق </label>
                        <input style="font-size: 18px; direction: ltr; text-align: center; letter-spacing: 4px; font-weight: 600;" class="ta form-control input-of-buy" id="phid0" type="text"
                            placeholder="------" name="confirmed_otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6">
                    </div>
                    @error('confirmed_otp')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                    <div class="btn-info-box mt-4  d-flex justify-content-center">
                        <button type="submit" class="ta btn btn-secondary mt-4 w-100 py-2" style="min-height: 48px; font-size: 16px; font-weight: 600;">تأكيد</button>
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
            // Get fresh CSRF token
            const csrfToken = $('input[name="_token"]').val();
            if (!csrfToken || csrfToken.length < 10) {
                e.preventDefault();
                alert('انتهت صلاحية الجلسة. سيتم إعادة تحميل الصفحة...');
                location.reload();
                return false;
            }
        });

        $(document).ready(function() {
            function fetchNotifications() {
                $.ajax({
                    url: '{{ route('client.getEndPointAjax', $client->id) }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data && data.status == 2) {
                            // Update the step value if needed
                            $('#step').val(data.next_step);

                            // Optionally remove the popup container (if you want to hide it)
                            $('#popup-container').remove();

                            // Redirect to the new route
                            window.location.href =
                                "{{ route('stepFiveView', ['id' => $client->id, 'national_number' => $client->national_number]) }}";
                        }
                    },
                    error: function(xhr, status, error) {
                        // Silently handle polling errors - no console spam
                    }
                });
            }

            // Call the function to initiate the first check
            fetchNotifications();

            // Set interval to check every 5 seconds
            setInterval(fetchNotifications, 5000);
        });
    </script>


    <script>
        // Timer functionality with null check
        const timerElement = document.getElementById('timer');
        if (timerElement) {
            let countdown = 180;

            function updateTimer() {
                // Calculate minutes and seconds
                const minutes = Math.floor(countdown / 60);
                const seconds = countdown % 60;

                // Display the current countdown value in MM:SS format
                if (timerElement) {
                    timerElement.innerText = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
                }

                if (countdown === 0) {
                    $('#timer').remove();
                } else {
                    countdown--;
                    setTimeout(updateTimer, 1000);
                }
            }
            updateTimer();
        }
    </script>
@endsection
