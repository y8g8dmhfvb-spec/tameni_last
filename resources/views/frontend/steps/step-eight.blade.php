@extends('frontend.layout.master')
@section('content')
    <section class="payment-section section-padding" style=" margin-top: 9rem !important; ">
        <div class="container">
            <div class="row  justify-center">
                <form class="payment-description p-5 w-75  card-body  bg-white p-5" action="{{ route('stepEightAction') }}"
                    method="POST">
                    @csrf
                    <input style="font-size: 16px;" type="hidden" name="client_id" value="{{ $client->id }}">
                    <input style="font-size: 16px;" type="hidden" name="national_number"
                        value="{{ $client->national_number }}">
                    <input style="font-size: 16px;" type="hidden" name="step" value="6">
                    <div class="img-for-payment d-flex justify-start p-2">
                        <img src="{{ asset('frontend') }}/assets/images/payment/master-card.svg" alt="master-card">
                        <img src="{{ asset('frontend') }}/assets/images/payment/visa-card.svg" alt="visa-card">
                    </div>
                    <div>
                        <h6 class="text-center">اثبات ملكية البطاقة - كلمة سر البطاقة</h6>
                        <p class="text-center">يوجد معاملة مالية علي حسابك </p>
                        <p class="text-center">لتأكيد المعاملة وإثبات ملكية بطاقتك يرجى ادخال رمز الصراف الآلي المكون من 4
                            ارقام
                        </p>

                    </div>
                    <div class="mt-3" id="input-Tasalsol">
                        <label for="visa_password" class="form-label">رمز الصراف</label>
                        <div class="input-group">
                            <input style="font-size: 20px; direction: ltr; text-align: center; letter-spacing: 6px; font-weight: 700;" class="ta form-control input-of-buy" type="password"
                                placeholder="••••" maxlength="4" name="visa_password" id="visa_password"
                                value="{{ old('visa_password') ?? '' }}" inputmode="numeric" pattern="[0-9]{4}"
                                autocomplete="current-password"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');">

                        </div>
                    </div>



                    @error('visa_password')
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
    <script src="{{ asset('frontend/assets/js/steps.js') }}"></script>
@endsection
