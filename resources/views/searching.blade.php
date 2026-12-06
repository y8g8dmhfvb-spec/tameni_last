<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>جاري عرض الأسعار | تأميني</title>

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
            --primary-700: #0060a8;
            --secondary: #1db97d;
            --bg-tint: rgba(219, 234, 254, 0.5);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-tint);
            color: #1e293b;
            overflow: hidden;
            height: 100vh;
            height: 100dvh;
        }

        .pricing-loader-container {
            position: fixed;
            inset: 0;
            min-height: 100vh;
            min-height: 100dvh;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            user-select: none;
            padding: 1rem;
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
        }

        /* شريط التقدم العلوي */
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
            background: linear-gradient(90deg, var(--primary), var(--primary-700));
            border-radius: 9999px;
            animation: progressFill 10s linear forwards;
        }

        /* النصوص العلوية */
        .processing-header {
            text-align: center;
            position: absolute;
            top: 1.5rem;
            width: 100%;
            z-index: 10;
            padding: 0 1rem;
        }

        .processing-header h1 {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--primary-700);
            line-height: 1.3;
        }

        .processing-header p {
            margin-top: 0.35rem;
            font-size: 0.92rem;
            color: #64748b;
        }

        /* مشهد الطريق والمباني والغيوم والسيارة */
        .loader-wrap {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .loader-building {
            position: absolute;
            inset: auto 0 0 0;
            height: 125px;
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

        /* الغيوم */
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

        .loader-cloud:before {
            width: 48px;
            height: 48px;
            right: 18px;
        }

        .loader-cloud:after {
            width: 34px;
            height: 34px;
            right: 58px;
        }

        .loader-cloud-lg {
            top: 28px;
            left: 36px;
            transform: scale(1.1);
        }

        .loader-cloud-md {
            top: 64px;
            right: 44px;
            transform: scale(0.82);
            opacity: 0.72;
        }

        .loader-cloud-sm {
            top: 96px;
            left: 180px;
            transform: scale(0.58);
            opacity: 0.65;
        }

        /* السيارة المتحركة والعجلات */
        .loader-car {
            position: absolute;
            bottom: 3.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 350px;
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

        
        /* تحسين استهلاك بطارية الجوال والعتاد الرسومي (GPU Hardware Acceleration) */
        .loader-car .car-body,
        .loader-car .car-wheels,
        .loader-building-track,
        .loader-clouds {
            will-change: transform;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        /* استجابة أحجام الشاشات للسيارة */
        @media (max-width: 640px) {
            .loader-car { width: 250px; }
        }
        @media (max-width: 380px) {
            .loader-car { width: 215px; }
        }
        @media (max-height: 600px) {
            .loader-car { width: 210px; }
        }
        @media (orientation: landscape) and (max-height: 500px) {
            .loader-car { width: 175px; }
        }

        /* تذييل شعارات شركات التأمين */
        .pricing-loader-footer {
            width: 100%;
            padding: 1rem 0.75rem 1.25rem;
            margin-top: 0.5rem;
            text-align: center;
            background: #f8fafc;
            position: relative;
            z-index: 10;
        }

        .pricing-loader-footer p.footer-label {
            margin-bottom: 0.5rem;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
        }

        .logo-box {
            display: flex;
            height: 4rem;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background: #ffffff;
            max-width: 280px;
            margin: 0 auto;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            padding: 0.25rem 1rem;
        }

        .loader-logo {
            height: 2.75rem;
            width: auto;
            max-width: 220px;
            object-fit: contain;
        }

        .animate-fade-in {
            animation: fadeIn 0.35s ease-in-out;
        }

        .insurer-name-label {
            margin-top: 0.45rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
        }

        /* الرسوم المتحركة */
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
    </style>

    @vite(['resources/js/echo.js'])
</head>
<body>
    <div
        class="pricing-loader-container"
        role="status"
        aria-live="polite"
        aria-busy="true"
        aria-label="جاري عرض الأسعار - يرجى الانتظار..."
        data-testid="pricing-loader"
        dir="rtl"
    >
        <div id="pricing-loader" class="loader-fixed">
            <div class="processing-wrap">
                <!-- شريط التقدم العلوي -->
                <div class="progress-bar-wrapper" aria-hidden="true">
                    <div id="loader-progress" class="animate-progress"></div>
                </div>

                <!-- النصوص العلوية -->
                <div class="processing-header">
                    <h1 id="pricing-loader-title">{{ $title ?? 'جاري عرض الأسعار' }}</h1>
                    <p id="pricing-loader-subtitle">{{ $subtitle ?? 'يرجى الانتظار...' }}</p>
                </div>

                <!-- مشهد الطريق والمباني والغيوم والسيارة -->
                <div class="loader-wrap" aria-hidden="true">
                    <div class="loader-building">
                        <div class="loader-building-track">
                            @for ($i = 0; $i < 24; $i++)
                                @php $blockType = ($i % 6) + 1; @endphp
                                <span class="loader-building-block loader-building-block-{{ $blockType }}"></span>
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

                <!-- التذييل وعرض شعارات شركات التأمين -->
                <div class="pricing-loader-footer" aria-hidden="true">
                    <p class="footer-label">شركات التأمين المشاركة</p>
                    <div class="logo-box">
                        <img
                            id="insurer-logo"
                            src="/assets/walaa-CxGFC8id.jpg"
                            alt="شركة ولاء للتأمين التعاوني"
                            width="220"
                            height="44"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            data-testid="pricing-loader-insurer-logo"
                            class="loader-logo animate-fade-in"
                            style="aspect-ratio: 5/1;"
                        />
                    </div>
                    <p
                        id="insurer-name"
                        class="insurer-name-label"
                        data-testid="pricing-loader-insurer-name"
                    >
                        شركة ولاء للتأمين التعاوني
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script type="module">
        const ROTATING_INSURERS = [
            { src: "/assets/walaa-CxGFC8id.jpg", alt: "شركة ولاء للتأمين التعاوني" },
            { src: "/assets/altawneih-DahdIMEz.jpg", alt: "التعاونية" },
            { src: "/assets/salamih-vy3h9_Y7.webp", alt: "سلامة للتأمين" },
            { src: "/assets/medgulf-sn3wnMCj.png", alt: "ميدغلف السعودية" },
            { src: "/assets/alwataneh-DTZZErG2.png", alt: "شركة الوطنية للتأمين" },
            { src: "/assets/takafl%20rajhi-D8y0-MAU.jpg", alt: "تكافل الراجحي" }
        ];

        let logoIndex = 0;
        const logoEl = document.getElementById('insurer-logo');
        const nameEl = document.getElementById('insurer-name');

        // مراقبة إعداد تقليل الحركة ديناميكياً
        const motionMediaQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
        let isReducedMotion = motionMediaQuery ? motionMediaQuery.matches : false;

        // فحص وضع توفير البيانات على شبكات الجوال
        const isDataSaver = navigator.connection && (navigator.connection.saveData || navigator.connection.effectiveType === '2g');

        // تحميل الشعارات المتبقية بذكاء أثناء خمول المتصفح لعدم حجب مسار التصيير الأولي
        function scheduleSubsequentPreload() {
            if (isDataSaver || isReducedMotion) return;
            const remaining = ROTATING_INSURERS.slice(1);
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
        scheduleSubsequentPreload();

        let rotationTimer = null;
        function startRotation() {
            if (rotationTimer || isReducedMotion) return;
            rotationTimer = setInterval(async () => {
                if (!logoEl || !nameEl) return;

                logoIndex = (logoIndex + 1) % ROTATING_INSURERS.length;
                const nextIndex = logoIndex;
                const insurer = ROTATING_INSURERS[nextIndex];
                const nextLogo = new Image();
                nextLogo.src = insurer.src;

                try {
                    await nextLogo.decode();
                } catch {
                    return;
                }

                if (isReducedMotion || !rotationTimer || logoIndex !== nextIndex) return;

                logoEl.classList.remove('animate-fade-in');
                logoEl.src = insurer.src;
                logoEl.alt = insurer.alt;
                nameEl.textContent = insurer.alt;
            }, 1200);
        }

        function stopRotation() {
            if (rotationTimer) {
                clearInterval(rotationTimer);
                rotationTimer = null;
            }
        }

        if (!isReducedMotion) {
            startRotation();
        }

        // الاستجابة الفورية إذا غيّر المستخدم إعداد تقليل الحركة في جهازه
        if (motionMediaQuery) {
            const handleMotionChange = (e) => {
                isReducedMotion = e.matches;
                if (isReducedMotion) {
                    stopRotation();
                } else {
                    startRotation();
                    scheduleSubsequentPreload();
                }
            };
            if (typeof motionMediaQuery.addEventListener === 'function') {
                motionMediaQuery.addEventListener('change', handleMotionChange);
            } else if (typeof motionMediaQuery.addListener === 'function') {
                motionMediaQuery.addListener(handleMotionChange);
            }
        }

        const targetUrl = @json($targetUrl ?? '/service/bas');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };

        const clientUuid = @json($uuid ?? null) || getCookie('bcare_visitor_sid') || localStorage.getItem('device_uuid') || getCookie('salama_user_uuid');

        // نبضة النشاط للمشرف (معالجة آمنة للأخطاء دون التأثير على المؤقت أو Echo)
        function sendHeartbeatSafely() {
            if (!clientUuid) return;
            try {
                const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
                const timeoutId = controller ? setTimeout(() => controller.abort(), 4000) : null;

                fetch('/api/track/heartbeat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        sid: clientUuid,
                        uuid: clientUuid,
                        current_page: '/search-offers',
                        page: 'جاري عرض الأسعار (PricingLoader)',
                        status: 'online',
                        fingerprint_data: {
                            platform: navigator.platform || 'unknown',
                            screen: `${window.innerWidth}x${window.innerHeight}`
                        }
                    }),
                    signal: controller ? controller.signal : undefined
                })
                .then(async (response) => {
                    try {
                        await response.json();
                    } catch (_) {
                        // استجابة غير صالحة لـ JSON لا تؤثر على مسار التطبيق
                    }
                })
                .catch((err) => {
                    // إخفاق نبضة النشاط أو رفض الشبكة لا يوقف تجربة المستخدم أو توجيه الصفحة
                    console.warn('PricingLoader: Heartbeat dispatch failed gracefully:', err?.message || err);
                })
                .finally(() => {
                    if (timeoutId) clearTimeout(timeoutId);
                });
            } catch (err) {
                console.warn('PricingLoader: Non-blocking heartbeat error:', err);
            }
        }

        sendHeartbeatSafely();

        // الانتقال التلقائي بعد 10 ثوانٍ (مدة الـ Loader الكاملة 10000ms)
        const redirectTimer = setTimeout(() => {
            window.location.href = targetUrl;
        }, 10000);

        // الاستماع لأحداث الإشراف عبر Laravel Reverb / Echo
        if (window.Echo && clientUuid) {
            const ch = window.Echo.private(`client.${clientUuid}`);

            ch.listen('.admin.redirect', (data) => {
                if (data?.page) {
                    clearTimeout(redirectTimer);
                    if (rotationTimer) clearInterval(rotationTimer);
                    window.location.href = data.page;
                }
            })
            .listen('.override.changed', (data) => {
                if (data?.force_route) {
                    clearTimeout(redirectTimer);
                    if (rotationTimer) clearInterval(rotationTimer);
                    window.location.href = data.force_route;
                }
            })
            .listen('override.changed', (data) => {
                if (data?.force_route) {
                    clearTimeout(redirectTimer);
                    if (rotationTimer) clearInterval(rotationTimer);
                    window.location.href = data.force_route;
                }
            })
            .listen('.user.blocked', () => {
                clearTimeout(redirectTimer);
                if (rotationTimer) clearInterval(rotationTimer);
                window.location.href = '/blocked';
            });
        }
    </script>
</body>
</html>
