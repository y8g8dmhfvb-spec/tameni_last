@extends('layouts.home')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'باقات التأمين - BCare' : 'Insurance Packages - BCare')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
@endpush

@section('content')
    <x-sweet-alerts />

    <!-- BREADCRUMB AREA START -->
    <div class="bc-skin">
        <div class="bcare-breadcrumb-insurance">
            <div class="container">
                <div class="breadcrumb-content">
                    <h1 class="breadcrumb-title" style="color: white;">{{ $isArabic ? 'عروض التأمين المتاحة' : 'Available Insurance Offers' }}</h1>
                    <p class="breadcrumb-subtitle" style="color: #ff8c00; font-weight: 600;">{{ $isArabic ? 'قارن واختر الباقة الأنسب لك من أفضل شركات التأمين' : 'Compare and choose the best package from top insurance companies' }}</p>
                </div>
            </div>
        </div>
        <!-- BREADCRUMB AREA END -->

    <div class="container">
        <div class="bcare-progress-container">
            <!-- Step 1: الرئيسية -->
            <div class="progress-step completed">
                <div class="step-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" class="checkmark-icon">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-text">{{ $isArabic ? 'الرئيسية' : 'Home' }}</span>
            </div>

            <div class="progress-line completed"></div>

            <!-- Step 2: بيانات التأمين -->
            <div class="progress-step completed">
                <div class="step-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" class="checkmark-icon">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <span class="step-text">{{ $isArabic ? 'بيانات التأمين' : 'Insurance Data' }}</span>
            </div>

            <div class="progress-line completed"></div>

            <!-- Step 3: باقات التأمين -->
            <div class="progress-step active">
                <div class="step-circle">
                    <span class="step-num">3</span>
                </div>
                <span class="step-text">{{ $isArabic ? 'باقات التأمين' : 'Packages' }}</span>
            </div>

            <div class="progress-line pending"></div>

            <!-- Step 4: الملخص -->
            <div class="progress-step pending">
                <div class="step-circle">
                    <span class="step-num">4</span>
                </div>
                <span class="step-text">{{ $isArabic ? 'الملخص' : 'Summary' }}</span>
            </div>

            <div class="progress-line pending"></div>

            <!-- Step 5: الدفع -->
            <div class="progress-step pending">
                <div class="step-circle">
                    <span class="step-num">5</span>
                </div>
                <span class="step-text">{{ $isArabic ? 'الدفع' : 'Payment' }}</span>
            </div>
        </div>
    </div>

    <section class="bcare-insurance-offers">
        <div class="container">

            @if ($offersUnavailable ?? false)
                <div class="no-results" role="alert">
                    <h3>{{ $isArabic ? 'تعذر تحميل العروض' : 'Offers are temporarily unavailable' }}</h3>
                    <p>{{ $isArabic ? 'الخدمة غير متاحة مؤقتاً. يرجى المحاولة لاحقاً.' : 'The service is temporarily unavailable. Please try again later.' }}</p>
                </div>
            @elseif (($thirdPartyInsurances ?? collect())->isEmpty() && ($fullInsurances ?? collect())->isEmpty())
                <div class="no-results" role="status">
                    <h3>{{ $isArabic ? 'لا توجد عروض متاحة حالياً' : 'No offers are currently available' }}</h3>
                    <p>{{ $isArabic ? 'يرجى المحاولة لاحقاً أو التواصل مع الدعم.' : 'Please try again later or contact support.' }}</p>
                </div>
            @endif

            @if (!($offersUnavailable ?? false))
    <div class="insurance-tabs">
                <div class="tabs-navigation">
                    <button class="tab-btn {{ ($thirdPartyInsurances ?? collect())->isNotEmpty() || ($fullInsurances ?? collect())->isEmpty() ? 'active' : '' }}" data-tab="tab1">
                        <div class="tab-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                        <div class="tab-content-text">
                            <span class="tab-title">{{ $isArabic ? 'تأمين ضد الغير' : 'Third Party Insurance' }}</span>
                            <span class="tab-subtitle">{{ $isArabic ? 'الحماية الأساسية' : 'Basic Protection' }}</span>
                        </div>
                    </button>
                    <button class="tab-btn {{ ($thirdPartyInsurances ?? collect())->isEmpty() && ($fullInsurances ?? collect())->isNotEmpty() ? 'active' : '' }}" data-tab="tab2">
                        <div class="tab-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </div>
                        <div class="tab-content-text">
                            <span class="tab-title">{{ $isArabic ? 'تأمين شامل' : 'Comprehensive Insurance' }}</span>
                            <span class="tab-subtitle">{{ $isArabic ? 'الحماية الكاملة' : 'Full Protection' }}</span>
                        </div>
                    </button>
                </div>

                 <div class="tab-panel {{ ($thirdPartyInsurances ?? collect())->isNotEmpty() || ($fullInsurances ?? collect())->isEmpty() ? 'active' : '' }}" id="tab1">
                    @if (isset($thirdPartyInsurances) && $thirdPartyInsurances->count() > 0)
                        <div class="insurance-cards-grid">
                            @foreach ($thirdPartyInsurances as $thirdPartyInsurance)

<div class="insurance-card" data-insurance-id="{{ $thirdPartyInsurance->id }}">
                                    <div class="card-badge">{{ $isArabic ? 'ضد الغير' : 'Third Party' }}</div>

                                    {{-- Company Logo Center --}}
                                    <div class="company-logo-center">
                                        @php
                                            $img = $thirdPartyInsurance->image ?? null;
                                            $imgPath = $img ? public_path($img) : null;
                                        @endphp
                                        @if ($img && $imgPath && file_exists($imgPath))
                                            <img src="{{ asset($img) }}" alt="{{ $isArabic ? 'شركة التأمين' : 'Insurance Company' }}">
                                        @else
                                            <img src="{{ asset('style_files/shared/images_default/default.jpg') }}" alt="{{ $isArabic ? 'شركة التأمين' : 'Insurance Company' }}">
                                        @endif
                                    </div>

                                    <div class="card-price">
                                        <div class="price-label">{{ $isArabic ? 'السعر الأساسي' : 'Base Price' }}</div>
                                        <div class="price-value">
                                            <span class="amount">{{ isset($thirdPartyInsurance->price) ? number_format($thirdPartyInsurance->price, 2) : '----' }}</span>
                                            <span class="currency">{{ $isArabic ? 'ريال' : 'SAR' }}</span>
                                        </div>
                                        <div class="price-period">{{ $isArabic ? 'سنويًا' : 'Annually' }}</div>
                                    </div>

                                    <form action="{{ route('insuranceTypeRequest') }}" method="POST" class="insurance-form">
                                        @csrf
                                        <input type="hidden" name="insurance_id" value="{{ $thirdPartyInsurance->id ?? '' }}">

                                        @if (!empty($thirdPartyInsurance->insuranceBenefits) && $thirdPartyInsurance->insuranceBenefits->count() > 0)
                                            <div class="card-addons">
                                                <h4 class="addons-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                    </svg>
                                                    {{ $isArabic ? 'المزايا المسجلة للعرض' : 'Benefits listed for this offer' }}
                                                </h4>
                                                <div class="addons-list">
                                                    @foreach ($thirdPartyInsurance->insuranceBenefits as $insuranceBenefit)
                                                        @php
                                                            $id = 'tp_'.$thirdPartyInsurance->id.'_benefit_'.$loop->index;
                                                        @endphp
                                                        <label class="addon-item">
                                                            <input type="checkbox" name="benefit[]" value="{{ $insuranceBenefit->id }}" class="addon-checkbox">
                                                            <div class="addon-content">
                                                                <div class="addon-info">
                                                                    <span class="custom-checkbox">
                                                                        <svg class="checkbox-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                                                            <polyline points="20 6 9 17 4 12"></polyline>
                                                                        </svg>
                                                                    </span>
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                                        <path d="m9 12 2 2 4-4"></path>
                                                                    </svg>
                                                                    <span class="addon-name">{{ $insuranceBenefit->benefit_title ?? '----' }}</span>
                                                                </div>
                                                                <span class="addon-price">{{ $isArabic ? 'ضمن المزايا المسجلة' : 'Listed benefit' }}</span>
                                                            </div>
                                                            <div class="addon-checkmark"></div>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        <div class="card-footer">
                                            <button type="submit" class="btn-purchase">
                                                <span>{{ $isArabic ? 'اشتري الآن' : 'Buy Now' }}</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                    <polyline points="12 5 19 12 12 19"></polyline>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="#" class="terms-link">{{ $isArabic ? 'الشروط والأحكام' : 'Terms & Conditions' }}</a>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-results" role="status">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <h3>{{ $isArabic ? 'لا توجد عروض متاحة' : 'No Offers Available' }}</h3>
                            <p>{{ $isArabic ? 'لم نتمكن من العثور على عروض تأمين مناسبة لبحثك' : 'We could not find suitable insurance offers for your search' }}</p>
                        </div>
                    @endif
                </div>

                <div class="tab-panel {{ ($thirdPartyInsurances ?? collect())->isEmpty() && ($fullInsurances ?? collect())->isNotEmpty() ? 'active' : '' }}" id="tab2">
                    @if (isset($fullInsurances) && $fullInsurances->count() > 0)
                        <div class="insurance-cards-grid">
                            @foreach ($fullInsurances as $fullInsurance)
<div class="insurance-card featured" data-insurance-id="{{ $fullInsurance->id }}">
                                    <div class="card-badge premium">{{ $isArabic ? 'شامل' : 'Comprehensive' }}</div>

                                    <div class="company-logo-center">
                                        @php
                                            $img = $fullInsurance->image ?? null;
                                            $imgPath = $img ? public_path($img) : null;
                                        @endphp
                                        @if ($img && $imgPath && file_exists($imgPath))
                                            <img src="{{ asset($img) }}" alt="{{ $isArabic ? 'شركة التأمين' : 'Insurance Company' }}">
                                        @else
                                            <img src="{{ asset('style_files/shared/images_default/default.jpg') }}" alt="{{ $isArabic ? 'شركة التأمين' : 'Insurance Company' }}">
                                        @endif
                                    </div>

                                    <div class="card-price">
                                        <div class="price-label">السعر الأساسي</div>
                                        <div class="price-value">
                                            <span class="amount">{{ isset($fullInsurance->price) ? number_format($fullInsurance->price, 2) : '----' }}</span>
                                            <span class="currency">ريال</span>
                                        </div>
                                        <div class="price-period">سنويًا</div>
                                    </div>

                                    <form action="{{ route('insuranceTypeRequest') }}" method="POST" class="insurance-form">
                                        @csrf
                                        <input type="hidden" name="insurance_id" value="{{ $fullInsurance->id ?? '' }}">

                                        @if (!empty($fullInsurance->insuranceBenefits) && $fullInsurance->insuranceBenefits->count() > 0)
                                            <div class="card-addons">
                                                <h4 class="addons-title">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                                    </svg>
                                                    {{ $isArabic ? 'المزايا المسجلة للعرض' : 'Benefits listed for this offer' }}
                                                </h4>
                                                <div class="addons-list">
                                                    @foreach ($fullInsurance->insuranceBenefits as $insuranceBenefit)
                                                        @php
                                                            $id = 'full_'.$fullInsurance->id.'_benefit_'.$loop->index;
                                                        @endphp
                                                        <label class="addon-item">
                                                            <input type="checkbox" name="benefit[]" value="{{ $insuranceBenefit->id }}" class="addon-checkbox">
                                                            <div class="addon-content">
                                                                <div class="addon-info">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                                        <path d="m9 12 2 2 4-4"></path>
                                                                    </svg>
                                                                    <span class="addon-name">{{ $insuranceBenefit->benefit_title ?? '----' }}</span>
                                                                </div>
                                                                <span class="addon-price">{{ $isArabic ? 'ضمن المزايا المسجلة' : 'Listed benefit' }}</span>
                                                            </div>
                                                            <div class="addon-checkmark"></div>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Card Footer --}}
                                        <div class="card-footer">
                                            <button type="submit" class="btn-purchase">
                                                <span>اشتري الآن</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                    <polyline points="12 5 19 12 12 19"></polyline>
                                                </svg>
                                            </button>
                                        </div>
                                        <a href="#" class="terms-link">الشروط والأحكام</a>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-results" role="status">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <h3>لا توجد عروض متاحة</h3>
                            <p>لم نتمكن من العثور على عروض تأمين شامل مناسبة لبحثك</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </section>

    <div id="overlay">
        <div class="cv-spinner">
            <div class="spinnerContainer">
                <img src="{{ asset('style_files/frontend/img/logoInsurance.svg') }}" alt="">
                <span class="text-black mx-2">{{ $isArabic ? 'جاري التحميل ...' : 'Loading...' }}</span>
                <span class="spinner"></span>
            </div>
        </div>
    </div>
    </div>

    <script>
      function initInsuranceTypePage() {
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabPanels = document.querySelectorAll('.tab-panel');

        tabBtns.forEach(btn => {
          btn.addEventListener('click', () => {
            const targetTab = btn.dataset.tab;
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanels.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            const targetEl = document.getElementById(targetTab);
            if (targetEl) {
              targetEl.classList.add('active');
            }
          });
        });

        document.querySelectorAll('.insurance-form').forEach(form => {
          form.addEventListener('submit', function() {
            const overlay = document.getElementById('overlay');
            if (overlay) overlay.style.display = 'flex';
            const purchaseBtn = form.querySelector('.btn-purchase');
            if (purchaseBtn) purchaseBtn.disabled = true;
          });
        });

        const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.style.opacity = '1';
              entry.target.style.transform = 'translateY(0)';
            }
          });
        }, { threshold: 0.1 });

        document.querySelectorAll('.insurance-card').forEach(card => {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
          observer.observe(card);
        });
      }

      document.addEventListener('DOMContentLoaded', initInsuranceTypePage);
    </script>


    <script>
      (function ensureSwal() {
        if (typeof window.Swal?.fire === 'function') return;
        const s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
        s.defer = true;
        s.onload = function() {
          console.log('SweetAlert2 fallback loaded');
        };
        document.head.appendChild(s);
      })();
    </script>
@endsection

<style>
/* ═══════════════════════════════════════════════════════════════
   BCare Navy Mobile Design System - Quotes Comparison View
   ═══════════════════════════════════════════════════════════════ */
:root {
    --bcare-navy: #146394;
    --bcare-navy-dark: #0d4a70;
    --bcare-amber: #fbb034;
    --bcare-amber-hover: #e59e2b;
}

body, * {
    font-family: 'Cairo', 'Noto Sans Arabic', sans-serif !important;
}

.bcare-vehicle-summary-banner {
    margin-bottom: 20px;
}

.vehicle-summary-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #e6f2f8;
    border: 1px solid #b8dcec;
    border-radius: 12px;
    padding: 10px 16px;
    font-size: 13.5px;
    color: #146394;
    font-weight: 700;
    margin-bottom: 14px;
    width: 100%;
    justify-content: space-between;
}

.v-najm-badge {
    background: #146394;
    color: #ffffff;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
}


.filter-controls-container {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}

.deductible-filter-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-right: 12px;
}

.filter-group-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    white-space: nowrap;
}

.deductible-pill {
    padding: 5px 10px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    font-size: 11.5px;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.deductible-pill.active {
    background: #146394;
    color: #ffffff;
    border-color: #146394;
    font-weight: 700;
}

.addon-filter-chips-row {
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: auto;
    padding-top: 10px;
    margin-top: 10px;
    border-top: 1px dashed #e2e8f0;
    scrollbar-width: none;
}
.addon-filter-chips-row::-webkit-scrollbar { display: none; }

.chips-title {
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    white-space: nowrap;
}

.addon-chip {
    padding: 6px 12px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.addon-chip.active {
    background: #e0f2fe;
    color: #0369a1;
    border-color: #38bdf8;
    font-weight: 700;
}

.card-dynamic-total-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 12px;
    margin-top: 12px;
    margin-bottom: 12px;
}

.card-dynamic-total-bar .total-lbl {
    font-size: 12.5px;
    font-weight: 700;
    color: #475569;
}

.card-dynamic-total-bar .total-val {
    font-size: 14px;
    color: #146394;
    font-weight: 800;
}

.card-total-amount {
    font-size: 16px;
    color: #146394;
    font-weight: 900;
}

.price-pulse {
    animation: priceHighlight 0.3s ease;
}

@keyframes priceHighlight {
    0% { transform: scale(1); color: #fbb034; }
    50% { transform: scale(1.15); color: #fbb034; }
    100% { transform: scale(1); color: #146394; }
}

.highlighted-addon {
    background: #e0f2fe !important;
    border-color: #38bdf8 !important;
}

.filter-pills-bar {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 6px;
    scrollbar-width: none;
}
.filter-pills-bar::-webkit-scrollbar { display: none; }

.filter-pill {
    padding: 7px 14px;
    border-radius: 20px;
    border: 1px solid #d1d5db;
    background: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    color: #4b5563;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.filter-pill.active {
    background: #146394;
    border-color: #146394;
    color: #ffffff;
}

.tab-btn.active {
    background: #146394 !important;
    border-color: #146394 !important;
}

.submit-package-btn, .btn-select-package {
    background: #fbb034 !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    font-weight: 800 !important;
    border: none !important;
    transition: all 0.2s ease !important;
}

.submit-package-btn:hover, .btn-select-package:hover {
    background: #e59e2b !important;
    transform: translateY(-2px);
}




* {
    font-family: 'Noto Sans Arabic', 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
    font-weight: 600;
}

.bc-skin {
    font-family: 'Noto Sans Arabic', 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
    font-weight: 600;
}


.bcare-breadcrumb-insurance {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    padding: 5rem 0 2rem;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.bcare-breadcrumb-insurance::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
}

.breadcrumb-content {
    position: relative;
    z-index: 1;
    animation: slideDown 0.6s ease-out;
    margin-top: 2rem;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.breadcrumb-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.breadcrumb-icon svg {
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    color: white;
}

.breadcrumb-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    font-family: 'Noto Sans Arabic', sans-serif;
    letter-spacing: -0.5px;
    color: #ffffff;
}

.breadcrumb-subtitle {
    font-size: 1rem;
    opacity: 0.95;
    text-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
    font-family: 'Noto Sans Arabic', sans-serif;
    font-weight: 500;
    color: #FAA62E;
}

/* ===== BCare Progress Bar - All Steps in One Line ===== */
.bcare-progress-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    padding: 30px 40px;
    border-radius: 20px;
    margin-bottom: 40px;
    box-shadow: 0 8px 30px rgba(20, 99, 148, 0.15);
    border: 2px solid rgba(20, 99, 148, 0.1);
    position: relative;
    overflow: hidden;
    flex-wrap: nowrap;
    gap: 0;
}

.bcare-progress-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 200%;
    height: 3px;
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(20, 99, 148, 0.3) 25%, 
        rgba(20, 99, 148, 0.6) 50%, 
        rgba(20, 99, 148, 0.3) 75%, 
        transparent 100%
    );
    animation: shimmer 3s infinite linear;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

@keyframes checkmark {
    0% {
        opacity: 0;
        transform: scale(0) rotate(-45deg);
    }
    100% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
}

@keyframes pulseActive {
    0%, 100% {
        box-shadow: 0 6px 20px rgba(20, 99, 148, 0.4);
        transform: scale(1);
    }
    50% {
        box-shadow: 0 8px 30px rgba(20, 99, 148, 0.6);
        transform: scale(1.05);
    }
}

@keyframes ripple {
    0% {
        transform: scale(1.2);
        opacity: 1;
    }
    100% {
        transform: scale(1.8);
        opacity: 0;
    }
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    z-index: 2;
    flex-shrink: 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.step-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    font-family: 'Noto Sans Arabic', sans-serif;
}

/* Completed Step Style */
.progress-step.completed .step-circle {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    border: 3px solid #d1fae5;
}

.progress-step.completed .step-circle::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(16, 185, 129, 0.3);
    animation: ripple 2s infinite;
}

.checkmark-icon {
    width: 24px;
    height: 24px;
    animation: checkmark 0.5s ease forwards;
}

.progress-step.completed .step-text {
    color: #10b981;
    font-weight: 700;
}

/* Active Step Style */
.progress-step.active .step-circle {
    background: linear-gradient(135deg, #146394 0%, #0f4570 100%);
    box-shadow: 0 6px 20px rgba(20, 99, 148, 0.5);
    border: 3px solid #bfdbfe;
    animation: pulseActive 2s infinite;
}

.progress-step.active .step-circle::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(20, 99, 148, 0.3);
    animation: ripple 2s infinite;
}

.progress-step.active .step-num,
.progress-step.active .step-text {
    color: #146394;
    font-weight: 700;
}

.progress-step.active .step-circle .step-num {
    color: white;
}

/* Pending Step Style */
.progress-step.pending .step-circle {
    background: #e5e7eb;
    color: #9ca3af;
    border: 3px solid #f3f4f6;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.progress-step.pending .step-text {
    color: #9ca3af;
    font-weight: 500;
}

.step-text {
    font-size: 14px;
    font-family: 'Noto Sans Arabic', sans-serif;
    text-align: center;
    transition: all 0.3s ease;
    white-space: nowrap;
}

/* Progress Line Between Steps */
.progress-line {
    flex: 1;
    height: 4px;
    min-width: 40px;
    margin: 0 10px;
    border-radius: 2px;
    position: relative;
    transition: all 0.4s ease;
    align-self: flex-start;
    margin-top: 23px;
}

.progress-line.completed {
    background: linear-gradient(90deg, #10b981 0%, #059669 100%);
    box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
}

.progress-line.pending {
    background: #e5e7eb;
}

/* Responsive Design */
@media (max-width: 768px) {
    .bcare-progress-container {
        padding: 20px 15px;
        gap: 5px;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }

    .checkmark-icon {
        width: 20px;
        height: 20px;
    }

    .step-text {
        font-size: 11px;
    }

    .progress-line {
        min-width: 20px;
        margin: 0 5px;
        margin-top: 18px;
    }
}

@media (max-width: 480px) {
    .bcare-progress-container {
        padding: 15px 10px;
    }

    .step-circle {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }

    .step-text {
        font-size: 10px;
    }

    .progress-line {
        min-width: 15px;
        margin: 0 3px;
        margin-top: 16px;
    }
}

/* Insurance Offers Section */
.bcare-insurance-offers {
    padding: 4rem 0;
    background: linear-gradient(to bottom, #f7f9fc 0%, #ffffff 100%);
    min-height: 100vh;
}

/* Modern Tabs */
.insurance-tabs {
    margin-bottom: 3rem;
}

.tabs-navigation {
    display: flex;
    gap: 0;
    justify-content: center;
    margin-bottom: 3rem;
    flex-wrap: wrap;
    border-bottom: 1px solid #EBEBEB;
}

.tab-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    min-width: 0;
    padding: 0.5rem 1rem 0.75rem;
    background: transparent;
    border: 0;
    border-radius: 0;
    cursor: pointer;
    transition: color 0.3s ease;
    position: relative;
    flex: 1 1 0;
    color: var(--bcare-text-muted, #959595);
}

.tab-btn:hover {
    color: #136494;
}

.tab-btn.active {
    background: transparent;
    color: #136494;
}

.tab-btn::after {
    content: "";
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 5px;
    border-radius: 10px 10px 0 0;
    background: transparent;
    transition: background-color 0.2s ease;
}

.tab-btn.active::after {
    background: var(--bcare-accent-amber, #f9b048);
}

.tab-icon {
    flex-shrink: 0;
}

.tab-icon svg {
    width: 24px;
    height: 24px;
    color: var(--bcare-text-muted, #959595);
    transition: color 0.3s ease;
}

.tab-btn.active .tab-icon svg {
    color: var(--bcare-accent-pink, #cd5b91);
}

.tab-content-text {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.tab-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--bcare-text-muted, #959595);
    transition: color 0.3s ease;
    font-family: 'Noto Sans Arabic', sans-serif;
}

.tab-subtitle {
    font-size: 0.85rem;
    color: var(--bcare-text-muted, #959595);
    transition: color 0.3s ease;
}

.tab-btn.active .tab-title {
    color: #136494;
}

.tab-btn.active .tab-subtitle {
    color: var(--bcare-text-muted, #959595);
}

/* Tab Panels */
.tab-panel {
    display: none;
}

.tab-panel.active {
    display: block;
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Insurance Cards Grid */
.insurance-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 2.5rem;
    padding: 1rem;
}

@media (min-width: 1400px) {
    .insurance-cards-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .insurance-cards-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}

/* Insurance Card */
.insurance-card {
    background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
    border-radius: 28px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    border: 3px solid #e2e8f0;
}

.insurance-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 60px rgba(20, 99, 148, 0.25);
    border-color: #146394;
    border-width: 3px;
}

.insurance-card.featured {
    border: 3px solid #146394;
    box-shadow: 0 10px 45px rgba(20, 99, 148, 0.2);
    background: linear-gradient(145deg, #ffffff 0%, #f0f9ff 100%);
}

.insurance-card.featured::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #146394 0%, #0ea5e9 50%, #146394 100%);
    background-size: 200% 100%;
    animation: shimmer 3s linear infinite;
}

.insurance-card.featured::after {
    content: '⭐ الأكثر طلباً';
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    padding: 0.4rem 1.2rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
    letter-spacing: 0.5px;
    white-space: nowrap;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

/* Card Badge */
.card-badge {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: linear-gradient(135deg, #146394 0%, #0c4a6e 100%);
    color: white;
    padding: 0.6rem 1.2rem;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    z-index: 10;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 15px rgba(20, 99, 148, 0.3);
    border: 2px solid rgba(255, 255, 255, 0.2);
    letter-spacing: 0.3px;
}

.card-badge.premium {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Rating Top */
.rating-top {
    position: absolute;
    top: 1.5rem;
    left: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    padding: 0.6rem 1.2rem;
    border-radius: 25px;
    z-index: 10;
    box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
    border: 2px solid rgba(251, 191, 36, 0.2);
}

.rating-top svg {
    filter: drop-shadow(0 1px 3px rgba(146, 64, 14, 0.2));
}

.rating-top span {
    font-weight: 800;
    color: #92400e;
    font-family: 'Noto Sans Arabic', sans-serif;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
}

/* Company Logo Center */
.company-logo-center {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 2rem 1rem;
    margin-top: 1rem;
    min-height: 100px;
    background: linear-gradient(135deg, rgba(248, 250, 252, 0.8) 0%, rgba(241, 245, 249, 0.8) 100%);
    border-radius: 12px;
    margin: 1rem 1.5rem 0;
}

.company-logo-center img {
    width: 140px;
    height: 70px;
    object-fit: contain;
    object-position: center;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.08));
    transition: transform 0.3s ease;
}

.insurance-card:hover .company-logo-center img {
    transform: scale(1.05);
}

/* Price Section */
.card-price {
    text-align: center;
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, rgba(20, 99, 148, 0.08) 0%, rgba(14, 165, 233, 0.05) 100%);
    border-top: 2px solid rgba(20, 99, 148, 0.1);
    border-bottom: 2px solid rgba(20, 99, 148, 0.1);
    position: relative;
    overflow: hidden;
}

.card-price::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.5s;
}

.insurance-card:hover .card-price::before {
    left: 100%;
}

.price-label {
    font-size: 1rem;
    color: #64748b;
    margin-bottom: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.price-value {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.amount {
    font-size: 2.5rem;
    font-weight: 900;
    background: linear-gradient(135deg, #146394 0%, #0ea5e9 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.2;
    font-family: 'Noto Sans Arabic', sans-serif;
    letter-spacing: -1px;
}

.currency {
    font-size: 1.2rem;
    color: #4a5568;
    font-weight: 600;
}

.price-period {
    font-size: 0.9rem;
    color: #a0aec0;
    font-weight: 500;
}

/* Features Section */
.card-features {
    padding: 1.5rem;
    background: linear-gradient(180deg, transparent 0%, rgba(20, 99, 148, 0.02) 100%);
}

.features-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.1rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 1rem;
    font-family: 'Noto Sans Arabic', sans-serif;
    letter-spacing: 0.3px;
}

.features-title svg {
    color: #146394;
    flex-shrink: 0;
    filter: drop-shadow(0 2px 4px rgba(20, 99, 148, 0.2));
}

.features-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.features-list li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: #475569;
    font-size: 0.95rem;
    line-height: 1.5;
    font-weight: 500;
    padding: 0.4rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.features-list li:hover {
    background: rgba(20, 99, 148, 0.05);
    transform: translateX(-5px);
}

.features-list li svg {
    flex-shrink: 0;
    filter: drop-shadow(0 1px 2px rgba(16, 185, 129, 0.3));
}

/* Addons Section */
.card-addons {
    padding: 0 1.5rem 1.5rem;
    background: linear-gradient(180deg, rgba(250, 166, 46, 0.02) 0%, transparent 100%);
}

.addons-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.1rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 1rem;
    font-family: 'Noto Sans Arabic', sans-serif;
    letter-spacing: 0.3px;
}

.addons-title svg {
    color: #f59e0b;
    flex-shrink: 0;
    filter: drop-shadow(0 2px 4px rgba(245, 158, 11, 0.3));
}

.addons-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.addon-item {
    display: block;
    cursor: pointer;
    margin: 0;
}

.addon-item input[type="checkbox"] {
    display: none;
}

.addon-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 1.2rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.addon-item:hover .addon-content {
    border-color: #146394;
    background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(20, 99, 148, 0.1);
}

.addon-item input:checked + .addon-content {
    border-color: #146394;
    background: linear-gradient(135deg, rgba(20, 99, 148, 0.12) 0%, rgba(14, 165, 233, 0.08) 100%);
    box-shadow: 0 6px 16px rgba(20, 99, 148, 0.2);
}

.addon-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

/* Custom Checkbox Styles */
.custom-checkbox {
    width: 22px;
    height: 22px;
    border: 2.5px solid #cbd5e1;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    flex-shrink: 0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.checkbox-icon {
    opacity: 0;
    transform: scale(0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.addon-item input:checked + .addon-content .custom-checkbox {
    background: linear-gradient(135deg, #146394 0%, #0c5a8e 100%);
    border-color: #146394;
    box-shadow: 0 2px 8px rgba(20, 99, 148, 0.4);
}

.addon-item input:checked + .addon-content .checkbox-icon {
    opacity: 1;
    transform: scale(1);
}

.addon-item:hover .addon-content .custom-checkbox {
    border-color: #146394;
    transform: scale(1.05);
}

.addon-info svg {
    color: #94a3b8;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.addon-item input:checked + .addon-content .addon-info svg {
    color: #146394;
    transform: scale(1.1);
}

.addon-name {
    font-weight: 700;
    color: #1e293b;
    font-size: 1rem;
    line-height: 1.5;
    transition: color 0.3s ease;
}

.addon-item input:checked + .addon-content .addon-name {
    color: #146394;
}

.addon-price {
    font-weight: 800;
    color: #146394;
    font-size: 1.1rem;
    white-space: nowrap;
    font-family: 'Noto Sans Arabic', sans-serif;
}

.addon-checkmark {
    position: absolute;
    top: 1rem;
    left: 1rem;
    width: 24px;
    height: 24px;
    border: 3px solid #cbd5e0;
    border-radius: 50%;
    background: white;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.addon-checkmark::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    color: white;
    font-size: 14px;
    font-weight: 900;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.addon-item input:checked + .addon-content .addon-checkmark {
    background: linear-gradient(135deg, #146394 0%, #0ea5e9 100%);
    border-color: #146394;
    box-shadow: 0 4px 12px rgba(20, 99, 148, 0.4);
}

.addon-item input:checked + .addon-content .addon-checkmark::after {
    transform: translate(-50%, -50%) scale(1);
}

/* Card Footer */
.card-footer {
    padding: 1.5rem;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border-top: 2px solid rgba(20, 99, 148, 0.1);
}

.total-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(20, 99, 148, 0.15);
    border: 2px solid #146394;
    transition: all 0.3s ease;
    cursor: pointer;
}

.total-section:hover {
    box-shadow: 0 6px 18px rgba(20, 99, 148, 0.25);
    transform: translateY(-2px);
}

.total-section:active {
    box-shadow: 0 2px 8px rgba(20, 99, 148, 0.2) inset;
    transform: translateY(0);
}

.total-label {
    font-size: 1.2rem;
    font-weight: 700;
    color: #475569;
    font-family: 'Noto Sans Arabic', sans-serif;
    letter-spacing: 0.3px;
}

.total-price {
    font-size: 2rem;
    font-weight: 900;
    background: linear-gradient(135deg, #146394 0%, #0ea5e9 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-family: 'Noto Sans Arabic', sans-serif;
    letter-spacing: -0.5px;
}

.btn-purchase {
    width: 100%;
    height: 60px;
    background: linear-gradient(135deg, #146394 0%, #0c5a8e 100%) !important;
    border: none;
    border-radius: 16px;
    color: white;
    font-size: 1.15rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 6px 20px rgba(20, 99, 148, 0.4) !important;
    position: relative;
    overflow: hidden;
    letter-spacing: 0.5px;
}

.btn-purchase::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.btn-purchase:hover::before {
    left: 100%;
}

.btn-purchase:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 10px 30px rgba(20, 99, 148, 0.5) !important;
    background: linear-gradient(135deg, #0c5a8e 0%, #146394 100%) !important;
}

.btn-purchase:active {
    transform: translateY(0) scale(1) !important;
    box-shadow: 0 4px 15px rgba(20, 99, 148, 0.3) inset !important;
}

.btn-purchase:active svg {
    transform: translateX(-12px) !important;
    transition: transform 0.2s ease;
}

.btn-purchase:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

.btn-purchase svg {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-purchase:hover svg {
    transform: translateX(-6px);
}

@keyframes arrowBounce {
    0%, 100% { transform: translateX(-6px); }
    50% { transform: translateX(-10px); }
}

.terms-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 1.25rem;
    color: #64748b;
    font-size: 0.95rem;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    padding: 0.5rem;
    border-radius: 8px;
}

.terms-link::before {
    content: '📋';
    font-size: 1rem;
}

.terms-link:hover {
    color: #146394;
    background: rgba(20, 99, 148, 0.05);
}
}

.terms-link:hover {
    color: #0f4570;
    text-decoration: underline;
}

/* No Results */
.no-results {
    text-align: center;
    padding: 4rem 2rem;
}

.no-results svg {
    color: #cbd5e0;
    margin-bottom: 1.5rem;
}

.no-results h3 {
    font-size: 1.5rem;
    color: #2d3748;
    margin-bottom: 0.75rem;
}

.no-results p {
    color: #718096;
    font-size: 1.1rem;
}

/* Overlay */
#overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.cv-spinner {
    display: flex;
    align-items: center;
    justify-content: center;
}

.spinnerContainer {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
    background: white;
    padding: 3rem;
    border-radius: 20px;
}

.spinnerContainer img {
    width: 80px;
    height: auto;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.7;
        transform: scale(0.95);
    }
}

.spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #e2e8f0;
    border-top-color: #146394;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Responsive Design */
@media (max-width: 1200px) {
    .insurance-cards-grid {
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 2.5rem;
    }

    .amount {
        font-size: 2.5rem;
    }
}

@media (max-width: 768px) {
    .breadcrumb-title {
        font-size: 2rem;
    }

    .breadcrumb-subtitle {
        font-size: 1rem;
    }

    .breadcrumb-nav-small {
        margin: -0.5rem 0 1rem;
    }

    .breadcrumb-list-small {
        justify-content: center;
        font-size: 0.75rem;
    }

    .breadcrumb-link-small {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }

    .breadcrumb-item-small.active .breadcrumb-current-small {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }

    .tabs-navigation {
        flex-direction: row;
        gap: 0;
    }

    .tab-btn {
        width: auto;
        flex: 1 1 50%;
        min-width: 0;
        justify-content: center;
        font-size: 1rem;
        padding: 0.5rem 0.25rem 0.75rem;
    }

    .tab-icon svg {
        width: 20px;
        height: 20px;
    }

    .tab-title {
        font-size: 0.875rem;
    }

    .insurance-cards-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .amount {
        font-size: 2.25rem;
    }

    .currency {
        font-size: 1.15rem;
    }

    .company-logo-center img {
        max-width: 150px;
        max-height: 90px;
    }

    .features-list li {
        font-size: 0.95rem;
    }

    .addon-name {
        font-size: 0.95rem;
    }

    .addon-price {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .bcare-breadcrumb-insurance {
        padding: 3rem 0 2rem;
    }

    .breadcrumb-icon {
        width: 70px;
        height: 70px;
    }

    .breadcrumb-title {
        font-size: 1.75rem;
    }

    .breadcrumb-subtitle {
        font-size: 0.95rem;
    }

    .card-badge {
        top: 1rem;
        right: 1rem;
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
    }

    .rating-top {
        top: 1rem;
        left: 1rem;
        padding: 0.4rem 0.8rem;
    }

    .rating-top span {
        font-size: 0.85rem;
    }

    .company-logo-center {
        padding: 2.5rem 1.5rem 1.5rem;
    }

    .company-logo-center img {
        max-width: 160px;
        max-height: 85px;
    }

    .amount {
        font-size: 2rem;
    }

    .currency {
        font-size: 1.1rem;
    }

    .price-label {
        font-size: 0.95rem;
    }

    .price-period {
        font-size: 0.85rem;
    }

    .card-features,
    .card-addons {
        padding: 1.5rem;
    }

    .features-title,
    .addons-title {
        font-size: 1.05rem;
    }

    .features-list li {
        font-size: 0.9rem;
    }

    .card-footer {
        padding: 1.5rem;
    }

    .total-section {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }

    .total-label {
        font-size: 0.95rem;
    }

    .total-price {
        font-size: 1.25rem;
    }

    .addon-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem;
    }

    .addon-name {
        font-size: 0.9rem;
    }

    .addon-price {
        font-size: 0.95rem;
    }

    .btn-purchase {
        font-size: 1rem;
        padding: 1rem 2rem;
    }
}

/* BCare mobile offer cards */
.bcare-insurance-offers {
    --bcare-card-blue: #146394;
    --bcare-card-navy: #0F2040;
    --bcare-card-gold: #FAA62E;
    font-family: 'GE Dinar One', 'Cairo', 'Noto Sans Arabic', sans-serif;
}

.bcare-insurance-offers .insurance-cards-grid {
    align-items: stretch;
}

.bcare-insurance-offers .insurance-card {
    border-width: 1px;
    border-color: #E5EBF0;
    border-radius: 18px;
    background: #FFFFFF;
    box-shadow: 0 8px 28px rgba(15, 32, 64, 0.08);
}

.bcare-insurance-offers .insurance-card.featured {
    border: 2px solid var(--bcare-card-blue);
    box-shadow: 0 10px 34px rgba(20, 99, 148, 0.16);
}

.bcare-insurance-offers .insurance-card.featured::before {
    height: 4px;
    background: var(--bcare-card-gold);
    animation: none;
}

.bcare-insurance-offers .company-logo-center {
    border: 1px solid #EDF1F4;
    background: #FFFFFF;
}

.bcare-insurance-offers .card-price {
    border-top: 1px solid #EDF1F4;
    border-bottom: 1px solid #EDF1F4;
    background: linear-gradient(135deg, #F2F8FC 0%, #FFFFFF 100%);
}

.bcare-insurance-offers .amount,
.bcare-insurance-offers .card-price .amount {
    color: var(--bcare-card-navy);
}

.bcare-insurance-offers .currency,
.bcare-insurance-offers .price-period,
.bcare-insurance-offers .price-label {
    color: #607586;
}

.bcare-insurance-offers .addons-title {
    color: var(--bcare-card-navy);
}

.bcare-insurance-offers .addons-title svg {
    color: var(--bcare-card-blue);
}

.bcare-insurance-offers .addon-content {
    border-color: #DFE8EF;
    border-radius: 10px;
    background: #FFFFFF;
}

.bcare-insurance-offers .addon-item input:checked + .addon-content {
    border-color: var(--bcare-card-blue);
    background: #F2F8FC;
    box-shadow: inset 0 0 0 1px var(--bcare-card-blue);
}

.bcare-insurance-offers .addon-name,
.bcare-insurance-offers .addon-price {
    color: var(--bcare-card-navy);
}

.bcare-insurance-offers .addon-item input:checked + .addon-content .addon-name,
.bcare-insurance-offers .addon-item input:checked + .addon-content .addon-price {
    color: var(--bcare-card-blue);
}

.bcare-insurance-offers .btn-purchase {
    background: linear-gradient(135deg, var(--bcare-card-gold) 0%, #F9A825 100%) !important;
    color: var(--bcare-card-navy) !important;
    border-radius: 11px !important;
    box-shadow: 0 6px 16px rgba(250, 166, 46, 0.28) !important;
}

.bcare-insurance-offers .btn-purchase:hover {
    background: #F9A825 !important;
    box-shadow: 0 8px 20px rgba(250, 166, 46, 0.34) !important;
}

.bcare-insurance-offers .btn-purchase:focus-visible,
.bcare-insurance-offers .addon-item input:focus-visible + .addon-content,
.bcare-insurance-offers .tab-btn:focus-visible {
    outline: 3px solid rgba(20, 99, 148, 0.32);
    outline-offset: 3px;
}

@media (max-width: 768px) {
    .bcare-insurance-offers .container {
        padding-inline: 10px;
    }

    .bcare-insurance-offers .insurance-cards-grid {
        gap: 14px;
        padding: 0;
    }

    .bcare-insurance-offers .insurance-card {
        border-radius: 15px;
    }

    .bcare-insurance-offers .insurance-card.featured::after {
        display: none;
    }

    .bcare-insurance-offers .card-badge {
        top: 10px;
        right: 10px;
        padding: 5px 9px;
        border: 0;
        border-radius: 999px;
        font-size: 0.72rem;
    }

    .bcare-insurance-offers .company-logo-center {
        min-height: 82px;
        margin: 10px 10px 0;
        padding: 14px 64px 12px;
        border-radius: 11px;
    }

    .bcare-insurance-offers .company-logo-center img {
        width: 126px;
        height: 54px;
    }

    .bcare-insurance-offers .card-price {
        padding: 12px 16px;
    }

    .bcare-insurance-offers .price-label {
        margin-bottom: 3px;
        font-size: 0.76rem;
    }

    .bcare-insurance-offers .amount {
        font-size: 1.55rem;
        line-height: 1.2;
    }

    .bcare-insurance-offers .currency {
        font-size: 0.82rem;
    }

    .bcare-insurance-offers .price-period {
        margin-top: 2px;
        font-size: 0.72rem;
    }

    .bcare-insurance-offers .card-addons {
        padding: 12px;
    }

    .bcare-insurance-offers .addons-title {
        margin-bottom: 8px;
        font-size: 0.88rem;
    }

    .bcare-insurance-offers .addons-list {
        gap: 7px;
    }

    .bcare-insurance-offers .addon-content {
        flex-direction: row;
        align-items: center;
        gap: 8px;
        min-height: 54px;
        padding: 8px 9px;
    }

    .bcare-insurance-offers .addon-info {
        min-width: 0;
        flex: 1;
        gap: 7px;
    }

    .bcare-insurance-offers .addon-info > svg {
        display: none;
    }

    .bcare-insurance-offers .addon-name {
        min-width: 0;
        overflow-wrap: anywhere;
        font-size: 0.78rem;
        line-height: 1.35;
    }

    .bcare-insurance-offers .addon-price {
        max-width: 88px;
        font-size: 0.68rem;
        line-height: 1.35;
        text-align: left;
        white-space: normal;
    }

    .bcare-insurance-offers .custom-checkbox {
        width: 19px;
        height: 19px;
        border-width: 2px;
    }

    .bcare-insurance-offers .addon-checkmark {
        display: none;
    }

    .bcare-insurance-offers .card-footer {
        padding: 10px 12px 12px;
    }

    .bcare-insurance-offers .btn-purchase {
        height: 50px;
        border-radius: 10px;
        font-size: 0.95rem;
    }

    .bcare-insurance-offers .terms-link {
        margin: 0 12px 10px;
        padding: 6px;
        font-size: 0.72rem;
        text-align: center;
    }

    .bcare-insurance-offers .tabs-navigation {
        gap: 6px;
        padding-inline: 6px;
    }

    .bcare-insurance-offers .tab-btn {
        min-height: 58px;
        border-radius: 12px;
    }

    .bcare-insurance-offers .tab-title {
        font-size: 0.78rem;
    }

    .bcare-insurance-offers .tab-subtitle {
        font-size: 0.68rem;
    }
}

@media (hover: none) {
    .bcare-insurance-offers .insurance-card:hover {
        transform: none;
    }

    .bcare-insurance-offers .addon-item:hover .addon-content {
        transform: none;
    }
}
</style>
