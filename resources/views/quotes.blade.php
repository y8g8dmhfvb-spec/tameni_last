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

        /* شاشة البحث عن العروض (.comp-loader المطابقة للحزمة) */
        .search-offers-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(219, 234, 254, 0.85);
            backdrop-filter: blur(4px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 50;
            padding: 1.5rem;
            text-align: center;
            transition: opacity 0.35s ease;
        }

        .search-box-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2.25rem 2rem;
            max-width: 440px;
            width: 100%;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.1);
        }

        .spinner-ring {
            width: 3.25rem;
            height: 3.25rem;
            margin: 0 auto 1.25rem;
            border-radius: 9999px;
            border: 3px solid #e2e8f0;
            border-bottom-color: var(--primary);
            animation: spin 0.9s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin: 1.25rem 0 0.75rem;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width 0.25s ease;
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
    <!-- 1. شاشة البحث عن العروض (تظهر عند التحميل أو تبديل الباقة) -->
    <div id="search-overlay" class="search-offers-overlay" role="status" aria-live="polite">
        <div class="search-box-card">
            <div class="spinner-ring" aria-hidden="true"></div>
            <h2 style="margin: 0 0 0.4rem; font-size: 1.25rem; font-weight: 800; color: #0f172a;">
                جاري البحث عن أفضل العروض...
            </h2>
            <p id="search-company-label" style="margin: 0; font-size: 0.9rem; color: #64748b;">
                يتم مقارنة الأسعار الفورية من شركات التأمين المعتمدة
            </p>
            <div class="progress-track">
                <div id="search-progress-bar" class="progress-fill"></div>
            </div>
            <span id="search-percent" style="font-size: 0.8rem; font-weight: 700; color: var(--primary);">0%</span>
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
