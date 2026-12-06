<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>عروض أسعار التأمين | تأميني</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- أسبقية تحميل الأصول الحيوية على الجوال لتحقيق أعلى سرعة عرض (LCP / FCP) -->
    <link rel="preload" href="/assets/carloader.svg" as="image" type="image/svg+xml" fetchpriority="high">
    <link rel="preload" href="/assets/car-wheels.svg" as="image" type="image/svg+xml" fetchpriority="high">
    <link rel="preload" href="/assets/walaa-CxGFC8id.jpg" as="image" fetchpriority="high">

    <style>
        :root {
            --primary: #0088eb;
            --primary-hover: #0072c6;
            --secondary: #1db97d;
            --bg-tint: rgba(219, 234, 254, 0.5);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

                /* شاشة البحث وجلب الأسعار (PricingLoader المطابقة بنسبة 1:1) */
        .search-offers-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            padding: 1rem;
            text-align: center;
            transition: opacity 0.35s ease;
            user-select: none;
        }

        .processing-wrap {
            position: relative;
            min-height: 340px;
            width: min(92vw, 520px);
            overflow: hidden;
            border-radius: 1.25rem;
            background: #f8fafc;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            border: 1px solid rgba(226, 232, 240, 0.8);
            text-align: right;
        }

        .progress-bar-wrapper {
            width: 100%;
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
        }

        .animate-progress {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary), #0060a8);
            border-radius: 9999px;
            animation: progressFill 10s linear forwards;
        }

        .processing-header {
            text-align: center;
            position: absolute;
            top: 1.5rem;
            width: 100%;
            z-index: 10;
            padding: 0 1rem;
        }

        .processing-header h2 {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0060a8;
            margin: 0;
            line-height: 1.3;
        }

        .processing-header p {
            margin-top: 0.35rem;
            font-size: 0.88rem;
            color: #64748b;
        }

        .loader-wrap {
            position: relative;
            height: 290px;
            width: 100%;
        }

        .loader-building {
            position: absolute;
            inset: auto 0 0 0;
            height: 120px;
            overflow: hidden;
        }

        .loader-building-track {
            position: absolute;
            bottom: 0;
            right: 0;
            display: flex;
            align-items: flex-end;
            gap: 8px;
            width: max-content;
            height: 100%;
            animation: generated-cityscape 12s linear infinite;
        }

        .loader-building-block {
            display: inline-block;
            width: 36px;
            background-color: #e2e8f0;
            border-radius: 4px 4px 0 0;
        }

        .loader-building-block-1 { height: 55px; }
        .loader-building-block-2 { height: 85px; }
        .loader-building-block-3 { height: 40px; }
        .loader-building-block-4 { height: 95px; }
        .loader-building-block-5 { height: 65px; }
        .loader-building-block-6 { height: 75px; }

        .loader-clouds {
            position: absolute;
            width: 100%;
            height: 100%;
            bottom: 0;
            right: 0;
            z-index: 2;
            animation: clouds 10s infinite;
        }

        .loader-cloud {
            position: absolute;
            display: block;
            width: 104px;
            height: 34px;
            border-radius: 999px;
            background: #e0f2fec7;
            filter: drop-shadow(0 8px 14px rgba(14, 165, 233, 0.12));
            opacity: 0.92;
        }

        .loader-cloud:before,
        .loader-cloud:after {
            content: "";
            position: absolute;
            bottom: 8px;
            border-radius: 999px;
            background: inherit;
        }

        .loader-cloud:before { width: 48px; height: 48px; right: 18px; }
        .loader-cloud:after { width: 34px; height: 34px; right: 58px; }
        .loader-cloud-lg { top: 24px; left: 36px; transform: scale(1.1); }
        .loader-cloud-md { top: 60px; right: 44px; transform: scale(0.82); opacity: 0.72; }
        .loader-cloud-sm { top: 90px; left: 180px; transform: scale(0.58); opacity: 0.65; }

        .loader-car {
            position: absolute;
            bottom: 3.25rem;
            left: 50%;
            transform: translateX(-50%);
            width: 330px;
            z-index: 4;
        }

        .loader-car .car-body {
            padding-bottom: 4.2%;
            animation: truck 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) infinite;
        }

        .loader-car .car-body img {
            transform: scaleX(-1);
            display: block;
            width: 100%;
            height: auto;
        }

        .loader-car .car-wheels {
            position: absolute;
            width: 74%;
            left: calc(50% + 3px);
            bottom: 0;
            transform: translateX(-50%);
        }

        .loader-car .car-wheels img {
            display: block;
            width: 100%;
            height: auto;
        }

        @media (max-width: 640px) { .loader-car { width: 240px; } }
        @media (max-width: 380px) { .loader-car { width: 210px; } }

        .pricing-loader-footer {
            width: 100%;
            padding: 0.85rem 0.75rem 1.15rem;
            margin-top: 0.4rem;
            text-align: center;
            background: #f8fafc;
            position: relative;
            z-index: 10;
        }

        .pricing-loader-footer p.footer-label {
            margin-bottom: 0.4rem;
            font-size: 0.76rem;
            font-weight: 700;
            color: #64748b;
        }

        .logo-box {
            display: flex;
            height: 3.8rem;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background: #ffffff;
            max-width: 270px;
            margin: 0 auto;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            padding: 0.25rem 1rem;
        }

        .loader-logo {
            height: 2.5rem;
            width: auto;
            max-width: 210px;
            object-fit: contain;
        }

        .animate-fade-in { animation: fadeIn 0.35s ease-in-out; }

        .insurer-name-label {
            margin-top: 0.4rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
        }

        @keyframes progressFill {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        @keyframes truck {
            0% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
            100% { transform: translateY(0); }
        }

        @keyframes clouds {
            0% { right: 0; }
            50% { right: 60px; }
            100% { right: 0; }
        }

        @keyframes generated-cityscape {
            0% { transform: translateX(0); }
            100% { transform: translateX(50%); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        
        /* تحسين استهلاك بطارية الجوال والعتاد الرسومي (GPU Hardware Acceleration) */
        .loader-car .car-body,
        .loader-car .car-wheels,
        .loader-building-track,
        .loader-clouds {
            will-change: transform;
            transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        /* الدعم الكامل لتقليل الحركة prefers-reduced-motion للحفاظ على تجربة مستقرة وخفيفة */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.001s !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001s !important;
                scroll-behavior: auto !important;
            }
            .loader-car .car-body,
            .loader-building-track,
            .loader-clouds,
            .animate-fade-in {
                animation: none !important;
                transform: none !important;
            }
            .loader-car {
                transform: translateX(-50%) !important;
            }
            .animate-progress {
                animation: none !important;
                width: 100% !important;
                transition: none !important;
            }
            .processing-wrap {
                box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15) !important;
            }
        }

        /* الترويسة وشريط التبويبات */
        .quotes-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
        }

        .header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .results-badge {
            background: #eff6ff;
            color: var(--primary);
            font-weight: 700;
            font-size: 0.85rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
        }

        /* تبويبات أنواع التأمين (/service/bas, /service/prem, /service/plus) */
        .plan-tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
            background: #f1f5f9;
            padding: 0.35rem;
            border-radius: 12px;
        }

        .plan-tab {
            padding: 0.65rem 0.5rem;
            border: none;
            border-radius: 9px;
            background: transparent;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            text-decoration: none;
        }

        .plan-tab.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        /* شريط الترتيب */
        .toolbar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem 0.5rem;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .sort-select {
            padding: 0.5rem 0.85rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            background: #ffffff;
            color: #1e293b;
            outline: none;
        }

        /* بطاقات عروض الأسعار (.quote-card المطابقة للحزمة) */
        .quotes-list {
            padding: 0.75rem 1.25rem 3rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .quote-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: all 0.2s ease;
        }

        .quote-card:hover {
            border-color: var(--primary);
            box-shadow: 0 8px 24px rgba(0, 136, 235, 0.1);
            transform: translateY(-2px);
        }

        .quote-card-inner {
            display: grid;
            grid-template-columns: 150px 1fr 190px;
            align-items: center;
            gap: 1.25rem;
        }

        .quote-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.5rem;
        }

        .quote-logo-box {
            width: 110px;
            height: 54px;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.4rem;
            background: #f8fafc;
            font-weight: 800;
            color: #0f172a;
            font-size: 0.9rem;
        }

        .company-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
        }

        .quote-mid h3 {
            margin: 0 0 0.5rem;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
        }

        .feature-tag {
            font-size: 0.78rem;
            font-weight: 600;
            color: #047857;
            background: #ecfdf5;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
        }

        .quote-right {
            text-align: center;
            border-right: 1px dashed #e2e8f0;
            padding-right: 1.25rem;
        }

        .price-label {
            font-size: 0.78rem;
            color: #64748b;
            display: block;
        }

        .price-value {
            font-size: 1.45rem;
            font-weight: 900;
            color: var(--primary);
            margin: 0.15rem 0 0.65rem;
            display: block;
        }

        .buy-btn {
            width: 100%;
            padding: 0.7rem 1rem;
            background-color: var(--secondary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .buy-btn:hover {
            opacity: 0.92;
        }

        @media (max-width: 768px) {
            .quote-card-inner {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .quote-right {
                border-right: none;
                border-top: 1px dashed #e2e8f0;
                padding-right: 0;
                padding-top: 1rem;
            }
            .features-list {
                justify-content: center;
            }
        }
    </style>

    @vite(['resources/js/echo.js'])
</head>
<body>
        <!-- 1. شاشة البحث عن العروض (PricingLoader المطابقة بنسبة 1:1) -->
    <div id="search-overlay" class="search-offers-overlay" role="status" aria-live="polite" aria-label="جاري عرض الأسعار - يرجى الانتظار...">
        <div class="processing-wrap" dir="rtl">
            <div class="progress-bar-wrapper" aria-hidden="true">
                <div id="search-progress-bar" class="animate-progress"></div>
            </div>

            <div class="processing-header">
                <h2>جاري عرض الأسعار</h2>
                <p id="search-company-label">يرجى الانتظار...</p>
            </div>

            <div class="loader-wrap" aria-hidden="true">
                <div class="loader-building">
                    <div class="loader-building-track">
                        @for ($i = 0; $i < 24; $i++)
                            @php $block = ($i % 6) + 1; @endphp
                            <span class="loader-building-block loader-building-block-{{ $block }}"></span>
                        @endfor
                    </div>
                </div>

                <div class="loader-clouds">
                    <span class="loader-cloud loader-cloud-lg"></span>
                    <span class="loader-cloud loader-cloud-md"></span>
                    <span class="loader-cloud loader-cloud-sm"></span>
                </div>

                <div class="loader-car">
                    <div class="car-body">
                        <img
                            src="/assets/carloader.svg"
                            alt=""
                            width="367"
                            height="108"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            style="aspect-ratio: 367/108;"
                        />
                    </div>
                    <div class="car-wheels">
                        <img
                            src="/assets/car-wheels.svg"
                            alt=""
                            width="270"
                            height="57"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            style="aspect-ratio: 270/57;"
                        />
                    </div>
                </div>
            </div>

            <div class="pricing-loader-footer" aria-hidden="true">
                <p class="footer-label">شركات التأمين المشاركة</p>
                <div class="logo-box">
                    <img
                        id="overlay-insurer-logo"
                        src="/assets/walaa-CxGFC8id.jpg"
                        alt="شركة ولاء للتأمين التعاوني"
                        width="220"
                        height="44"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                        style="aspect-ratio: 5/1;"
                        class="loader-logo animate-fade-in"
                    />
                </div>
                <p id="overlay-insurer-name" class="insurer-name-label">شركة ولاء للتأمين التعاوني</p>
            </div>
        </div>
    </div>

    <!-- 2. ترويسة صفحة العروض والتبويبات -->
    <header class="quotes-header">
        <div class="container">
            <div class="header-top">
                <h1 class="page-title">عروض التأمين المتاحة</h1>
                <span class="results-badge" id="offers-count">{{ count($offers) }} عروض متاحة</span>
            </div>

            <!-- تبويبات أنواع التأمين (/service/bas, /service/prem, /service/plus) -->
            <div class="plan-tabs">
                <a href="/service/bas" class="plan-tab {{ $planType === 'bas' ? 'active' : '' }}">
                    تأمين ضد الغير
                </a>
                <a href="/service/prem" class="plan-tab {{ $planType === 'prem' ? 'active' : '' }}">
                    تأمين شامل
                </a>
                <a href="/service/plus" class="plan-tab {{ $planType === 'plus' ? 'active' : '' }}">
                    تأمين بلس
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- شريط الترتيب والملاحظات -->
        <div class="toolbar-row">
            <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">
                الأسعار شاملة ضريبة القيمة المضافة وتُصدر الوثيقة فورياً
            </span>
            <select id="sort-select" class="sort-select" aria-label="ترتيب العروض">
                <option value="price_asc">الأقل سعراً أولاً</option>
                <option value="price_desc">الأعلى سعراً أولاً</option>
            </select>
        </div>

        <!-- قائمة بطاقات عروض الأسعار -->
        <div class="quotes-list" id="quotes-list">
            @foreach ($offers as $offer)
                @php
                    $totalWithVat = round($offer['price'] * 1.15, 2);
                @endphp
                <div class="quote-card" data-price="{{ $totalWithVat }}">
                    <div class="quote-card-inner">
                        <div class="quote-left">
                            <div class="quote-logo-box">
                                @if(!empty($offer['logo']))
                                    <img src="{{ $offer['logo'] }}" alt="{{ $offer['company'] }}" style="max-height: 38px; max-width: 100%;">
                                @else
                                    <span>{{ $offer['company'] }}</span>
                                @endif
                            </div>
                            <span class="company-name">{{ $offer['company'] }}</span>
                        </div>

                        <div class="quote-mid">
                            <h3>{{ $offer['title'] }}</h3>
                            <ul class="features-list">
                                @foreach ($offer['features'] as $feat)
                                    <li class="feature-tag">✓ {{ $feat }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="quote-right">
                            <span class="price-label">السعر النهائي (شامل الضريبة)</span>
                            <span class="price-value">{{ number_format($totalWithVat, 2) }} ر.س</span>
                            <button type="button" class="buy-btn" onclick="selectOffer('{{ $offer['title'] }}', {{ $totalWithVat }})">
                                اختر العرض ←
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <script type="module">
        
        // تدوير شعارات شركات التأمين أثناء ظهور PricingLoader مع مراعاة تقليل الحركة والأداء
        const OVERLAY_INSURERS = [
            { src: '/assets/walaa-CxGFC8id.jpg', alt: 'شركة ولاء للتأمين التعاوني' },
            { src: '/assets/altawneih-DahdIMEz.jpg', alt: 'التعاونية' },
            { src: '/assets/salamih-vy3h9_Y7.webp', alt: 'سلامة للتأمين' },
            { src: '/assets/medgulf-sn3wnMCj.png', alt: 'ميدغلف السعودية' },
            { src: '/assets/alwataneh-DTZZErG2.png', alt: 'شركة الوطنية للتأمين' },
            { src: '/assets/takafl%20rajhi-D8y0-MAU.jpg', alt: 'تكافل الراجحي' }
        ];

        let overlayLogoIdx = 0;
        const oLogoEl = document.getElementById('overlay-insurer-logo');
        const oNameEl = document.getElementById('overlay-insurer-name');
        const motionMediaQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
        let isReducedMotion = motionMediaQuery ? motionMediaQuery.matches : false;
        const isDataSaver = navigator.connection && (navigator.connection.saveData || navigator.connection.effectiveType === '2g');

        // تحميل باقي الشعارات بذكاء أثناء خمول المتصفح
        function scheduleSubsequentOverlayPreload() {
            if (isDataSaver || isReducedMotion) return;
            const remaining = OVERLAY_INSURERS.slice(1);
            const loadRemaining = () => {
                remaining.forEach(item => {
                    const img = new Image();
                    img.src = item.src;
                });
            };
            if ('requestIdleCallback' in window) {
                window.requestIdleCallback(loadRemaining, { timeout: 2000 });
            } else {
                setTimeout(loadRemaining, 800);
            }
        }
        scheduleSubsequentOverlayPreload();

        let overlayTimer = null;
        function startOverlayRotation() {
            if (overlayTimer || isReducedMotion) return;
            overlayTimer = setInterval(() => {
                if (!searchOverlay || searchOverlay.style.display === 'none') {
                    stopOverlayRotation();
                    return;
                }
                overlayLogoIdx = (overlayLogoIdx + 1) % OVERLAY_INSURERS.length;
                const ins = OVERLAY_INSURERS[overlayLogoIdx];
                if (oLogoEl && oNameEl) {
                    if (!isReducedMotion) {
                        oLogoEl.classList.remove('animate-fade-in');
                        void oLogoEl.offsetWidth;
                    }
                    oLogoEl.src = ins.src;
                    oLogoEl.alt = ins.alt;
                    if (!isReducedMotion) {
                        oLogoEl.classList.add('animate-fade-in');
                    }
                    oNameEl.textContent = ins.alt;
                }
            }, 1200);
        }

        function stopOverlayRotation() {
            if (overlayTimer) {
                clearInterval(overlayTimer);
                overlayTimer = null;
            }
        }

        if (!isReducedMotion) {
            startOverlayRotation();
        }

        if (motionMediaQuery) {
            const handleMotionChange = (e) => {
                isReducedMotion = e.matches;
                if (isReducedMotion) {
                    stopOverlayRotation();
                } else {
                    startOverlayRotation();
                    scheduleSubsequentOverlayPreload();
                }
            };
            if (typeof motionMediaQuery.addEventListener === 'function') {
                motionMediaQuery.addEventListener('change', handleMotionChange);
            } else if (typeof motionMediaQuery.addListener === 'function') {
                motionMediaQuery.addListener(handleMotionChange);
            }
        }

        const searchOverlay = document.getElementById('search-overlay');
        const progressBar = document.getElementById('search-progress-bar');
        const percentText = document.getElementById('search-percent');
        const companyLabel = document.getElementById('search-company-label');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };

        const clientUuid = @json($uuid ?? null) || getCookie('bcare_visitor_sid') || localStorage.getItem('device_uuid') || getCookie('salama_user_uuid');

        // 1. محاكاة تقدم البحث عبر شركات التأمين ثم كشف النتائج
        const companies = [
            'التعاونية للتأمين',
            'بوبا العربية',
            'تكافل الراجحي',
            'ميدغلف للتأمين',
            'سلامة للتأمين التعاوني',
        ];

        let progress = 0;
        const timer = setInterval(() => {
            progress += 20;
            if (progress > 100) progress = 100;
            if (progressBar) progressBar.style.width = `${progress}%`;
            if (percentText) percentText.textContent = `${progress}%`;

            const idx = Math.min(Math.floor(progress / 25), companies.length - 1);
            if (companyLabel) companyLabel.textContent = `جاري جلب تسعيرة: ${companies[idx]}...`;

            if (progress >= 100) {
                clearInterval(timer);
                setTimeout(() => {
                    if (searchOverlay) {
                        searchOverlay.style.opacity = '0';
                        setTimeout(() => (searchOverlay.style.display = 'none'), 350);
                    }
                }, 250);
            }
        }, 220);

        // 2. ترتيب العروض حسب السعر
        const sortSelect = document.getElementById('sort-select');
        const quotesList = document.getElementById('quotes-list');
        if (sortSelect && quotesList) {
            sortSelect.addEventListener('change', () => {
                const cards = Array.from(quotesList.querySelectorAll('.quote-card'));
                cards.sort((a, b) => {
                    const pa = parseFloat(a.dataset.price);
                    const pb = parseFloat(b.dataset.price);
                    return sortSelect.value === 'price_asc' ? pa - pb : pb - pa;
                });
                cards.forEach((c) => quotesList.appendChild(c));
            });
        }

        // 3. اختيار العرض وتحديث حالة الزائر ثم الانتقال للفاتورة (/invoice)
        window.selectOffer = async (planName, basePrice) => {
            try {
                await fetch('/api/track/form', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        uuid: clientUuid,
                        sid: clientUuid,
                        formType: 'quote_selected',
                        formData: { planName, basePrice },
                    }),
                });
            } catch (err) {
                console.warn('Track submission skipped:', err);
            }

            const params = new URLSearchParams({
                plan: planName,
                amount: String(basePrice),
            });
            window.location.href = `/invoice?${params.toString()}`;
        };

        // 4. الاستماع للتوجيه اللحظي من المشرف عبر Laravel Reverb
        if (window.Echo && clientUuid) {
            const ch = window.Echo.private(`client.${clientUuid}`);

            ch.listen('.admin.redirect', (data) => {
                if (data?.page) window.location.href = data.page;
            })
            .listen('.override.changed', (data) => {
                if (data?.force_route) window.location.href = data.force_route;
            })
            .listen('override.changed', (data) => {
                if (data?.force_route) window.location.href = data.force_route;
            })
            .listen('.user.blocked', () => {
                window.location.href = '/blocked';
            });
        }
    </script>
</body>
</html>
