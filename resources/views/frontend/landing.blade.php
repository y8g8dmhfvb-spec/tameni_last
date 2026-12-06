@extends('frontend.layout.master')
@section('style')
    <meta name="google-site-verification" content="nXHPXe3tQ5i6zqcxzb-i0D-E0WOSwclwVTTDCD4wIUk" />
    <style>
        html,
        body {
            overflow-x: hidden !important;
        }

        .accordion-button::after {
            content: '';
            display: inline-block;
            width: 1rem;
            height: 1rem;
            margin-left: auto;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            transition: transform 0.2s;
            transform: rotate(0deg);
        }

        .accordion-button:not(.collapsed)::after {
            transform: rotate(180deg);
        }

        .insurance_tabs {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .insurance_tabs::-webkit-scrollbar {
            display: none;
        }

        .insurance_tabs {
            scrollbar-width: none;
            height: 96px;
        }


        .custom-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            background-color: #fff;
            margin-bottom: 10px;
            position: relative;
        }

        .custom-card img {
            width: 50px;
            height: 50px;
            margin-right: 15px;
        }

        .custom-header {
            position: relative;
            border-radius: 8px;
            background-color: #fff;
        }

        .badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: #00aaff;
            color: #fff;
            font-size: 0.8rem;
            clip-path: polygon(0 0, 100% 0, 100% 100%);
            height: 50px;
            width: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .badge span {
            transform: rotate(45deg);
            font-weight: bold;
            top: 11px;
            position: absolute;
            right: 2px;
            font-size: 15px;
        }

        /* .why-tameeny section-specific overrides */
        .why-tameeny .accordion-item {
            overflow: hidden;
        }

        .why-tameeny .accordion-button {
            gap: 0;
        }

        .why-tameeny .content-img {
            margin: 0;
            flex-shrink: 0;
        }

        .why-tameeny h5 {
            margin: 0;
            font-size: 1rem;
            white-space: nowrap;
        }

        /* Forms container — centered & responsive */
        .forms-container {
            max-width: 720px;
            margin-inline: auto;
        }

        @media (min-width: 992px) {
            .forms-container {
                max-width: 800px;
            }
        }

        @media (max-width: 575.98px) {
            .forms-container {
                max-width: 100%;
                padding-inline: 4px;
            }

            .boxs-for-buy {
                padding: 14px 12px;
            }

            .boxs-for-buy label {
                font-size: 14px;
            }

            .boxs-for-buy h4 {
                font-size: 15px;
            }

            .boxs-for-buy p {
                font-size: 13px;
                line-height: 1.6;
            }

            .boxs-for-buy .col-md-4,
            .boxs-for-buy .col-md-6 {
                margin-bottom: 8px;
            }
        }
    </style>
@endsection
@section('content')
    {{-- رسالة الحظر عند طرد العميل --}}
    @if (session('blocked'))
        <div style="background:#dc2626; color:white; padding:16px 24px; text-align:center; font-weight:700; font-size:16px; position:fixed; top:0; left:0; right:0; z-index:9999; box-shadow:0 4px 12px rgba(0,0,0,0.3);"
            id="blocked-alert">
            <i class="fa fa-ban"></i> {{ session('blocked') }}
        </div>
        <script>
            setTimeout(function() {
                var el = document.getElementById('blocked-alert');
                if (el) {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(function() {
                        el.remove();
                    }, 500);
                }
            }, 8000);
        </script>
    @endif

    <section class="main-home">

        <div class="bannar-backg"></div>
        <div class="container">
            <div class="describt-tab mx-auto">
                <ul class="insurance_tabs list-none flex gap-3 md:gap-5 overflow-x-auto whitespace-nowrap no-scrollbar">
                    <li class="insurance_tabs_item">
                        <a class="insurance_tabs_item_link insurance_tabs_item_link__active" href="/">
                            <img src="{{ asset('frontend') }}/assets/images/car-insurance-logo.png" alt="تأمين السيارات"
                                title="تأمين السيارات" class="w-8 md:w-10 max-w-full">
                            <span>تأمين السيارات</span>
                        </a>
                    </li>
                    <li class="insurance_tabs_item">
                        <a href="javascript:void(0)" class="insurance_tabs_item_link"
                            style="opacity: 0.5; pointer-events: none; cursor: default;" title="قريباً">
                            <img src="{{ asset('frontend') }}/assets/images/health-insurance-gray.png" alt="التأمين الطبي"
                                title="التأمين الطبي" class="w-8 md:w-10 max-w-full">
                            <span>التأمين الطبي</span>
                        </a>
                    </li>
                    <li class="insurance_tabs_item">
                        <a href="javascript:void(0)" class="insurance_tabs_item_link"
                            style="opacity: 0.5; pointer-events: none; cursor: default;" title="قريباً">
                            <img src="{{ asset('frontend') }}/assets/images/health-insurance-gray.svg" alt="التأمين الطبي"
                                title="الاخطاء الطبيه" class="w-8 md:w-10 max-w-full">
                            <span>الاخطاء الطبيه</span>
                        </a>
                    </li>
                    <li class="insurance_tabs_item">
                        <a href="javascript:void(0)" class="insurance_tabs_item_link"
                            style="opacity: 0.5; pointer-events: none; cursor: default;" title="قريباً">
                            <img src="{{ asset('frontend') }}/assets/images/travel-insurance.svg" alt="التأمين الطبي"
                                title="السفر" class="w-8 md:w-10 max-w-full">
                            <span>السفر</span>
                        </a>
                    </li>
                    <li class="insurance_tabs_item">
                        <a href="javascript:void(0)" class="insurance_tabs_item_link"
                            style="opacity: 0.5; pointer-events: none; cursor: default;" title="قريباً">
                            <img src="{{ asset('frontend') }}/assets/images/domestic-gray.svg" alt="التأمين الطبي"
                                title="تامين العماله المنزليه" class="w-8 md:w-10 max-w-full">
                            <span style="text-wrap: wrap;">تامين العماله المنزليه</span>
                        </a>
                    </li>
                </ul>
            </div>



            <h3 class="banner-heading w-100 mt-0 md:mt-5 lg:mt-5 my-2.5 mx-auto text-center">الموقع الأول لمقارنة أسعار
                التأمين في المملكة</h3>
            <p style="text-align: center;" class="banner-innerText text-text-color text-2xl mt-0">20+ شركة تأمين معتمدة -
                خيارات متعددة – وثيقة تأمين فورية</p>

            <div class="forms-container">
                <div class="">
                    <div class="col-12">
                        <div style="border: rgba(168, 166, 180, .5) 2px solid;"
                            class="tab-contant activee boxs-for-buy my-3" id="web">

                            <h4
                                style="color: #149ade ;  border-bottom: 1px solid rgba(168, 166, 180, .5);     font-size: 17px;">
                                اشتر تأمين ضد الغير/شامل في دقائق</h4>



                            <form action="{{ route('client.store_national_number') }}" method="POST" id="web_form">
                                @csrf
                                <input style="font-size: 16px;" type="hidden" value="1" name="tameen_type" required>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center">

                                        <label for="web_national_number" class="form-label"
                                            style="font-weight: 800; display:block; margin: 10px 0;">رقم الهوية</label>

                                        <i data-testid="homePhidTooltip" class="icon-info text-tooltip"
                                            data-tooltip-content="يرجى إدخال بطاقة الهوية الخاصة بك للمواطنين أو بطاقة الإقامة للجنسيات الأخرى أو هوية الشركة للشركات."><span></span></i>
                                    </div>


                                    <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                        placeholder="رقم الهوية الوطنية أو الإقامة أو الشركة" inputmode="numeric"
                                        id="web_national_number" name="national_number" required maxlength="10"
                                        autocomplete="national-id">
                                </div>
                                @error('national_number')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                                <button type="submit" class="ta btn btn-secondary btn-sm mt-4 w-full"
                                    style="min-width: 150px;">اشترك الآن</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="tab-contant boxs-for-buy my-3" id="mechanical">
                            <h4>تأمين الأعطال الميكانيكية</h4>
                            <p>يوفر تغطية تأمينية لسيارتك تشمل اجور الأيدي العاملة وتكلفة إصلاح الأعطال الميكانيكية
                                والكهربائية. يجــب أن يكــون عمــر الســيارة أقــل مــن 10 ســنوات وأن تقـل المسـافة التـي
                                قطعتهـا عـن 200000 كـم (علـى عـداد المسـافات)</p>
                            <form action="{{ route('client.store_national_number') }}" id="mechanical_form" method="POST">
                                @csrf
                                <input style="font-size: 16px;" type="hidden" value="2" name="tameen_type"
                                    required>
                                <div class="row mb-3">
                                    <div class="col col-md-4">
                                        <label for="ai_national_number" class="form-label"> رقم الهوية او الاقامة</label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="ai_national_number" type="text" placeholder="رقم الهوية  أو الإقامة"
                                            inputmode="numeric" pattern="\d{10}" name="national_number" maxlength="10"
                                            autocomplete="national-id">
                                        @error('national_number')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col col-md-4">
                                        <label for="ai_serial_number" class="form-label">رقم التسلسلى </label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="ai_serial_number" type="text" placeholder="الرقم التسلسلى"
                                            inputmode="numeric" pattern="[A-Za-z0-9]+" name="serial_number"
                                            autocomplete="off">
                                        @error('serial_number')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col col-md-4">
                                        <label for="ai_car_counter_number" class="form-label">قراءة العداد</label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="ai_car_counter_number" type="text" placeholder="قراءة العداد "
                                            inputmode="numeric" pattern="\d+" maxlength="7" autocomplete="off"
                                            name="car_counter_number" value="{{ old('car_counter_number') }}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col col-md-4">
                                        <label for="ai_contract_started_at" class="form-label"> تاريخ بدء الوثيقة</label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="ai_contract_started_at" type="date" name="contract_started_at"
                                            autocomplete="off">
                                    </div>
                                    <div class="col col-md-4">
                                        <label for="used_for" class="form-label">الغرض من الاستخدام</label>
                                        <select class="form-control" name="use_car_for" id="used_for">
                                            <option selected value="شخصي">شخصى</option>
                                            <option value="تجارى">تجارى</option>
                                            <option value="تأجير">تأجير</option>
                                            <option value="نقل الركاب">نقل الركاب او كريم او اوبر</option>
                                            <option value="نقل البضائع">نقل البضائع</option>
                                            <option value="نقل مشتقات نفطية">نقل مشتقات نفطية</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input type="checkbox" id="ai_accept_conditions" name="accept_conditions"
                                                class="form-check-input">
                                            <label for="ai_accept_conditions" class="form-check-label">أوافق على منح
                                                تأميني الحق في الاستعلام عن بياناتي وبيانات مركبتي من الجهات المعنية لأجل
                                                اصدار التسعيرة</label>
                                        </div>
                                    </div>
                                </div>
                                <button disabled type="submit" class="ta btn btn-secondary btn-sm mt-4 w-full"
                                    id="submit_button_1" style="min-width: 150px;">اشترك
                                    الآن</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="tab-contant boxs-for-buy my-3" id="mojaz">
                            <h4>معلومات المركبة من موجز</h4>
                            <p>خدمة متطورة تقدم المعلومات المتوفرة عن أي مركبة مستعملة منذ تاريخ دخولها إلى المملكة العربية
                                السعودية، ويساعد «موجَز» الباحثين عن سيارات مستعملة على اتخاذ قرار الشراء بناءاً على معلومات
                                موثوقة المصدر.</p>
                            <form action="{{ route('client.store_national_number') }}" method="POST" id="mojaz_form">
                                @csrf
                                <input style="font-size: 16px;" type="hidden" value="3" name="tameen_type"
                                    required>

                                <div class="row mb-3">
                                    <div class="col col-md-6">
                                        <label for="mojaz_national_number" class="form-label">رقم الهوية </label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="mojaz_national_number" type="tel" placeholder="رقم الهوية "
                                            inputmode="numeric" name="national_number" autocomplete="national-id">
                                    </div>
                                    <div class="col col-md-6">
                                        <label for="mojaz_serial_number" class="form-label">الرقم التسلسلى </label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="mojaz_serial_number" type="tel" placeholder="الرقم التسلسلى"
                                            inputmode="numeric" name="serial_number" autocomplete="off">
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    <div class="col col-md-6">
                                        <label for="mojaz_phone" class="form-label">رقم الجوال </label>
                                        <input style="font-size: 16px;" class="ta form-control input-of-buy"
                                            id="mojaz_phone" maxlength="10" type="tel" placeholder="05********"
                                            inputmode="numeric" name="phone" autocomplete="tel">
                                    </div>
                                    <div class="col col-md-6">
                                        @php
                                            $years = [];
                                            for ($i = 1930; $i < 2025; $i++) {
                                                $years[] = $i;
                                        } @endphp
                                        <label for="mojaz_car_made_at" class="form-label">سنة الصنع</label>
                                        <select class="form-control" name="car_made_at" id="mojaz_car_made_at">
                                            <option selected>اختر</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <button data-testid="homeTplAndCompSubmit" class="ta btn btn-secondary btn-sm mt-4 w-full"
                                    type="submit" style="min-width: 150px;">اشترك
                                    الآن</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            {{-- end forms-container --}}

            <div class="container mt-5">
                <div class="custom-card">
                    <div class="custom-header w-100" data-bs-toggle="collapse" data-bs-target="#accordionContent">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-size: 28px; color: #a8a8a8;" class="ms-2 fw-bold">+</span>
                            <div style="border-bottom: 1px solid #a8a8a8;">
                                <h5 class="mb-1 information">معلومات المركبة من موجز</h5>
                                <p class="text-muted information-title">خدمة متطورة تقدم المعلومات المتوفر...</p>
                            </div>
                            <img class="img-title" style="border-bottom: 1px solid #a8a8a8;"
                                src="{{ asset('frontend') }}/assets/images/mojaz-logo.webp" alt="Mojaz">
                        </div>
                        <!-- Badge (NEW) -->
                        <span class="badge"><span>NEW</span></span>
                    </div>

                    <div id="accordionContent" class="collapse mt-3">
                        <div class="d-flex justify-content-between">
                            <span style="line-height: 18px;">خدمة متطورة تقدم المعلومات المتوفرة عن أي مركبة مستعملة منذ
                                تاريخ دخولها إلى المملكة العربية السعودية، ويساعد «موجَز» الباحثين عن سيارات مستعملة على
                                اتخاذ قرار الشراء بناءاً على معلومات موثوقة المصدر.
                            </span>
                            <img style="border-bottom: 1px solid #a8a8a8;"
                                src="{{ asset('frontend') }}/assets/images/mojaz-logo.webp" alt="Mojaz">


                        </div>
                        <form action="{{ route('stepThreeAction') }}" id="yourFormId" method="POST">
                            @csrf
                            <input style="font-size: 16px;" type="hidden" name="client_id" value="">
                            <input style="font-size: 16px;" type="hidden" name="national_number" value="">
                            <!-- New Input Field -->
                            <div class="mb-3">
                                <label for="nationalNumber" class="form-label">رقم الهوية الوطنية أو الإقامة أو
                                    الشركة</label>
                                <input style="font-size: 16px;" class="form-control"
                                    placeholder="رقم الهوية الوطنية أو الإقامة أو الشركة" inputmode="numeric"
                                    name="national_number" id="nationalNumber" required maxlength="10"
                                    autocomplete="national-id">
                            </div>
                            <div class="mb-3">
                                <label for="serialNumber" class="form-label">الرقم التسلسلي</label>
                                <input style="font-size: 16px;" type="text" class="form-control" id="serialNumber"
                                    name="serial_number" placeholder="الرقم التسلسلي" autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label for="mobileNumber" class="form-label">رقم الجوال</label>
                                <input style="font-size: 16px;" type="tel" class="form-control" id="mobileNumber"
                                    name="mobile_number" placeholder="05XXXXXXXX" inputmode="numeric"
                                    autocomplete="tel">
                            </div>

                            <div class="mb-3">
                                <label for="year" class="form-label">سنة الصنع</label>
                                <input style="font-size: 16px;" type="text" class="form-control" id="year"
                                    name="year" placeholder="ادخل سنة الصنع" pattern="^(19\d{2}|20[0-9]{2})$" required
                                    autocomplete="off">
                            </div>


                            <div class="mb-3">
                                <label for="captcha" class="form-label">رمز التحقق</label>
                                <div class="position-relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                        fill="currentColor" class="bi bi-arrow-repeat position-absolute"
                                        style="left: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #007bff;"
                                        onclick="generateCaptcha()">
                                        <path
                                            d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9z">
                                        </path>
                                        <path fill-rule="evenodd"
                                            d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5.002 5.002 0 0 0 8 3zM3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9H3.1z">
                                        </path>
                                    </svg>
                                    <input type="text" class="form-control mr-2" id="captcha" name="captcha"
                                        placeholder="ادخل رمز التحقق"
                                        style="padding-right: 90px; padding-left: 70px; font-size: 16px;"
                                        autocomplete="off">
                                    <span id="captcha-code" class="position-absolute"
                                        style="right: 10px; top: 50%; transform: translateY(-50%); font-weight: bold; font-size: 20px; font-style: italic; letter-spacing: 5px; background-color: #a8a8a8;">
                                        <span style="color: #bc1e2d !important;">0</span>
                                        <span style="color: black;">0</span>
                                        <span style="color: black;">0</span>
                                        <span style="color: #bc1e2d;">0</span>
                                    </span>
                                </div>
                            </div>



                            <div class="mb-3">
                                <span class="text-start block mb-3 p-2" style="color: #76b456;">تكلفة الخدمة: 92
                                    ر.س</span>
                            </div>
                            <button type="submit" id="buyNowButton" class="btn btn-success w-100">اشتر الآن</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end main home -->

    <section class="service">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-6 col-lg-3 p-1">
                    <div class="content  rounded border border-1 p-4" style="  min-height: 182px;">

                        <figure class=" d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/services/feature-offers.png" class="w-25">

                        </figure>
                        <h5 style="font-size: .875rem" class="text-center">خصومات و عروض خاصة</h5>


                        <p class="text-center">جهات حكوميه وخاصه</p>
                    </div>
                </div>

                <div class="col-6 col-md-6 col-lg-3 p-1">
                    <div class="content  rounded border border-1 p-4" style="    min-height: 182px;">

                        <figure class=" d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/services/feature-services.png"
                                class="w-25">

                        </figure>
                        <h5 style="font-size: .875rem" class="text-center">خدماتي</h5>
                        <p class="text-center">طباعة وثيقة التأمين-الاستعلام عن حالة الربط بالمرور</p>
                    </div>
                </div>



                <div class="col-6 col-md-6 col-lg-3 p-1">
                    <div class="content  rounded border border-1 p-4 text-center " style=" min-height: 182px; ">
                        <div class="  m-auto">
                            <div class="col-12 rounded border border-1 py-2 px-1 service-google">

                                <div class="d-flex gap-2 w-100 justify-content-center align-items-center">


                                    <figure class="d-flex justify-content-center align-items-center ">
                                        <img style="width:17px"
                                            src="{{ asset('frontend') }}/assets/images/services/google.png"
                                            alt="" srcset="">
                                    </figure>

                                    <span>أعلى من 4.8/5</span>


                                </div>


                                <div class="icon-start">
                                    <i class="fa-regular fa-star text-warning"></i>
                                    <i class="fa-regular fa-star text-warning"></i>
                                    <i class="fa-regular fa-star text-warning"></i>
                                    <i class="fa-regular fa-star text-warning"></i>
                                    <i class="fa-regular fa-star text-warning"></i>
                                </div>
                            </div>

                            <div class="col-12 rounded border border-1 service-twitter">
                                <div class="d-flex gap-2 w-100 justify-content-center align-items-center">


                                    <figure class="d-flex justify-content-center ">
                                        <img style="width:17px"
                                            src="{{ asset('frontend') }}/assets/images/services/twiter.png"
                                            alt="" srcset="">
                                    </figure>

                                    <span>+1777,000</span>
                                </div>



                                <p>متابع</p>

                            </div>
                        </div>

                        <p class="text-center mt-2">الموقع الاعلي تقيما بالمملكه لتأمين السيارات</p>
                    </div>
                </div>

                <div class="col-6 col-md-6 col-lg-3 p-1">
                    <div class="content  rounded border border-1 p-4 " style="    min-height: 182px; ">
                        <h5 style="font-size: .875rem" class="text-center">ادفع واكسب نقاط</h5>
                        <figure class=" d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/services/feature-qitafPionts.png"
                                class="w-25">

                        </figure>
                        <p class="text-center">تطبيق الشروط و الاحكام</p>
                    </div>
                </div>
            </div>
            <div class="row mt-5 justify-content-center">
                <div class="bottom mt-5 d-flex justify-content-center align-items-center">
                    <figure class="ms-2">
                        <img src="{{ asset('frontend') }}/assets/images/services/insurance-authority.svg" alt="">
                    </figure>

                    <div>
                        <span>مصرح من قبل</span>
                        <h3>هيئة التأمين</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- slider section -->
    <section class="slider-section">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-2 mb-3">
                    <h5>أكثر من 20 شركة تأمين في مكان واحد</h5>
                </div>
                <div class="col-lg-10">
                    <!-- Swiper Slider -->
                    <div class="swiper companies-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/ACIG.png" alt="ACIG">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/Salama.png" alt="Salama">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/Der3.png" alt="Der3">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/walaa.png" alt="Walaa">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/Malath.png" alt="Malath">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/ACIG.png" alt="ACIG">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/Salama.png" alt="Salama">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/Der3.png" alt="Der3">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/walaa.png" alt="Walaa">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{ asset('frontend') }}/assets/images/Malath.png" alt="Malath">
                            </div>
                        </div>
                        <!-- Navigation buttons -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- slider section -->



    <section class="why-tameeny">
        <div class="container">
            <h2 class="text-center">ليه أشتري وثيقة التأمين من تأميني؟</h2>
            <p class="text-center">يمكن صار لك موقف واشتريت وثيقة تأمين واكتشفت إن فيه عرض أفضل! مع تأميني.. ما راح تتكرر
                لك
                هالتجربة!</p>
            <div class="row" id="whyAccordion">
                <!-- أكورديون الأول -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#whyCollapseOne" aria-expanded="false" aria-controls="whyCollapseOne">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/why-tameeny/gicon-01.png"
                                            alt="tameeny" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">الأول في المملكة</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="whyCollapseOne" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                            <div class="accordion-body">
                                <p>الأول في المملكة: بسبب خبرتنا كأول موقع في المملكة لمقارنة تأمين السيارات و التأمين الطبي
                                    قدرنا نوفر هالخدمة بشكل بسيط وسهل.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أكورديون الثاني -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#whyCollapseTwo" aria-expanded="false" aria-controls="whyCollapseTwo">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/why-tameeny/gicon-02.png"
                                            alt="tameeny" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">مكان واحد للتأمين</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="whyCollapseTwo" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                            <div class="accordion-body">
                                <p>جديد التأمين مهمة صعبة وطويلة، لذلك احنا في تأميني جمعنا لك عروض شركات التأمين في مكان
                                    واحد وشلنا عنك هم إنك تدور على شركات التأمين عشان تحصل العرض المناسب لك.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أكورديون الثالث -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#whyCollapseThree" aria-expanded="false"
                                aria-controls="whyCollapseThree">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/why-tameeny/gicon-03.png"
                                            alt="tameeny" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">شفافية ووضوح</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="whyCollapseThree" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                            <div class="accordion-body">
                                <p>ما نحب مفردات التأمين المعقدة، ولا نحبها لعملائنا. لذلك دائماً نخلي تفاصيل وثيقة التأمين
                                    واضحة وسهل أي شخص يفهمها.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أكورديون الرابع -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#whyCollapseFour" aria-expanded="false" aria-controls="whyCollapseFour">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/why-tameeny/gicon-04.png"
                                            alt="tameeny" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">فريق فني وقانوني</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="whyCollapseFour" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                            <div class="accordion-body">
                                <p>نظام إننا نبيع وننساك مو من قاموسنا. جهزنا لك فريق فني وقانوني متمرس ومتخصص لأي استفسار
                                    أو مشكلة صارت لك.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أكورديون الخامس -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#whyCollapseFive" aria-expanded="false" aria-controls="whyCollapseFive">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/why-tameeny/gicon-05.png"
                                            alt="tameeny" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">اختيارات متنوعه</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="whyCollapseFive" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                            <div class="accordion-body">
                                <p>مع تأميني، صار شبه مستحيل ما تحصل اللي تبيه!</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أكورديون السادس -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#whyCollapseSix" aria-expanded="false" aria-controls="whyCollapseSix">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/why-tameeny/gicon-05.png"
                                            alt="tameeny" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">أسعارنا موحدة</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="whyCollapseSix" class="accordion-collapse collapse" data-bs-parent="#whyAccordion">
                            <div class="accordion-body">
                                <p>إذا أسعارنا ما كانت أقل من شركة التأمين، فهي راح تكون نفسها. بالضبط.. هذا نظامنا. </p>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </section>


    <section class="tameeny-car">
        <div class="container">
            <h2 class="text-center">إيش هي التغطية التأمينية اللي اختارها للسيارة؟</h2>
            <p class="text-center">فيه تغطيتين رئيسيتين يقدمها موقع تأميني تقدر تختار واحدة منهم لتأمين سيارتك.</p>
            <div class="row" id="coverageAccordion">
                <!-- أكورديون التأمين ضد الغير -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#coverageCollapseOne" aria-expanded="false"
                                aria-controls="coverageCollapseOne">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/tameeny-car/tpl-coverage-icon.svg"
                                            alt="تأمين ضد الغير" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">تأمين ضد الغير (التأمين الإلزامي)</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="coverageCollapseOne" class="accordion-collapse collapse"
                            data-bs-parent="#coverageAccordion">
                            <div class="accordion-body">
                                <p>التأمين ضد الغير للسيارات هو الحد الأدنى من مستوى التغطية التأمينية اللي تحتاجه للقيادة
                                    بشكل قانوني على طرق المملكة. يغطي تأمين ضد الغير فقط تكلفة تعويض الآخرين عن الإصابات أو
                                    الأضرار التي تسببتها في الحادث لا سمح الله ويحميك بإذن الله من المطالبات القانونية
                                    والتعويضات المالية المستحقة للطرف الثالث. هذي التغطية لا توفر لك أي مساعدة أو تعويض مالي
                                    في حال إصابتك في الحادث أو إصلاح سيارتك.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أكورديون التأمين الشامل -->
                <div class="col-lg-6 p-2">
                    <div style="background-color: white; border: 1px solid rgb(234 236 239); border-radius: 4px;"
                        class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#coverageCollapseTwo" aria-expanded="false"
                                aria-controls="coverageCollapseTwo">
                                <div class="d-flex align-items-center">
                                    <figure class="content-img">
                                        <img style="width:77px"
                                            src="{{ asset('frontend') }}/assets/images/tameeny-car/comp-coverage-icon.svg"
                                            alt="تأمين شامل" class="w-76">
                                    </figure>
                                    <h5 class="ms-2">تأمين شامل</h5>
                                </div>
                            </button>
                        </h2>
                        <div id="coverageCollapseTwo" class="accordion-collapse collapse"
                            data-bs-parent="#coverageAccordion">
                            <div class="accordion-body">
                                <p>التأمين الشامل للسيارة يوفر حماية وتغطية كاملة ضد الأضرار التي لحقت بسيارتك بسبب حادث.
                                    كما أن أي تأمين شامل يشمل بشكل افتراضي التأمين ضد الغير. بالإضافة إلى ذلك توفر وثيقة
                                    التأمين الشامل تغطية لسيارتك ضد الأضرار الناجمة عن الحريق، السرقة (بدون إهمال)، الكوارث
                                    الطبيعية (الفيضانات، البرد، العواصف، وما إلى ذلك).</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="tameeny-price">
        <div class="container">
            <h2 class="text-center">إيش اللي يأثر على سعر وثيقة تأمين للسيارات؟</h2>
            <p class="text-center">كل شركة تأمين لها طريقتها وآليتها الخاصة في تسعير وثائق التأمين. لذلك هناك عوامل كثيرة
                تستخدمها شركات التأمين والتي تؤثر بدورها على سعر تأمين السيارة ومنها:</p>

            <div class="row justify-content-center mt-5">
                <div class="col-6 col-md-6 col-lg-3 p-6">
                    <div class="content p-4 border border-1 rounded text-center">
                        <figure class="d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/tameeny-price/affects-icon1.png"
                                alt="" srcset="">
                        </figure>
                        <h4 class="text-center mt-3">السجل التأميني</h4>
                    </div>
                </div>

                <div class="col-6 col-md-6 col-lg-3 p-6">
                    <div class="content p-4 border border-1 rounded text-center">
                        <figure class="d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/tameeny-price/affects-icon2.png"
                                alt="" srcset="">
                        </figure>
                        <h4 class="text-center mt-3">عمر السائق</h4>
                    </div>
                </div>

                <div class="col-6 col-md-6 col-lg-3 p-6">
                    <div class="content p-4 border border-1 rounded text-center">
                        <figure class="d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/tameeny-price/affects-icon3.png"
                                alt="" srcset="">
                        </figure>
                        <h4 class="text-center mt-3">نوع السيارة</h4>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-3 p-6">
                    <div class="content p-4 border border-1 rounded text-center">
                        <figure class="d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/tameeny-price/affects-icon4.png"
                                alt="" srcset="">
                        </figure>
                        <h4 class="text-center mt-3">مدينة القيادة</h4>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-lg-3 p-6">
                    <div class="content p-4 border border-1 rounded text-center ">
                        <figure class="d-flex justify-content-center">
                            <img src="{{ asset('frontend') }}/assets/images/tameeny-price/affects-icon5.png"
                                alt="">
                        </figure>
                        <h4 class="text-center mt-3">الغرض من استخدام السيارة</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="tameeny-app">
        <div class="container">
            <div class="row">
                <div class="col-md-7 p-2">
                    <div class="content">
                        <h3> التأمين أسهل مع تطبيق تأميني</h3>
                        <ul class="mt-3">
                            <li class="d-flex align-items-center">
                                <img src="{{ asset('frontend') }}/assets/images/tameeny-app/mobile-app-icon1.svg">
                                <span class="me-2">مقارنة وشراء فوري لتأمين السيارات</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <img src="{{ asset('frontend') }}/assets/images/tameeny-app/mobile-app-icon2.svg">
                                <span class="me-2">مكان واحد تجمع فيه كل سياراتك وتتابع التأمين الخاص فيها</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <img src="{{ asset('frontend') }}/assets/images/tameeny-app/mobile-app-icon3.svg">
                                <span class="me-2">ما نخليك تفوت الإشعارات المهمة واللي نرسلها لك على جوالك كوقت تجديد
                                    التأمين
                                </span>
                            </li>
                            <li class="d-flex align-items-center">
                                <img src="{{ asset('frontend') }}/assets/images/tameeny-app/mobile-app-icon4.svg">
                                <span class="me-2">متابعة لحظية لرفع وثيقة التأمين لنظام نجم/المرور</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <img src="{{ asset('frontend') }}/assets/images/tameeny-app/mobile-app-icon5.svg">
                                <span class="me-2">استعراض وتحميل بطاقة التأمين في أي وقت</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('custom-script')
    {{-- Global Saudi ID / Iqama validation (Mod-10 checksum, community standard) — single definition --}}
    <script>
        window.validateSaudiId = function(v) {
            v = String(v || '').replace(/\D/g, '');
            if (v.length !== 10) return false;
            if (v[0] !== '1' && v[0] !== '2') return false;

            // Community standard: process all 10 digits, total must be divisible by 10
            var sum = 0;
            for (var i = 0; i < 10; i++) {
                var d = parseInt(v[i], 10);
                if (i % 2 === 0) { // positions 0,2,4,6,8 (1st,3rd,5th,7th,9th digit)
                    d *= 2;
                    if (d > 9) d -= 9;
                }
                sum += d;
            }
            return (sum % 10) === 0;
        };

        window.SAUDI_ID_ERROR_MSG = 'رقم الهوية غير صحيح. تأكد أنه 10 أرقام ويبدأ بـ 1 أو 2';
    </script>

    <script>
        $(document).ready(function() {

            $("#ai_accept_conditions").change(function() {
                var checked = $(this).is(":checked");
                if (checked) {
                    $("#submit_button_1").attr("disabled", false)
                } else {
                    $("#submit_button_1").attr("disabled", true)
                }
            });

        });

        document.addEventListener("DOMContentLoaded", function() {
            const information = document.querySelector(".information");
            const header = document.querySelector(".custom-header");
            const icon = header.querySelector("span.ms-2");
            const informationtitle = document.querySelector(".information-title");
            const imgtitle = document.querySelector(".img-title");

            const collapseElement = new bootstrap.Collapse(document.querySelector("#accordionContent"), {
                toggle: false
            });

            header.addEventListener("click", function() {
                collapseElement.toggle();
            });

            document.querySelector("#accordionContent").addEventListener('shown.bs.collapse', function() {
                icon.textContent = "-";
                information.style.color = "#007bff";
                informationtitle.style.display = "none";
                imgtitle.style.visibility = "hidden";
            });

            document.querySelector("#accordionContent").addEventListener('hidden.bs.collapse', function() {
                icon.textContent = "+";
                information.style.color = "#a8a8a8";
                informationtitle.style.display = "block";
                imgtitle.style.visibility = "visible";
            });
        });

        function generateCaptcha() {
            const captchaElement = document.getElementById("captcha-code");
            if (captchaElement) {
                const captchaCode = Math.floor(1000 + Math.random() * 9000);
                captchaElement.textContent = captchaCode;
            }
        }

        // توليد الكود عند تحميل الصفحة
        if (typeof window !== 'undefined') {
            window.addEventListener('load', generateCaptcha);
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('#yourFormId');
            const nationalNumberInput = document.getElementById('nationalNumber');
            const serialNumberInput = document.getElementById('serialNumber');
            const mobileNumberInput = document.getElementById('mobileNumber');
            const yearInput = document.getElementById('year');
            const captchaInput = document.getElementById('captcha');
            const submitButton = form.querySelector('button[type="submit"]');
            const buyNowButton = document.getElementById('buyNowButton') || submitButton;
            const currentYear = new Date().getFullYear();

            // Validation configurations
            const validations = {
                nationalNumber: {
                    validate: window.validateSaudiId,
                    errorMessage: window.SAUDI_ID_ERROR_MSG ||
                        'رقم الهوية غير صحيح. تأكد أنه 10 أرقام ويبدأ بـ 1 أو 2'
                },
                serialNumber: {
                    regex: /^[A-Za-z0-9]+$/,
                    errorMessage: 'الرقم التسلسلي يجب أن يحتوي على أحرف وأرقام فقط'
                },
                mobileNumber: {
                    regex: /^\d{10}$/, // Allow any 10-digit number
                    errorMessage: 'رقم الجوال يجب أن يتكون من 10 أرقام'
                },
                year: {
                    regex: new RegExp(
                        `^(19\\d{2}|20[0-9]{2}|${currentYear})$`), // Allow years between 1900 and current year
                    errorMessage: `يرجى إدخال سنة صالحة بين 1900 و ${currentYear}`
                }
            };

            // Helper function to create error element
            function createErrorElement(message) {
                const errorEl = document.createElement('div');
                errorEl.className = 'text-danger small mt-1';
                errorEl.textContent = message;
                return errorEl;
            }

            // Real-time validation function
            function validateInput(input, config) {
                const parentDiv = input.closest('.mb-3');
                const existingError = parentDiv.querySelector('.text-danger');

                // Remove existing error if present
                if (existingError) {
                    existingError.remove();
                }

                // If input is empty, don't show error
                if (!input.value.trim()) return false;

                // Validate (custom function or regex)
                const isValid = config.validate ?
                    config.validate(input.value) :
                    config.regex.test(input.value);
                if (!isValid) {
                    const errorEl = createErrorElement(config.errorMessage);
                    input.classList.add('is-invalid');
                    parentDiv.appendChild(errorEl);
                    return false;
                }

                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
                return true;
            }

            // Captcha validation
            function validateCaptcha() {
                const expectedCaptcha = document.getElementById('captcha-code').textContent;
                const userCaptcha = captchaInput.value.trim();
                const parentDiv = captchaInput.closest('.mb-3');
                const existingError = parentDiv.querySelector('.text-danger');

                // Remove existing error
                if (existingError) {
                    existingError.remove();
                }

                if (userCaptcha !== expectedCaptcha) {
                    const errorEl = createErrorElement('رمز التحقق غير صحيح');
                    captchaInput.classList.add('is-invalid');
                    parentDiv.appendChild(errorEl);
                    return false;
                }

                captchaInput.classList.remove('is-invalid');
                captchaInput.classList.add('is-valid');
                return true;
            }

            // Restrict inputs
            nationalNumberInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^\d]/g, '').slice(0, 10);
                validateInput(this, validations.nationalNumber);
            });

            serialNumberInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^A-Za-z0-9]/g, '');
                validateInput(this, validations.serialNumber);
            });

            mobileNumberInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^\d]/g, '').slice(0, 10);
                validateInput(this, validations.mobileNumber);
            });

            yearInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^\d]/g, '').slice(0, 4);
                validateInput(this, validations.year);
            });

            captchaInput.addEventListener('input', validateCaptcha);

            // Form submission validation
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const isNationalNumberValid = validateInput(nationalNumberInput, validations
                    .nationalNumber);
                const isSerialNumberValid = validateInput(serialNumberInput, validations.serialNumber);
                const isMobileNumberValid = validateInput(mobileNumberInput, validations.mobileNumber);
                const isYearValid = validateInput(yearInput, validations.year);
                const isCaptchaValid = validateCaptcha();

                // Disable button if any validation fails
                buyNowButton.disabled = !(isNationalNumberValid && isSerialNumberValid &&
                    isMobileNumberValid && isYearValid && isCaptchaValid);

                if (isNationalNumberValid && isSerialNumberValid &&
                    isMobileNumberValid && isYearValid && isCaptchaValid) {
                    // All validations passed, submit form
                    form.submit();
                }
            });

            // Real-time input validation to manage button state
            [nationalNumberInput, serialNumberInput, mobileNumberInput, yearInput, captchaInput].forEach(input => {
                input.addEventListener('input', function() {
                    const isNationalNumberValid = validateInput(nationalNumberInput, validations
                        .nationalNumber);
                    const isSerialNumberValid = validateInput(serialNumberInput, validations
                        .serialNumber);
                    const isMobileNumberValid = validateInput(mobileNumberInput, validations
                        .mobileNumber);
                    const isYearValid = validateInput(yearInput, validations.year);
                    const isCaptchaValid = validateCaptcha();

                    buyNowButton.disabled = !(isNationalNumberValid && isSerialNumberValid &&
                        isMobileNumberValid && isYearValid && isCaptchaValid);
                });
            });
        });

        // Initialize Swiper for Companies Slider
        if (typeof Swiper !== 'undefined') {
            const companiesSwiper = new Swiper('.companies-swiper', {
                slidesPerView: 2,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                speed: 600,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    576: {
                        slidesPerView: 3,
                        spaceBetween: 25,
                    },
                    768: {
                        slidesPerView: 4,
                        spaceBetween: 30,
                    },
                    1024: {
                        slidesPerView: 5,
                        spaceBetween: 35,
                    },
                    1200: {
                        slidesPerView: 6,
                        spaceBetween: 40,
                    }
                }
            });
        }

        // Check if logos-slide exists before cloning (prevents null error on other pages)
        const logosSlide = document.querySelector(".logos-slide");
        const logosContainer = document.querySelector(".logos");
        if (logosSlide && logosContainer) {
            const copy = logosSlide.cloneNode(true);
            logosContainer.appendChild(copy);
        }
    </script>

    {{-- Saudi ID checksum guard on simple POST forms --}}
    <script>
        (function() {
            function guardForm(formId, inputId) {
                var form = document.getElementById(formId);
                var input = document.getElementById(inputId);
                if (!form || !input) return;

                form.addEventListener('submit', function(e) {
                    var val = (input.value || '').replace(/\D/g, '').slice(0, 10);
                    input.value = val;

                    // If field is not required and empty, let it pass
                    if (!val && !input.required && !input.hasAttribute('required')) {
                        return;
                    }

                    if (!window.validateSaudiId(val)) {
                        e.preventDefault();
                        var parent = input.closest('.mb-3') || input.parentElement;
                        var old = parent.querySelector('.saudi-id-error');
                        if (old) old.remove();
                        var div = document.createElement('div');
                        div.className = 'text-danger small mt-1 saudi-id-error';
                        div.textContent = window.SAUDI_ID_ERROR_MSG ||
                            'رقم الهوية غير صحيح. تأكد أنه 10 أرقام ويبدأ بـ 1 أو 2';
                        parent.appendChild(div);
                        input.classList.add('is-invalid');
                        input.focus();
                    }
                });

                input.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 10);
                    this.classList.remove('is-invalid');
                    var parent = this.closest('.mb-3') || this.parentElement;
                    var old = parent.querySelector('.saudi-id-error');
                    if (old) old.remove();
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                guardForm('web_form', 'web_national_number');
                guardForm('mechanical_form', 'ai_national_number');
                guardForm('mojaz_form', 'mojaz_national_number');
            });
        })();
    </script>
@if(config('services.recaptcha.enabled') && config('services.recaptcha.site_key'))
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var siteKey = "{{ config('services.recaptcha.site_key') }}";
            var formIds = ['web_form', 'mechanical_form', 'mojaz_form', 'yourFormId'];

            formIds.forEach(function (id) {
                var form = document.getElementById(id);
                if (!form) return;

                form.addEventListener('submit', function (e) {
                    if (form.dataset.recaptchaVerified === 'true') {
                        return;
                    }

                    if (typeof grecaptcha !== 'undefined') {
                        e.preventDefault();
                        grecaptcha.ready(function () {
                            grecaptcha.execute(siteKey, { action: 'submit_inquiry' }).then(function (token) {
                                var input = form.querySelector('input[name="recaptcha_token"]');
                                if (!input) {
                                    input = document.createElement('input');
                                    input.type = 'hidden';
                                    input.name = 'recaptcha_token';
                                    form.appendChild(input);
                                }
                                input.value = token;
                                form.dataset.recaptchaVerified = 'true';
                                form.submit();
                            }).catch(function (err) {
                                console.warn('reCAPTCHA failed to execute, submitting form anyway:', err);
                                form.dataset.recaptchaVerified = 'true';
                                form.submit();
                            });
                        });
                    }
                });
            });
        });
    </script>
@endif

@endsection
