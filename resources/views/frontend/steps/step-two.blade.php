@extends('frontend.layout.master')

@section('style')
    <style>
        /* إتاحة نموذج المرحلة الثانية: مؤشرات تركيز واضحة */
        .step-two-form .form-control:focus-visible,
        .step-two-form .form-control:focus,
        .step-two-form .form-check-input:focus-visible,
        .step-two-form .btn:focus-visible {
            outline: 3px solid #1d4ed8;
            outline-offset: 2px;
            box-shadow: 0 0 0 5px rgba(29, 78, 216, .25);
        }
        .step-two-form .form-control.is-invalid:focus {
            outline-color: #b91c1c;
            box-shadow: 0 0 0 5px rgba(185, 28, 28, .2);
        }
        .step-two-form .form-check-input:focus-visible + .form-check-label {
            text-decoration: underline;
            text-underline-offset: 4px;
        }
        .step-two-form fieldset { border: 0; margin: 0; padding: 0; min-width: 0; }
        .step-two-form legend { font-size: inherit; float: none; width: auto; margin-bottom: 0; }
        .step-two-form .form-check-label { cursor: pointer; }
        .step-two-form input[readonly] { cursor: default; }
        .sr-only-step {
            position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;
        }
        /* عرض موحّد لأخطاء التحقق بجوار الحقل (RTL) */
        .step-two-form .field-hint {
            margin: .25rem 0 0; font-size: .8125rem; color: #6c757d; text-align: start;
        }
        .step-two-form .field-error {
            display: flex; align-items: flex-start; gap: .375rem;
            margin: .375rem 0 0; font-size: .8125rem; line-height: 1.5;
            color: #b91c1c; text-align: start; direction: rtl;
        }
        .step-two-form .field-error::before {
            content: "!"; flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center;
            width: 1.05rem; height: 1.05rem; margin-top: .1rem; border-radius: 50%;
            background: #b91c1c; color: #fff; font-size: .7rem; font-weight: 700;
        }
        .step-two-form .field-error.d-none { display: none !important; }
        .step-two-form .form-control.is-invalid {
            border-color: #b91c1c;
            /* أيقونة Bootstrap للخطأ في جهة اليسار لتوافق RTL */
            padding-right: .75rem;
            padding-left: calc(1.5em + .75rem);
            background-position: left calc(.375em + .1875rem) center;
        }
        .step-two-form .is-invalid-group legend { color: #b91c1c; }
        .step-two-form .is-invalid-group .form-check-input { border-color: #b91c1c; }
        @media (prefers-reduced-motion: reduce) {
            .step-two-form * { transition: none !important; }
        }
    </style>
@endsection

@section('content')
    <!-- start first section -->
    <section class="first-section-form">
        <div class="container box-for-form">
            <div class="container">
                <div class="main-box-for-form px-0 mb-2">
                    <nav class="description-for-the-box" aria-label="مراحل طلب التأمين">
                        <ol class="d-flex justify-content-between list-unstyled mb-0">
                            <li class="active">
                                <div id="step1">
                                    <div class="step d-inline-flex justify-content-center align-items-center" aria-hidden="true">
                                        1
                                    </div>
                                    <div class="title">البيانات الأساسية</div>
                                    <div class="mobile-title" aria-hidden="true">البيانات الأساسية</div>
                                </div>
                            </li>
                            <li class="active" aria-current="step">
                                <div id="step2">
                                    <div class="step d-inline-flex justify-content-center align-items-center" aria-hidden="true">
                                        2
                                    </div>
                                    <div class="title">بيانات التأمين</div>
                                    <div class="mobile-title" aria-hidden="true">بيانات التأمين</div>
                                </div>
                            </li>
                            <li class="">
                                <div id="step3">
                                    <div class="step d-inline-flex justify-content-center align-items-center" aria-hidden="true">
                                        3
                                    </div>
                                    <div class="title">قائمة الأسعار</div>
                                    <div class="mobile-title" aria-hidden="true">قائمة الأسعار</div>
                                </div>
                            </li>
                            <li class="">
                                <div id="step4">
                                    <div class="step d-inline-flex justify-content-center align-items-center" aria-hidden="true">
                                        4
                                    </div>
                                    <div class="title">الدفع</div>
                                    <div class="mobile-title" aria-hidden="true">الدفع</div>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>

                <div class="container">
                    <div class="main-form">
                        <div class="container">
                            <div class="title-of-form">
                                <h2 id="step_two_title">بيانات المركبة والتأمين</h2>
                                <p id="step_two_desc">يرجى إدخال تفاصيل المركبة واختيار نوع التأمين المطلوب. الحقول المميزة بعلامة <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">نجمة</span> إلزامية.</p>
                            </div>

                            <form id="form" class="step-two-form" action="{{ route('stepTwoAction') }}" method="POST" novalidate
                                aria-labelledby="step_two_title" aria-describedby="step_two_desc">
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
                                            <input type="text" id="client_name" readonly aria-readonly="true" autocomplete="name"
                                                class="ta form-control input-of-buy bg-light"
                                                value="{{ $client->first_name ?? ($client->name ?? 'عميلنا العزيز') }}">
                                        </div>

                                        <!-- رقم الهاتف -->
                                        <div class="mt-3 field-group">
                                            <label for="phone" class="form-label">رقم الهاتف <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <input class="ta form-control input-of-buy @error('phone') is-invalid @enderror" type="tel"
                                                id="phone" placeholder="05XXXXXXXX" inputmode="numeric" autocomplete="off"
                                                maxlength="10" name="phone" aria-required="true"
                                                aria-describedby="phone_hint phone_error"
                                                aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                                                value="{{ old('phone') ?? ($client->phone ?? '') }}">
                                            <p id="phone_hint" class="field-hint">10 أرقام تبدأ بـ 05</p>
                                            <p id="phone_error" class="field-error @error('phone') @else d-none @enderror"
                                                data-error-for="phone" role="alert">@error('phone'){{ $message }}@enderror</p>
                                        </div>

                                        <!-- الشركة المصنعة وفئة المركبة -->
                                        <div class="mt-3 field-group">
                                            <label for="car_type" class="form-label">الشركة المصنعة وفئة المركبة <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <input type="text" value="{{ old('car_type') }}"
                                                placeholder="مثال: تويوتا كامري / هيونداي سوناتا" name="car_type"
                                                class="ta form-control input-of-buy @error('car_type') is-invalid @enderror" id="car_type"
                                                aria-required="true" autocomplete="off"
                                                aria-describedby="car_type_error"
                                                aria-invalid="{{ $errors->has('car_type') ? 'true' : 'false' }}">
                                            <p id="car_type_error" class="field-error @error('car_type') @else d-none @enderror"
                                                data-error-for="car_type" role="alert">@error('car_type'){{ $message }}@enderror</p>
                                        </div>

                                        <!-- القيمة التقديرية للسيارة -->
                                        <div class="mt-3 field-group">
                                            <label for="estimated_car_value" class="form-label">القيمة التقديرية للمركبة (ر.س) <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <input class="ta form-control input-of-buy @error('estimated_car_value') is-invalid @enderror"
                                                id="estimated_car_value" type="number" inputmode="numeric" placeholder="أدخل القيمة بالأرقام فقط"
                                                name="estimated_car_value" aria-required="true"
                                                aria-describedby="estimated_car_value_error"
                                                aria-invalid="{{ $errors->has('estimated_car_value') ? 'true' : 'false' }}"
                                                value="{{ old('estimated_car_value') ?? '' }}">
                                            <p id="estimated_car_value_error" class="field-error @error('estimated_car_value') @else d-none @enderror"
                                                data-error-for="estimated_car_value" role="alert">@error('estimated_car_value'){{ $message }}@enderror</p>
                                        </div>

                                        <!-- اختيار نوع التأمين -->
                                        <div class="mt-3 field-group">
                                            <label for="insurance_type" class="form-label">نوع التأمين <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <select class="ta form-control input-of-buy @error('insurance_type') is-invalid @enderror"
                                                name="insurance_type" id="insurance_type" aria-required="true"
                                                aria-describedby="insurance_type_error"
                                                aria-invalid="{{ $errors->has('insurance_type') ? 'true' : 'false' }}">
                                                <option value="1" {{ (old('insurance_type') == '1' || !old('insurance_type')) ? 'selected' : '' }}>تأمين ضد الغير</option>
                                                <option value="2" {{ old('insurance_type') == '2' ? 'selected' : '' }}>تأمين شامل</option>
                                            </select>
                                            <p id="insurance_type_error" class="field-error @error('insurance_type') @else d-none @enderror"
                                                data-error-for="insurance_type" role="alert">@error('insurance_type'){{ $message }}@enderror</p>
                                        </div>
                                    </div>

                                    <!-- العمود الثاني -->
                                    <div class="col-lg-6">
                                        <!-- سنة الصنع -->
                                        <div class="mt-3 field-group">
                                            <label for="car_made_at" class="form-label">سنة الصنع <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <input class="ta form-control input-of-buy @error('car_made_at') is-invalid @enderror"
                                                type="tel" id="car_made_at" placeholder="مثال: 2022"
                                                maxlength="4" inputmode="numeric" name="car_made_at" aria-required="true" autocomplete="off"
                                                aria-describedby="car_made_at_error"
                                                aria-invalid="{{ $errors->has('car_made_at') ? 'true' : 'false' }}"
                                                value="{{ old('car_made_at') ?? '' }}">
                                            <p id="car_made_at_error" class="field-error @error('car_made_at') @else d-none @enderror"
                                                data-error-for="car_made_at" role="alert">@error('car_made_at'){{ $message }}@enderror</p>
                                        </div>

                                        <!-- تاريخ بدء الوثيقة -->
                                        <div class="mt-3 field-group">
                                            <label for="contractStartedAt" class="form-label">تاريخ بدء الوثيقة <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <input class="ta form-control input-of-buy @error('contract_started_at') is-invalid @enderror"
                                                type="date" name="contract_started_at" id="contractStartedAt" aria-required="true"
                                                data-field="contract_started_at"
                                                aria-describedby="contract_started_at_error"
                                                aria-invalid="{{ $errors->has('contract_started_at') ? 'true' : 'false' }}"
                                                value="{{ old('contract_started_at') ?? '' }}">
                                            <p id="contract_started_at_error" class="field-error @error('contract_started_at') @else d-none @enderror"
                                                data-error-for="contract_started_at" role="alert">@error('contract_started_at'){{ $message }}@enderror</p>
                                        </div>

                                        <!-- الغرض من استخدام السيارة -->
                                        <div class="mt-3 field-group">
                                            <label for="use_car_for" class="form-label">الغرض من الاستخدام <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></label>
                                            <select class="ta form-control input-of-buy @error('use_car_for') is-invalid @enderror"
                                                name="use_car_for" id="use_car_for" aria-required="true"
                                                aria-describedby="use_car_for_error"
                                                aria-invalid="{{ $errors->has('use_car_for') ? 'true' : 'false' }}">
                                                <option selected value="0">شخصي</option>
                                                <option value="1">تجاري</option>
                                                <option value="2">تأجير</option>
                                                <option value="3">نقل الركاب أو تطبيقات التوصيل</option>
                                                <option value="4">نقل مشتقات نفطية</option>
                                            </select>
                                            <p id="use_car_for_error" class="field-error @error('use_car_for') @else d-none @enderror"
                                                data-error-for="use_car_for" role="alert">@error('use_car_for'){{ $message }}@enderror</p>
                                        </div>

                                        <!-- مكان الإصلاح -->
                                        <fieldset class="mt-3 field-group {{ $errors->has('repair_in') ? 'is-invalid-group' : '' }}" id="repair_in_group"
                                            role="radiogroup" aria-required="true" data-field="repair_in"
                                            aria-describedby="repair_in_error"
                                                aria-invalid="{{ $errors->has('repair_in') ? 'true' : 'false' }}">
                                            <legend class="form-label">مكان الإصلاح <span class="text-danger" aria-hidden="true">*</span><span class="sr-only-step">(إلزامي)</span></legend>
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
                                            <p id="repair_in_error" class="field-error @error('repair_in') @else d-none @enderror"
                                                data-error-for="repair_in" role="alert">@error('repair_in'){{ $message }}@enderror</p>
                                        </fieldset>

                                        <!-- شروط الموافقة والتفويض -->
                                        <div class="mt-4">
                                            <div class="form-check">
                                                <input class="form-check-input mx-2" type="checkbox"
                                                    value="1" id="accept_conditions" aria-describedby="submit_hint">
                                                <label class="form-check-label small text-muted" for="accept_conditions">
                                                    أوافق على منح منصة تأميني الحق في الاستعلام عن بياناتي وبيانات مركبتي من الجهات المعنية لأجل إصدار التسعيرة.
                                                </label>
                                            </div>
                                        </div>

                                        <p id="submit_hint" class="text-muted small mt-2 mb-0" aria-live="polite">يُفعَّل زر المتابعة بعد الموافقة على الشروط (يمكنك استخدام مفتاح المسافة لتحديد المربع).</p>
                                        <div class="btn-info-box mt-3" id="accept_conditions_hidden">
                                            <button data-testid="homeTplAndCompSubmit"
                                                class="ta btn btn-secondary btn-sm mt-2 w-100 py-2" type="submit" disabled aria-disabled="true"
                                                aria-describedby="submit_hint" id="submit_button">متابعة وعرض الأسعار</button>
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
            $("#submit_button").prop("disabled", !checked).attr("aria-disabled", checked ? "false" : "true");
            $("#submit_hint").text(checked
                ? 'تم تفعيل زر «متابعة وعرض الأسعار».'
                : 'يُفعَّل زر المتابعة بعد الموافقة على الشروط (يمكنك استخدام مفتاح المسافة لتحديد المربع).');
        });

        // مفاتيح التنقل والاختصارات يجب ألا تُمنع (Enter للإرسال، Tab، الأسهم، Home/End، Ctrl/Cmd+A/C/V/X/Z)
        function isNavigationKey(event) {
            if (event.ctrlKey || event.metaKey || event.altKey) return true;
            return ['Enter', 'Tab', 'Backspace', 'Delete', 'Escape', 'ArrowLeft', 'ArrowRight',
                'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key);
        }

        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(event) {
                event.target.value = event.target.value.replace(/\D/g, '').slice(0, 10);
            });
            phoneInput.addEventListener('keypress', function(event) {
                if (isNavigationKey(event)) return;
                if (!/^\d$/.test(event.key) || event.target.value.length >= 10) {
                    event.preventDefault();
                }
            });
        }

        const estimatedCarValue = document.getElementById('estimated_car_value');
        if (estimatedCarValue) {
            estimatedCarValue.addEventListener('keydown', function(event) {
                if (isNavigationKey(event)) {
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
                if (isNavigationKey(event)) return;
                if (!/^\d$/.test(event.key) || event.target.value.length >= 4) {
                    event.preventDefault();
                }
            });
        }
        // ===== رسائل التحقق العربية (واجهة فقط؛ قواعد الخادم في StepTwoRequest كما هي) =====
        // عرض موحّد: كل حقل له عنصر خطأ #<name>_error مربوط عبر aria-describedby، و aria-invalid يُحدَّث معه.
        const stepTwoValidators = {
            phone: function(value) {
                if (!value) return 'يرجى إدخال رقم الهاتف';
                if (!/^05/.test(value)) return 'رقم الهاتف يجب أن يبدأ بـ 05';
                if (!/^05\d{8}$/.test(value)) return 'رقم الهاتف يجب أن يتكون من 10 أرقام، مثال: 0512345678';
                return '';
            },
            estimated_car_value: function(value) {
                if (!value) return 'يرجى إدخال القيمة التقديرية للمركبة';
                if (!/^\d+$/.test(value)) return 'القيمة التقديرية يجب أن تكون أرقاماً فقط بدون فواصل أو رموز';
                if (Number(value) <= 0) return 'القيمة التقديرية يجب أن تكون أكبر من صفر';
                return '';
            },
            insurance_type: function(value) {
                if (!value) return 'يرجى اختيار نوع التأمين';
                if (!['1', '2'].includes(value)) return 'يرجى اختيار نوع تأمين صحيح: شامل أو ضد الغير';
                return '';
            }
        };

        // اسم الحقل ← العنصر الذي يحمل aria-invalid
        const stepTwoFieldControls = {
            phone: 'phone',
            car_type: 'car_type',
            estimated_car_value: 'estimated_car_value',
            insurance_type: 'insurance_type',
            car_made_at: 'car_made_at',
            contract_started_at: 'contractStartedAt',
            use_car_for: 'use_car_for',
            repair_in: 'repair_in_group'
        };

        function setStepTwoFieldError(field, message) {
            const control = document.getElementById(stepTwoFieldControls[field]);
            const box = document.getElementById(field + '_error');
            if (!control || !box) return;
            const hasError = !!message;
            control.setAttribute('aria-invalid', hasError ? 'true' : 'false');
            if (control.tagName === 'FIELDSET') {
                control.classList.toggle('is-invalid-group', hasError);
            } else {
                control.classList.toggle('is-invalid', hasError);
            }
            box.textContent = message || '';
            box.classList.toggle('d-none', !hasError);
        }

        function validateStepTwoField(field) {
            const input = document.getElementById(stepTwoFieldControls[field]);
            if (!input || !stepTwoValidators[field]) return true;
            const message = stepTwoValidators[field](String(input.value || '').trim());
            setStepTwoFieldError(field, message);
            return !message;
        }

        Object.keys(stepTwoFieldControls).forEach(function(field) {
            const control = document.getElementById(stepTwoFieldControls[field]);
            if (!control) return;
            const isChoice = control.tagName === 'SELECT' || control.tagName === 'FIELDSET' || control.type === 'date';

            if (stepTwoValidators[field]) {
                control.addEventListener('blur', function() { validateStepTwoField(field); });
            }
            control.addEventListener(isChoice ? 'change' : 'input', function() {
                if (control.getAttribute('aria-invalid') !== 'true') return;
                if (stepTwoValidators[field]) {
                    validateStepTwoField(field);
                } else {
                    // خطأ قادم من الخادم: يُزال بمجرد تعديل المستخدم للحقل، ويعيد الخادم التحقق عند الإرسال
                    setStepTwoFieldError(field, '');
                }
            });
        });

        const stepTwoForm = document.getElementById('form');
        if (stepTwoForm) {
            stepTwoForm.addEventListener('submit', function(event) {
                let firstInvalid = null;
                Object.keys(stepTwoValidators).forEach(function(field) {
                    if (!validateStepTwoField(field) && !firstInvalid) {
                        firstInvalid = document.getElementById(stepTwoFieldControls[field]);
                    }
                });
                if (firstInvalid) {
                    event.preventDefault();
                    firstInvalid.focus();
                }
            });
        }

        // عند العودة بأخطاء من الخادم: نقل التركيز إلى أول حقل فيه خطأ
        document.addEventListener('DOMContentLoaded', function() {
            const firstServerError = document.querySelector('.step-two-form [aria-invalid="true"]');
            if (!firstServerError) return;
            const target = firstServerError.tagName === 'FIELDSET'
                ? firstServerError.querySelector('input:checked, input')
                : firstServerError;
            if (target) target.focus();
        });
    </script>
@endsection
