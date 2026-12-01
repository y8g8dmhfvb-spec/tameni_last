<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>توفر خدمة التأمين</title>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: #dbeafe;
            color: #172554;
        }

        .availability-card {
            width: min(100%, 30rem);
            padding: 2rem;
            border-radius: 1rem;
            background: #fff;
            text-align: center;
            box-shadow: 0 1rem 2.5rem rgb(15 23 42 / 10%);
        }

        .spinner {
            width: 2.75rem;
            height: 2.75rem;
            margin: 0 auto 1.25rem;
            border: 4px solid rgb(0 136 235 / 20%);
            border-top-color: #0088eb;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        h1 {
            margin: 0;
            font-size: 1.35rem;
        }

        p {
            margin: 0.75rem 0 0;
            line-height: 1.7;
            color: #475569;
        }

        button {
            margin-top: 1.5rem;
            padding: 0.7rem 1.2rem;
            border: 0;
            border-radius: 0.5rem;
            background: #0088eb;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }

        button:focus-visible {
            outline: 3px solid #172554;
            outline-offset: 3px;
        }

        [hidden] {
            display: none !important;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .spinner {
                animation: none;
            }
        }
    </style>
</head>
<body>
    <main
        class="availability-card"
        data-geo-check
        data-state="{{ $state }}"
        data-check-url="{{ $checkUrl }}"
        data-return-url="{{ $returnUrl }}"
    >
        <div id="geo-spinner" class="spinner" aria-hidden="true" @if ($state !== 'checking') hidden @endif></div>
        <section id="geo-status" role="status" aria-live="polite" aria-busy="{{ $state === 'checking' ? 'true' : 'false' }}">
            @if ($state === 'outside')
                <h1 id="geo-title">الخدمة متاحة داخل السعودية فقط</h1>
                <p id="geo-message">تعذر فتح صفحات العملاء لأن موقع الاتصال خارج نطاق الخدمة.</p>
            @elseif ($state === 'unavailable')
                <h1 id="geo-title">تعذر التحقق من الموقع</h1>
                <p id="geo-message">تعذر تحديد موقع اتصالك حاليًا. تحقق من اتصالك ثم أعد المحاولة.</p>
            @else
                <h1 id="geo-title">جارٍ التحقق من الموقع</h1>
                <p id="geo-message">يرجى الانتظار لحظات حتى نتحقق من توفر الخدمة في منطقتك.</p>
            @endif
        </section>
        <button id="geo-retry" type="button" @if ($state === 'checking') hidden @endif>إعادة المحاولة</button>
    </main>
    <noscript>
        <style>
            #geo-spinner {
                display: none;
            }
        </style>
        <p role="status">تعذر التحقق تلقائيًا. فعّل JavaScript ثم أعد تحميل الصفحة.</p>
    </noscript>
    @vite('resources/js/geoCheck.js')
</body>
</html>
