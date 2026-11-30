@extends('frontend.layout.master')

@section('content')
    <!-- start first section -->
    <section class="first-section-form">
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
                            <li class="active">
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
                                    <div class="title">الدفع</div>
                                    <div class="mobile-title">الدفع</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="container">
                    <div class="main-form">
                        <div class="container">
                            <div class="title-of-form">
                                <h2>بيانات المركبة والتأمين</h2>
                                <p>يرجى إدخال تفاصيل المركبة واختيار نوع التأمين المطلوب</p>
                            </div>

                            <form id="form" action="{{ route('stepTwoAction') }}" method="POST">
                                @csrf
                                <input type="hidden" name="step" value="2">
                                <input type="hidden" name="client_id" value="{{ $client->id }}">
                                <input type="hidden" name="national_number" value="{{ $client->national_number }}">

                                <div class="row mt-3 align-items-center">
                                    <!-- العمود الأول -->
                                    <div class="col-lg-6">
                                        <!-- اسم العميل -->
                                        <div class="mt-3">
                                            <label for="client_name" class="form-label">اسم العميل</label>
                                            <input type="text" id="client_name" readonly
                                                class="ta form-control input-of-buy bg-light"
                                                value="{{ $client->first_name ?? ($client->name ?? 'عميلنا العزيز') }}">
                                        </div>

                                        <!-- رقم الهاتف -->
                                        <div class="mt-3">
                                            <label for="phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                                            <input class="ta form-control input-of-buy" type="tel"
                                                id="phone" placeholder="05XXXXXXXX" inputmode="numeric" autocomplete="off"
                                                maxlength="10" name="phone"
                                                value="{{ old('phone') ?? ($client->phone ?? '') }}">
                                        </div>
                                        @error('phone')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- الشركة المصنعة وفئة المركبة -->
                                        <div class="mt-3">
                                            <label for="car_type" class="form-label">الشركة المصنعة وفئة المركبة <span class="text-danger">*</span></label>
                                            <input type="text" value="{{ old('car_type') }}"
                                                placeholder="مثال: تويوتا كامري / هيونداي سوناتا" name="car_type"
                                                class="ta form-control input-of-buy" id="car_type">
                                        </div>
                                        @error('car_type')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- القيمة التقديرية للسيارة -->
                                        <div class="mt-3">
                                            <label for="estimated_car_value" class="form-label">القيمة التقديرية للمركبة (ر.س) <span class="text-danger">*</span></label>
                                            <input class="ta form-control input-of-buy"
                                                id="estimated_car_value" type="number" placeholder="أدخل القيمة بالأرقام فقط"
                                                name="estimated_car_value" value="{{ old('estimated_car_value') ?? '' }}">
                                        </div>
                                        @error('estimated_car_value')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- اختيار نوع التأمين -->
                                        <div class="mt-3">
                                            <label for="insurance_type" class="form-label">نوع التأمين <span class="text-danger">*</span></label>
                                            <select class="ta form-control input-of-buy"
                                                name="insurance_type" id="insurance_type">
                                                <option value="1" {{ (old('insurance_type') == '1' || !old('insurance_type')) ? 'selected' : '' }}>تأمين ضد الغير</option>
                                                <option value="2" {{ old('insurance_type') == '2' ? 'selected' : '' }}>تأمين شامل</option>
                                            </select>
                                        </div>
                                        @error('insurance_type')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- العمود الثاني -->
                                    <div class="col-lg-6">
                                        <!-- سنة الصنع -->
                                        <div class="mt-3">
                                            <label for="car_made_at" class="form-label">سنة الصنع <span class="text-danger">*</span></label>
                                            <input class="ta form-control input-of-buy"
                                                type="tel" id="car_made_at" placeholder="مثال: 2022"
                                                maxlength="4" name="car_made_at" value="{{ old('car_made_at') ?? '' }}">
                                        </div>
                                        @error('car_made_at')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- تاريخ بدء الوثيقة -->
                                        <div class="mt-3">
                                            <label for="contractStartedAt" class="form-label">تاريخ بدء الوثيقة <span class="text-danger">*</span></label>
                                            <input class="ta form-control input-of-buy"
                                                type="date" name="contract_started_at" id="contractStartedAt"
                                                value="{{ old('contract_started_at') ?? '' }}">
                                        </div>
                                        @error('contract_started_at')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- الغرض من استخدام السيارة -->
                                        <div class="mt-3">
                                            <label for="use_car_for" class="form-label">الغرض من الاستخدام <span class="text-danger">*</span></label>
                                            <select class="ta form-control input-of-buy"
                                                name="use_car_for" id="use_car_for">
                                                <option selected value="0">شخصي</option>
                                                <option value="1">تجاري</option>
                                                <option value="2">تأجير</option>
                                                <option value="3">نقل الركاب أو تطبيقات التوصيل</option>
                                                <option value="4">نقل مشتقات نفطية</option>
                                            </select>
                                        </div>
                                        @error('use_car_for')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- مكان الإصلاح -->
                                        <div class="mt-3">
                                            <label class="form-label">مكان الإصلاح <span class="text-danger">*</span></label>
                                            <div class="d-flex align-items-center gap-4 mt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input mx-2"
                                                        type="radio" name="repair_in" id="flexRadioDefault1"
                                                        value="workshop" {{ old('repair_in') == 'workshop' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="flexRadioDefault1">الورشة</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input mx-2"
                                                        type="radio" name="repair_in" id="flexRadioDefault2"
                                                        value="agency" {{ (old('repair_in') == 'agency' || !old('repair_in')) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="flexRadioDefault2">الوكالة</label>
                                                </div>
                                            </div>
                                        </div>
                                        @error('repair_in')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror

                                        <!-- شروط الموافقة والتفويض -->
                                        <div class="mt-4">
                                            <div class="form-check">
                                                <input class="form-check-input mx-2" type="checkbox"
                                                    value="1" id="accept_conditions">
                                                <label class="form-check-label small text-muted" for="accept_conditions">
                                                    أوافق على منح منصة تأميني الحق في الاستعلام عن بياناتي وبيانات مركبتي من الجهات المعنية لأجل إصدار التسعيرة.
                                                </label>
                                            </div>
                                        </div>

                                        <div class="btn-info-box mt-4" id="accept_conditions_hidden">
                                            <button data-testid="homeTplAndCompSubmit"
                                                class="ta btn btn-secondary btn-sm mt-2 w-100 py-2" type="submit" disabled
                                                id="submit_button">متابعة وعرض الأسعار</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
        document.addEventListener('DOMContentLoaded', function() {
            // Set default date if empty
            const dateInput = document.getElementById('contractStartedAt');
            if (dateInput && !dateInput.value) {
                dateInput.value = new Date().toISOString().split('T')[0];
            }
        });

        $("#accept_conditions").change(function() {
            var checked = $(this).is(":checked");
            $("#submit_button").prop("disabled", !checked);
        });

        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(event) {
                event.target.value = event.target.value.replace(/\D/g, '').slice(0, 10);
            });
            phoneInput.addEventListener('keypress', function(event) {
                if (!/^\d$/.test(event.key) || event.target.value.length >= 10) {
                    event.preventDefault();
                }
            });
        }

        const estimatedCarValue = document.getElementById('estimated_car_value');
        if (estimatedCarValue) {
            estimatedCarValue.addEventListener('keydown', function(event) {
                if (['Backspace', 'Tab', 'ArrowLeft', 'ArrowRight', 'Delete'].includes(event.key)) {
                    return;
                }
                if (!/^\d$/.test(event.key)) {
                    event.preventDefault();
                }
            });
        }

        const carMadeAt = document.getElementById('car_made_at');
        if (carMadeAt) {
            carMadeAt.addEventListener('input', function(event) {
                event.target.value = event.target.value.replace(/\D/g, '').slice(0, 4);
            });
            carMadeAt.addEventListener('keypress', function(event) {
                if (!/^\d$/.test(event.key) || event.target.value.length >= 4) {
                    event.preventDefault();
                }
            });
        }
    </script>
@endsection
