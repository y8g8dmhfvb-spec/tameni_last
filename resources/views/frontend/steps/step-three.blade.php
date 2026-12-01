@extends('frontend.layout.master')

@section('style')
    <link rel="stylesheet" href="{{ asset('style_files/frontend/css/bc.fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/insurance-quotes.css') }}">
@endsection

@section('content')
    @php
        $vatRate = 0.15;
        $insuranceLabel = $client->insurance_type == 1
            ? 'تأمين المركبات ضد الغير'
            : 'تأمين شامل للمركبات';
        $sortedServices = $services->sortBy(fn ($service) => (float) $service->price);
        $cheapestServiceId = optional($sortedServices->first())->id;
    @endphp

    <main class="quotes-page" id="quotes-page" dir="rtl" data-vat-rate="{{ $vatRate }}">
        <div class="quotes-container">
            <header class="quotes-header">
                <p class="quotes-eyebrow">الخطوة الثالثة</p>
                <h1>اختر عرض التأمين المناسب</h1>
                <p>{{ $insuranceLabel }} — قارن الأسعار والمزايا المتاحة قبل المتابعة.</p>
            </header>

            <form action="{{ route('stepThreeAction') }}" method="post" id="choose_service_form">
                @csrf
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="national_number" value="{{ $client->national_number }}">
                <input type="hidden" name="service_id" id="service_id" value="">
                <input type="hidden" name="step" value="3">
            </form>

            <section class="quotes-tools" aria-label="أدوات ترتيب وتصفية العروض">
                <div class="quotes-results" aria-live="polite">
                    <strong id="visible-offer-count">{{ $services->count() }}</strong>
                    <span>عرض متاح</span>
                </div>
                <label class="budget-filter">
                    <span>الحد الأعلى للميزانية شامل الضريبة</span>
                    <span class="budget-input-wrap">
                        <input type="number" id="budget-filter" min="0" step="0.01" inputmode="decimal"
                            placeholder="بدون حد" aria-label="الحد الأعلى للميزانية">
                        <span aria-hidden="true">﷼</span>
                    </span>
                </label>
                <label class="sort-filter">
                    <span>ترتيب حسب</span>
                    <select id="sort-offers" aria-label="ترتيب العروض">
                        <option value="asc">السعر: الأقل أولًا</option>
                        <option value="desc">السعر: الأعلى أولًا</option>
                    </select>
                </label>
            </section>

            <div class="quotes-error" id="quotes-error" role="status" hidden></div>

            <section class="offers-list" id="providers-list" aria-label="عروض التأمين">
                @forelse ($sortedServices as $service)
                    @php
                        $basePrice = (float) $service->price;
                        $vatAmount = round($basePrice * $vatRate, 2);
                        $totalPrice = round($basePrice + $vatAmount, 2);
                    @endphp
                    <article class="offer-card {{ $service->id === $cheapestServiceId ? 'is-cheapest' : '' }}"
                        data-service-id="{{ $service->id }}"
                        data-price="{{ number_format($basePrice, 2, '.', '') }}"
                        data-total="{{ number_format($totalPrice, 2, '.', '') }}">
                        <div class="offer-main">
                            <div class="offer-brand">
                                @if ($service->image)
                                    <img src="{{ asset($service::PATH . $service->image) }}"
                                        alt="شعار {{ $service->name }}" loading="lazy">
                                @else
                                    <span class="offer-brand-placeholder" aria-hidden="true">
                                        <i class="fa-solid fa-building-shield"></i>
                                    </span>
                                @endif
                            </div>

                            <div class="offer-details">
                                <span class="cheapest-badge" aria-label="أقل عرض متاح">الأقل سعرًا</span>
                                <h2 class="offer-name">{{ $service->name }}</h2>
                                <p class="offer-price-line">
                                    <span class="offer-price">{{ number_format($totalPrice, 2) }}</span>
                                    <span class="offer-currency">﷼</span>
                                    <span class="offer-tax-note">شامل ضريبة القيمة المضافة</span>
                                </p>
                                <p class="offer-breakdown">
                                    الأساسي {{ number_format($basePrice, 2) }} ﷼
                                    <span aria-hidden="true">·</span>
                                    الضريبة {{ number_format($vatAmount, 2) }} ﷼
                                </p>
                            </div>

                            <div class="offer-actions">
                                <label class="compare-toggle">
                                    <input type="checkbox" class="compare-offer">
                                    <span>قارن</span>
                                </label>
                                <button type="button" class="choose-offer">
                                    اختر العرض
                                </button>
                            </div>
                        </div>

                        @if ($service->features->isNotEmpty())
                            <details class="offer-disclosure">
                                <summary>التغطيات والمزايا ({{ $service->features->count() }})</summary>
                                <ul class="feature-list">
                                    @foreach ($service->features as $feature)
                                        <li>
                                            <span class="feature-icon" aria-hidden="true">
                                                <i class="fa-solid {{ $feature->icon ?: 'fa-circle-check' }}"></i>
                                            </span>
                                            <span>
                                                <strong>{{ $feature->name }}</strong>
                                                @if ($feature->description)
                                                    <span class="feature-description">{{ $feature->description }}</span>
                                                @endif
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </details>
                        @endif

                        @if (isset($addons) && $addons->isNotEmpty())
                            <details class="offer-disclosure add-ons-disclosure">
                                <summary>إضافات اختيارية ({{ $addons->count() }})</summary>
                                <div class="addons-list">
                                    @foreach ($addons as $addon)
                                        <label class="addon-option">
                                            <input type="checkbox" class="addon-choice"
                                                value="{{ $addon->id }}"
                                                data-price="{{ number_format((float) $addon->price, 2, '.', '') }}">
                                            <span class="addon-copy">
                                                <strong>{{ $addon->name }}</strong>
                                                @if ($addon->description)
                                                    <span>{{ $addon->description }}</span>
                                                @endif
                                            </span>
                                            <span class="addon-price">
                                                {{ number_format((float) $addon->price, 2) }} ﷼
                                                <small>قبل الضريبة</small>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <p class="addons-total" aria-live="polite">
                                    الإجمالي مع الإضافات والضريبة:
                                    <strong class="addons-total-value">{{ number_format($totalPrice, 2) }} ﷼</strong>
                                </p>
                            </details>
                        @endif
                    </article>
                @empty
                    <div class="quotes-empty">
                        <span class="empty-icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <h2>لا توجد عروض متاحة حاليًا</h2>
                        <p>لم نعثر على عروض مناسبة في الوقت الحالي. يرجى المحاولة لاحقًا.</p>
                        <a href="{{ url('/') }}">العودة للرئيسية</a>
                    </div>
                @endforelse
            </section>
            <div class="quotes-empty quotes-filter-empty" id="budget-empty" role="status" hidden>
                <h2>لا توجد عروض ضمن هذه الميزانية</h2>
                <p>عدّل الحد الأعلى للميزانية لعرض الخيارات المتاحة.</p>
            </div>

            <section class="comparison-panel" id="comparison-panel" aria-labelledby="comparison-title" hidden>
                <div class="comparison-heading">
                    <div>
                        <h2 id="comparison-title">مقارنة العروض</h2>
                        <p>يمكن مقارنة ثلاثة عروض كحد أقصى.</p>
                    </div>
                    <button type="button" class="clear-comparison" id="clear-comparison">مسح المقارنة</button>
                </div>
                <div class="comparison-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">العرض</th>
                                <th scope="col">السعر الأساسي</th>
                                <th scope="col">الضريبة</th>
                                <th scope="col">الإجمالي</th>
                                <th scope="col">المزايا الفعلية</th>
                            </tr>
                        </thead>
                        <tbody id="comparison-rows"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
@endsection

@section('custom-script')
    <script src="{{ asset('frontend/assets/js/steps.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/step-three-quotes.js') }}" defer></script>
@endsection
