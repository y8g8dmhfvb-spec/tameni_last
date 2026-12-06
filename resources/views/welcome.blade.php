@extends('layouts.home')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
    $formType = $errors->any() && old('form_type') === 'transfer' ? 'transfer' : 'new';
@endphp

@section('title', $isArabic ? 'BCare Insurance - الصفحة الرئيسية' : 'BCare Insurance - Home Page')


@section('content')
    <div class="{{ $isArabic ? 'rtl' : 'ltr' }} home-page" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="bc-skin">
        {{-- BCare Category Pills Bar (Matching iPhone 16 Pro Max) --}}
        <section class="bcare-categories-bar">
            <div class="container">
                <div class="bcare-pills-wrapper">
                    <ul class="bcare-insurance-tabs" role="tablist">
                        <li class="bcare-tab-item" role="presentation">
                            <a class="bcare-tab-link active" id="vehicles-tab" data-bs-toggle="tab"
                               href="#vehicles-content" role="tab" aria-controls="vehicles-content"
                               aria-selected="true">
                                <svg class="tab-pill-icon" width="23" height="23" viewBox="0 0 24 21.33" fill="currentColor" aria-hidden="true">
                                    <path d="M4,18.67v1.33c0,.38-.13.69-.38.95-.26.26-.57.38-.95.38h-1.33c-.38,0-.69-.13-.95-.38-.26-.26-.38-.57-.38-.95v-10.67L2.8,1.33c.13-.4.37-.72.72-.97s.73-.37,1.15-.37h14.67c.42,0,.81.12,1.15.37s.58.57.72.97l2.8,8v10.67c0,.38-.13.69-.38.95-.26.26-.57.38-.95.38h-1.33c-.38,0-.69-.13-.95-.38v-1.33H4ZM3.73,6.67h16.53l-1.4-4H5.13l-1.4,4ZM6,14.67c.56,0,1.03-.19,1.42-.58s.58-.86.58-1.42-.19-1.03-.58-1.42-.86-.58-1.42-.58-1.03.19-1.42.58c-.39.39-.58.86-.58,1.42s.19,1.03.58,1.42c.39.39.86.58,1.42.58ZM18,14.67c.56,0,1.03-.19,1.42-.58s.58-.86.58-1.42-.19-1.03-.58-1.42-.86-.58-1.42-.58-1.03.19-1.42.58-.58.86-.58,1.42.19,1.03.58,1.42.86.58,1.42.58Z"/>
                                </svg>
                                <span class="tab-text">{{ $isArabic ? 'المركبات' : 'Vehicles' }}</span>
                            </a>
                        </li>
                        <li class="bcare-tab-item" role="presentation">
                            <a class="bcare-tab-link" id="malpractice-tab" data-bs-toggle="tab"
                               href="#malpractice-content" role="tab" aria-controls="malpractice-content"
                               aria-selected="false">
                                <svg class="tab-pill-icon" width="23" height="23" viewBox="0 0 24 20.57" fill="currentColor" aria-hidden="true">
                                    <path d="M1.34,8c-.08-.28-.13-.57-.15-.86-.03-.29-.04-.59-.04-.89-.05-1.68.6-3.29,1.8-4.47C4.13.6,5.75-.04,7.43,0c.97,0,1.93.22,2.81.63.9.41,1.69,1.02,2.33,1.77.63-.75,1.42-1.36,2.31-1.77C15.77.21,16.73,0,17.71,0c1.68-.05,3.3.6,4.49,1.79,1.19,1.18,1.85,2.8,1.8,4.47v.06c-.36-.32-.75-.6-1.17-.84-.43-.24-.88-.44-1.34-.59-.26-.77-.76-1.43-1.43-1.89-.69-.48-1.51-.73-2.34-.71-.84,0-1.67.26-2.37.73-.84.56-1.56,1.29-2.11,2.13h-1.31c-.55-.84-1.27-1.56-2.11-2.11-.7-.47-1.52-.73-2.37-.75-1.07-.02-2.1.4-2.84,1.16-.76.74-1.18,1.76-1.16,2.81,0,.29.03.59.09.87.06.3.15.59.26.87H1.34ZM12.57,20.57l-3.63-3.26c-.51-.48-.99-.91-1.43-1.31-.44-.4-.85-.78-1.23-1.14h3.34c.44.38.9.79,1.39,1.23.49.44,1,.91,1.55,1.4.32-.27.62-.52.9-.77.28-.25.55-.5.81-.74.26.28.54.54.84.79.3.24.62.45.96.64l-3.51,3.17ZM18.61,15.67c-.46-.45-.48-1.19-.03-1.65.45-.46,1.19-.48,1.65-.03.46.45.48,1.19.03,1.65-.22.23-.52.36-.84.36-.31,0-.6-.11-.81-.33M18.28,6.86h2.29v5.71h-2.29v-5.71ZM0,12.57v-2.29h5.09l2-2.94c.1-.16.24-.29.41-.37.17-.08.35-.12.53-.11.18,0,.37.04.53.13.17.09.31.22.41.38l1.94,2.91h1.77c-.04.19-.07.38-.09.56-.04.39-.04.78,0,1.17.02.18.05.37.09.56h-2.4c-.19,0-.38-.05-.54-.14-.16-.09-.3-.22-.4-.37l-1.34-2-1.34,2c-.1.16-.24.28-.4.37-.17.09-.35.14-.54.14H0Z"/>
                                </svg>
                                <span class="tab-text">{{ $isArabic ? 'الأخطاء الطبية' : 'Medical Malpractice' }}</span>
                            </a>
                        </li>
                        <li class="bcare-tab-item" role="presentation">
                            <a class="bcare-tab-link" id="travel-tab" data-bs-toggle="tab"
                               href="#travel-content" role="tab" aria-controls="travel-content"
                               aria-selected="false">
                                <svg class="tab-pill-icon" width="23" height="23" viewBox="0 0 24 23.97" fill="currentColor" aria-hidden="true">
                                    <path d="M9.29,23.97l-3.25-6.04L0,14.68l2.33-2.3,4.76.82,3.35-3.35L.03,5.42l2.76-2.82,12.64,2.23L19.5.76c.5-.5,1.13-.76,1.87-.76s1.37.25,1.87.76.76,1.12.76,1.85-.25,1.35-.76,1.85l-4.1,4.1,2.23,12.61-2.79,2.79-4.47-10.41-3.35,3.35.85,4.73-2.33,2.33Z"/>
                                </svg>
                                <span class="tab-text">{{ $isArabic ? 'السفر' : 'Travel' }}</span>
                            </a>
                        </li>
                        <li class="bcare-tab-item" role="presentation">
                            <a class="bcare-tab-link" id="domestic-tab" data-bs-toggle="tab"
                               href="#domestic-content" role="tab" aria-controls="domestic-content"
                               aria-selected="false">
                                <svg class="tab-pill-icon" width="23" height="23" viewBox="0 0 24 20" fill="currentColor" aria-hidden="true">
                                    <path d="M12 0 24 9l-1.2 1.6-1.8-1.35V20H3V9.25L1.2 10.6 0 9l12-9Zm-5.3 8.5a4.2 4.2 0 0 0 1.1 2.8c.9 1 2.3 2.2 4.2 3.9 1.9-1.7 3.3-2.9 4.2-3.9a4.2 4.2 0 0 0 1.1-2.8 2.6 2.6 0 0 0-4.5-1.8L12 7.4l-.8-.7a2.6 2.6 0 0 0-4.5 1.8Z"/>
                                </svg>
                                <span class="tab-text">{{ $isArabic ? 'العمالة المنزلية' : 'Domestic Workers' }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- BCare Navy Hero Banner (#146394) --}}
        <section class="bcare-hero-navy">
            <div class="container text-center">
                <h1 class="hero-navy-title">
                    {{ $isArabic ? 'المنصة الأذكى لمقارنة عروض تأمين السيارات في السعودية' : 'The Smartest Platform to Compare Car Insurance in Saudi Arabia' }}
                </h1>
                <p class="hero-navy-subtitle">
                    {{ $isArabic ? 'المنصة الأذكى لمقارنة عروض أكثر من 20 شركة تأمين. احصل على أرخص تأمين سيارات مع إصدار فوري وربط مباشر بنجم.' : 'Compare offers from over 20 insurance companies. Get the best rates with instant issuance and direct Najm integration.' }}
                </p>
            </div>
        </section>

        {{-- Form Section Overlapping Banner --}}
        <section class="form-section bcare-form-section-floating">
            <div class="container">
                <div class="tab-content" id="bcare-tab-content">
                                        {{-- Vehicles Tab --}}
                                        <div class="tab-pane fade show active" id="vehicles-content" role="tabpanel"
                                             aria-labelledby="vehicles-tab">
                                            <div class="form-card">

                                <form action="{{ route('insuranceInquiryRequest') }}" method="POST"
                                                      id="vehicles-form" class="bcare-form"
                                                      aria-label="{{ $isArabic ? 'نموذج الاستعلام الأولي لتأمين المركبات' : 'Initial vehicle insurance inquiry form' }}" novalidate>
                                                    @csrf

                                                    <input type="hidden" name="insurance_category" value="1" id="insurance_category">
                                                    <input type="hidden" name="form_type" value="{{ $formType }}" id="form_type">

                                                    <div class="form-grid">
                                                        {{-- Column 1: Tabs (New / Transfer) + ID --}}
                                                        <div class="form-col {{ $formType === 'transfer' ? 'ownership-transfer' : '' }}" id="identityFieldsCol">
                                                            <!-- BCare form-type tabs relocated here -->
                                                            <span id="purpose_type_label" class="visually-hidden">{{ $isArabic ? 'الغرض من التأمين' : 'Insurance purpose' }}</span>
                                                            <div class="form-type-tabs" role="radiogroup" aria-labelledby="purpose_type_label">
                                                                <button type="button" class="form-type-btn {{ $formType === 'new' ? 'active' : '' }}" data-form-type="new" role="radio" aria-checked="{{ $formType === 'new' ? 'true' : 'false' }}" aria-pressed="{{ $formType === 'new' ? 'true' : 'false' }}" tabindex="{{ $formType === 'new' ? '0' : '-1' }}">
                                                                    {{ $isArabic ? 'تأمين جديد' : 'New Insurance' }}
                                                                </button>
                                                                <button type="button" class="form-type-btn {{ $formType === 'transfer' ? 'active' : '' }}" data-form-type="transfer" role="radio" aria-checked="{{ $formType === 'transfer' ? 'true' : 'false' }}" aria-pressed="{{ $formType === 'transfer' ? 'true' : 'false' }}" tabindex="{{ $formType === 'transfer' ? '0' : '-1' }}">
                                                                    {{ $isArabic ? 'نقل ملكية' : 'Ownership Transfer' }}
                                                                </button>
                                                            </div>

                                                            <div class="identity-fields-row">
                                                                <div class="form-group {{ $formType === 'transfer' ? '' : 'd-none' }}" id="seller_identity_group">
                                                                    <label for="seller_identity_number" class="form-label required">
                                                                        {{ $isArabic ? 'رقم هوية البائع' : 'Seller ID / Iqama Number' }}
                                                                    </label>
                                                                    <input type="text" class="form-input" id="seller_identity_number"
                                                                           name="seller_identity_number"
                                                                           value="{{ old('seller_identity_number') }}"
                                                                           placeholder="{{ $isArabic ? 'رقم هوية البائع' : 'Seller ID / Iqama Number' }}"
                                                                           maxlength="10"
                                                                           inputmode="numeric"
                                                                           aria-label="{{ $isArabic ? 'رقم هوية البائع' : 'Seller ID / Iqama Number' }}"
                                                                           aria-describedby="seller-identity-error"
                                                                           aria-invalid="{{ $errors->has('seller_identity_number') ? 'true' : 'false' }}"
                                                                           {{ $formType === 'transfer' ? 'required' : 'disabled' }}>
                                                                    <div class="custom-input-error custom-input-error_member" id="seller-identity-error" role="alert" aria-live="polite" @if(!$errors->has('seller_identity_number')) hidden @endif>{{ $errors->first('seller_identity_number') }}</div>
                                                                </div>

                                                                <div class="form-group" id="buyer_identity_group">
                                                                    <label for="identity_number" class="form-label required" id="identity_label">
                                                                        {{ $isArabic
                                                                            ? ($formType === 'transfer' ? 'رقم هوية المشتري' : 'رقم الهوية / الإقامة')
                                                                            : ($formType === 'transfer' ? 'Buyer ID / Iqama Number' : 'ID / Iqama Number') }}
                                                                    </label>
                                                                    <div class="input-with-icon">
                                                                        <input type="text" class="form-input" id="identity_number"
                                                                               name="identity_number"
                                                                               value="{{ old('identity_number') }}"
                                                                               placeholder="{{ $isArabic ? ($formType === 'transfer' ? 'رقم هوية المشترى' : 'رقم الهوية / الإقامة') : ($formType === 'transfer' ? 'Buyer ID / Iqama Number' : 'ID / Iqama Number') }}"
                                                                               maxlength="10"
                                                                               inputmode="numeric"
                                                                               required
                                                                               aria-label="{{ $isArabic ? ($formType === 'transfer' ? 'رقم هوية المشتري' : 'رقم الهوية / الإقامة') : ($formType === 'transfer' ? 'Buyer ID / Iqama Number' : 'ID / Iqama Number') }}"
                                                                               aria-describedby="identity-error"
                                                                               aria-invalid="{{ $errors->has('identity_number') ? 'true' : 'false' }}"
                                                                               autocomplete="username">
                                                                    </div>
                                                                    <div class="custom-input-error" id="identity-error" role="alert" aria-live="polite" @if(!$errors->has('identity_number')) hidden @endif>{{ $errors->first('identity_number') }}</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Column 2: Vehicle Type + Serial Number --}}
                                                        <div class="form-col">
                                                            <div class="form-group">
                                                                <label class="form-label required visually-hidden" id="vehicle_registration_label" for="vehicle_registration_serial">
                                                                    {{ $isArabic ? 'نوع تسجيل المركبة' : 'Vehicle Registration Type' }}
                                                                </label>
                                                                <div class="radio-group" role="radiogroup" aria-labelledby="vehicle_registration_label">
                                                                    <label class="radio-label" for="vehicle_registration_serial">
                                                                        <input type="radio" name="vehicle_registration" id="vehicle_registration_serial"
                                                                               value="serial" {{ old('vehicle_registration', 'serial') === 'serial' ? 'checked' : '' }}
                                                                               data-show-field="serial_number"
                                                                               aria-label="{{ $isArabic ? 'استمارة' : 'Registration Form' }}">
                                                                        <span>{{ $isArabic ? 'استمارة' : 'Registration Form' }}</span>
                                                                    </label>
                                                                    <label class="radio-label" for="vehicle_registration_customs">
                                                                        <input type="radio" name="vehicle_registration" id="vehicle_registration_customs"
                                                                               value="customs" {{ old('vehicle_registration') === 'customs' ? 'checked' : '' }}
                                                                               data-show-field="customs_fields"
                                                                               aria-label="{{ $isArabic ? 'بطاقة جمركية' : 'Customs Card' }}">
                                                                        <span>{{ $isArabic ? 'بطاقة جمركية' : 'Customs Card' }}</span>
                                                                    </label>
                                                                </div>
                                                                <div class="custom-input-error" id="vehicle-registration-error" role="alert" aria-live="polite" @if(!$errors->has('vehicle_registration')) hidden @endif>{{ $errors->first('vehicle_registration') }}</div>
                                                            </div>

                                                            <div class="form-group {{ old('vehicle_registration', 'serial') === 'serial' ? '' : 'd-none' }}" id="serial_number_group">
                                                                <label for="serial_number" class="form-label required">
                                                                    {{ $isArabic ? 'الرقم التسلسلي' : 'Serial Number' }}
                                                                </label>
                                                                <div class="input-with-icon">
                                                                    <input type="text" class="form-input" id="serial_number"
                                                                           name="serial_number"
                                                                           value="{{ old('serial_number') }}"
                                                                           placeholder="{{ $isArabic ? 'الرقم التسلسلى' : 'Serial Number' }}"
                                                                           minlength="6"
                                                                           maxlength="10"
                                                                           inputmode="numeric"
                                                                           aria-describedby="serial-number-error"
                                                                           aria-label="{{ $isArabic ? 'الرقم التسلسلي' : 'Serial Number' }}"
                                                                           aria-invalid="{{ $errors->has('serial_number') ? 'true' : 'false' }}"
                                                                           {{ old('vehicle_registration', 'serial') === 'serial' ? 'required' : '' }}
                                                                           {{ old('vehicle_registration') === 'customs' ? 'disabled' : '' }}>
                                                                    <button type="button" class="info-icon-inside" aria-label="{{ $isArabic ? 'معلومات الرقم التسلسلي' : 'Serial number info' }}" tabindex="-1">
                                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                            <circle cx="12" cy="12" r="10"></circle>
                                                                            <line x1="12" y1="16" x2="12" y2="12"></line>
                                                                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                                <div class="custom-input-error custom-input-error_member" id="serial-number-error" role="alert" aria-live="polite" @if(!$errors->has('serial_number')) hidden @endif>{{ $errors->first('serial_number') }}</div>
                                                            </div>

                                                            <div class="form-group customs-fields-row {{ old('vehicle_registration', 'serial') === 'customs' ? '' : 'd-none' }}" id="customs_fields_group">
                                                                <div class="form-group custom-year-select-group">
                                                                    <label for="manufacturing_year" class="form-label required">
                                                                        {{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}
                                                                    </label>
                                                                    <div class="custom-select-wrapper" id="manufacturing_year_wrapper">
                                                                        <button type="button" class="form-input custom-select-trigger" id="manufacturing_year_trigger"
                                                                                aria-haspopup="listbox" aria-expanded="false" aria-controls="manufacturing_year_menu"
                                                                                aria-labelledby="manufacturing_year_label manufacturing_year_trigger"
                                                                                aria-describedby="manufacturing-year-error"
                                                                                {{ old('vehicle_registration') === 'customs' ? '' : 'disabled' }}>
                                                                            <span class="custom-select-text {{ old('manufacturing_year') ? 'has-value' : 'placeholder' }}" id="manufacturing_year_text">
                                                                                {{ old('manufacturing_year') ?: ($isArabic ? 'سنة صنع المركبة' : 'Manufacture Year') }}
                                                                            </span>
                                                                            <svg class="dropdown-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                                <polyline points="6 9 12 15 18 9"></polyline>
                                                                            </svg>
                                                                        </button>

                                                                        <select class="visually-hidden" id="manufacturing_year" name="manufacturing_year"
                                                                                aria-label="{{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}"
                                                                                tabindex="-1"
                                                                                {{ old('vehicle_registration') === 'customs' ? 'required' : '' }}
                                                                                {{ old('vehicle_registration') === 'customs' ? '' : 'disabled' }}>
                                                                            <option value="">{{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}</option>
                                                                            @for ($year = 2027; $year >= 1990; $year--)
                                                                                <option value="{{ $year }}" {{ (string) old('manufacturing_year') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                                                                            @endfor
                                                                        </select>

                                                                        <div class="custom-select-menu" id="manufacturing_year_menu" role="listbox" aria-labelledby="manufacturing_year_label" tabindex="-1" hidden>
                                                                            @for ($year = 2027; $year >= 1990; $year--)
                                                                                <div class="custom-select-option {{ (string) old('manufacturing_year') === (string) $year ? 'selected' : '' }}"
                                                                                     id="year-opt-{{ $year }}"
                                                                                     role="option"
                                                                                     tabindex="-1"
                                                                                     data-value="{{ $year }}"
                                                                                     aria-selected="{{ (string) old('manufacturing_year') === (string) $year ? 'true' : 'false' }}">
                                                                                    {{ $year }}
                                                                                </div>
                                                                            @endfor
                                                                        </div>
                                                                    </div>
                                                                    <div class="custom-input-error custom-input-error_member" id="manufacturing-year-error" role="alert" aria-live="polite" @if(!$errors->has('manufacturing_year')) hidden @endif>{{ $errors->first('manufacturing_year') }}</div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="customs_number" class="form-label required">
                                                                        {{ $isArabic ? 'الرقم الجمركي' : 'Customs Card Number' }}
                                                                    </label>
                                                                    <div class="input-with-icon">
                                                                        <input type="text" class="form-input" id="customs_number"
                                                                               name="customs_number"
                                                                               value="{{ old('customs_number') }}"
                                                                               placeholder="{{ $isArabic ? 'الرقم الجمركى' : 'Customs Card Number' }}"
                                                                               inputmode="numeric"
                                                                               pattern="[0-9]{10}"
                                                                               maxlength="10"
                                                                               aria-describedby="customs-number-error"
                                                                               aria-label="{{ $isArabic ? 'الرقم الجمركي' : 'Customs Card Number' }}"
                                                                               aria-invalid="{{ $errors->has('customs_number') ? 'true' : 'false' }}"
                                                                               {{ old('vehicle_registration') === 'customs' ? 'required' : '' }}
                                                                               {{ old('vehicle_registration') === 'customs' ? '' : 'disabled' }}>
                                                                        <button type="button" class="info-icon-inside" aria-label="{{ $isArabic ? 'معلومات الرقم الجمركي' : 'Customs card number info' }}" tabindex="-1">
                                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                                <circle cx="12" cy="12" r="10"></circle>
                                                                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                                                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                                                            </svg>
                                                                        </button>
                                                                    </div>
                                                                    <div class="custom-input-error custom-input-error_member" id="customs-number-error" role="alert" aria-live="polite" @if(!$errors->has('customs_number')) hidden @endif>{{ $errors->first('customs_number') }}</div>
                                                                </div>
                                                            </div>


                                                        </div>

                                                        {{-- Column 3: Captcha --}}
                                                        <div class="form-col form-col-small">
                                                            <div class="form-group">
                                                                <label class="form-label required" for="captcha_input">
                                                                    {{ $isArabic ? 'رمز التحقق' : 'Verification Code' }}
                                                                </label>
                                                                <div class="captcha-row">
                                                                    <div class="captcha-container">
                                                                        <img id="captcha-image"
                                                                             src="{{ route('insurance-inquiry.captcha') }}"
                                                                             data-refresh-url="{{ route('insurance-inquiry.captcha') }}"
                                                                             width="80"
                                                                             height="40"
                                                                             alt="{{ $isArabic ? 'رمز تحقق مرئي' : 'Visual verification code' }}">
                                                                        <button type="button" class="captcha-refresh"
                                                                                id="captcha-refresh"
                                                                                aria-label="{{ $isArabic ? 'تحديث رمز التحقق' : 'Refresh verification code' }}">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                                                                <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                                                                <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                                                                            </svg>
                                                                        </button>
                                                                    </div>
                                                                    <input type="text" class="form-input captcha-input" id="captcha_input"
                                                                           name="captcha_verification"
                                                                           placeholder="{{ $isArabic ? 'رمز التحقق' : 'Verification Code' }}"
                                                                           maxlength="4"
                                                                           inputmode="numeric"
                                                                           pattern="[0-9]{4}"
                                                                           required
                                                                           aria-label="{{ $isArabic ? 'رمز التحقق' : 'Verification Code' }}"
                                                                           aria-describedby="captcha-error"
                                                                           aria-invalid="{{ $errors->has('captcha_verification') ? 'true' : 'false' }}"
                                                                           autocomplete="off">
                                                                </div>
                                                                <div class="custom-input-error" id="captcha-error" role="alert" aria-live="polite" @if(!$errors->has('captcha_verification')) hidden @endif>{{ $errors->first('captcha_verification') }}</div>
                                                            </div>


                                                        </div>

                                                        {{-- Column 4: Agreement + Submit --}}
                                                        <div class="form-col form-col-small">
                                                            <div class="form-group">
                                                                <label class="checkbox-label">
                                                                    <input type="checkbox" name="agreement"
                                                                           id="agreement" required {{ old('agreement') ? 'checked' : '' }}
                                                                           aria-describedby="agreement-error">
                                                                    <span class="checkbox-text">
                                                                        {{ $isArabic ? 'أوافق على منح شركة عناية الوسيط الحق في الاستعلام من شركة نجم و/أو مركز المعلومات الوطني عن بياناتي' : 'I agree to grant BCare Broker the right to inquire from Najm Company and/or the National Information Center about my data' }}
                                                                    </span>
                                                                </label>
                                                                <div class="custom-input-error custom-input-error_member" id="agreement-error" role="alert" aria-live="polite" @if(!$errors->has('agreement')) hidden @endif>{{ $errors->first('agreement') }}</div>
                                                            </div>

                                                            <button type="submit" class="submit-btn" id="submit-btn" aria-describedby="agreement-error">
                                                                <span class="btn-text">{{ $isArabic ? 'إظهار العروض' : 'Show Offers' }}</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        {{-- Other Tabs (Medical, Malpractice, Travel, Domestic) - Placeholder --}}
                                        <div class="tab-pane fade" id="medical-content" role="tabpanel"
                                             aria-labelledby="medical-tab">
                                            <div class="form-card text-center py-5">
                                                <span class="material-icons icon-large"></span>
                                                <h3 class="mt-3">{{ $isArabic ? 'التأمين الطبي' : 'Medical Insurance' }}</h3>
                                                <p>{{ $isArabic ? 'قريباً' : 'Coming Soon' }}</p>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="malpractice-content" role="tabpanel"
                                             aria-labelledby="malpractice-tab">
                                            <div class="form-card text-center py-5">
                                                <span class="material-icons" class="icon-large"></span>
                                                <h3 class="mt-3">{{ $isArabic ? 'تأمين الأخطاء الطبية' : 'Medical Malpractice Insurance' }}</h3>
                                                <p>{{ $isArabic ? 'قريباً' : 'Coming Soon' }}</p>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="travel-content" role="tabpanel"
                                             aria-labelledby="travel-tab">
                                            <div class="form-card text-center py-5">
                                                <span class="material-icons" class="icon-large"></span>
                                                <h3 class="mt-3">{{ $isArabic ? 'تأمين السفر' : 'Travel Insurance' }}</h3>
                                                <p>{{ $isArabic ? 'قريباً' : 'Coming Soon' }}</p>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="domestic-content" role="tabpanel"
                                             aria-labelledby="domestic-tab">
                                            <div class="form-card text-center py-5">
                                                <span class="material-icons" class="icon-large"></span>
                                                <h3 class="mt-3">{{ $isArabic ? 'تأمين العمالة المنزلية' : 'Domestic Workers Insurance' }}</h3>
                                                <p>{{ $isArabic ? 'قريباً' : 'Coming Soon' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Floating Buttons --}}
    {{-- Floating Support Button --}}
    <a href="{{ route('help-center') }}" class="floating-btn support-floating-btn" id="support-floating-btn"
       aria-label="{{ $isArabic ? 'الدعم والمساعدة' : 'Customer Support' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
            <path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5z"/>
        </svg>
    </a>

    <button type="button" class="floating-btn scroll-top-btn" id="scroll-top-btn"
            aria-label="{{ $isArabic ? 'العودة للأعلى' : 'Back to Top' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
            <path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5z"/>
        </svg>
    </button>

    {{-- Loading Overlay --}}
    <div class="loading-overlay" id="loading-overlay">
        <div class="loading-content">
            <img src="{{ asset('style_files/frontend/img/Logo.png') }}"
                 alt="BCare"
                 class="loading-logo"
                 width="120"
                 height="40">
            <div class="loading-text">{{ $isArabic ? 'جاري التحميل...' : 'Loading...' }}</div>
            <div class="loading-spinner"></div>
        </div>
    </div>

    <!-- why be care -->
    <section class="whyBeCare">
        <div class="container mobile-centered">
            <div class="row">
                <div class="col-12 text-center heading">
                    <h2 class="mb-4">{{ $isArabic ? 'ليه أشتري تأميني من بي كير ؟؟' : 'Why buy my insurance from BCare?' }}</h2>
                    <p>{{ $isArabic ? 'مالك في الطويلة..عشان ما تتعب نفسك وتدور أفضل و "أوضح" عرض بدون ما تحتار.' : 'Why go the long way.. so you don\'t tire yourself looking for the best and clearest offer without confusion.' }}</p>
                </div>
            </div>
            <div class="row mt-5 itemList">
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="item">
                        <div class="image">
                            <img loading="lazy" src="{{ asset('style_files/frontend/img/item/1.png') }}" width="128" height="128" alt="{{ $isArabic ? 'تأمينك في دقيقة' : 'Your insurance in a minute' }}">
                        </div>
                        <div class="text">
                            <span>{{ $isArabic ? 'تأمينك في دقيقة' : 'Your insurance in a minute' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="item">
                        <div class="image">
                            <img loading="lazy" src="{{ asset('style_files/frontend/img/item/2.png') }}" width="128" height="128" alt="{{ $isArabic ? 'أسعار أقل!' : 'Lower prices!' }}">
                        </div>
                        <div class="text">
                            <span>{{ $isArabic ? 'أسعار أقل!' : 'Lower prices!' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="item">
                        <div class="image">
                            <img loading="lazy" src="{{ asset('style_files/frontend/img/item/3.png') }}" width="128" height="128" alt="{{ $isArabic ? 'واضح وسريع' : 'Clear and fast' }}">
                        </div>
                        <div class="text">
                            <span>{{ $isArabic ? 'واضح وسريع' : 'Clear and fast' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="item">
                        <div class="image">
                            <img loading="lazy" src="{{ asset('style_files/frontend/img/item/4.png') }}" width="128" height="128" alt="{{ $isArabic ? 'دعم فني 24 ساعة' : '24-hour technical support' }}">
                        </div>
                        <div class="text">
                            <span>{{ $isArabic ? 'دعم فني 24 ساعة' : '24-hour technical support' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="item">
                        <div class="image">
                            <img loading="lazy" src="{{ asset('style_files/frontend/img/item/5.png') }}" width="128" height="128" alt="{{ $isArabic ? 'سعودية 100%' : '100% Saudi' }}">
                        </div>
                        <div class="text">
                            <span>{{ $isArabic ? 'سعودية 100%' : '100% Saudi' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="item">
                        <div class="image">
                            <img loading="lazy" src="{{ asset('style_files/frontend/img/item/6.png') }}" width="128" height="128" alt="{{ $isArabic ? 'خيارات الدفع' : 'Payment options' }}">
                        </div>
                        <div class="text">
                            <span>{{ $isArabic ? 'خيارات الدفع' : 'Payment options' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="overlay">
        <div class="cv-spinner">
            <div class="spinnerContainer">
                <img loading="lazy" src="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}" width="96" height="40" alt="">
                <span class="text-black mx-2">{{ $isArabic ? 'جاري التحميل ...' : 'Loading...' }}</span>
                <span class="spinner"></span>
            </div>
        </div>
    </div>

    <style>
        /* ═══════════════════════════════════════════════════════════════
           BCare Navy Blue Design System - iPhone 16 Pro Max Refinements
           ═══════════════════════════════════════════════════════════════ */
        :root {
            --bcare-navy: #146394;
            --bcare-navy-dark: #0d4a70;
            --bcare-amber: #fbb034;
            --bcare-amber-hover: #e59e2b;
            --bcare-gray-bg: #e9edf0;
            --bcare-gray-border: #d1d5db;
        }

        body, .bcare-header, .form-card, input, button, select {
            font-family: 'Cairo', 'Noto Sans Arabic', sans-serif !important;
        }

        .bcare-categories-bar {
            background: #ffffff;
            padding: 12px 0 8px;
            border-bottom: 1px solid #f1f5f9;
        }

        .bcare-pills-wrapper {
            display: flex;
            justify-content: center;
        }

        .bcare-insurance-tabs {
            display: flex;
            gap: 8px;
            list-style: none;
            padding: 0;
            margin: 0;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .bcare-insurance-tabs::-webkit-scrollbar { display: none; }

        .bcare-tab-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            border: 1.5px solid var(--bcare-navy);
            color: var(--bcare-navy);
            background: #ffffff;
            text-decoration: none;
            transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
            white-space: nowrap;
        }

        .bcare-tab-link.active {
            background: var(--bcare-navy) !important;
            color: #ffffff !important;
        }

        .bcare-tab-link .tab-pill-icon {
            font-size: 15px;
        }

        .bcare-hero-navy {
            background: linear-gradient(180deg, #146394 0%, #0d4a70 100%);
            padding: 28px 16px 54px;
            color: #ffffff;
        }

        .hero-navy-title {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #ffffff;
            line-height: 1.4;
        }

        .hero-navy-subtitle {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.92);
            line-height: 1.55;
            max-width: 580px;
            margin: 0 auto;
            font-weight: 400;
        }

        .bcare-form-section-floating {
            margin-top: -36px;
            position: relative;
            z-index: 10;
            margin-bottom: 30px;
        }

        .form-card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 20px 16px;
            border: 1px solid rgba(20, 99, 148, 0.08);
        }

        .form-type-tabs {
            display: flex;
            background: var(--bcare-gray-bg);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 18px;
            gap: 4px;
        }

        .form-type-btn {
            flex: 1;
            padding: 10px 12px;
            border: none;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 700;
            color: #4b5563;
            background: transparent;
            cursor: pointer;
            transition: color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            text-align: center;
        }

        .form-type-btn.active {
            background: var(--bcare-navy) !important;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(20, 99, 148, 0.25);
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            height: 46px;
            border: 1.5px solid var(--bcare-gray-border);
            border-radius: 10px;
            padding: 0 14px;
            font-size: 14.5px;
            color: #111827;
            background: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-input:focus {
            border-color: var(--bcare-navy);
            outline: none;
            box-shadow: 0 0 0 3px rgba(20, 99, 148, 0.12);
        }

        .radio-group {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 12px;
        }

        .radio-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 600;
            color: #374151;
            cursor: pointer;
        }

        .radio-label input[type="radio"] {
            accent-color: var(--bcare-amber);
            width: 18px;
            height: 18px;
        }

        .submit-btn {
            background: var(--bcare-amber) !important;
            color: #ffffff !important;
            border-radius: 12px !important;
            height: 48px !important;
            font-size: 16px !important;
            font-weight: 800 !important;
            box-shadow: 0 4px 14px rgba(251, 176, 52, 0.35) !important;
            border: none !important;
            width: 100% !important;
            cursor: pointer;
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .submit-btn:hover:not(:disabled) {
            background: var(--bcare-amber-hover) !important;
            transform: translateY(-1px);
        }

        .support-floating-btn {
            position: fixed;
            bottom: 24px;
            right: 20px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--bcare-amber);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(251, 176, 52, 0.4);
            z-index: 998;
            text-decoration: none;
            transition: transform 0.2s;
        }

        .support-floating-btn:hover {
            color: #ffffff;
            transform: scale(1.08);
        }

        .scroll-top-btn {
            position: fixed;
            bottom: 24px;
            left: 20px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--bcare-navy);
            color: #ffffff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(20, 99, 148, 0.3);
            z-index: 998;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .scroll-top-btn:hover {
            transform: scale(1.08);
        }

        /* ============================================
           CSS Variables - BCare Brand Colors
           ============================================ */
        :root {
            --primary-blue: #156595;
            --secondary-blue: #1a7ba8;
            --hero-blue: #2B6B9D;
            --orange: #FFA629;
            --light-gray: #F8F9FA;
            --border-gray: #E0E0E0;
            --text-dark: #333333;
            --text-light: #666666;
            --white: #ffffff;
            --error-red: #dc3545;
            --success-green: #28a745;
        }

        /* Global text rendering optimization */
        html, body {
            text-rendering: optimizeSpeed;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .bc-skin {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Material Icons Support */
        .material-icons {
            font-family: 'Material Icons';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }

        .formTabs .tab-content,
        .formTabs .tab-content-nested,
        .formTabs .tab-content-nested-child {
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .formTabs .tab-content:first-of-type,
        .formTabs .tab-content-nested:first-of-type,
        .formTabs .tab-content-nested-child:first-of-type {
            display: block !important;
            opacity: 1;
        }

        .formTabs .tab-content.active-tab,
        .formTabs .tab-content-nested.active-nested,
        .formTabs .tab-content-nested-child.active-child {
            display: block !important;
            opacity: 1;
        }

        /* تحسين container التابات */
        .formTabs .tabs {
            background: transparent;
            padding: 0;
            margin: 0;
            max-width: 100%;
        }

        /* Tabs Section Styling */
        .tabs-section {
            background: #fff;
            padding: 30px 0 0 0;
            margin-bottom: 0;
            position: sticky;
            top: 0;
            width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            z-index: 100;
        }

            /* Separator */
            .bg-\\[\\#EBEBEB\\] {
                background-color: #EBEBEB;
            }

            .h-\\[35px\\] {
                height: 35px;
            }

        .tabs-section .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* BCare Navigation Tabs */
        /* ==========================================
           BCare Insurance Tabs Styles (Unique Classes)
           ========================================== */
        
        .bcare-insurance-tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            border-bottom: 2px solid #EBEBEB;
            padding: 0 40px;
            margin: 0 auto;
            max-width: 1100px;
            list-style: none;
            flex-wrap: nowrap !important;
            overflow-x: hidden;
        }

        .bcare-insurance-tabs .bcare-tab-item {
            margin: 0;
            padding: 0;
            flex: 0 0 auto;
        }

        .bcare-tab-link {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 15px 10px 12px 10px;
            text-decoration: none;
            color: inherit;
            font-size: 16px;
            font-weight: 500;
            border: none;
            background: transparent;
            position: relative;
            transition: color 0.3s ease;
            width: auto;
        }

        .bcare-tab-link:hover {
            color: #146394;
        }

        .bcare-tab-link.active {
            /* active state is driven by icon/text colors + notch */
        }

        /* small yellow notch under active tab (centered) */
        .bcare-tab-link::after {
            content: '';
            position: absolute;
            bottom: 0px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 6px;
            border-radius: 4px 4px 0 0;
            background: transparent;
            transition: background 0.25s ease;
        }

        .bcare-tab-link.active::after {
            background: #FAA62E;
        }

            .bcare-tab-link .tab-icon {
                width: 32px;
                height: 32px;
                transition: color 0.3s ease, transform 0.3s ease;
                color: #9CA3AF; /* default icon color */
            }

            .bcare-tab-link:hover .tab-icon {
                transform: scale(1.1);
            }

            .bcare-tab-link.active .tab-icon {
                transform: scale(1.15);
                color: #FF4081; /* active icon pink */
            }

        .bcare-tab-link .tab-text {
            font-size: 15px;
            font-weight: 600;
            color: #9CA3AF; /* default text color */
            white-space: nowrap;  /* Prevent text wrapping */
            overflow: hidden;
            text-overflow: ellipsis;  /* Show ... if text is too long */
        }

        .bcare-tab-link.active .tab-text {
            color: #ffffff;
        }

        /* Form Section */
        .form-section {
            background: #F8F9FA;
            padding: 40px 0;
            margin-top: 0;
        }

        .form-section .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        /* Form Type Tabs */
        .form-type-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 35px;
            justify-content: flex-start;
        }

        .form-type-btn {
            padding: 8px 20px;           /* تصغير أكثر لمنع تضارب النصوص */
            border: 2px solid #146394;
            background: #F5E6D3;
            color: #146394;
            font-size: 11px;             /* تصغير من 13px إلى 11px للعربي */
            font-weight: 700;
            border-radius: 16px;
            cursor: pointer;
            transition: color 0.3s ease, background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
            min-width: 120px;            /* تصغير العرض الأدنى */
            white-space: nowrap;         /* منع كسر النص */
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* تصغير حجم الخط للنص الإنجليزي في الأزرار */
        html[lang="en"] .form-type-btn {
            font-size: 10px;             /* تصغير من 11px إلى 10px */
            padding: 8px 18px;           /* تصغير padding */
        }

        .form-type-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(20, 99, 148, 0.2);
        }

        .form-type-btn.active {
            background: #146394;
            color: #fff;
            border-color: #146394;
        }

        /* Form Grid - 4 Columns */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            position: relative;
        }

        .form-col {
            position: relative;
        }

        /* Vertical Separator Lines */
        .form-col:not(:last-child)::after {
            content: '';
            position: absolute;
            inset-inline-start: calc(100% + 15px); /* يعمل مع RTL/LTR */
            top: 0;
            bottom: 0;
            width: 1px;
            background: #EBEBEB;
        }

        .form-col-small {
            /* For smaller columns if needed */
        }

        .identity-fields-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        .ownership-transfer .identity-fields-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .identity-fields-row .form-group {
            min-width: 0;
            margin-bottom: 0;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #146394;
            font-size: 14px;
            font-weight: 600;
        }

        /* RTL/LTR Support for labels */
        .rtl .form-label {
            text-align: right;
            direction: rtl;
        }

        .ltr .form-label {
            text-align: left;
            direction: ltr;
        }

        .form-label.required::after {
            content: ' *';
            color: #DC2626;
        }

        /* Info Tooltip */
        .label-with-info {
            display: flex;
            align-items: center;
            gap: 6px;
            position: relative;
        }

        .info-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background: rgba(21, 101, 149, 0.1);
            border-radius: 50%;
            cursor: help;
            position: relative;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .info-icon:hover {
            background: rgba(21, 101, 149, 0.2);
            transform: scale(1.1);
        }

        .info-icon svg {
            width: 12px;
            height: 12px;
            fill: #156595;
        }

        .info-tooltip {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(-5px);
            margin-bottom: 8px;
            padding: 10px 14px;
            background: #1F2937;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            border-radius: 6px;
            white-space: nowrap;
            z-index: 1000;
            transition: visibility 0.3s ease, opacity 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .info-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: #1F2937;
        }

        .info-icon:hover .info-tooltip {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* Accessible visually-hidden helper */
        .visually-hidden {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            padding: 0 !important;
            margin: -1px !important;
            overflow: hidden !important;
            clip: rect(0, 0, 0, 0) !important;
            white-space: nowrap !important;
            border: 0 !important;
        }

        /* Input with Icon Inside - Like BCare */
        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .input-with-icon .form-input {
            width: 100%;
            padding-inline-start: 14px !important;
            padding-inline-end: 42px !important; /* Space for info icon on the left edge in RTL */
            box-sizing: border-box;
        }

        .info-icon-inside {
            position: absolute;
            inset-inline-end: 12px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            background: #edf5f9;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
            z-index: 5;
            padding: 0;
            color: #146394;
        }

        .info-icon-inside:hover,
        .info-icon-inside:focus {
            background: #dbeafe;
            transform: translateY(-50%) scale(1.08);
            outline: none;
        }

        .info-icon-inside svg {
            width: 13px;
            height: 13px;
            stroke: #146394;
            stroke-width: 2.2;
            fill: none;
        }

        /* Custom Year Select Group & Menu */
        .custom-year-select-group {
            position: relative;
        }

        .custom-select-wrapper {
            position: relative;
            width: 100%;
        }

        .custom-select-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 44px;
            padding: 0 14px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            cursor: pointer;
            text-align: right;
            font-size: 15px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            box-sizing: border-box;
        }

        .custom-select-trigger:focus,
        .custom-select-wrapper.open .custom-select-trigger {
            border-color: #146394;
            outline: none;
            box-shadow: 0 0 0 2px rgba(20, 99, 148, 0.25);
        }

        .custom-select-trigger:focus-visible {
            border-color: #146394 !important;
            outline: 2px solid #146394 !important;
            outline-offset: 2px !important;
            box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.25) !important;
        }

        .custom-select-option.focused,
        .custom-select-option:focus,
        .custom-select-option:focus-visible {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
            outline: 2px solid #0284c7 !important;
            outline-offset: -2px !important;
        }

        /* Visible Focus for Registration Radios */
        .radio-label:focus-within {
            outline: 2px solid #FAA62E;
            outline-offset: 3px;
            border-radius: 6px;
        }

        .radio-label input[type="radio"]:focus,
        .radio-label input[type="radio"]:focus-visible {
            outline: 2px solid #FAA62E !important;
            outline-offset: 2px !important;
            box-shadow: 0 0 0 4px rgba(250, 166, 46, 0.4) !important;
        }

        .custom-select-trigger:disabled {
            background-color: #f3f4f6;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .custom-select-text.placeholder {
            color: #9ca3af;
            font-weight: 500;
        }

        .custom-select-text.has-value {
            color: #111827;
            font-weight: 600;
        }

        .dropdown-chevron {
            color: #6b7280;
            transition: transform 0.2s ease;
            flex-shrink: 0;
        }

        .custom-select-wrapper.open .dropdown-chevron {
            transform: rotate(180deg);
        }

        .custom-select-menu {
            position: absolute;
            top: calc(100% + 4px);
            inset-inline-start: 0;
            width: 100%;
            max-height: 220px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
            z-index: 1000;
            padding: 4px 0;
        }

        .custom-select-option {
            padding: 10px 16px;
            font-size: 14.5px;
            color: #374151;
            font-weight: 500;
            cursor: pointer;
            text-align: right;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .custom-select-option:hover {
            background-color: #f3f4f6;
            color: #146394;
        }

        .custom-select-option.selected {
            background-color: #edf5f9;
            color: #146394;
            font-weight: 700;
        }

        .customs-fields-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            width: 100%;
        }

        .customs-fields-row > .form-group {
            min-width: 0;
            margin-bottom: 0;
        }

        .info-icon-inside .info-tooltip {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            bottom: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%) translateY(-5px);
            padding: 10px 14px;
            background: #1F2937;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            border-radius: 6px;
            white-space: nowrap;
            z-index: 1000;
            transition: visibility 0.3s ease, opacity 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            pointer-events: none;
        }

        .info-icon-inside .info-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: #1F2937;
        }

        .info-icon-inside:hover .info-tooltip {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* Radio Groups */
        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #1F2937;
            font-weight: 500;
        }

        .radio-label input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: #FF4081;
            cursor: pointer;
        }

        /* Form Inputs */
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #D2D2D2;
            border-radius: 8px;
            font-size: 14px;
            color: #1F2937;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease, transform 0.3s ease;
            background: #fff;
        }

        /* RTL/LTR Support for inputs */
        .rtl .form-input {
            text-align: right;
            direction: rtl;
        }

        .ltr .form-input {
            text-align: left;
            direction: ltr;
        }

        .form-input:focus {
            outline: none;
            border-color: #146394;
            box-shadow: 0 0 0 3px rgba(20, 99, 148, 0.1);
        }

        .form-input::placeholder {
            color: #9CA3AF;
        }

        /* Captcha Row - horizontal layout */
        .captcha-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Captcha Container */
        .captcha-container {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            background: #F8F9FA;
            border-radius: 8px;
            border: 1px solid #D2D2D2;
            flex-shrink: 0;
            height: 48px;
        }

        #captcha-image {
            display: block;
            width: 80px;
            height: 40px;
            border-radius: 6px;
            background: #fff;
        }

        .captcha-refresh {
            padding: 8px;
            background: #146394;
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease, transform 0.3s ease;
            flex-shrink: 0;
        }

        .captcha-refresh:hover {
            background: #0F2040;
            transform: scale(1.05);
        }

        .captcha-refresh svg {
            display: block;
        }

        .captcha-input {
            flex: 1;
            min-width: 100px;
            height: 48px;
        }

        /* Checkbox Label */
        .checkbox-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
            font-size: 13px;
            color: #4B5563;
            line-height: 1.6;
        }

        /* RTL/LTR Support for checkboxes */
        .rtl .checkbox-label {
            flex-direction: row-reverse;
            text-align: right;
            direction: rtl;
        }

        .ltr .checkbox-label {
            flex-direction: row;
            text-align: left;
            direction: ltr;
        }

        .checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #146394;
            cursor: pointer;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .checkbox-text {
            flex: 1;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 16px 24px;
            background: #FAA62E;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
            margin-top: 15px;
        }

        .submit-btn:disabled {
            background: #F3F4F6;
            color: #9CA3AF;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        .submit-btn:hover {
            background: #F9A825;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(250, 166, 46, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn .btn-icon {
            font-size: 20px;
        }

        /* RTL/LTR Support for general text elements */
        .rtl h1, .rtl h2, .rtl h3, .rtl h4, .rtl h5, .rtl h6,
        .rtl p, .rtl span, .rtl div, .rtl label {
            text-align: right;
            direction: rtl;
        }

        .ltr h1, .ltr h2, .ltr h3, .ltr h4, .ltr h5, .ltr h6,
        .ltr p, .ltr span, .ltr div, .ltr label {
            text-align: left;
            direction: ltr;
        }

        /* Keep specific elements always LTR */
        .rtl .material-icons,
        .ltr .material-icons {
            direction: ltr;
        }


        .custom-input-error,
        .custom-input-error[hidden] {
            display: none !important;
        }

        .custom-input-error_member {
            padding-inline-start: 8px;
        }

        .form-input.is-invalid,
        .form-input[aria-invalid="true"] {
            border-color: #fca5a5 !important;
        }

        /* تحسين تباعد النماذج */
        .formTabs .form {
            padding: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 15px;
            margin-top: 25px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        /* تحسين عرض الحقول - BCare Style */
        .inputGroup {
            margin-bottom: 25px;
            position: relative;
        }

        .inputGroup label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.3px;
        }

        .inputGroup label strong.text-danger {
            font-weight: 400;
            font-size: 13px;
        }

        .inputGroup .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 15px;
            transition: border-color 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
            font-family: inherit;
        }

        .inputGroup .form-control:hover {
            border-color: #cbd5e0;
        }

        .inputGroup .form-control:focus {
            border-color: #146394;
            outline: none;
            box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.12);
            background: #fff;
            transform: translateY(-1px);
        }

        .inputGroup .form-control::placeholder {
            color: #a0aec0;
            font-size: 14px;
        }

        /* تحسين رسائل الخطأ */
        .inputGroup .text-danger {
            color: #e53e3e;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        /* تحسين أزرار التابات الرئيسية - BCare Style */
        .formTabs .tab-links {
            display: flex !important;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
            padding: 0;
            list-style: none;
        }

        .formTabs .tab-links li {
            flex: 1;
            min-width: 140px;
        }

        .formTabs .tab-links a {
            display: flex !important;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f3ff 100%);
            border: 2px solid transparent;
            border-radius: 16px;
            transition: background-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1), color 0.4s cubic-bezier(0.4, 0, 0.2, 1), transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: #146394;
            font-weight: 600;
            font-size: 15px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .formTabs .tab-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 0;
        }

        .formTabs .tab-links a .image,
        .formTabs .tab-links a span {
            position: relative;
            z-index: 1;
            transition: color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
        }

        .formTabs .tab-links a:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(20, 99, 148, 0.25);
            border-color: #146394;
        }

        .formTabs .tab-links a.active {
            background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(20, 99, 148, 0.35);
            transform: translateY(-3px);
        }

        .formTabs .tab-links a.active::before {
            opacity: 1;
        }

        .formTabs .tab-links a .image {
            width: 70px;
            height: 70px;
            margin-bottom: 12px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .formTabs .tab-links a.active .image {
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
        }

        .formTabs .tab-links a img {
            max-width: 40px;
            height: auto;
            filter: brightness(0.8);
        }

        .formTabs .tab-links a.active img {
            filter: brightness(1) contrast(1.1);
        }

        /* تحسين التابات الفرعية - BCare Style */
        .formTabs .tab-links-nested,
        .formTabs .tab-links-nested-child {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin: 30px 0;
            padding: 0;
            list-style: none;
        }

        .formTabs .tab-links-nested a,
        .formTabs .tab-links-nested-child a {
            padding: 18px 25px;
            text-align: center;
            background: #ffffff;
            border: 2px solid #146394;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            transition: background-color 0.3s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1), color 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: #146394;
            position: relative;
            overflow: hidden;
        }

        .formTabs .tab-links-nested a::before,
        .formTabs .tab-links-nested-child a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .formTabs .tab-links-nested a:hover::before,
        .formTabs .tab-links-nested-child a:hover::before {
            left: 100%;
        }

        .formTabs .tab-links-nested a:hover,
        .formTabs .tab-links-nested-child a:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(20, 99, 148, 0.25);
            background: #f0f8ff;
        }

        .formTabs .tab-links-nested a.active,
        .formTabs .tab-links-nested-child a.active {
            background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
            color: #ffffff;
            border-color: #0F2040;
            box-shadow: 0 6px 20px rgba(20, 99, 148, 0.35);
            transform: translateY(-2px);
        }

        .formTabs .tab-links-nested a.active:hover,
        .formTabs .tab-links-nested-child a.active:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(20, 99, 148, 0.4);
        }

        /* تحسين زر الإرسال - BCare Style */
        .formTabs .submit {
            background: linear-gradient(135deg, #FAA62E 0%, #F9A825 100%);
            color: white;
            border: none;
            padding: 18px 50px;
            font-size: 18px;
            font-weight: 800;
            border-radius: 14px;
            cursor: pointer;
            transition: background-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1), transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
            max-width: 350px;
            margin: 30px auto 10px;
            display: block;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(250, 166, 46, 0.3);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .formTabs .submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .formTabs .submit:hover::before {
            left: 100%;
        }

        .formTabs .submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(250, 166, 46, 0.45);
            background: linear-gradient(135deg, #F9A825 0%, #E89700 100%);
        }

        .formTabs .submit:active {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(250, 166, 46, 0.35);
        }

        .formTabs .submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* تحسين عرض الكابتشا - BCare Style */
        .formTabs .captcha {
            border: 3px solid #e1e8ed;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            background: #f8f9fa;
        }

        .formTabs .refresh-captcha {
            padding: 10px 18px;
            background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, color 0.3s ease, transform 0.3s ease;
            margin-inline-end: 12px; /* يعمل مع RTL/LTR */
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(20, 99, 148, 0.25);
        }

        .formTabs .refresh-captcha:hover {
            background: linear-gradient(135deg, #0F2040 0%, #0A152B 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(20, 99, 148, 0.35);
        }

        .formTabs .refresh-captcha:active {
            transform: translateY(0);
        }

        .formTabs .refresh-captcha i {
            font-size: 16px;
        }

        .formTabs input[type="checkbox"] {
            width: 24px; /* زيادة حجم checkbox للمس الأفضل */
            height: 24px;
            margin-inline-start: 12px; /* يعمل مع RTL/LTR */
            cursor: pointer;
            accent-color: #146394;
            border-radius: 4px;
        }

        .formTabs label.lable {
            display: inline;
            margin-inline-end: 8px; /* يعمل مع RTL/LTR */
            cursor: pointer;
            line-height: 1.9;
            font-size: 14px;
            color: #4a5568;
            user-select: none;
        }

        .formTabs .col-md-12.mb-3 {
            background: #f7fafc;
            padding: 18px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
        }

        .formTabs h2 {
            color: #0F2040;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #146394;
            position: relative;
        }

        .formTabs h2::after {
            content: '';
            position: absolute;
            bottom: -3px;
            inset-inline-start: 0; /* يعمل مع RTL/LTR */
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #FAA62E, transparent);
        }

        /* Responsive Design - Enhanced for All Devices */

        /* Desktop Large - 1440px and above */
        @media (min-width: 1441px) {
            .form-grid {
                max-width: 1400px;
                margin: 0 auto;
            }
        }

        /* Desktop Standard - 1366px to 1440px */
        @media (max-width: 1440px) {
            .form-card {
                padding: 32px;
            }
        }

        /* Desktop Small - 1024px to 1366px */
        @media (max-width: 1366px) {
            .form-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 28px;
            }
        }

        /* Laptop/Tablet Landscape - 1024px */
        @media (max-width: 1200px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }

            .form-col:nth-child(2)::after {
                display: none;
            }
        }

        /* Tablet Landscape - 992px */
        @media (max-width: 992px) {
            .bcare-insurance-tabs {
                gap: 20px;           /* مسافة معتدلة للتابلت */
                padding: 0 15px;
                flex-wrap: nowrap !important;
                justify-content: center;
            }

            .bcare-insurance-tabs .bcare-tab-item {
                flex: 1;
            }

            .bcare-tab-link {
                padding: 14px 8px 20px 8px;
                font-size: 15px;
                min-height: 48px;  /* Improved touch target */
            }

            .bcare-tab-link .tab-icon {
                width: 30px;
                height: 30px;
            }

            .bcare-tab-link::after {
                width: 50px;
                bottom: 0px;
                height: 6px;
            }

            .form-card {
                padding: 25px;
            }

            .form-grid {
                gap: 20px;
            }
        }

        /* iPad & Tablet Portrait - 834px */
        @media (max-width: 834px) {
            .tabs-section {
                padding: 20px 0 0 0;
            }

            .form-section {
                padding: 35px 0;
            }

            .form-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }

            .form-label {
                font-size: 15px;
            }

            .form-input {
                padding: 13px 16px;
                font-size: 15px;
            }
        }

        /* Tablet Small - 768px */
        @media (max-width: 768px) {
            .tabs-section {
                padding: 20px 0 0 0;
            }

            .tabs-section .container {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .bcare-insurance-tabs {
                margin: 0 auto;
            }

            .form-section {
                margin-top: 0;
            }

            .bcare-insurance-tabs {
                gap: 15px;           /* مسافة معقولة للتابلت الصغير */
                padding: 0 10px;
                flex-wrap: nowrap !important;
                justify-content: center;
                max-width: 100%;
            }

            .bcare-insurance-tabs .bcare-tab-item {
                flex: 1;
                min-width: 0;
            }

            .bcare-tab-link {
                padding: 12px 6px 18px 6px;
                font-size: 14px;
                gap: 6px;
                white-space: nowrap;
                min-height: 46px;  /* Improved touch target */
            }

            .bcare-tab-link .tab-icon {
                width: 26px;
                height: 26px;
            }

            .bcare-tab-link::after {
                width: 45px;
                bottom: 0px;
                height: 5px;
            }

            .form-section {
                padding: 30px 0;
                margin-top: 0;
            }

            .form-card {
                padding: 20px;
            }

            .form-type-tabs {
                flex-direction: column;
                gap: 10px;
            }

            .form-type-btn {
                width: 100%;
                min-width: auto;
                min-height: 48px;  /* Improved touch target */
                padding: 12px 20px;     /* تقليل padding للهاتف */
                font-size: 11px;        /* تصغير الخط للعربي في الموبايل */
                white-space: normal;    /* السماح بالنص أن يكون في سطرين إذا لزم */
                line-height: 1.3;
            }
            
            html[lang="en"] .form-type-btn {
                font-size: 10px;        /* تصغير الخط للإنجليزي في الموبايل */
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .form-col::after {
                display: none !important;
            }

            .submit-btn {
                padding: 16px 20px;
                min-height: 48px;  /* Improved touch target */
                font-size: 16px;
            }

            .formTabs .tab-links a {
                flex-direction: row;
                justify-content: flex-start;
                padding: 18px 20px;
                gap: 15px;
                min-height: 48px;  /* Improved touch target */
            }

            .formTabs .tab-links a .image {
                margin-bottom: 0;
                width: 50px;
                height: 50px;
            }

            .formTabs .tab-links a img {
                max-width: 30px;
            }

            .formTabs .tab-links-nested,
            .formTabs .tab-links-nested-child {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .formTabs .tab-links-nested a,
            .formTabs .tab-links-nested-child a {
                padding: 16px 20px;
                min-height: 48px;  /* Improved touch target */
                font-size: 15px;
            }

            .formTabs .form {
                padding: 20px 15px;
            }

            .formTabs h2 {
                font-size: 20px;
            }

            .formTabs .submit {
                max-width: 100%;
                padding: 18px 30px;
                min-height: 52px;  /* Improved touch target */
                font-size: 17px;
            }

            .inputGroup .form-control {
                padding: 14px 15px;
                font-size: 15px;
            }

            .spinnerContainer {
                padding: 30px 30px;
            }

            .spinnerContainer img {
                width: 80px;
            }

            /* Improve checkbox and radio sizes */
            input[type="checkbox"],
            input[type="radio"] {
                min-width: 24px !important;
                min-height: 24px !important;
                width: 24px !important;
                height: 24px !important;
            }

            .radio-label input[type="radio"] {
                width: 24px !important;
                height: 24px !important;
            }

            .checkbox-label input[type="checkbox"] {
                width: 24px !important;
                height: 24px !important;
            }
        }

        /* Mobile Large - iPhone Pro Max (414px) */
        @media (max-width: 414px) {
            .bcare-tab-link {
                padding: 12px 5px 16px 5px;
                font-size: 14px;
                min-height: 44px;  /* Meet Apple guidelines */
            }

            .bcare-tab-link .tab-icon {
                width: 24px;
                height: 24px;
            }

            .form-label {
                font-size: 14px;
            }

            .form-input {
                padding: 12px 14px;
                font-size: 14px;  /* Minimum for accessibility */
            }

            .submit-btn {
                padding: 14px 18px;
                min-height: 48px;  /* Improved touch target */
                font-size: 15px;
            }
        }

        /* Mobile Standard - iPhone 12/13/14 (390px) */
        @media (max-width: 390px) {
            .bcare-insurance-tabs {
                padding: 0 8px 10px 8px;
                gap: 12px;         /* مسافة جيدة للموبايل */
            }

            .bcare-tab-link {
                font-size: 13px;
                padding: 10px 4px 14px 4px;
                min-height: 44px;  /* Meet Apple guidelines */
            }

            .bcare-tab-link .tab-text {
                white-space: nowrap;
                font-size: 13px;
            }

            html[lang="en"] .bcare-tab-link .tab-text {
                font-size: 11px;
                font-weight: 600;
            }

            .bcare-tab-link::after {
                width: 40px;
                bottom: 0px;
                height: 4px;
            }

            .form-card {
                padding: 16px;
                border-radius: 12px;
            }
            }

            .form-label {
                font-size: 14px;
            }

            .form-input {
                padding: 12px 14px;
                font-size: 14px;  /* Minimum for accessibility */
                min-height: 44px;
            }

            .submit-btn {
                padding: 14px 18px;
                min-height: 48px;
                font-size: 15px;
            }

            .formTabs .submit {
                padding: 16px 30px;
                min-height: 52px;
                font-size: 16px;
            }

            .itemList .item img {
                max-width: 52px !important;
            }

            .itemList .item {
                padding: 16px 12px;
            }

            .itemList .item span {
                font-size: 14px;
            }
        }

        /* Mobile Regular - iPhone SE/8 (375px) */
        @media (max-width: 375px) {
            .bcare-nav-tabs {
                gap: 6px;
            }

            .nav-tab-link {
                font-size: 13px;
                padding: 10px 4px 14px 4px;
                min-height: 44px;
            }

            .nav-tab-link .tab-icon {
                width: 22px;
                height: 22px;
            }

            .nav-tab-link .tab-text {
                font-size: 12px;
            }

            html[lang="en"] .bcare-tab-link .tab-text {
                font-size: 10.5px;
                font-weight: 600;
                letter-spacing: -0.2px;
            }

            .form-input {
                font-size: 14px;  /* Keep accessible */
                min-height: 44px;
            }

            .spinnerContainer {
                padding: 25px 20px;
            }

            .spinnerContainer img {
                width: 70px;
            }
        }

        /* Mobile Samsung/Android (360px) */
        @media (max-width: 360px) {
            .bcare-insurance-tabs {
                gap: 8px;          /* مسافة قليلة للشاشات الصغيرة جداً */
                overflow-x: hidden;
                padding: 0 5px 10px 5px;
                flex-wrap: nowrap !important;
            }

            .bcare-insurance-tabs .bcare-tab-item {
                flex: 1;
                flex-shrink: 0;
                min-width: 0;
            }

            .bcare-tab-link {
                font-size: 12px;
                padding: 10px 3px 14px 3px;
                white-space: nowrap;
                min-height: 44px;  /* Maintain touch target */
            }

            .bcare-tab-link .tab-icon {
                width: 22px;
                height: 22px;
            }

            .bcare-tab-link .tab-text {
                white-space: nowrap;
                font-size: 12px;
            }

            html[lang="en"] .bcare-tab-link .tab-text {
                font-size: 10px;
                font-weight: 700;
                letter-spacing: -0.3px;
            }

            .bcare-tab-link::after {
                width: 35px;
                bottom: 0px;
                height: 4px;
            }

            .form-card {
                padding: 15px;
            }

            .form-label {
                font-size: 14px;
            }

            .form-input {
                padding: 12px 14px;
                font-size: 14px;  /* Maintain accessibility */
                min-height: 44px;
            }

            .submit-btn {
                padding: 14px 18px;
                min-height: 48px;
                font-size: 15px;
            }

            .itemList .item img {
                max-width: 50px !important;
            }

            .itemList .item {
                padding: 15px 10px;
            }

            .itemList .item span {
                font-size: 14px;
            }
        }

        /* Extra Small - 320px and below */
        @media (max-width: 320px) {
            .nav-tab-link {
                font-size: 11px;
                padding: 8px 2px 12px 2px;
                min-height: 44px;  /* Still maintain touch target */
            }

            .nav-tab-link .tab-icon {
                width: 20px;
                height: 20px;
            }

            .nav-tab-link .tab-text {
                font-size: 11px;
            }

            .form-input {
                font-size: 14px;  /* Never go below 14px */
                min-height: 44px;
            }

            .submit-btn {
                min-height: 48px;
                font-size: 15px;
            }
        }

        /* BCare Defender Slider - طبق الأصل من الصورة */
        .bcare-defender-slider {
            background: linear-gradient(135deg, #2b6a99 0%, #1e5278 100%);
            padding: 0;
            margin: 0;
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .defender-promo-container {
            width: 100%;
            max-width: 100%;
            padding: 40px 20px;
            text-align: center;
        }

        .defender-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .defender-main-title {
            font-family: 'Cairo', 'GE Dinar One', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 30px 0;
            text-align: center;
            line-height: 1.5;
            max-width: 900px;
            margin-inline: auto; /* يعمل مع RTL/LTR */
        }

        .defender-cars-image {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .defender-cars-img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
        }

        /* Tablet */
        @media (max-width: 768px) {
            .bcare-defender-slider {
                min-height: 350px;
                padding: 30px 15px;
            }

            .defender-main-title {
                font-size: 1.6rem;
                margin-bottom: 25px;
            }

            .defender-cars-image {
                max-width: 500px;
            }

            /* تصغير أيقونات itemList على التابلت */
            .itemList .item img {
                max-width: 55px !important;
            }
        }

        /* Mobile */
        @media (max-width: 480px) {
            .bcare-defender-slider {
                min-height: 280px;
                padding: 25px 15px;
            }

            .defender-main-title {
                font-size: 1.3rem;
                margin-bottom: 20px;
                margin-top: 40px;        /* إبعاد العنوان عن الرأس */
                line-height: 1.4;
            }

            .defender-cars-image {
                max-width: 100%;
                padding: 0 10px;
            }
        }

        /* Extra Small */
        @media (max-width: 380px) {
            .defender-main-title {
                font-size: 1.1rem;
            }

            .bcare-defender-slider {
                min-height: 250px;
            }
        }

        /* Floating Buttons */
        .floating-btn {
            position: fixed;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
            z-index: 1000;
            border: none;
        }

        .floating-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        .scroll-top-btn {
            bottom: 30px;
            inset-inline-end: 30px; /* يعمل مع RTL/LTR */
            background: #146394;
            color: #fff;
            opacity: 0;
            visibility: hidden;
            transition: background-color 0.3s ease, opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease;
        }

        .scroll-top-btn.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top-btn:hover {
            background: #0F2040;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            inset: 0; /* اختصار لـ top, right, bottom, left - يعمل مع RTL/LTR */
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-content {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .loading-logo {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }

        .loading-text {
            font-size: 18px;
            font-weight: 600;
            color: #146394;
            margin-bottom: 20px;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top-color: #FAA62E;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        /* Remove number input spinners */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Captcha refresh animation */
        .captcha-refresh.spinning {
            animation: spin 0.6s ease-in-out;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Loading spinner */
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(21, 101, 149, 0.1);
            border-top-color: var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 20px auto 0;
        }

        .swal2-icon.swal2-success.swal2-icon-show,
        .swal2-icon.swal2-success,
        .swal2-success-circular-line-left,
        .swal2-success-circular-line-right,
        .swal2-success-fix,
        .swal2-success-ring,
        .swal2-icon {
            display: none !important;
        }

        .swal2-icon.swal2-error,
        .swal2-icon.swal2-warning,
        .swal2-icon.swal2-info,
        .swal2-icon.swal2-question {
            display: flex !important;
        }

        #overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            display: none;
        }

        .cv-spinner {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .spinnerContainer {
            background: white;
            padding: 40px 60px;
            border-radius: 20px;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .spinnerContainer img {
            width: 120px;
            height: auto;
            animation: pulse 2s ease-in-out infinite;
        }

                .spinnerContainer .text-black {
            font-size: 18px;
            font-weight: 600;
            color: #146394;
            margin: 0;
        }        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #FAA62E;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }

        .swal2-popup {
            border-radius: 15px;
            padding: 30px;
        }

        .swal2-title {
            color: #146394;
            font-size: 24px;
            font-weight: 700;
        }

        .swal2-html-container {
            font-size: 16px;
            color: #333;
        }

        .swal2-confirm {
            background-color: #FAA62E !important;
            border-radius: 8px;
            padding: 10px 30px;
            font-size: 16px;
            font-weight: 700;
        }

        .swal2-confirm:hover {
            background-color: #F9A825 !important;
        }

        /* ============================================
           BCare form visual overrides (compact)
           - Segmented tabs: نقل ملكية / تأمين جديد
           - Registration toggle: استمارة / بطاقة جمركية
           These override earlier defaults without importing
           third‑party vendor/UA styles.
        ============================================ */
        /* Slider background color per request */
        section.slider {
            background-color: #146394; /* BCare blue */
        }
        /* Segmented tabs (form type) */
        .form-type-tabs {
            gap: 6px;               /* tighter, like BCare */
            background: #e5e7eb;    /* light grey rail */
            padding: 4px;
            border-radius: 8px;
        }
        .form-type-btn {
            flex: 1 1 0;
            height: 40px;
            min-width: 0;           /* allow equal shrink */
            border: none;
            border-radius: 8px;
            background: #e5e7eb;
            color: #6b7280;         /* grey text */
            font-weight: 700;
            font-size: 11px;        /* تصغير من 14px إلى 11px */
            letter-spacing: .1px;
            padding: 8px 12px;      /* تصغير padding */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        html[lang="en"] .form-type-btn {
            font-size: 10px;        /* تصغير للإنجليزي */
        }
        
        .form-type-btn.active {
            background: #146394;    /* BCare blue */
            color: #fff;
            box-shadow: none;
        }

        /* Registration radios styled as pills */
        .radio-group {
            display: flex;
            gap: 6px;
        }
        .radio-label {
            flex: 1 1 0;
        }
        /* hide native radio, style sibling span */
        .radio-label input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .radio-label span {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            width: 100%;
            padding: 0 16px;
            border-radius: 8px;
            background: #e5e7eb;
            color: #6b7280;
            font-weight: 700;
            position: relative;
            user-select: none;
            transition: background-color .2s ease, color .2s ease;
        }
        .radio-label span::before {
            content: '';
            position: absolute;
            inset-inline-start: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            border: 1.5px solid #cbd5e1;
            border-radius: 50%;
            box-sizing: border-box;
        }
        .radio-label input[type="radio"]:checked + span::before {
            border-color: #FAA62E;
        }
        .radio-label input[type="radio"]:checked + span::after {
            content: '';
            position: absolute;
            inset-inline-start: 16.5px;
            top: 50%;
            transform: translateY(-50%);
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #FAA62E;
            box-sizing: border-box;
        }
        .radio-label input[type="radio"]:checked + span {
            background: #146394;    /* active pill */
            color: #fff;
        }
        .radio-label input[type="radio"]:checked + span::after {
            content: '';
            position: absolute;
            inset-inline-start: 15px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #FAA62E;    /* orange dot */
        }

        /* Force tabs to stay side‑by‑side on small screens */
        @media (max-width: 768px) {
            .form-type-tabs { flex-direction: row !important; gap: 6px; }
            .form-type-btn { 
                width: auto; 
                min-width: 0; 
                flex: 1 1 0; 
                height: 38px; 
                font-size: 10px;        /* تصغير من 13px إلى 10px */
                padding: 6px 10px;      /* تصغير padding */
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            
            html[lang="en"] .form-type-btn {
                font-size: 9px;         /* تصغير الإنجليزي إلى 9px */
            }
        }

        /* Align category tabs with the form and scroll the row on narrow screens. */
        .bcare-categories-bar .container {
            max-width: 1200px;
        }

        .bcare-pills-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 1170px;
            min-height: 70px;
            height: auto;
            margin: 0 auto;
            padding: 10px 0;
        }

        .bcare-insurance-tabs {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            max-width: 1170px;
            margin: 0 auto;
            padding: 0 16px;
            flex-wrap: nowrap;
            overflow: visible;
        }

        .bcare-insurance-tabs .bcare-tab-item {
            flex: 1 1 0;
            min-width: 0;
        }

        .bcare-tab-link {
            width: 100%;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .bcare-pills-wrapper {
                justify-content: flex-start;
                max-width: none;
                min-height: 0;
                padding: 8px 10px;
                overflow-x: auto;
                overflow-y: hidden;
                overscroll-behavior-x: contain;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }

            .bcare-pills-wrapper::-webkit-scrollbar {
                display: none;
            }

            .bcare-insurance-tabs {
                flex: 0 0 auto;
                width: max-content;
                min-width: 100%;
                max-width: none;
                justify-content: space-between;
                gap: 6px;
                margin: 0;
                padding: 0;
                overflow: visible;
            }

            .bcare-insurance-tabs .bcare-tab-item {
                flex: 0 0 auto;
            }

            .bcare-tab-link {
                width: auto;
                padding: 8px 12px;
                min-height: 44px;
                white-space: nowrap;
            }

            .bcare-tab-link .tab-text {
                overflow: visible;
                text-overflow: clip;
                white-space: nowrap;
            }
        }

        @media (max-width: 768px) {
            .bcare-categories-bar {
                padding: 8px 10px;
                background: #ffffff;
            }

            .bcare-categories-bar .container {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }

            .bcare-pills-wrapper {
                justify-content: flex-start;
                padding: 0;
                padding-inline: 12px;
                scroll-padding-inline-start: 12px;
                scroll-padding-inline-end: 12px;
            }

            .bcare-insurance-tabs {
                min-width: max-content;
                justify-content: flex-start;
                gap: 6px;
                direction: inherit;
            }

            .bcare-tab-link {
                width: auto;
                min-height: 44px;
                padding: 8px 14px;
                border: 1px solid #8faec4;
                border-radius: 6px;
                background: #ffffff;
                color: #5c7080;
                font-size: 13px;
                font-weight: 600;
            }

            .bcare-tab-link.active {
                background: #146394 !important;
                border-color: #146394;
                color: #ffffff !important;
            }

            .bcare-hero-navy {
                background: #146394;
                height: auto;
                padding: 40px 12px 16px;
            }

            .bcare-hero-navy .hero-navy-title {
                margin-bottom: 8px;
                font-size: 22px;
                line-height: 1.3;
            }

            .bcare-hero-navy .hero-navy-subtitle {
                font-size: 12px;
                line-height: 1.4;
            }

            .bcare-form-section-floating {
                margin-top: 0;
                padding-bottom: 24px;
            }

            .bcare-form-section-floating .container {
                width: 92% !important;
                max-width: 92% !important;
                padding: 0 !important;
            }

            .bcare-form-section-floating .form-card {
                overflow: hidden;
                padding: 0 0 14px;
                border: 1px solid #edf0f2;
                border-radius: 20px;
                background: #ffffff;
                box-shadow: 0 8px 28px rgba(30, 52, 67, 0.12);
            }

            .bcare-form .form-grid {
                gap: 0;
            }

            .bcare-form .form-col {
                min-width: 0;
            }

            .bcare-form .form-grid > .form-col:first-child {
                width: 58%;
                margin-inline-end: auto;
            }

            .form-type-tabs {
                display: flex;
                width: 100%;
                min-height: 46px;
                margin: 0 0 16px;
                padding: 0;
                gap: 0;
                border-radius: 0;
                background: #f7f7f7;
            }

            .form-type-tabs .form-type-btn {
                flex: 1 1 50%;
                height: auto;
                min-height: 46px;
                padding: 8px;
                border: 0;
                border-radius: 0;
                background: #f7f7f7;
                color: #6b7280;
                font-size: 14px;
                font-weight: 600;
                white-space: nowrap;
            }

            .form-type-tabs .form-type-btn.active {
                background: #146394;
                color: #ffffff;
                font-weight: 700;
            }

            .bcare-form .form-group {
                margin-bottom: 15px;
                padding-right: 12px;
                padding-left: 12px;
            }

            .bcare-form .customs-fields-row {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                padding-right: 14px;
                padding-left: 14px;
            }

            .bcare-form .customs-fields-row > .form-group {
                min-width: 0;
                margin-bottom: 0;
                padding: 0;
            }

            .bcare-form .form-label {
                margin-bottom: 5px;
                color: #737373;
                font-size: 15px;
                font-weight: 700;
            }

            .bcare-form .form-input,
            .bcare-form select.form-input {
                height: 42px !important;
                min-height: 42px !important;
                border: 1px solid #d1d5db !important;
                border-radius: 7px !important;
                font-size: 15px !important;
            }

            .bcare-form #manufacturing_year,
            .bcare-form #customs_number {
                font-size: 16px !important;
            }

            .bcare-form .form-input::placeholder {
                color: #b9bec5;
            }

            .bcare-form .form-input:disabled {
                background: #ffffff !important;
                color: #b9bec5;
                opacity: 1;
            }

            .bcare-form .radio-group {
                display: flex;
                width: 100%;
                margin-bottom: 12px;
                padding: 0;
                gap: 0;
                overflow: hidden;
                border-radius: 9px;
                background: #f3f4f6;
            }

            .bcare-form .radio-group .radio-label {
                display: flex;
                min-width: 0;
                height: 38px;
                margin: 0;
                flex: 1 1 50%;
                justify-content: center;
                font-size: 13px;
            }

            .bcare-form .radio-group .radio-label span {
                height: 38px;
                padding: 0 34px;
                border-radius: 0;
                background: #f3f4f6;
                color: #4b5563;
                font-weight: 600;
            }

            .bcare-form .radio-group .radio-label input[type="radio"]:checked + span {
                background: #146394;
                color: #ffffff;
                font-weight: 700;
            }

            .bcare-form .radio-group .radio-label span::before {
                width: 18px;
                height: 18px;
                position: absolute;
                inset-inline-start: 12px;
                top: 50%;
                transform: translateY(-50%);
                border: 1.5px solid #cbd5e1;
                border-radius: 50%;
                box-sizing: border-box;
            }

            .bcare-form .radio-group .radio-label input[type="radio"]:checked + span::before {
                border-color: #FAA62E;
            }

            .bcare-form .radio-group .radio-label input[type="radio"]:checked + span::after {
                content: '';
                position: absolute;
                inset-inline-start: 16.5px;
                top: 50%;
                transform: translateY(-50%);
                width: 9px;
                height: 9px;
                border-radius: 50%;
                background: #FAA62E;
                box-sizing: border-box;
            }

            .bcare-form .captcha-row {
                position: relative;
                display: flex;
                flex-direction: row;
                direction: ltr;
                align-items: center;
                gap: 0;
                width: 100%;
                height: 44px;
                overflow: hidden;
                border: 1px solid #d1d5db;
                border-radius: 7px;
                background: #ffffff;
            }

            .bcare-form .captcha-row:focus-within {
                border-color: #146394;
                box-shadow: 0 0 0 2px rgba(20, 99, 148, 0.1);
            }

            .bcare-form .captcha-container {
                display: flex;
                flex: 0 0 auto;
                flex-direction: row-reverse;
                align-items: center;
                gap: 4px;
                height: 100%;
                padding: 0 6px;
                border: 0;
                border-radius: 0;
                background: transparent;
            }

            .bcare-form #captcha-image {
                display: block;
                width: 80px;
                height: 38px;
                border-radius: 3px;
            }

            .bcare-form .captcha-refresh {
                display: flex;
                width: 30px;
                height: 38px;
                padding: 0;
                border: 0;
                border-radius: 0;
                background: transparent !important;
                color: #111111;
            }

            .bcare-form .captcha-refresh:hover {
                background: transparent !important;
                transform: none;
            }

            .bcare-form .captcha-input {
                flex: 1 1 auto;
                min-width: 0;
                height: 100% !important;
                padding: 0 10px !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                direction: rtl;
                text-align: right;
            }

            .bcare-form .checkbox-text {
                display: block;
                margin: 10px 0;
                color: #737373;
                font-size: 13px;
                line-height: 1.5;
                text-align: center;
            }

            .bcare-form .form-col > .submit-btn {
                width: calc(100% - 28px) !important;
                height: 40px !important;
                min-height: 40px !important;
                margin: 0 14px;
                padding: 0 12px;
                border-radius: 6px !important;
                background: #f3c66f !important;
                box-shadow: none !important;
                font-size: 16px;
            }

            .home-page[dir="rtl"] .support-floating-btn {
                right: 20px;
                bottom: 8px;
                left: auto;
                width: 56px;
                height: 56px;
            }

            .home-page[dir="rtl"] .scroll-top-btn {
                right: auto;
                bottom: 10px;
                left: 16px;
                width: 48px;
                height: 48px;
            }
        }

        /* Final mobile contract for form-type tabs.
           Keep the tabs side-by-side, equal-width, and fully inside the card. */
        @media (max-width: 768px) {
            .bcare-form .form-grid > .form-col:first-child {
                width: 100% !important;
                margin-inline: 0 !important;
            }

            .bcare-form .form-type-tabs,
            .bcare-form-section-floating .form-type-tabs {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
                min-width: 0;
                min-height: 48px;
                margin: 0 0 16px;
                padding: 4px;
                gap: 4px;
                direction: inherit;
                overflow: hidden;
                border-radius: 10px;
            }

            .bcare-form .form-type-tabs .form-type-btn,
            .bcare-form-section-floating .form-type-tabs .form-type-btn {
                width: 100%;
                min-width: 0;
                max-width: 100%;
                height: 48px;
                min-height: 48px;
                flex: none;
                margin: 0;
                padding: 6px 8px;
                border: 0;
                border-radius: 8px;
                background: #f7f7f7;
                color: #6b7280;
                font-size: 12px;
                line-height: 1.25;
                font-weight: 700;
                white-space: normal;
                overflow: hidden;
                overflow-wrap: anywhere;
                text-overflow: clip;
                text-align: center;
                transform: none;
            }

            .bcare-form .form-type-tabs .form-type-btn.active,
            .bcare-form-section-floating .form-type-tabs .form-type-btn.active {
                background: #146394;
                color: #ffffff;
                box-shadow: 0 2px 8px rgba(20, 99, 148, 0.2);
            }

            .bcare-form .form-type-tabs .form-type-btn:hover,
            .bcare-form-section-floating .form-type-tabs .form-type-btn:hover {
                transform: none;
            }

            .bcare-form .form-type-tabs .form-type-btn:focus-visible,
            .bcare-form-section-floating .form-type-tabs .form-type-btn:focus-visible {
                outline: 3px solid rgba(20, 99, 148, 0.28);
                outline-offset: -3px;
            }
        }

        @media (max-width: 380px) {
            .bcare-form .form-type-tabs .form-type-btn,
            .bcare-form-section-floating .form-type-tabs .form-type-btn {
                font-size: 11px;
                padding-inline: 6px;
            }
        }

        @media (max-width: 320px) {
            .bcare-form .form-type-tabs,
            .bcare-form-section-floating .form-type-tabs {
                gap: 2px;
                padding: 3px;
            }

            .bcare-form .form-type-tabs .form-type-btn,
            .bcare-form-section-floating .form-type-tabs .form-type-btn {
                height: 46px;
                min-height: 46px;
                font-size: 10.5px;
                padding-inline: 4px;
            }
        }

        /* Mobile edge and stacking contract.
           Prevent card, floating controls, and fixed header from crossing safe edges. */
        @media (max-width: 768px) {
            html,
            body {
                width: 100%;
                max-width: 100%;
                overflow-x: hidden;
            }

            body {
                min-width: 0;
            }

            .bcare-header,
            .bcare-sidebar-overlay,
            .bcare-sidebar,
            .loading-overlay {
                isolation: isolate;
            }

            .bcare-form-section-floating,
            .bcare-form-section-floating .container,
            .bcare-form-section-floating .form-card,
            .bcare-form .form-grid,
            .bcare-form .form-col {
                min-width: 0;
                max-width: 100%;
            }

            .bcare-form-section-floating {
                width: 100%;
                padding-inline:
                    max(12px, env(safe-area-inset-left, 0px))
                    max(12px, env(safe-area-inset-right, 0px));
            }

            .bcare-form-section-floating .container {
                width: 100% !important;
                max-width: 100% !important;
                margin-inline: auto;
                padding-inline: 0 !important;
            }

            .bcare-form-section-floating .form-card {
                width: 100%;
                margin-inline: 0;
                border-radius: 16px;
            }

            .bcare-form .form-col {
                width: 100%;
            }

            .bcare-form .identity-fields-row {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                width: 100%;
                gap: 8px;
            }

            .bcare-form .ownership-transfer .identity-fields-row {
                grid-template-columns: minmax(0, 1fr);
            }

            .bcare-form .identity-fields-row .form-group {
                width: 100%;
                min-width: 0;
                margin: 0;
            }

            .bcare-form .form-group,
            .bcare-form .customs-fields-row {
                min-width: 0;
                max-width: 100%;
            }

            .floating-btn {
                z-index: 998;
            }

            .home-page[dir="rtl"] .support-floating-btn,
            .home-page[dir="ltr"] .support-floating-btn {
                right:
                    max(16px, env(safe-area-inset-right, 0px));
                bottom:
                    max(16px, env(safe-area-inset-bottom, 0px));
            }

            .home-page[dir="rtl"] .scroll-top-btn,
            .home-page[dir="ltr"] .scroll-top-btn {
                right: auto;
                left:
                    max(16px, env(safe-area-inset-left, 0px));
                bottom:
                    max(16px, env(safe-area-inset-bottom, 0px));
            }
        }

        @media (max-width: 380px) {
            .bcare-form-section-floating {
                padding-inline:
                    max(8px, env(safe-area-inset-left, 0px))
                    max(8px, env(safe-area-inset-right, 0px));
            }

            .floating-btn {
                width: 48px;
                height: 48px;
            }
        }
    </style>

    <script>
        // ========== BCare Vehicles Form - Modular JavaScript ==========
        (function() {
            'use strict';

            // Configuration Object
            const CONFIG = {
                selectors: {
                    form: '#vehicles-form',
                    formTypeBtns: '.form-type-btn',
                    vehicleRegistrationRadios: 'input[name="vehicle_registration"]',
                    vehicleRegistrationError: '#vehicle-registration-error',
                    serialNumberGroup: '#serial_number_group',
                    customsFieldsGroup: '#customs_fields_group',
                    captchaImage: '#captcha-image',
                    captchaRefresh: '#captcha-refresh',
                    captchaInput: '#captcha_input',
                    captchaError: '#captcha-error',
                    submitBtn: '#submit-btn',
                    scrollTopBtn: '#scroll-top-btn',
                    loadingOverlay: '#loading-overlay',
                    identityInput: '#identity_number',
                    identityError: '#identity-error',
                    sellerIdentityInput: '#seller_identity_number',
                    sellerIdentityError: '#seller-identity-error',
                    phoneInput: '#phone',
                    serialNumberInput: '#serial_number',
                    serialNumberError: '#serial-number-error',
                    customsNumberInput: '#customs_number',
                    customsNumberError: '#customs-number-error',
                    manufacturingYearInput: '#manufacturing_year',
                    manufacturingYearError: '#manufacturing-year-error',
                    dateOfBirthInput: '#date_of_birth',
                    agreementCheckbox: '#agreement',
                    agreementError: '#agreement-error'
                },
                classes: {
                    active: 'active',
                    dNone: 'd-none',
                    show: 'show',
                    error: 'error',
                    valid: 'valid',
                    disabled: 'disabled'
                },
                captcha: {
                    length: 4
                },
                validation: {
                    identity: {
                        minLength: 10,
                        maxLength: 10,
                        pattern: /^[12]\d{9}$/
                    },
                    // phone optional (keep regex if provided)
                    phone: {
                        minLength: 9,
                        maxLength: 9,
                        pattern: /^5[0-9]{8}$/
                    },
                    // serial_number = رقم الاستمارة (6-10 أرقام فقط)
                    serialNumber: {
                        minLength: 6,
                        maxLength: 10,
                        pattern: /^[0-9]{6,10}$/
                    },
                    customsNumber: {
                        length: 10,
                        pattern: /^[0-9]{10}$/
                    },
                    manufacturingYear: {
                        min: 1990,
                        max: {{ max(2027, now()->year + 1) }}
                    }
                },
                scrollThreshold: 300
            };

            // Normalize Arabic-Indic and Eastern digits to Western ASCII digits (0-9)
            function normalizeArabicDigits(str) {
                if (!str) return '';
                return String(str)
                    .replace(/[٠-٩]/g, c => String(c.charCodeAt(0) - 1632))
                    .replace(/[۰-۹]/g, c => String(c.charCodeAt(0) - 1776));
            }

            // Wait for jQuery with minimal scheduling overhead
            function waitForjQuery(callback, attempts = 40) {
                if (typeof window.jQuery !== 'undefined') {
                    return callback(window.jQuery);
                }
                if (attempts <= 0) return; // give up quietly
                // use requestAnimationFrame to avoid long setTimeout handlers
                window.requestAnimationFrame(() => waitForjQuery(callback, attempts - 1));
            }

            function initWelcomeScripts($) {

            // ========== Tab Manager Module ==========
            const TabManager = {
                init() {
                    this.setupFormTypeTabs();
                },

                setupFormTypeTabs() {
                    $(CONFIG.selectors.formTypeBtns).on('click', function() {
                        const formType = $(this).data('form-type');
                        const isTransfer = formType === 'transfer';
                        const isCustomsSelected = $('input[name="vehicle_registration"]:checked').val() === 'customs';

                        // If customs is selected, don't allow transfer
                        if (isTransfer && isCustomsSelected) {

                            // Show alert to user
                            const alertMsg = "{{ $isArabic ? 'لا يمكن اختيار نقل ملكية مع البطاقة الجمركية. يرجى اختيار رقم تسلسلي أولاً.' : 'Cannot select ownership transfer with customs card. Please select a serial number first.' }}";
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: "{{ $isArabic ? 'تنبيه' : 'Warning' }}",
                                    text: alertMsg,
                                    confirmButtonText: "{{ $isArabic ? 'حسناً' : 'OK' }}",
                                    confirmButtonColor: '#146394'
                                });
                            } else {
                                alert(alertMsg);
                            }

                            return; // Block the click
                        }

                        // Update active state
                        $(CONFIG.selectors.formTypeBtns).removeClass(CONFIG.classes.active);
                        $(CONFIG.selectors.formTypeBtns).attr('aria-pressed', 'false');
                        $(CONFIG.selectors.formTypeBtns).attr('aria-checked', 'false');
                        $(CONFIG.selectors.formTypeBtns).attr('tabindex', '-1');
                        $(this).addClass(CONFIG.classes.active);
                        $(this).attr('aria-pressed', 'true');
                        $(this).attr('aria-checked', 'true');
                        $(this).attr('tabindex', '0');

                        // Update hidden form field
                        $('#form_type').val(formType);

                        // Update identity label and show/hide seller ID field
                        if (isTransfer) {
                            $('#identityFieldsCol').addClass('ownership-transfer');
                            $('#identity_label').text("{{ $isArabic ? 'رقم هوية المشتري' : 'Buyer ID / Iqama Number' }}");
                            $('#identity_number').attr('placeholder', "{{ $isArabic ? 'رقم هوية المشترى' : 'Buyer ID / Iqama Number' }}");
                            $('#seller_identity_group').removeClass('d-none');
                            $('#seller_identity_number').attr('required', true).prop('disabled', false);
                        } else {
                            $('#identityFieldsCol').removeClass('ownership-transfer');
                            $('#identity_label').text("{{ $isArabic ? 'رقم الهوية / الإقامة' : 'ID / Iqama Number' }}");
                            $('#identity_number').attr('placeholder', "{{ $isArabic ? 'رقم الهوية / الإقامة' : 'ID / Iqama Number' }}");
                            $('#seller_identity_group').addClass('d-none');
                            $('#seller_identity_number').removeAttr('required').prop('disabled', true).val('');
                        }

                        FormValidator.updateSubmitState();
                    });

                    $(CONFIG.selectors.formTypeBtns).on('keydown', function(event) {
                        if (!['ArrowRight', 'ArrowLeft', 'ArrowUp', 'ArrowDown'].includes(event.key)) {
                            return;
                        }

                        event.preventDefault();
                        const buttons = $(CONFIG.selectors.formTypeBtns);
                        const currentIndex = buttons.index(this);
                        const direction = event.key === 'ArrowRight' || event.key === 'ArrowDown' ? 1 : -1;
                        const nextIndex = (currentIndex + direction + buttons.length) % buttons.length;
                        buttons.eq(nextIndex).trigger('click').trigger('focus');
                    });
                }
            };

            // ========== Year Dropdown Manager Module ==========
            const YearDropdownManager = {
                activeIndex: -1,
                typeAheadBuffer: '',
                typeAheadTimer: null,

                init() {
                    const wrapper = $('#manufacturing_year_wrapper');
                    const trigger = $('#manufacturing_year_trigger');
                    const menu = $('#manufacturing_year_menu');

                    // Click on trigger
                    trigger.on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if ($(this).prop('disabled')) return;
                        if (wrapper.hasClass('open')) {
                            YearDropdownManager.close();
                        } else {
                            YearDropdownManager.open();
                        }
                    });

                    // Comprehensive keyboard handling for trigger
                    trigger.on('keydown', function(e) {
                        if ($(this).prop('disabled')) return;
                        const isOpen = wrapper.hasClass('open');

                        switch (e.key) {
                            case 'ArrowDown':
                            case 'Down':
                                e.preventDefault();
                                if (!isOpen) {
                                    YearDropdownManager.open();
                                } else {
                                    YearDropdownManager.moveFocus(1);
                                }
                                break;
                            case 'ArrowUp':
                            case 'Up':
                                e.preventDefault();
                                if (!isOpen) {
                                    YearDropdownManager.open();
                                } else {
                                    YearDropdownManager.moveFocus(-1);
                                }
                                break;
                            case 'Home':
                                if (isOpen) {
                                    e.preventDefault();
                                    YearDropdownManager.focusIndex(0);
                                }
                                break;
                            case 'End':
                                if (isOpen) {
                                    e.preventDefault();
                                    const count = menu.find('.custom-select-option').length;
                                    YearDropdownManager.focusIndex(count - 1);
                                }
                                break;
                            case 'PageDown':
                                if (isOpen) {
                                    e.preventDefault();
                                    YearDropdownManager.moveFocus(5);
                                }
                                break;
                            case 'PageUp':
                                if (isOpen) {
                                    e.preventDefault();
                                    YearDropdownManager.moveFocus(-5);
                                }
                                break;
                            case 'Enter':
                            case ' ': // Space
                                e.preventDefault();
                                if (!isOpen) {
                                    YearDropdownManager.open();
                                } else {
                                    YearDropdownManager.selectFocused();
                                }
                                break;
                            case 'Escape':
                                if (isOpen) {
                                    e.preventDefault();
                                    YearDropdownManager.close();
                                    trigger.focus();
                                }
                                break;
                            case 'Tab':
                                if (isOpen) {
                                    YearDropdownManager.close();
                                }
                                break;
                            default:
                                if (/^[0-9]$/.test(e.key)) {
                                    e.preventDefault();
                                    if (!isOpen) YearDropdownManager.open();
                                    YearDropdownManager.handleTypeAhead(e.key);
                                }
                                break;
                        }
                    });

                    // Click on option
                    menu.on('click', '.custom-select-option', function(e) {
                        e.stopPropagation();
                        const val = $(this).data('value');
                        YearDropdownManager.selectValue(val);
                    });

                    // Hover over option syncs focused state
                    menu.on('mouseenter', '.custom-select-option', function() {
                        menu.find('.custom-select-option').removeClass('focused');
                        $(this).addClass('focused');
                        YearDropdownManager.activeIndex = $(this).index();
                        trigger.attr('aria-activedescendant', $(this).attr('id'));
                    });

                    // Click outside to close
                    $(document).on('click', function(e) {
                        if (!wrapper.is(e.target) && wrapper.has(e.target).length === 0) {
                            YearDropdownManager.close();
                        }
                    });
                },

                open() {
                    const wrapper = $('#manufacturing_year_wrapper');
                    const trigger = $('#manufacturing_year_trigger');
                    const menu = $('#manufacturing_year_menu');
                    wrapper.addClass('open');
                    trigger.attr('aria-expanded', 'true');
                    menu.removeAttr('hidden');

                    const selected = menu.find('.custom-select-option.selected');
                    if (selected.length > 0) {
                        this.focusIndex(selected.index());
                    } else {
                        this.focusIndex(0);
                    }
                },

                close() {
                    const wrapper = $('#manufacturing_year_wrapper');
                    const trigger = $('#manufacturing_year_trigger');
                    const menu = $('#manufacturing_year_menu');
                    wrapper.removeClass('open');
                    trigger.attr('aria-expanded', 'false');
                    trigger.removeAttr('aria-activedescendant');
                    menu.attr('hidden', true);
                    menu.find('.custom-select-option').removeClass('focused');
                    this.activeIndex = -1;
                },

                focusIndex(index) {
                    const menu = $('#manufacturing_year_menu');
                    const trigger = $('#manufacturing_year_trigger');
                    const options = menu.find('.custom-select-option');
                    if (options.length === 0) return;

                    const clamped = Math.max(0, Math.min(index, options.length - 1));
                    this.activeIndex = clamped;
                    options.removeClass('focused');

                    const opt = options.eq(clamped);
                    opt.addClass('focused');
                    trigger.attr('aria-activedescendant', opt.attr('id'));

                    const menuElem = menu[0];
                    const optElem = opt[0];
                    if (menuElem && optElem) {
                        const menuTop = menuElem.scrollTop;
                        const menuBottom = menuTop + menuElem.clientHeight;
                        const optTop = optElem.offsetTop;
                        const optBottom = optTop + optElem.offsetHeight;

                        if (optTop < menuTop) {
                            menuElem.scrollTop = optTop;
                        } else if (optBottom > menuBottom) {
                            menuElem.scrollTop = optBottom - menuElem.clientHeight;
                        }
                    }
                },

                moveFocus(delta) {
                    this.focusIndex(this.activeIndex + delta);
                },

                selectFocused() {
                    const menu = $('#manufacturing_year_menu');
                    if (this.activeIndex >= 0) {
                        const opt = menu.find('.custom-select-option').eq(this.activeIndex);
                        if (opt.length) {
                            this.selectValue(opt.data('value'));
                        }
                    }
                },

                selectValue(val) {
                    const trigger = $('#manufacturing_year_trigger');
                    const menu = $('#manufacturing_year_menu');
                    const nativeSelect = $(CONFIG.selectors.manufacturingYearInput);
                    const displayText = $('#manufacturing_year_text');

                    nativeSelect.val(val).trigger('change');
                    displayText.text(val).removeClass('placeholder').addClass('has-value');
                    menu.find('.custom-select-option').removeClass('selected').attr('aria-selected', 'false');
                    const chosen = menu.find(`.custom-select-option[data-value="${val}"]`);
                    chosen.addClass('selected').attr('aria-selected', 'true');

                    FormValidator.setFieldError(
                        CONFIG.selectors.manufacturingYearInput,
                        CONFIG.selectors.manufacturingYearError,
                        ''
                    );

                    this.close();
                    trigger.focus();
                    FormValidator.updateSubmitState();
                },

                handleTypeAhead(char) {
                    clearTimeout(this.typeAheadTimer);
                    this.typeAheadBuffer += char;
                    this.typeAheadTimer = setTimeout(() => {
                        this.typeAheadBuffer = '';
                    }, 1000);

                    const menu = $('#manufacturing_year_menu');
                    const options = menu.find('.custom-select-option');
                    for (let i = 0; i < options.length; i++) {
                        const text = String(options.eq(i).data('value'));
                        if (text.startsWith(this.typeAheadBuffer)) {
                            this.focusIndex(i);
                            break;
                        }
                    }
                },

                reset() {
                    const menu = $('#manufacturing_year_menu');
                    const nativeSelect = $(CONFIG.selectors.manufacturingYearInput);
                    const displayText = $('#manufacturing_year_text');
                    nativeSelect.val('');
                    displayText.text("{{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}")
                               .removeClass('has-value').addClass('placeholder');
                    menu.find('.custom-select-option').removeClass('selected').attr('aria-selected', 'false');
                    this.close();
                }
            };

            // ========== Captcha Manager Module ==========
            const CaptchaManager = {
                init() {
                    this.setupRefresh();
                },

                generate() {
                    const image = document.querySelector(CONFIG.selectors.captchaImage);
                    if (!image) return;

                    const imageUrl = new URL(image.dataset.refreshUrl, document.baseURI);
                    imageUrl.searchParams.set('_', String(Date.now()));
                    image.src = imageUrl.toString();
                },

                setupRefresh() {
                    $(CONFIG.selectors.captchaRefresh).on('click', () => {
                        this.generate();
                        $(CONFIG.selectors.captchaInput).val('');
                        FormValidator.setFieldError(
                            CONFIG.selectors.captchaInput,
                            CONFIG.selectors.captchaError,
                            ''
                        );
                        FormValidator.updateSubmitState();

                        // Animation
                        $(CONFIG.selectors.captchaRefresh).addClass('spinning');
                        setTimeout(() => {
                            $(CONFIG.selectors.captchaRefresh).removeClass('spinning');
                        }, 600);
                    });
                },

                status(input) {
                    return new RegExp(`^[0-9]{${CONFIG.captcha.length}}$`).test(String(input || ''))
                        ? 'valid'
                        : 'invalid';
                }
            };

            // ========== Form Validator Module ==========
            const FormValidator = {
                setFieldError(inputSelector, errorSelector, message) {
                    const hasError = Boolean(message);
                    $(errorSelector).text(message || '').prop('hidden', !hasError);
                    $(inputSelector)
                        .toggleClass('is-invalid', hasError)
                        .attr('aria-invalid', hasError ? 'true' : 'false');
                },

                validateIdentityField(inputSelector, errorSelector, isRequired = true) {
                    const value = ($(inputSelector).val() || '').trim();
                    let message = '';

                    if (!value) {
                        if (isRequired) {
                            message = "{{ $isArabic ? 'رقم الهوية / الإقامة مطلوب' : 'ID / Iqama number is required' }}";
                        }
                    } else if (!/^[12]/.test(value)) {
                        message = "{{ $isArabic ? 'رقم الهوية يجب أن يبدأ بـ 1 (للمواطنين) أو 2 (للمقيمين)' : 'ID must begin with 1 for citizens or 2 for residents' }}";
                    } else if (value.length !== CONFIG.validation.identity.maxLength) {
                        message = "{{ $isArabic ? 'رقم الهوية / الإقامة يجب أن يتكون من 10 أرقام' : 'ID / Iqama number must be 10 digits' }}";
                    }

                    this.setFieldError(inputSelector, errorSelector, message);
                    return message;
                },

                validateSellerIdentityField(inputSelector, errorSelector, isRequired = true) {
                    const value = ($(inputSelector).val() || '').trim();
                    let message = '';

                    if (!value) {
                        if (isRequired) {
                            message = "{{ $isArabic ? 'رقم هوية البائع مطلوب عند نقل الملكية' : 'Seller ID is required for ownership transfer' }}";
                        }
                    } else if (!/^[12]/.test(value)) {
                        message = "{{ $isArabic ? 'رقم هوية البائع يجب أن يبدأ بـ 1 أو 2' : 'Seller ID must begin with 1 or 2' }}";
                    } else if (value.length !== CONFIG.validation.identity.maxLength) {
                        message = "{{ $isArabic ? 'رقم هوية البائع يجب أن يتكون من 10 أرقام' : 'Seller ID must be 10 digits' }}";
                    }

                    this.setFieldError(inputSelector, errorSelector, message);
                    return message;
                },

                validateSerialField(isRequired = true) {
                    const value = ($(CONFIG.selectors.serialNumberInput).val() || '').trim();
                    let message = '';

                    if (!value) {
                        if (isRequired) {
                            message = "{{ $isArabic ? 'الرقم التسلسلي مطلوب' : 'Serial number is required' }}";
                        }
                    } else if (!CONFIG.validation.serialNumber.pattern.test(value)) {
                        message = "{{ $isArabic ? 'الرقم التسلسلي يجب أن يحتوي على أرقام فقط' : 'Serial number must contain digits only' }}";
                    } else if (value.length < CONFIG.validation.serialNumber.minLength) {
                        message = "{{ $isArabic ? 'الرقم التسلسلي يجب ألا يقل عن 6 أرقام' : 'Serial number must be at least 6 digits' }}";
                    } else if (value.length > CONFIG.validation.serialNumber.maxLength) {
                        message = "{{ $isArabic ? 'الرقم التسلسلي يجب ألا يتجاوز 10 أرقام' : 'Serial number must not exceed 10 digits' }}";
                    }

                    this.setFieldError(
                        CONFIG.selectors.serialNumberInput,
                        CONFIG.selectors.serialNumberError,
                        message
                    );
                    return message;
                },

                validateCustomsField(isRequired = true) {
                    const value = ($(CONFIG.selectors.customsNumberInput).val() || '').trim();
                    let message = '';

                    if (!value) {
                        if (isRequired) {
                            message = "{{ $isArabic ? 'الرقم الجمركي مطلوب' : 'Customs card number is required' }}";
                        }
                    } else if (!CONFIG.validation.customsNumber.pattern.test(value) || value.length !== CONFIG.validation.customsNumber.length) {
                        message = "{{ $isArabic ? 'الرقم الجمركي يجب أن يتكون من 10 أرقام' : 'Customs card number must contain 10 digits' }}";
                    }

                    this.setFieldError(
                        CONFIG.selectors.customsNumberInput,
                        CONFIG.selectors.customsNumberError,
                        message
                    );
                    return message;
                },

                validateManufacturingYearField(isRequired = true) {
                    const value = ($(CONFIG.selectors.manufacturingYearInput).val() || '').trim();
                    const yearNum = Number(value);
                    let message = '';

                    if (!value) {
                        if (isRequired) {
                            message = "{{ $isArabic ? 'سنة صنع المركبة مطلوبة' : 'Manufacture year is required' }}";
                        }
                    } else if (!Number.isInteger(yearNum) || yearNum < CONFIG.validation.manufacturingYear.min || yearNum > CONFIG.validation.manufacturingYear.max) {
                        message = "{{ $isArabic ? 'سنة صنع المركبة غير صحيحة' : 'Manufacture year is invalid' }}";
                    }

                    this.setFieldError(
                        CONFIG.selectors.manufacturingYearInput,
                        CONFIG.selectors.manufacturingYearError,
                        message
                    );
                    return message;
                },

                validateCaptchaField(isRequired = true) {
                    const value = ($(CONFIG.selectors.captchaInput).val() || '').trim();
                    const status = CaptchaManager.status(value);
                    let message = '';

                    if (!value) {
                        if (isRequired) {
                            message = "{{ $isArabic ? 'رمز التحقق مطلوب' : 'Verification code is required' }}";
                        }
                    } else if (status === 'invalid' || value.length !== CONFIG.captcha.length) {
                        message = "{{ $isArabic ? 'رمز التحقق يجب أن يتكون من 4 أرقام' : 'The verification code must contain 4 digits' }}";
                    }

                    this.setFieldError(
                        CONFIG.selectors.captchaInput,
                        CONFIG.selectors.captchaError,
                        message
                    );
                    return message;
                },

                validateAgreementField() {
                    const isChecked = $(CONFIG.selectors.agreementCheckbox).is(':checked');
                    const message = isChecked
                        ? ''
                        : "{{ $isArabic ? 'يجب الموافقة على منح الحق بالاستعلام ومتابعة الشروط' : 'You must agree to the terms to proceed' }}";

                    this.setFieldError(
                        CONFIG.selectors.agreementCheckbox,
                        CONFIG.selectors.agreementError,
                        message
                    );
                    return message;
                },

                init() {
                    this.setupVehicleRegistrationToggle();
                    this.setupRealTimeValidation();
                    this.updateSubmitState();
                },

                setupVehicleRegistrationToggle() {
                    // Keyboard navigation for vehicle registration radios
                    $(CONFIG.selectors.vehicleRegistrationRadios).on('keydown', function(e) {
                        if (['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(e.key)) {
                            e.preventDefault();
                            const radios = $(CONFIG.selectors.vehicleRegistrationRadios);
                            const currentIndex = radios.index(this);
                            const direction = (e.key === 'ArrowRight' || e.key === 'ArrowDown') ? 1 : -1;
                            const nextIndex = (currentIndex + direction + radios.length) % radios.length;
                            const nextRadio = radios.eq(nextIndex);
                            nextRadio.prop('checked', true).trigger('change').focus();
                        }
                    });

                    $(CONFIG.selectors.vehicleRegistrationRadios).on('change', function() {
                        const fieldToShow = $(this).data('show-field');
                        const isCustoms = fieldToShow === 'customs_fields';

                        if (fieldToShow === 'serial_number') {
                            $(CONFIG.selectors.serialNumberGroup).removeClass(CONFIG.classes.dNone);
                            $(CONFIG.selectors.customsFieldsGroup).addClass(CONFIG.classes.dNone);
                            
                            // Enable serial without erasing customs or year inputs
                            $(CONFIG.selectors.serialNumberInput).attr('required', true).prop('disabled', false);
                            $(CONFIG.selectors.customsNumberInput).removeAttr('required').prop('disabled', true);
                            $(CONFIG.selectors.manufacturingYearInput).removeAttr('required').prop('disabled', true);
                            $('#manufacturing_year_trigger').prop('disabled', true);

                            // Clear error slots for hidden fields
                            FormValidator.setFieldError(CONFIG.selectors.customsNumberInput, CONFIG.selectors.customsNumberError, '');
                            FormValidator.setFieldError(CONFIG.selectors.manufacturingYearInput, CONFIG.selectors.manufacturingYearError, '');
                            FormValidator.setFieldError(CONFIG.selectors.vehicleRegistrationRadios, CONFIG.selectors.vehicleRegistrationError, '');
                            
                        } else if (isCustoms) {
                            $(CONFIG.selectors.serialNumberGroup).addClass(CONFIG.classes.dNone);
                            $(CONFIG.selectors.customsFieldsGroup).removeClass(CONFIG.classes.dNone);
                            
                            // Enable customs & year without erasing serial input
                            $(CONFIG.selectors.serialNumberInput).removeAttr('required').prop('disabled', true);
                            $(CONFIG.selectors.customsNumberInput).attr('required', true).prop('disabled', false);
                            $(CONFIG.selectors.manufacturingYearInput).attr('required', true).prop('disabled', false);
                            $('#manufacturing_year_trigger').prop('disabled', false);

                            // Clear error slots for hidden field
                            FormValidator.setFieldError(CONFIG.selectors.serialNumberInput, CONFIG.selectors.serialNumberError, '');
                            FormValidator.setFieldError(CONFIG.selectors.vehicleRegistrationRadios, CONFIG.selectors.vehicleRegistrationError, '');

                            // Force "تأمين جديد" when customs is selected
                            const transferBtn = $('.form-type-btn[data-form-type="transfer"]');
                            const newBtn = $('.form-type-btn[data-form-type="new"]');

                            if (transferBtn.hasClass('active')) {
                                transferBtn.removeClass('active');
                                transferBtn.attr('aria-pressed', 'false');
                                transferBtn.attr('aria-checked', 'false');
                                transferBtn.attr('tabindex', '-1');
                                newBtn.addClass('active');
                                newBtn.attr('aria-pressed', 'true');
                                newBtn.attr('aria-checked', 'true');
                                newBtn.attr('tabindex', '0');
                                $('#form_type').val('new');
                                $('#identityFieldsCol').removeClass('ownership-transfer');
                                $('#identity_label').text("{{ $isArabic ? 'رقم الهوية / الإقامة' : 'ID / Iqama Number' }}");
                                
                                // Hide seller ID field without wiping value
                                $('#seller_identity_group').addClass('d-none');
                                $('#seller_identity_number').removeAttr('required').prop('disabled', true);
                                FormValidator.setFieldError(CONFIG.selectors.sellerIdentityInput, CONFIG.selectors.sellerIdentityError, '');

                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'info',
                                        title: "{{ $isArabic ? 'تم التبديل تلقائياً' : 'Auto-Switched' }}",
                                        text: "{{ $isArabic ? 'تم التبديل إلى "تأمين جديد" لأن البطاقة الجمركية لا تدعم نقل الملكية' : 'Switched to "New Insurance" because customs card does not support ownership transfer' }}",
                                        timer: 3000,
                                        showConfirmButton: false,
                                        toast: true,
                                        position: 'top-end'
                                    });
                                }
                            }

                            transferBtn.prop('disabled', true).css('opacity', '0.5').css('cursor', 'not-allowed');
                        } else {
                            $('.form-type-btn[data-form-type="transfer"]').prop('disabled', false).css('opacity', '1').css('cursor', 'pointer');
                        }

                        FormValidator.updateSubmitState();
                    });

                    $(CONFIG.selectors.vehicleRegistrationRadios + ':checked').trigger('change');
                },

                setupRealTimeValidation() {
                    // Identity input: instant validation as user types and on blur
                    $(CONFIG.selectors.identityInput).on('input', function() {
                        let value = normalizeArabicDigits($(this).val()).replace(/\D/g, '');
                        if (value.length > CONFIG.validation.identity.maxLength) {
                            value = value.slice(0, CONFIG.validation.identity.maxLength);
                        }
                        $(this).val(value);
                        FormValidator.validateIdentityField(CONFIG.selectors.identityInput, CONFIG.selectors.identityError, false);
                        FormValidator.updateSubmitState();
                    });
                    $(CONFIG.selectors.identityInput).on('blur', function() {
                        $(this).data('touched', true);
                        FormValidator.validateIdentityField(CONFIG.selectors.identityInput, CONFIG.selectors.identityError, true);
                        FormValidator.updateSubmitState();
                    });

                    // Seller identity input: instant validation as user types and on blur
                    $(CONFIG.selectors.sellerIdentityInput).on('input', function() {
                        let value = normalizeArabicDigits($(this).val()).replace(/\D/g, '');
                        if (value.length > CONFIG.validation.identity.maxLength) {
                            value = value.slice(0, CONFIG.validation.identity.maxLength);
                        }
                        $(this).val(value);
                        FormValidator.validateSellerIdentityField(CONFIG.selectors.sellerIdentityInput, CONFIG.selectors.sellerIdentityError, false);
                        FormValidator.updateSubmitState();
                    });
                    $(CONFIG.selectors.sellerIdentityInput).on('blur', function() {
                        $(this).data('touched', true);
                        FormValidator.validateSellerIdentityField(CONFIG.selectors.sellerIdentityInput, CONFIG.selectors.sellerIdentityError, true);
                        FormValidator.updateSubmitState();
                    });

                    // Serial registration number: instant feedback
                    $(CONFIG.selectors.serialNumberInput).on('input', function() {
                        let value = normalizeArabicDigits($(this).val()).replace(/\D/g, '');
                        value = value.slice(0, CONFIG.validation.serialNumber.maxLength);
                        $(this).val(value);
                        FormValidator.validateSerialField(false);
                        FormValidator.updateSubmitState();
                    });
                    $(CONFIG.selectors.serialNumberInput).on('blur', function() {
                        $(this).data('touched', true);
                        FormValidator.validateSerialField(true);
                        FormValidator.updateSubmitState();
                    });

                    // Customs card number: instant feedback
                    $(CONFIG.selectors.customsNumberInput).on('input', function() {
                        let value = normalizeArabicDigits($(this).val()).replace(/\D/g, '');
                        value = value.slice(0, CONFIG.validation.customsNumber.length);
                        $(this).val(value);
                        FormValidator.validateCustomsField(false);
                        FormValidator.updateSubmitState();
                    });
                    $(CONFIG.selectors.customsNumberInput).on('blur', function() {
                        $(this).data('touched', true);
                        FormValidator.validateCustomsField(true);
                        FormValidator.updateSubmitState();
                    });

                    // Manufacturing year change
                    $(CONFIG.selectors.manufacturingYearInput).on('change', function() {
                        $(this).data('touched', true);
                        FormValidator.validateManufacturingYearField(true);
                        FormValidator.updateSubmitState();
                    });

                    // Captcha input: instant feedback
                    $(CONFIG.selectors.captchaInput).on('input', function() {
                        let value = normalizeArabicDigits($(this).val()).replace(/\D/g, '').slice(0, CONFIG.captcha.length);
                        $(this).val(value);
                        FormValidator.validateCaptchaField(false);
                        FormValidator.updateSubmitState();
                    });
                    $(CONFIG.selectors.captchaInput).on('blur', function() {
                        $(this).data('touched', true);
                        FormValidator.validateCaptchaField(true);
                        FormValidator.updateSubmitState();
                    });

                    // Agreement checkbox
                    $(CONFIG.selectors.agreementCheckbox).on('change', function() {
                        FormValidator.validateAgreementField();
                        FormValidator.updateSubmitState();
                    });

                    // Check server-side invalid fields on load
                    [
                        CONFIG.selectors.identityInput,
                        CONFIG.selectors.sellerIdentityInput,
                        CONFIG.selectors.serialNumberInput,
                        CONFIG.selectors.customsNumberInput,
                        CONFIG.selectors.captchaInput
                    ].forEach((selector) => {
                        const input = $(selector);
                        if (input.attr('aria-invalid') === 'true') {
                            input.data('touched', true);
                        }
                    });
                },

                validateForm() {
                    const errors = [];
                    const formType = $('#form_type').val();
                    const selectedReg = $(CONFIG.selectors.vehicleRegistrationRadios + ':checked').val();

                    // 1. Identity validation
                    const identityError = this.validateIdentityField(CONFIG.selectors.identityInput, CONFIG.selectors.identityError, true);
                    if (identityError) errors.push(identityError);

                    // 2. Seller identity (if transfer)
                    if (formType === 'transfer') {
                        const sellerIdentityError = this.validateSellerIdentityField(CONFIG.selectors.sellerIdentityInput, CONFIG.selectors.sellerIdentityError, true);
                        if (sellerIdentityError) errors.push(sellerIdentityError);
                    } else {
                        this.setFieldError(CONFIG.selectors.sellerIdentityInput, CONFIG.selectors.sellerIdentityError, '');
                    }

                    // 3. Vehicle Registration (Serial vs Customs)
                    if (selectedReg === 'serial') {
                        const serialError = this.validateSerialField(true);
                        if (serialError) errors.push(serialError);
                        this.setFieldError(CONFIG.selectors.customsNumberInput, CONFIG.selectors.customsNumberError, '');
                        this.setFieldError(CONFIG.selectors.manufacturingYearInput, CONFIG.selectors.manufacturingYearError, '');
                    } else if (selectedReg === 'customs') {
                        const customsError = this.validateCustomsField(true);
                        if (customsError) errors.push(customsError);

                        const yearError = this.validateManufacturingYearField(true);
                        if (yearError) errors.push(yearError);
                    } else {
                        const registrationError = "{{ $isArabic ? 'يرجى اختيار نوع تسجيل المركبة' : 'Please select vehicle registration type' }}";
                        this.setFieldError(CONFIG.selectors.vehicleRegistrationRadios, CONFIG.selectors.vehicleRegistrationError, registrationError);
                        errors.push(registrationError);
                    }

                    // 4. Captcha validation
                    const captchaError = this.validateCaptchaField(true);
                    if (captchaError) errors.push(captchaError);

                    // 5. Agreement validation
                    const agreementError = this.validateAgreementField();
                    if (agreementError) errors.push(agreementError);

                    return { isValid: errors.length === 0, errors };
                },

                isFormValidQuick() {
                    const formType = $('#form_type').val();
                    const selectedReg = $(CONFIG.selectors.vehicleRegistrationRadios + ':checked').val();
                    
                    const captchaValid = CaptchaManager.status($(CONFIG.selectors.captchaInput).val()) === 'valid';
                    const agreementChecked = $(CONFIG.selectors.agreementCheckbox).is(':checked');
                    
                    if (!captchaValid || !agreementChecked) {
                        return false;
                    }

                    if (formType === 'new') {
                        const identity = ($(CONFIG.selectors.identityInput).val() || '').trim();
                        if (!CONFIG.validation.identity.pattern.test(identity)) {
                            return false;
                        }
                    } else if (formType === 'transfer') {
                        const sellerIdentity = ($(CONFIG.selectors.sellerIdentityInput).val() || '').trim();
                        const buyerIdentity = ($(CONFIG.selectors.identityInput).val() || '').trim();
                        if (!CONFIG.validation.identity.pattern.test(sellerIdentity) || 
                            !CONFIG.validation.identity.pattern.test(buyerIdentity) ||
                            selectedReg !== 'serial') {
                            return false;
                        }
                    }

                    if (selectedReg === 'serial') {
                        const serial = ($(CONFIG.selectors.serialNumberInput).val() || '').trim();
                        if (!CONFIG.validation.serialNumber.pattern.test(serial) || 
                            serial.length < CONFIG.validation.serialNumber.minLength) {
                            return false;
                        }
                    } else if (selectedReg === 'customs') {
                        const customsNumber = ($(CONFIG.selectors.customsNumberInput).val() || '').trim();
                        const manufacturingYear = Number($(CONFIG.selectors.manufacturingYearInput).val());
                        if (!CONFIG.validation.customsNumber.pattern.test(customsNumber) ||
                            !Number.isInteger(manufacturingYear) ||
                            manufacturingYear < CONFIG.validation.manufacturingYear.min ||
                            manufacturingYear > CONFIG.validation.manufacturingYear.max) {
                            return false;
                        }
                    } else {
                        return false;
                    }

                    return true;
                },

                updateSubmitState() {
                    const isValid = this.isFormValidQuick();
                    $(CONFIG.selectors.submitBtn)
                        .toggleClass('ready', isValid)
                        .attr('aria-disabled', !isValid ? 'true' : 'false');
                }
            };

            // ========== Form Submission Module ==========
            const FormSubmission = {
                init() {
                    this.setupSubmit();
                },

                setupSubmit() {
                    $(CONFIG.selectors.form).on('submit', (e) => {
                        e.preventDefault();
                        

                        const validation = FormValidator.validateForm();
                        

                        if (!validation.isValid) {
                            const firstInvalid = document.querySelector(
                                '#vehicles-form [aria-invalid="true"]:not(:disabled)'
                            );
                            if (firstInvalid) {
                                firstInvalid.focus();
                                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                            return;
                        }

                        // Show loading
                        $(CONFIG.selectors.loadingOverlay).addClass(CONFIG.classes.show);
                        $(CONFIG.selectors.submitBtn).prop('disabled', true);

                        // Submit form
                        $(CONFIG.selectors.form)[0].submit();
                    });
                }
            };

            // ========== Scroll Manager Module ==========
            const ScrollManager = {
                init() {
                    this.setupScrollTop();
                },

                setupScrollTop() {
                    $(window).on('scroll', () => {
                        if ($(window).scrollTop() > CONFIG.scrollThreshold) {
                            $(CONFIG.selectors.scrollTopBtn).addClass(CONFIG.classes.show);
                        } else {
                            $(CONFIG.selectors.scrollTopBtn).removeClass(CONFIG.classes.show);
                        }
                    });

                    $(CONFIG.selectors.scrollTopBtn).on('click', () => {
                        $('html, body').animate({ scrollTop: 0 }, 600);
                    });
                }
            };

            // ========== Input Sanitizer Module ==========
            const InputSanitizer = {
                init() {
                    this.setupSanitizers();
                },

                setupSanitizers() {
                    // Normalize Arabic numerals and remove spaces from numeric inputs
                    $('input[type="text"][inputmode="numeric"], input[type="tel"]').on('input', function() {
                        const normalized = normalizeArabicDigits($(this).val()).replace(/\s/g, '');
                        if ($(this).val() !== normalized) {
                            $(this).val(normalized);
                        }
                    });
                }
            };

            // ========== Initialize All Modules ==========
            function initializeModules() {
                TabManager.init();
                CaptchaManager.init();
                YearDropdownManager.init();
                FormValidator.init();
                FormSubmission.init();
                ScrollManager.init();
                InputSanitizer.init();

                if (window.bcareVehiclesForm) {
                    window.bcareVehiclesForm._captchaManager = CaptchaManager;
                }

                // Hide loading overlay after page load
                setTimeout(() => {
                    $(CONFIG.selectors.loadingOverlay).removeClass(CONFIG.classes.show);
                }, 500);

            }

            // Initialize all modules
            initializeModules();
        }

        // Start initialization
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => waitForjQuery(initWelcomeScripts));
        } else {
            waitForjQuery(initWelcomeScripts);
        }

        // Expose API
        window.bcareVehiclesForm = {
            regenerateCaptcha: () => {
                waitForjQuery(($) => {
                    if (window.bcareVehiclesForm._captchaManager) {
                        window.bcareVehiclesForm._captchaManager.generate();
                    }
                });
            }
        };

        })(); // End IIFE
    </script>

</div>
@endsection
