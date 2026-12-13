@props([
    'action' => route('insuranceInquiryRequest'),
    'method' => 'POST',
    'formType' => null,
    'vehicleRegistration' => null,
    'idPrefix' => '',
    'cardTitle' => null,
    'showTabs' => true,
    'compact' => false,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    
    // Resolve initial form type matching FormValidationTest requirements:
    // If explicit prop is provided, use it; otherwise default to 'new' unless there are validation errors and old input was 'transfer'.
    $activeFormType = $formType ?? (($errors->any() && old('form_type') === 'transfer') ? 'transfer' : 'new');
    
    // Resolve initial vehicle registration:
    // Transfer mode only supports 'serial'; new mode defaults to old input or 'serial'.
    $activeRegistration = $vehicleRegistration ?? old('vehicle_registration', 'serial');
    if ($activeFormType === 'transfer') {
        $activeRegistration = 'serial';
    }

    $pfx = $idPrefix ? rtrim($idPrefix, '_') . '_' : '';
@endphp

<div class="bcare-motor-form-wrapper {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="form-card bcare-card-styled {{ $compact ? 'form-card-compact' : '' }}" id="{{ $pfx }}form_card">
        @if($cardTitle)
            <div class="bcare-card-header">
                <h2 class="bcare-card-title">{{ $cardTitle }}</h2>
            </div>
        @endif

        <form action="{{ $action }}" method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}"
              id="{{ $pfx ? $pfx . 'vehicles-form' : 'vehicles-form' }}" class="bcare-form"
              aria-label="{{ $isArabic ? 'نموذج الاستعلام الأولي لتأمين المركبات' : 'Initial vehicle insurance inquiry form' }}"
              novalidate>
            @csrf

            <input type="hidden" name="insurance_category" value="1" id="{{ $pfx }}insurance_category">
            <input type="hidden" name="form_type" value="{{ $activeFormType }}" id="{{ $pfx }}form_type">

            <div class="form-grid bcare-grid-layout">
                {{-- Column 1: Tabs (New Insurance / Ownership Transfer) + Identity Fields --}}
                <div class="form-col {{ $activeFormType === 'transfer' ? 'ownership-transfer' : '' }}" id="{{ $pfx }}identityFieldsCol">
                    
                    @if($showTabs)
                        <span id="{{ $pfx }}purpose_type_label" class="visually-hidden">
                            {{ $isArabic ? 'الغرض من التأمين' : 'Insurance purpose' }}
                        </span>
                        
                        <div class="form-type-tabs" role="radiogroup" aria-labelledby="{{ $pfx }}purpose_type_label">
                            <button type="button" 
                                    class="form-type-btn {{ $activeFormType === 'new' ? 'active' : '' }}" data-form-type="new" 
                                    role="radio" 
                                    aria-checked="{{ $activeFormType === 'new' ? 'true' : 'false' }}" 
                                    aria-pressed="{{ $activeFormType === 'new' ? 'true' : 'false' }}" 
                                    tabindex="{{ $activeFormType === 'new' ? '0' : '-1' }}"
                                    id="{{ $pfx }}btn_new_insurance">
                                {{ $isArabic ? 'تأمين جديد' : 'New Insurance' }}
                            </button>
                            <button type="button" 
                                    class="form-type-btn {{ $activeFormType === 'transfer' ? 'active' : '' }}" data-form-type="transfer" 
                                    role="radio" 
                                    aria-checked="{{ $activeFormType === 'transfer' ? 'true' : 'false' }}" 
                                    aria-pressed="{{ $activeFormType === 'transfer' ? 'true' : 'false' }}" 
                                    tabindex="{{ $activeFormType === 'transfer' ? '0' : '-1' }}"
                                    id="{{ $pfx }}btn_transfer_ownership">
                                {{ $isArabic ? 'نقل ملكية' : 'Ownership Transfer' }}
                            </button>
                        </div>
                    @endif

                    <div class="identity-fields-row">
                        {{-- Seller ID: Shown only when transfer ownership is active --}}
                        <div class="form-group {{ $activeFormType === 'transfer' ? '' : 'd-none' }}" id="seller_identity_group">
                            <label for="{{ $pfx }}seller_identity_number" class="form-label required">
                                {{ $isArabic ? 'رقم هوية البائع' : 'Seller ID / Iqama Number' }}
                            </label>
                            <div class="input-with-icon">
                                <input type="text" class="form-input bcare-input" id="{{ $pfx }}seller_identity_number"
                                       name="seller_identity_number"
                                       value="{{ old('seller_identity_number') }}"
                                       placeholder="{{ $isArabic ? 'رقم هوية البائع (10 أرقام)' : 'Seller ID / Iqama (10 digits)' }}"
                                       maxlength="10"
                                       inputmode="numeric"
                                       pattern="[0-9]{10}"
                                       aria-label="{{ $isArabic ? 'رقم هوية البائع' : 'Seller ID / Iqama Number' }}"
                                       aria-describedby="{{ $pfx }}seller-identity-error"
                                       aria-invalid="{{ $errors->has('seller_identity_number') ? 'true' : 'false' }}"
                                       autocomplete="off"
                                       {{ $activeFormType === 'transfer' ? 'required' : 'disabled' }}>
                            </div>
                            <div class="custom-input-error custom-input-error_member" id="{{ $pfx }}seller-identity-error" role="alert" aria-live="polite" @if(!$errors->has('seller_identity_number')) hidden @endif>{{ $errors->first('seller_identity_number') }}</div>
                        </div>

                        {{-- Buyer / Main ID --}}
                        <div class="form-group" id="buyer_identity_group">
                            <label for="{{ $pfx }}identity_number" class="form-label required" id="{{ $pfx }}identity_label">
                                {{ $isArabic
                                    ? ($activeFormType === 'transfer' ? 'رقم هوية المشتري' : 'رقم الهوية / الإقامة')
                                    : ($activeFormType === 'transfer' ? 'Buyer ID / Iqama Number' : 'ID / Iqama Number') }}
                            </label>
                            <div class="input-with-icon">
                                <input type="text" class="form-input bcare-input" id="{{ $pfx }}identity_number"
                                       name="identity_number"
                                       value="{{ old('identity_number') }}"
                                       placeholder="{{ $isArabic ? ($activeFormType === 'transfer' ? 'رقم هوية المشتري (10 أرقام)' : 'رقم الهوية / الإقامة') : ($activeFormType === 'transfer' ? 'Buyer ID / Iqama Number' : 'ID / Iqama Number') }}"
                                       maxlength="10"
                                       inputmode="numeric"
                                       pattern="[0-9]{10}"
                                       required
                                       aria-label="{{ $isArabic ? ($activeFormType === 'transfer' ? 'رقم هوية المشتري' : 'رقم الهوية / الإقامة') : ($activeFormType === 'transfer' ? 'Buyer ID / Iqama Number' : 'ID / Iqama Number') }}"
                                       aria-describedby="{{ $pfx }}identity-error"
                                       aria-invalid="{{ $errors->has('identity_number') ? 'true' : 'false' }}"
                                       autocomplete="username">
                            </div>
                            <div class="custom-input-error" id="{{ $pfx }}identity-error" role="alert" aria-live="polite" @if(!$errors->has('identity_number')) hidden @endif>{{ $errors->first('identity_number') }}</div>
                        </div>
                    </div>
                </div>

                {{-- Column 2: Vehicle Registration Type + Details (Serial or Customs) --}}
                <div class="form-col" id="{{ $pfx }}vehicleCol">
                    <div class="form-group registration-type-group">
                        <label class="form-label required visually-hidden" id="{{ $pfx }}vehicle_registration_label" for="{{ $pfx }}vehicle_registration_serial">
                            {{ $isArabic ? 'نوع تسجيل المركبة' : 'Vehicle Registration Type' }}
                        </label>
                        <div class="radio-group" role="radiogroup" aria-labelledby="{{ $pfx }}vehicle_registration_label">
                            <label class="radio-label {{ $activeRegistration === 'serial' ? 'selected' : '' }}" for="{{ $pfx }}vehicle_registration_serial">
                                <input type="radio" name="vehicle_registration" id="{{ $pfx }}vehicle_registration_serial"
                                       value="serial" {{ $activeRegistration === 'serial' ? 'checked' : '' }}
                                       data-show-field="serial_number"
                                       aria-label="{{ $isArabic ? 'استمارة' : 'Registration Form' }}">
                                <span class="radio-custom"></span>
                                <span class="radio-text">{{ $isArabic ? 'استمارة' : 'Registration Form' }}</span>
                            </label>
                            
                            {{-- Customs card option: hidden during transfer ownership --}}
                            <label class="radio-label {{ $activeRegistration === 'customs' ? 'selected' : '' }} {{ $activeFormType === 'transfer' ? 'd-none' : '' }}" 
                                   for="{{ $pfx }}vehicle_registration_customs" 
                                   id="{{ $pfx }}customs_radio_label">
                                <input type="radio" name="vehicle_registration" id="{{ $pfx }}vehicle_registration_customs"
                                       value="customs" {{ $activeRegistration === 'customs' ? 'checked' : '' }}
                                       data-show-field="customs_fields"
                                       aria-label="{{ $isArabic ? 'بطاقة جمركية' : 'Customs Card' }}"
                                       {{ $activeFormType === 'transfer' ? 'disabled' : '' }}>
                                <span class="radio-custom"></span>
                                <span class="radio-text">{{ $isArabic ? 'بطاقة جمركية' : 'Customs Card' }}</span>
                            </label>
                        </div>
                        <div class="custom-input-error" id="{{ $pfx }}vehicle-registration-error" role="alert" aria-live="polite" @if(!$errors->has('vehicle_registration')) hidden @endif>{{ $errors->first('vehicle_registration') }}</div>
                    </div>

                    {{-- Case A: Serial Number (Istimara) --}}
                    <div class="form-group {{ $activeRegistration === 'serial' ? '' : 'd-none' }}" id="serial_number_group">
                        <label for="{{ $pfx }}serial_number" class="form-label required">
                            {{ $isArabic ? 'الرقم التسلسلي' : 'Serial Number' }}
                        </label>
                        <div class="input-with-icon">
                            <input type="text" class="form-input bcare-input" id="{{ $pfx }}serial_number"
                                   name="serial_number"
                                   value="{{ old('serial_number') }}"
                                   placeholder="{{ $isArabic ? 'الرقم التسلسلي' : 'Serial Number' }}"
                                   minlength="6"
                                   maxlength="10"
                                   inputmode="numeric"
                                   pattern="[0-9]{6,10}"
                                   aria-describedby="{{ $pfx }}serial-number-error"
                                   aria-label="{{ $isArabic ? 'الرقم التسلسلي' : 'Serial Number' }}"
                                   aria-invalid="{{ $errors->has('serial_number') ? 'true' : 'false' }}"
                                   {{ $activeRegistration === 'serial' ? 'required' : '' }}
                                   {{ $activeRegistration === 'customs' ? 'disabled' : '' }}>
                            
                            <button type="button" class="info-icon-inside" id="{{ $pfx }}serial_info_btn"
                                    aria-label="{{ $isArabic ? 'معلومات الرقم التسلسلي' : 'Serial number info' }}"
                                    title="{{ $isArabic ? 'أين أجد الرقم التسلسلي؟' : 'Where to find serial number?' }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                            </button>
                        </div>
                        <div class="custom-input-error custom-input-error_member" id="{{ $pfx }}serial-number-error" role="alert" aria-live="polite" @if(!$errors->has('serial_number')) hidden @endif>{{ $errors->first('serial_number') }}</div>
                    </div>

                    {{-- Case B: Customs Fields (Year + Customs Number) --}}
                    <div class="form-group customs-fields-row {{ $activeRegistration === 'customs' ? '' : 'd-none' }}" id="customs_fields_group">
                        {{-- Manufacturing Year --}}
                        <div class="form-group custom-year-select-group">
                            <label for="{{ $pfx }}manufacturing_year" class="form-label required" id="{{ $pfx }}manufacturing_year_label">
                                {{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}
                            </label>
                            <div class="custom-select-wrapper" id="{{ $pfx }}manufacturing_year_wrapper">
                                <button type="button" class="form-input custom-select-trigger" id="{{ $pfx }}manufacturing_year_trigger"
                                        aria-haspopup="listbox" aria-expanded="false" aria-controls="{{ $pfx }}manufacturing_year_menu"
                                        aria-labelledby="{{ $pfx }}manufacturing_year_label {{ $pfx }}manufacturing_year_trigger"
                                        aria-describedby="{{ $pfx }}manufacturing-year-error"
                                        {{ $activeRegistration === 'customs' ? '' : 'disabled' }}>
                                    <span class="custom-select-text {{ old('manufacturing_year') ? 'has-value' : 'placeholder' }}" id="{{ $pfx }}manufacturing_year_text">
                                        {{ old('manufacturing_year') ?: ($isArabic ? 'سنة صنع المركبة' : 'Manufacture Year') }}
                                    </span>
                                    <svg class="dropdown-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>

                                <select class="visually-hidden" id="{{ $pfx }}manufacturing_year" name="manufacturing_year"
                                        aria-label="{{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}"
                                        tabindex="-1"
                                        {{ $activeRegistration === 'customs' ? 'required' : '' }}
                                        {{ $activeRegistration === 'customs' ? '' : 'disabled' }}>
                                    <option value="">{{ $isArabic ? 'سنة صنع المركبة' : 'Manufacture Year' }}</option>
                                    @for ($year = max(2027, now()->year + 1); $year >= 1990; $year--)
                                        <option value="{{ $year }}" {{ (string) old('manufacturing_year') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endfor
                                </select>

                                <div class="custom-select-menu" id="{{ $pfx }}manufacturing_year_menu" role="listbox" aria-labelledby="{{ $pfx }}manufacturing_year_label" tabindex="-1" hidden>
                                    @for ($year = max(2027, now()->year + 1); $year >= 1990; $year--)
                                        <div class="custom-select-option {{ (string) old('manufacturing_year') === (string) $year ? 'selected' : '' }}"
                                             id="{{ $pfx }}year-opt-{{ $year }}"
                                             role="option"
                                             tabindex="-1"
                                             data-value="{{ $year }}"
                                             aria-selected="{{ (string) old('manufacturing_year') === (string) $year ? 'true' : 'false' }}">
                                            {{ $year }}
                                        </div>
                                    @endfor
                                </div>
                            </div>
                            <div class="custom-input-error custom-input-error_member" id="{{ $pfx }}manufacturing-year-error" role="alert" aria-live="polite" @if(!$errors->has('manufacturing_year')) hidden @endif>{{ $errors->first('manufacturing_year') }}</div>
                        </div>

                        {{-- Customs Number --}}
                        <div class="form-group">
                            <label for="{{ $pfx }}customs_number" class="form-label required">
                                {{ $isArabic ? 'الرقم الجمركي' : 'Customs Card Number' }}
                            </label>
                            <div class="input-with-icon">
                                <input type="text" class="form-input bcare-input" id="{{ $pfx }}customs_number"
                                       name="customs_number"
                                       value="{{ old('customs_number') }}"
                                       placeholder="{{ $isArabic ? 'الرقم الجمركي (10 أرقام)' : 'Customs Number (10 digits)' }}"
                                       inputmode="numeric"
                                       pattern="[0-9]{10}"
                                       maxlength="10"
                                       aria-describedby="{{ $pfx }}customs-number-error"
                                       aria-label="{{ $isArabic ? 'الرقم الجمركي' : 'Customs Card Number' }}"
                                       aria-invalid="{{ $errors->has('customs_number') ? 'true' : 'false' }}"
                                       {{ $activeRegistration === 'customs' ? 'required' : '' }}
                                       {{ $activeRegistration === 'customs' ? '' : 'disabled' }}>
                                
                                <button type="button" class="info-icon-inside" id="{{ $pfx }}customs_info_btn"
                                        aria-label="{{ $isArabic ? 'معلومات الرقم الجمركي' : 'Customs card number info' }}"
                                        title="{{ $isArabic ? 'أين أجد الرقم الجمركي؟' : 'Where to find customs number?' }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                </button>
                            </div>
                            <div class="custom-input-error custom-input-error_member" id="{{ $pfx }}customs-number-error" role="alert" aria-live="polite" @if(!$errors->has('customs_number')) hidden @endif>{{ $errors->first('customs_number') }}</div>
                        </div>
                    </div>
                </div>

                {{-- Column 3: Captcha Verification --}}
                <div class="form-col form-col-small" id="{{ $pfx }}captchaCol">
                    <div class="form-group">
                        <label class="form-label required" for="{{ $pfx }}captcha_input">
                            {{ $isArabic ? 'رمز التحقق' : 'Verification Code' }}
                        </label>
                        <div class="captcha-row">
                            <div class="captcha-container">
                                <img id="{{ $pfx }}captcha-image"
                                     src="{{ route('insurance-inquiry.captcha') }}"
                                     data-refresh-url="{{ route('insurance-inquiry.captcha') }}"
                                     width="82"
                                     height="42"
                                     alt="{{ $isArabic ? 'رمز تحقق مرئي' : 'Visual verification code' }}">
                                <button type="button" class="captcha-refresh"
                                        id="{{ $pfx }}captcha-refresh"
                                        aria-label="{{ $isArabic ? 'تحديث رمز التحقق' : 'Refresh verification code' }}"
                                        title="{{ $isArabic ? 'تحديث رمز التحقق' : 'Refresh verification code' }}">
                                    <svg class="refresh-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                        <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                                    </svg>
                                </button>
                            </div>
                            <input type="text" class="form-input captcha-input bcare-input" id="{{ $pfx }}captcha_input"
                                   name="captcha_verification"
                                   placeholder="{{ $isArabic ? 'رمز التحقق' : 'Code' }}"
                                   maxlength="4"
                                   inputmode="numeric"
                                   pattern="[0-9]{4}"
                                   required
                                   aria-label="{{ $isArabic ? 'رمز التحقق' : 'Verification Code' }}"
                                   aria-describedby="{{ $pfx }}captcha-error"
                                   aria-invalid="{{ $errors->has('captcha_verification') ? 'true' : 'false' }}"
                                   autocomplete="off">
                        </div>
                        <div class="custom-input-error" id="{{ $pfx }}captcha-error" role="alert" aria-live="polite" @if(!$errors->has('captcha_verification')) hidden @endif>{{ $errors->first('captcha_verification') }}</div>
                    </div>
                </div>

                {{-- Column 4: Agreement + Action Button (Responsive behavior for Mobile & Desktop) --}}
                <div class="form-col form-col-action" id="{{ $pfx }}actionCol">
                    {{-- Desktop Agreement Checkbox & Mobile Disclaimer --}}
                    <div class="form-group agreement-wrapper">
                        <label class="checkbox-label" for="{{ $pfx }}agreement">
                            <input type="checkbox" name="agreement"
                                   id="{{ $pfx }}agreement" required {{ old('agreement', true) ? 'checked' : '' }}
                                   aria-describedby="{{ $pfx }}agreement-error">
                            <span class="checkbox-text">
                                {{ $isArabic ? 'أوافق على منح شركة عناية الوسيط الحق في الاستعلام من شركة نجم و/أو مركز المعلومات الوطني عن بياناتي' : 'I agree to grant BCare Broker the right to inquire from Najm and/or the National Information Center about my data' }}
                            </span>
                        </label>
                        <div class="custom-input-error custom-input-error_member" id="{{ $pfx }}agreement-error" role="alert" aria-live="polite" @if(!$errors->has('agreement')) hidden @endif>{{ $errors->first('agreement') }}</div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="submit-wrapper">
                        <button type="submit" class="submit-btn bcare-submit-btn" id="{{ $pfx }}submit-btn" aria-describedby="{{ $pfx }}agreement-error">
                            <span class="btn-text">{{ $isArabic ? 'إظهار العروض' : 'Show Offers' }}</span>
                            <span class="btn-spinner d-none" aria-hidden="true">
                                <svg class="spinner-svg" width="20" height="20" viewBox="0 0 50 50">
                                    <circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Interactive Modal: Serial Number Guide --}}
    <div class="bcare-info-modal" id="{{ $pfx }}serial_modal" role="dialog" aria-modal="true" aria-labelledby="{{ $pfx }}serial_modal_title" hidden>
        <div class="bcare-modal-backdrop" data-close-modal></div>
        <div class="bcare-modal-dialog">
            <div class="bcare-modal-header">
                <h3 class="bcare-modal-title" id="{{ $pfx }}serial_modal_title">
                    {{ $isArabic ? 'أين أجد الرقم التسلسلي؟' : 'Where to find the Serial Number?' }}
                </h3>
                <button type="button" class="bcare-modal-close" data-close-modal aria-label="{{ $isArabic ? 'إغلاق' : 'Close' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="bcare-modal-body">
                <div class="bcare-guide-illustration">
                    <div class="relative w-full max-w-sm mx-auto overflow-hidden rounded-xl border border-gray-200 shadow-sm bg-white p-2">
                        <img src="{{ asset('frontend/assets/images/card-motor/car-id.png') }}"
                             alt="{{ $isArabic ? 'توضيح مكان الرقم التسلسلي في رخصة السير' : 'Vehicle registration serial number illustration' }}"
                             class="w-full h-auto object-contain mx-auto"
                             loading="lazy">
                    </div>
                </div>
                <p class="bcare-modal-desc">
                    {{ $isArabic ? 'الرقم التسلسلي مطبوع في أسفل رخصة السير (الاستمارة) الخاصة بالمركبة، ويتكون من 6 إلى 10 أرقام.' : 'The serial number is printed at the bottom of your vehicle registration card (Istimara), containing 6 to 10 digits.' }}
                </p>
            </div>
            <div class="bcare-modal-footer">
                <button type="button" class="bcare-modal-btn" data-close-modal>{{ $isArabic ? 'حسناً، فهمت' : 'Got it' }}</button>
            </div>
        </div>
    </div>

    {{-- Interactive Modal: Customs Number Guide --}}
    <div class="bcare-info-modal" id="{{ $pfx }}customs_modal" role="dialog" aria-modal="true" aria-labelledby="{{ $pfx }}customs_modal_title" hidden>
        <div class="bcare-modal-backdrop" data-close-modal></div>
        <div class="bcare-modal-dialog">
            <div class="bcare-modal-header">
                <h3 class="bcare-modal-title" id="{{ $pfx }}customs_modal_title">
                    {{ $isArabic ? 'أين أجد الرقم الجمركي؟' : 'Where to find the Customs Card Number?' }}
                </h3>
                <button type="button" class="bcare-modal-close" data-close-modal aria-label="{{ $isArabic ? 'إغلاق' : 'Close' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="bcare-modal-body">
                <div class="bcare-guide-illustration">
                    <div class="customs-card-mockup">
                        <div class="mockup-header">{{ $isArabic ? 'هيئة الزكاة والضريبة والجمارك - بطاقة جمركية' : 'ZATCA - Customs Card' }}</div>
                        <div class="mockup-body">
                            <div class="mockup-highlight-box">
                                <span class="highlight-label">{{ $isArabic ? 'رقم البطاقة الجمركية (10 أرقام في أعلى البطاقة)' : 'Customs Card Number (10 digits at top of card)' }}</span>
                                <span class="highlight-value">0123456789</span>
                            </div>
                            <div class="mockup-line w-75"></div>
                            <div class="mockup-line w-50"></div>
                        </div>
                    </div>
                </div>
                <p class="bcare-modal-desc">
                    {{ $isArabic ? 'رقم البطاقة الجمركية مخصص للسيارات المستوردة حديثاً والتي لم تصدر لها استمارة بعد، ويتكون من 10 أرقام تجدها في البطاقة الجمركية.' : 'Customs number is for newly imported vehicles without an Istimara yet, consisting of 10 digits found on the customs card.' }}
                </p>
            </div>
            <div class="bcare-modal-footer">
                <button type="button" class="bcare-modal-btn" data-close-modal>{{ $isArabic ? 'حسناً، فهمت' : 'Got it' }}</button>
            </div>
        </div>
    </div>
</div>

{{-- Scoped Styles for BCare Motor Form --}}
<style>
    :root {
        --bc-primary: #146394;
        --bc-primary-dark: #0d4a70;
        --bc-primary-light: rgba(20, 99, 148, 0.08);
        --bc-primary-focus: rgba(20, 99, 148, 0.15);
        --bc-amber: #faa62e;
        --bc-amber-hover: #e69522;
        --bc-gray-bg: #f3f5f8;
        --bc-gray-inactive: #ebebeb;
        --bc-gray-border: #d2d2d2;
        --bc-text-dark: #1f2937;
        --bc-text-muted: #6b7280;
        --bc-error: #ff4141;
        --bc-error-bg: #fff2f2;
    }

    .bcare-motor-form-wrapper {
        font-family: 'Cairo', 'Noto Sans Arabic', system-ui, -apple-system, sans-serif;
    }

    .bcare-card-styled {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
        padding: 22px 20px;
        border: 1px solid rgba(20, 99, 148, 0.08);
        transition: box-shadow 0.3s ease;
    }

    .form-card-compact {
        padding: 16px 14px;
        border-radius: 14px;
    }

    /* Purpose Tabs (New / Transfer) */
    .form-type-tabs {
        display: flex;
        background: var(--bc-gray-inactive);
        border-radius: 10px;
        padding: 3px;
        margin-bottom: 14px;
        gap: 4px;
    }

    .form-type-btn {
        flex: 1;
        padding: 9px 12px;
        border: none;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--bc-text-muted);
        background: transparent;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        white-space: nowrap;
        user-select: none;
    }

    .form-type-btn:focus-visible {
        outline: 2px solid var(--bc-primary);
        outline-offset: 1px;
    }

    .form-type-btn.active {
        background: var(--bc-primary) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(20, 99, 148, 0.25);
    }

    /* Labels & Inputs */
    .form-label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--bc-text-dark);
        margin-bottom: 5px;
    }

    .bcare-input, .custom-select-trigger {
        width: 100%;
        height: 44px;
        border: 1.5px solid var(--bc-gray-border);
        border-radius: 8px;
        padding: 0 12px;
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        background: #ffffff;
        box-sizing: border-box;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .bcare-input:focus, .custom-select-trigger:focus {
        border-color: var(--bc-primary);
        outline: none;
        box-shadow: 0 0 0 3px var(--bc-primary-focus);
    }

    .bcare-input[aria-invalid="true"] {
        border-color: var(--bc-error) !important;
        background-color: var(--bc-error-bg);
    }

    .input-with-icon {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-with-icon input {
        padding-left: 36px;
    }
    .rtl .input-with-icon input {
        padding-left: 36px;
        padding-right: 12px;
    }
    .ltr .input-with-icon input {
        padding-right: 36px;
        padding-left: 12px;
    }

    .info-icon-inside {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--bc-primary);
        padding: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background-color 0.2s;
        z-index: 2;
    }
    .rtl .info-icon-inside { left: 6px; }
    .ltr .info-icon-inside { right: 6px; }

    .info-icon-inside:hover {
        background-color: var(--bc-primary-light);
    }

    /* Radio Group (Istimara / Customs) */
    .radio-group {
        display: flex;
        gap: 14px;
        align-items: center;
        margin-bottom: 10px;
        min-height: 28px;
    }

    .radio-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        cursor: pointer;
        user-select: none;
    }

    .radio-label input[type="radio"] {
        accent-color: var(--bc-primary);
        width: 17px;
        height: 17px;
        cursor: pointer;
    }

    /* Customs 2-field Row */
    .customs-fields-row {
        display: grid;
        grid-template-columns: 1fr 1.3fr;
        gap: 10px;
    }

    /* Custom Year Select Wrapper */
    .custom-select-wrapper {
        position: relative;
    }

    .custom-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        text-align: right;
    }

    .custom-select-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        max-height: 210px;
        overflow-y: auto;
        background: #ffffff;
        border: 1.5px solid var(--bc-gray-border);
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        z-index: 50;
        padding: 4px;
    }

    .custom-select-option {
        padding: 8px 12px;
        font-size: 13.5px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.15s;
    }

    .custom-select-option:hover, .custom-select-option.selected {
        background-color: var(--bc-primary-light);
        color: var(--bc-primary);
        font-weight: 700;
    }

    /* Captcha Section */
    .captcha-row {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .captcha-container {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid var(--bc-gray-border);
        border-radius: 8px;
        overflow: hidden;
        height: 44px;
        padding: 0 4px;
    }

    .captcha-container img {
        border-radius: 4px;
        object-fit: cover;
    }

    .captcha-refresh {
        background: transparent;
        border: none;
        color: var(--bc-primary);
        padding: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: transform 0.3s ease, color 0.2s;
    }

    .captcha-refresh:hover {
        color: var(--bc-primary-dark);
    }

    .captcha-refresh.spinning .refresh-icon {
        animation: bcareSpin 0.7s linear infinite;
    }

    .captcha-input {
        text-align: center;
        letter-spacing: 2px;
        font-weight: 700;
    }

    /* Agreement Checkbox */
    .agreement-wrapper {
        margin-bottom: 12px;
    }

    .checkbox-label {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        cursor: pointer;
    }

    .checkbox-label input[type="checkbox"] {
        accent-color: var(--bc-primary);
        width: 17px;
        height: 17px;
        margin-top: 3px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .checkbox-text {
        font-size: 11.5px;
        line-height: 1.45;
        color: #4b5563;
        font-weight: 500;
        user-select: none;
    }

    /* Submit Button */
    .bcare-submit-btn {
        background: var(--bc-amber) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        height: 46px !important;
        font-size: 15.5px !important;
        font-weight: 800 !important;
        border: none !important;
        width: 100% !important;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(250, 166, 46, 0.35) !important;
        transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }

    .bcare-submit-btn:hover:not(:disabled) {
        background: var(--bc-amber-hover) !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(250, 166, 46, 0.45) !important;
    }

    .bcare-submit-btn:active:not(:disabled) {
        transform: translateY(0);
    }

    /* Error Messages */
    .custom-input-error {
        color: var(--bc-error);
        font-size: 11.5px;
        font-weight: 600;
        margin-top: 4px;
        display: block;
        min-height: 16px;
    }

    .custom-input-error[hidden] {
        display: none !important;
    }

    /* Modals & Dialogs */
    .bcare-info-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .bcare-info-modal[hidden] {
        display: none;
    }

    .bcare-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(2px);
    }

    .bcare-modal-dialog {
        position: relative;
        background: #ffffff;
        border-radius: 16px;
        max-width: 440px;
        width: 100%;
        padding: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        z-index: 10;
        animation: bcareFadeIn 0.25s ease-out;
    }

    .bcare-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }

    .bcare-modal-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--bc-primary);
        margin: 0;
    }

    .bcare-modal-close {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bcare-modal-close:hover {
        color: #334155;
        background: #f1f5f9;
    }

    .bcare-modal-desc {
        font-size: 13px;
        line-height: 1.6;
        color: #475569;
        margin: 12px 0 16px;
    }

    .bcare-modal-footer {
        display: flex;
        justify-content: flex-end;
    }

    .bcare-modal-btn {
        background: var(--bc-primary);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    /* Guide Mockup Cards */
    .istimara-card-mockup, .customs-card-mockup {
        background: #f8fafc;
        border: 1.5px dashed var(--bc-primary);
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }

    .mockup-header {
        font-size: 11px;
        font-weight: 700;
        color: var(--bc-primary);
        margin-bottom: 8px;
    }

    .mockup-highlight-box {
        background: #e0f2fe;
        border: 1.5px solid var(--bc-primary);
        border-radius: 6px;
        padding: 8px;
        margin: 8px 0;
    }

    .highlight-label {
        display: block;
        font-size: 11px;
        color: var(--bc-primary-dark);
        font-weight: 600;
        margin-bottom: 4px;
    }

    .highlight-value {
        font-family: monospace;
        font-size: 14px;
        font-weight: 800;
        color: var(--bc-primary);
        letter-spacing: 1px;
    }

    .mockup-line {
        height: 6px;
        background: #e2e8f0;
        border-radius: 3px;
        margin: 4px auto;
    }

    /* Keyframes */
    @keyframes bcareShake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-6px); }
        40%, 80% { transform: translateX(6px); }
    }

    .shake-animation {
        animation: bcareShake 0.45s ease-in-out;
    }

    @keyframes bcareSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes bcareFadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    /* Responsive Grid & Mobile Behavior (iPhone 16 Pro Max matching) */
    @media (min-width: 992px) {
        .bcare-grid-layout {
            display: grid;
            grid-template-columns: 1.4fr 1.3fr 1.1fr 1.2fr;
            gap: 16px;
            align-items: flex-end;
        }

        .form-col {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
    }

    @media (max-width: 991px) {
        .bcare-grid-layout {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-col {
            width: 100%;
        }

        /* Mobile specific behavior matching Bcare Angular app:
           Agreement is styled as clean legal disclaimer, auto-confirmed on submit */
        .agreement-wrapper {
            margin-top: 4px;
            margin-bottom: 10px;
        }

        .bcare-submit-btn {
            height: 44px !important;
            font-size: 15px !important;
        }

        .form-card {
            padding: 16px 14px;
            border-radius: 16px;
        }
    }
</style>

{{-- Scoped Interactive JavaScript Module --}}
<script>
(function() {
    'use strict';

    function initBcareMotorForm() {
        const prefix = "{{ $pfx }}";
        const formId = prefix ? prefix + 'vehicles-form' : 'vehicles-form';
        const form = document.getElementById(formId);
        if (!form) return;

        const formTypeInput = document.getElementById(prefix + 'form_type');
        const formTypeBtns = form.querySelectorAll('.form-type-btn');
        const sellerGroup = form.querySelector('#seller_identity_group');
        const sellerInput = form.querySelector('#' + prefix + 'seller_identity_number');
        const identityLabel = form.querySelector('#' + prefix + 'identity_label');
        const identityInput = form.querySelector('#' + prefix + 'identity_number');
        const registrationRadios = form.querySelectorAll('input[name="vehicle_registration"]');
        const customsRadioLabel = document.getElementById(prefix + 'customs_radio_label');
        const customsRadio = form.querySelector('#' + prefix + 'vehicle_registration_customs');
        const serialRadio = form.querySelector('#' + prefix + 'vehicle_registration_serial');
        const serialGroup = form.querySelector('#serial_number_group');
        const serialInput = form.querySelector('#' + prefix + 'serial_number');
        const customsGroup = form.querySelector('#customs_fields_group');
        const customsInput = form.querySelector('#' + prefix + 'customs_number');
        const yearSelect = form.querySelector('#' + prefix + 'manufacturing_year');
        const yearTrigger = form.querySelector('#' + prefix + 'manufacturing_year_trigger');
        const yearText = form.querySelector('#' + prefix + 'manufacturing_year_text');
        const yearMenu = form.querySelector('#' + prefix + 'manufacturing_year_menu');
        const captchaRefresh = form.querySelector('#' + prefix + 'captcha-refresh');
        const captchaImage = form.querySelector('#' + prefix + 'captcha-image');
        const captchaInput = form.querySelector('#' + prefix + 'captcha_input');
        const agreementCheckbox = form.querySelector('#' + prefix + 'agreement');
        const submitBtn = form.querySelector('#' + prefix + 'submit-btn');

        // Modal triggers
        const serialInfoBtn = document.getElementById(prefix + 'serial_info_btn');
        const customsInfoBtn = document.getElementById(prefix + 'customs_info_btn');
        const serialModal = document.getElementById(prefix + 'serial_modal');
        const customsModal = document.getElementById(prefix + 'customs_modal');

        // Helper: Convert Eastern Arabic numerals to Western digits
        function normalizeDigits(str) {
            if (!str) return '';
            const arabicDigits = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
            return str.replace(/[٠-٩]/g, d => arabicDigits.indexOf(d));
        }

        // Helper: Luhn Algorithm Validation (Mod 10)
        function isValidLuhnId(idStr) {
            const clean = normalizeDigits(idStr).trim();
            if (!/^[127]\d{9}$/.test(clean)) return false;
            let sum = 0;
            for (let i = 0; i < 10; i++) {
                let digit = parseInt(clean.charAt(i), 10);
                if (i % 2 === 0) {
                    let doubled = digit * 2;
                    sum += doubled > 9 ? doubled - 9 : doubled;
                } else {
                    sum += digit;
                }
            }
            return sum % 10 === 0;
        }

        // Helper: Display / clear field errors
        function setFieldError(fieldId, errorMsg) {
            const fullFieldId = prefix ? prefix + fieldId : fieldId;
            const input = form.querySelector('#' + fullFieldId);
            const errorId = prefix ? prefix + fieldId.replace(/_/g, '-') + '-error' : fieldId.replace(/_/g, '-') + '-error';
            const errorContainer = form.querySelector('#' + errorId);
            if (input) {
                input.setAttribute('aria-invalid', errorMsg ? 'true' : 'false');
            }
            if (errorContainer) {
                if (errorMsg) {
                    errorContainer.textContent = errorMsg;
                    errorContainer.removeAttribute('hidden');
                } else {
                    errorContainer.textContent = '';
                    errorContainer.setAttribute('hidden', '');
                }
            }
        }

        // Numeric-only input filter
        function bindNumericFilter(input, maxLength) {
            if (!input) return;
            input.addEventListener('input', function() {
                let val = normalizeDigits(this.value).replace(/\D/g, '');
                if (maxLength && val.length > maxLength) {
                    val = val.substring(0, maxLength);
                }
                this.value = val;
                // Clear error on user typing
                const rawId = prefix ? this.id.replace(prefix, '') : this.id;
                setFieldError(rawId, '');
            });
        }

        bindNumericFilter(identityInput, 10);
        bindNumericFilter(sellerInput, 10);
        bindNumericFilter(serialInput, 10);
        bindNumericFilter(customsInput, 10);
        bindNumericFilter(captchaInput, 4);

        // State 1 & 3: Form Type Switching (New Insurance vs Ownership Transfer)
        formTypeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const targetType = this.getAttribute('data-form-type');
                if (!targetType) return;

                formTypeBtns.forEach(b => {
                    b.classList.remove('active');
                    b.setAttribute('aria-checked', 'false');
                    b.setAttribute('aria-pressed', 'false');
                    b.setAttribute('tabindex', '-1');
                });
                this.classList.add('active');
                this.setAttribute('aria-checked', 'true');
                this.setAttribute('aria-pressed', 'true');
                this.setAttribute('tabindex', '0');

                if (formTypeInput) formTypeInput.value = targetType;

                if (targetType === 'transfer') {
                    // Ownership Transfer: show seller ID, update buyer label
                    if (sellerGroup) sellerGroup.classList.remove('d-none');
                    if (sellerInput) {
                        sellerInput.removeAttribute('disabled');
                        sellerInput.setAttribute('required', '');
                    }
                    if (identityLabel) identityLabel.textContent = "{{ $isArabic ? 'رقم هوية المشتري' : 'Buyer ID / Iqama Number' }}";
                    if (identityInput) identityInput.setAttribute('placeholder', "{{ $isArabic ? 'رقم هوية المشتري (10 أرقام)' : 'Buyer ID / Iqama Number' }}");

                    // In transfer mode, customs card is prohibited by business rules; force serial (Istimara)
                    if (customsRadioLabel) customsRadioLabel.classList.add('d-none');
                    if (customsRadio) customsRadio.setAttribute('disabled', '');
                    if (serialRadio) {
                        serialRadio.checked = true;
                        serialRadio.dispatchEvent(new Event('change'));
                    }
                } else {
                    // New Insurance: hide seller ID, reset buyer label
                    if (sellerGroup) sellerGroup.classList.add('d-none');
                    if (sellerInput) {
                        sellerInput.setAttribute('disabled', '');
                        sellerInput.removeAttribute('required');
                        sellerInput.value = '';
                        setFieldError('seller_identity_number', '');
                    }
                    if (identityLabel) identityLabel.textContent = "{{ $isArabic ? 'رقم الهوية / الإقامة' : 'ID / Iqama Number' }}";
                    if (identityInput) identityInput.setAttribute('placeholder', "{{ $isArabic ? 'رقم الهوية / الإقامة' : 'ID / Iqama Number' }}");

                    // In new mode, allow customs card
                    if (customsRadioLabel) customsRadioLabel.classList.remove('d-none');
                    if (customsRadio) customsRadio.removeAttribute('disabled');
                }
            });
        });

        // State 2: Vehicle Registration Switching (Istimara vs Customs Card)
        registrationRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const isCustoms = this.value === 'customs';

                if (isCustoms) {
                    // Show Customs Card fields, hide serial
                    if (serialGroup) serialGroup.classList.add('d-none');
                    if (serialInput) {
                        serialInput.setAttribute('disabled', '');
                        serialInput.removeAttribute('required');
                        setFieldError('serial_number', '');
                    }

                    if (customsGroup) customsGroup.classList.remove('d-none');
                    if (customsInput) {
                        customsInput.removeAttribute('disabled');
                        customsInput.setAttribute('required', '');
                    }
                    if (yearSelect) {
                        yearSelect.removeAttribute('disabled');
                        yearSelect.setAttribute('required', '');
                    }
                    if (yearTrigger) yearTrigger.removeAttribute('disabled');
                } else {
                    // Show Serial (Istimara) field, hide customs
                    if (serialGroup) serialGroup.classList.remove('d-none');
                    if (serialInput) {
                        serialInput.removeAttribute('disabled');
                        serialInput.setAttribute('required', '');
                    }

                    if (customsGroup) customsGroup.classList.add('d-none');
                    if (customsInput) {
                        customsInput.setAttribute('disabled', '');
                        customsInput.removeAttribute('required');
                        setFieldError('customs_number', '');
                    }
                    if (yearSelect) {
                        yearSelect.setAttribute('disabled', '');
                        yearSelect.removeAttribute('required');
                        setFieldError('manufacturing_year', '');
                    }
                    if (yearTrigger) yearTrigger.setAttribute('disabled', '');
                }

                // Update active radio label classes
                registrationRadios.forEach(r => {
                    const lbl = r.closest('.radio-label');
                    if (lbl) {
                        lbl.classList.toggle('selected', r.checked);
                    }
                });
            });
        });

        // Custom Dropdown for Manufacturing Year
        if (yearTrigger && yearMenu && yearSelect) {
            yearTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', !isExpanded);
                yearMenu.hidden = isExpanded;
            });

            yearMenu.querySelectorAll('.custom-select-option').forEach(opt => {
                opt.addEventListener('click', function() {
                    const val = this.getAttribute('data-value');
                    yearSelect.value = val;
                    if (yearText) {
                        yearText.textContent = val;
                        yearText.classList.add('has-value');
                        yearText.classList.remove('placeholder');
                    }
                    yearMenu.querySelectorAll('.custom-select-option').forEach(o => o.classList.remove('selected'));
                    this.classList.add('selected');
                    yearTrigger.setAttribute('aria-expanded', 'false');
                    yearMenu.hidden = true;
                    setFieldError('manufacturing_year', '');
                });
            });

            document.addEventListener('click', function(e) {
                if (!yearTrigger.contains(e.target) && !yearMenu.contains(e.target)) {
                    yearTrigger.setAttribute('aria-expanded', 'false');
                    yearMenu.hidden = true;
                }
            });
        }

        // Captcha Refresh with Animation
        if (captchaRefresh && captchaImage) {
            captchaRefresh.addEventListener('click', function(e) {
                e.preventDefault();
                const baseUrl = captchaImage.getAttribute('data-refresh-url') || captchaImage.src.split('?')[0];
                captchaRefresh.classList.add('spinning');
                captchaImage.src = baseUrl + '?t=' + Date.now();
                if (captchaInput) {
                    captchaInput.value = '';
                    captchaInput.focus();
                }
                setTimeout(() => captchaRefresh.classList.remove('spinning'), 750);
            });
        }

        // Modal Handlers (Info Buttons) with Accessible Focus Trap & Return
        let previouslyFocusedElement = null;

        function getFocusableElements(container) {
            return Array.from(container.querySelectorAll(
                'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )).filter(el => el.offsetParent !== null || el.getClientRects().length > 0);
        }

        function openModal(modal, triggerBtn) {
            if (!modal) return;
            previouslyFocusedElement = triggerBtn || document.activeElement;
            modal.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';

            const focusables = getFocusableElements(modal);
            if (focusables.length > 0) {
                setTimeout(() => focusables[0].focus(), 50);
            }
        }

        function closeModal(modal) {
            if (!modal || modal.hasAttribute('hidden')) return;
            modal.setAttribute('hidden', '');
            document.body.style.overflow = '';
            if (previouslyFocusedElement && typeof previouslyFocusedElement.focus === 'function') {
                previouslyFocusedElement.focus();
            }
        }

        if (serialInfoBtn && serialModal) {
            serialInfoBtn.addEventListener('click', () => openModal(serialModal, serialInfoBtn));
        }
        if (customsInfoBtn && customsModal) {
            customsInfoBtn.addEventListener('click', () => openModal(customsModal, customsInfoBtn));
        }

        [serialModal, customsModal].forEach(modal => {
            if (!modal) return;
            modal.querySelectorAll('[data-close-modal]').forEach(el => {
                el.addEventListener('click', () => closeModal(modal));
            });

            // Trap tab navigation inside open modal
            modal.addEventListener('keydown', function(e) {
                if (e.key === 'Tab') {
                    const focusables = getFocusableElements(modal);
                    if (focusables.length === 0) return;
                    const first = focusables[0];
                    const last = focusables[focusables.length - 1];

                    if (e.shiftKey) {
                        if (document.activeElement === first) {
                            e.preventDefault();
                            last.focus();
                        }
                    } else {
                        if (document.activeElement === last) {
                            e.preventDefault();
                            first.focus();
                        }
                    }
                }
            });
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (serialModal && !serialModal.hasAttribute('hidden')) {
                    closeModal(serialModal);
                }
                if (customsModal && !customsModal.hasAttribute('hidden')) {
                    closeModal(customsModal);
                }
            }
        });

        // Form Validation on Submission
        form.addEventListener('submit', function(e) {
            let isValid = true;
            let firstInvalidField = null;

            const isTransfer = formTypeInput?.value === 'transfer';
            const isCustoms = form.querySelector('input[name="vehicle_registration"]:checked')?.value === 'customs';

            // 1. Validate Buyer ID / Main ID
            const buyerIdVal = normalizeDigits(identityInput?.value || '').trim();
            if (!buyerIdVal) {
                setFieldError('identity_number', "{{ $isArabic ? 'رقم الهوية / الإقامة مطلوب' : 'ID / Iqama Number is required' }}");
                isValid = false;
                if (!firstInvalidField) firstInvalidField = identityInput;
            } else if (!/^\d{10}$/.test(buyerIdVal)) {
                setFieldError('identity_number', "{{ $isArabic ? 'رقم الهوية / الإقامة يجب أن يتكون من 10 أرقام' : 'ID must be 10 digits' }}");
                isValid = false;
                if (!firstInvalidField) firstInvalidField = identityInput;
            } else if (!isValidLuhnId(buyerIdVal)) {
                setFieldError('identity_number', "{{ $isArabic ? 'رقم الهوية / الإقامة غير صحيح (تحقق من الرقم المدخل)' : 'Invalid Saudi ID / Iqama number' }}");
                isValid = false;
                if (!firstInvalidField) firstInvalidField = identityInput;
            } else {
                setFieldError('identity_number', '');
            }

            // 2. Validate Seller ID (if transfer)
            if (isTransfer) {
                const sellerIdVal = normalizeDigits(sellerInput?.value || '').trim();
                if (!sellerIdVal) {
                    setFieldError('seller_identity_number', "{{ $isArabic ? 'رقم هوية البائع مطلوب لنقل الملكية' : 'Seller ID is required for transfer' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = sellerInput;
                } else if (!/^\d{10}$/.test(sellerIdVal)) {
                    setFieldError('seller_identity_number', "{{ $isArabic ? 'رقم هوية البائع يجب أن يتكون من 10 أرقام' : 'Seller ID must be 10 digits' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = sellerInput;
                } else if (!isValidLuhnId(sellerIdVal)) {
                    setFieldError('seller_identity_number', "{{ $isArabic ? 'رقم هوية البائع غير صحيح' : 'Invalid Seller ID' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = sellerInput;
                } else if (sellerIdVal === buyerIdVal) {
                    setFieldError('seller_identity_number', "{{ $isArabic ? 'لا يمكن أن يتطابق رقم هوية البائع مع هوية المشتري' : 'Seller ID cannot be identical to Buyer ID' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = sellerInput;
                } else {
                    setFieldError('seller_identity_number', '');
                }
            }

            // 3. Validate Vehicle Details
            if (isCustoms) {
                // Customs Card Number
                const customsVal = normalizeDigits(customsInput?.value || '').trim();
                if (!customsVal) {
                    setFieldError('customs_number', "{{ $isArabic ? 'الرقم الجمركي مطلوب' : 'Customs number is required' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = customsInput;
                } else if (!/^\d{10}$/.test(customsVal)) {
                    setFieldError('customs_number', "{{ $isArabic ? 'الرقم الجمركي يجب أن يتكون من 10 أرقام' : 'Customs number must be 10 digits' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = customsInput;
                } else {
                    setFieldError('customs_number', '');
                }

                // Manufacturing Year
                const yearVal = yearSelect?.value;
                if (!yearVal) {
                    setFieldError('manufacturing_year', "{{ $isArabic ? 'يرجى اختيار سنة صنع المركبة' : 'Please select manufacturing year' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = yearTrigger;
                } else {
                    setFieldError('manufacturing_year', '');
                }
            } else {
                // Serial Number
                const serialVal = normalizeDigits(serialInput?.value || '').trim();
                if (!serialVal) {
                    setFieldError('serial_number', "{{ $isArabic ? 'الرقم التسلسلي مطلوب' : 'Serial number is required' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = serialInput;
                } else if (!/^\d{6,10}$/.test(serialVal)) {
                    setFieldError('serial_number', "{{ $isArabic ? 'الرقم التسلسلي يجب أن يتكون من 6 إلى 10 أرقام' : 'Serial number must be 6 to 10 digits' }}");
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = serialInput;
                } else {
                    setFieldError('serial_number', '');
                }
            }

            // 4. Validate Captcha
            const captchaVal = normalizeDigits(captchaInput?.value || '').trim();
            if (!captchaVal) {
                setFieldError('captcha_input', "{{ $isArabic ? 'رمز التحقق مطلوب' : 'Verification code is required' }}");
                isValid = false;
                if (!firstInvalidField) firstInvalidField = captchaInput;
            } else if (captchaVal.length !== 4) {
                setFieldError('captcha_input', "{{ $isArabic ? 'رمز التحقق يتكون من 4 أرقام' : 'Code must be 4 digits' }}");
                isValid = false;
                if (!firstInvalidField) firstInvalidField = captchaInput;
            } else {
                setFieldError('captcha_input', '');
            }

            // 5. Mobile Behavior for Agreement
            // On mobile devices, ensure agreement is checked programmatically so the user isn't blocked by touch target nuances
            if (window.innerWidth <= 768 && agreementCheckbox) {
                agreementCheckbox.checked = true;
            }

            // 6. Validate Agreement Checkbox
            if (agreementCheckbox && !agreementCheckbox.checked) {
                setFieldError('agreement', "{{ $isArabic ? 'يجب الموافقة على الشروط للمتابعة' : 'You must agree to the terms to proceed' }}");
                isValid = false;
                if (!firstInvalidField) firstInvalidField = agreementCheckbox;
            } else {
                setFieldError('agreement', '');
            }

            // If validation failed, shake and focus first invalid field
            if (!isValid) {
                e.preventDefault();
                submitBtn.classList.remove('shake-animation');
                void submitBtn.offsetWidth; // Trigger reflow
                submitBtn.classList.add('shake-animation');

                if (firstInvalidField) {
                    firstInvalidField.focus();
                    firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return false;
            }

            // Successful validation: Show spinner
            const btnText = submitBtn.querySelector('.btn-text');
            const btnSpinner = submitBtn.querySelector('.btn-spinner');
            if (btnText && btnSpinner) {
                btnText.textContent = "{{ $isArabic ? 'جاري المعالجة...' : 'Processing...' }}";
                btnSpinner.classList.remove('d-none');
            }
            submitBtn.disabled = true;
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBcareMotorForm);
    } else {
        initBcareMotorForm();
    }
})();
</script>
