<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="HandheldFriendly" content="true">
    <meta name="MobileOptimized" content="width">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="تأمين السيارات">
    <meta name="theme-color" content="#0a1628">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Cache-control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex, notranslate, max-snippet:0, max-image-preview:none">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'تأمين السيارات أونلاين | تأمينى') }}</title>
    <meta name="author" content="تامين">
    <meta property="og:site_name" content="تامين سيارات">
    <meta name="description" content="أول منصة لتأمين السيارات في السعودية - قارن واشترِ وثيقتك فورياً">
    <meta property="og:title" content="تأمين السيارات أونلاين">
    <meta property="og:description" content="أول منصة لتأمين السيارات في السعودية - قارن واشترِ وثيقتك فورياً">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_AR">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="تأمين السيارات أونلاين">
    <meta name="twitter:description" content="أول منصة لتأمين السيارات في السعودية - قارن واشترِ وثيقتك فورياً">

    <!-- الخطوط العربية المستضافة محلياً -->
    <link rel="preload" href="{{ asset('fonts/cairo-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/readex-pro-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>

    <!-- الأيقونات وملف PWA -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/logo-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/logo-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/logo-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/logo-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/logo-180x180.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <!-- تنسيق شاشة الإقلاع الفورية (Boot Loader) -->
    <style>
        html:has(.app-boot-loader),
        body:has(.app-boot-loader) {
            overflow: hidden !important;
            overscroll-behavior: none;
        }
        .app-boot-loader {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(219, 234, 254, 0.5);
        }
        .app-boot-loader__inner { text-align: center; }
        .app-boot-loader__spacer { margin-bottom: 1.5rem; }
        .app-boot-loader__spinner-wrap { margin-bottom: 1rem; }
        .app-boot-loader__spinner {
            width: 3rem;
            height: 3rem;
            margin: 0 auto;
            border-radius: 9999px;
            border-bottom: 2px solid #0088eb;
            animation: app-boot-spin 1s linear infinite;
        }
        @keyframes app-boot-spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) {
            .app-boot-loader__spinner { animation: none; }
        }
    </style>

    <!-- تمرير إعدادات البيئة من Laravel إلى الواجهة بأمان -->
    <script>
        window.VITE_API_BASE = @json(rtrim(config('app.url'), '/'));
        window.VITE_RECAPTCHA_SITE_KEY = @json(config('services.recaptcha.site_key', env('RECAPTCHA_V3_SITE_KEY', '')));

        // تحويل حدث unload إلى pagehide تلقائياً للتوافق مع المتصفحات الحديثة
        (function () {
            var origProtoAdd = EventTarget.prototype.addEventListener;
            EventTarget.prototype.addEventListener = function (type, listener, options) {
                if (type === "unload") return origProtoAdd.call(this, "pagehide", listener, options);
                return origProtoAdd.apply(this, arguments);
            };
            var origAdd = window.addEventListener;
            window.addEventListener = function (type, listener, options) {
                if (type === "unload") return origAdd.call(window, "pagehide", listener, options);
                return origAdd.apply(this, arguments);
            };
        })();
    </script>

    <!-- تحميل حزم Vite (CSS + JS) -->
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/main.jsx'])
    @include('partials.recaptcha-v3')
</head>
<body>
    <div id="root">
        <!-- شاشة الإقلاع الأولية: تختفي تلقائياً بمجرد تركيب React -->
        <div class="app-boot-loader" role="status" aria-live="polite" aria-busy="true" aria-label="جاري التحميل، يرجى الانتظار">
            <div class="app-boot-loader__inner">
                <div class="app-boot-loader__spacer"></div>
                <div class="app-boot-loader__spinner-wrap">
                    <div class="app-boot-loader__spinner" aria-hidden="true"></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
