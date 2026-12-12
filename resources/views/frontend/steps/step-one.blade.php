@extends('frontend.layout.master')

@section('content')
    <!-- start first section -->

    <section class="first-section-form section-padding">
        <div class="container box-for-form">
            <div class="container">
                <div class="main-box-for-form px-0 mb-2">
                    <div class="description-for-the-box">
                        <ul class="d-flex justify-content-between">
                            <li class="active">
                                <div id="step1">
                                    <div class="step d-inline-flex justify-content-center align-items-center">
                                        1
                                    </div>
                                    <div class="title">البيانات الأساسية</div>
                                    <div class="mobile-title">البيانات الأساسية</div>
                                </div>
                            </li>
                            <li class="">
                                <div id="step2">
                                    <div class="step d-inline-flex justify-content-center align-items-center">
                                        2
                                    </div>
                                    <div class="title">بيانات التأمين</div>
                                    <div class="mobile-title">بيانات التأمين</div>
                                </div>
                            </li>
                            <li class="">
                                <div id="step3">
                                    <div class="step d-inline-flex justify-content-center align-items-center">
                                        3
                                    </div>
                                    <div class="title">قائمة الأسعار</div>
                                    <div class="mobile-title">قائمة الأسعار</div>
                                </div>
                            </li>
                            <li class="">
                                <div id="step4">
                                    <div class="step d-inline-flex justify-content-center align-items-center">
                                        4
                                    </div>
                                    <div class="title">الملخص والدفع</div>
                                    <div class="mobile-title">الملخص والدفع</div>
                                </div>
                            </li>
                        </ul>
                        <div class="container">
                            <div class="row mt-3 alien-items-center">
                                <div class="col-lg-6 ">
                                    <form id="form" action="{{ route('stepOneAction') }}" method="POST">
                                        <input style="font-size: 16px;" type="hidden" name="client_id"
                                            value="{{ $client->id }}">
                                        @csrf
                                        <div class="box-of-btns mt-2">
                                            <div class="radio-tabs">
                                                <label id="btn-tamen" class="ta btn active ">تأمين جديد</label>
                                                <label id="btn-melkea" class="ta btn  ">نقل الملكية</label>
                                            </div>
                                        </div>
                                        <!-- rakam el hawya -->
                                        <div class="mt-3" id="input-btnTamen">
                                            <label for="national_number" class="form-label">رقم الهوية </label>
                                            <input style="font-size: 16px;" class="ta form-control input-of-buy" disabled
                                                type="tel" value="{{ $client->national_number }}" inputmode="numeric"
                                                autocomplete="off" name="national_number" id="national_number"
                                                maxlength="10" value="{{ old('national_number') ?? '' }}">
                                        </div>
                                        <!-- rakam new malk -->
                                        <div class="row mt-3 d-none" id="input-btn-Melka">
                                            <div class="test d-flex">
                                                <div class="col-lg-6">
                                                    <label for="new_owner_national_number" class="form-label">رقم الهوية
                                                        (المالك
                                                        الجديد)</label>
                                                    <input style="font-size: 16px;" type="text"
                                                        class="ta form-control input-of-buy" disabled
                                                        value="{{ $client->national_number }}"
                                                        id="new_owner_national_number" name="new_owner_national_number"
                                                        required>
                                                </div>
                                                <div class="col-lg-6">
                                                    <label for="birth_date" class="form-label">تاريخ
                                                        الميلاد</label>
                                                    <input style="font-size: 16px;" type="date"
                                                        class="ta form-control input-of-buy" id="birth_date"
                                                        name="birth_date" value="{{ old('birth_date') ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2" id="input-btnTamen">
                                            <label for="first_name" class="form-label">اسم المالك</label>
                                            <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                                autocomplete="off" name="first_name" id="first_name"
                                                value="{{ old('first_name') ?? '' }}">
                                        </div>
                                        @error('first_name')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                </div>
                                <div class="col-lg-6 ">
                                    <div class="box-of-btns mt-2">
                                        <div class="radio-tabs">
                                            <label class="ta btn active" id="btn-tasalsol">الرقم التسلسلي</label>
                                            <label class="ta btn " id="btn-gomrok">بطاقة جمركية [استيراد]</label>
                                        </div>
                                    </div>
                                    <!-- rakam el hawya -->
                                    <div class="mt-3" id="input-Tasalsol">
                                        <label for="phid0" class="form-label">الرقم التسلسلى </label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="phid0" type="tel" placeholder="الرقم التسلسلى"
                                            data-testid="homePhidControl" inputmode="numeric" autocomplete="off"
                                            name="serial_number" value="{{ old('serial_number') ?? '' }}">
                                    </div>
                                    @error('serial_number')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                    <!-- rakam new malk -->
                                    <div class="row mt-3 d-none" id="input-gomrok">
                                        <div class="test d-flex">
                                            <div class="col-lg-6">
                                                <label style="font-size: 16px;" for="credit_soshiable"
                                                    class="form-label">بطاقة جمركية</label>
                                                <input style="font-size: 16px;" type="text" placeholder="بطاقة جمركية"
                                                    class="ta form-control input-of-buy" id="credit_soshiable"
                                                    name="credit_soshiable" value="{{ old('credit_soshiable') ?? '' }}">
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="car_made_at" class="form-label">سنة الصنع</label>
                                                <input style="font-size: 16px;" type="text"
                                                    class="ta form-control input-of-buy" id="car_made_at"
                                                    name="car_made_at" maxlength="4" pattern="^\d{4}$"
                                                    placeholder="ادخل سنة الصنع">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="">
                                        <label class="custom-cyontrol-label mt-4 d-flex align-items-center p-2 rounded" style="cursor: pointer; min-height: 48px;" data-testid="motorCheckboxLabel"
                                            for="accept_conditions">
                                            <input style="width: 22px; height: 22px; min-width: 22px; cursor: pointer;" class="form-check-input ms-2 me-2" type="checkbox"
                                                value="" id="accept_conditions">
                                            <span class="custom-control-text" style="line-height: 1.5;">أوافق على منح تأميني الحق في الاستعلام عن
                                                بياناتي وبيانات مركبتي من الجهات المعنية لأجل اصدار التسعيرة</span>
                                        </label>
                                    </div>
                                    <div class="btn-info-box mt-4">
                                        <button class="ta btn btn-secondary mt-4 w-100 py-2" disabled
                                            onclick="submitFun()" id="submit_button" type="submit"
                                            style="min-height: 48px; font-size: 16px; font-weight: 600;">التالي</button>
                                    </div>
                                    </form>
                                </div>

                                <!-- </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- start first section -->
@endsection

@section('custom-script')
    <script src="{{ asset('frontend/assets/js/steps.js') }}"></script>
    <script>
        function submitFun() {
            $('#form').submit();
        }
        $("#accept_conditions").change(function() {
            var checked = $(this).is(":checked");
            if (checked) {
                $("#submit_button").attr("disabled", false)
            } else {
                $("#submit_button").attr("disabled", true)
            }
        });
    </script>
@endsection
