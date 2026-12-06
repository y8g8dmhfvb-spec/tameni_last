<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>جاري البحث عن عروض الأسعار | تأميني</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0088eb;
            --secondary: #1db97d;
            --bg-tint: rgba(219, 234, 254, 0.5);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-tint);
            color: #1e293b;
            overflow: hidden;
        }

        .searching-page {
            position: fixed;
            inset: 0;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .searching-card {
            background: #ffffff;
            width: 100%;
            max-width: 460px;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.09);
            text-align: center;
        }

        .spinner-ring {
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto 1.25rem;
            border-radius: 9999px;
            border: 3px solid #e2e8f0;
            border-bottom-color: var(--primary);
            animation: spin 0.9s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .searching-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 0.4rem;
        }

        .searching-subtitle {
            font-size: 0.92rem;
            color: #64748b;
            margin: 0 0 1.5rem;
            line-height: 1.5;
        }

        .progress-wrapper {
            margin-bottom: 1.25rem;
        }

        .progress-track {
            width: 100%;
            height: 10px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .progress-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .company-status {
            color: #475569;
        }

        .percent-label {
            color: var(--primary);
        }

        .companies-checklist {
            list-style: none;
            padding: 0.85rem 1rem;
            margin: 1.25rem 0 0;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            text-align: right;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .companies-checklist li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #64748b;
            transition: color 0.2s;
        }

        .companies-checklist li.done {
            color: #059669;
            font-weight: 700;
        }
    </style>

    @vite(['resources/js/echo.js'])
</head>
<body>
    <div class="searching-page" dir="rtl" role="status" aria-live="polite" aria-busy="true">
        <div class="searching-card">
            <div class="spinner-ring" aria-hidden="true"></div>

            <h1 class="searching-title">جاري البحث عن أفضل العروض</h1>
            <p class="searching-subtitle">يرجى الانتظار لحظات، نقوم بمقارنة الأسعار الفورية من شركات التأمين المعتمدة</p>

            <div class="progress-wrapper">
                <div class="progress-track">
                    <div id="progress-fill" class="progress-fill"></div>
                </div>
                <div class="progress-meta">
                    <span id="company-status" class="company-status">جاري تهيئة الطلب...</span>
                    <span id="percent-label" class="percent-label">0%</span>
                </div>
            </div>

            <ul class="companies-checklist" id="companies-list">
                <li data-step="20"><span>التعاونية للتأمين</span><span class="badge">⏳</span></li>
                <li data-step="40"><span>تكافل الراجحي</span><span class="badge">⏳</span></li>
                <li data-step="60"><span>ميدغلف للتأمين</span><span class="badge">⏳</span></li>
                <li data-step="80"><span>سلامة للتأمين التعاوني</span><span class="badge">⏳</span></li>
                <li data-step="100"><span>الدرع العربي للتأمين</span><span class="badge">⏳</span></li>
            </ul>
        </div>
    </div>

    <script type="module">
        const progressFill = document.getElementById('progress-fill');
        const companyStatus = document.getElementById('company-status');
        const percentLabel = document.getElementById('percent-label');
        const items = Array.from(document.querySelectorAll('#companies-list li'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const targetUrl = @json($targetUrl ?? '/service/bas');

        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };

        const clientUuid = @json($uuid ?? null) || getCookie('bcare_visitor_sid') || localStorage.getItem('device_uuid') || getCookie('salama_user_uuid');

        // إرسال نبضة تحديث الصفحة الحالية للوحة المشرف
        if (clientUuid) {
            fetch('/api/track/heartbeat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    uuid: clientUuid,
                    page: 'البحث عن عروض الأسعار',
                    status: 'online',
                }),
            }).catch(() => {});
        }

        // محاكاة تقدم جلب العروض من الشركات ثم الانتقال التلقائي لصفحة العروض
        let progress = 0;
        const interval = setInterval(() => {
            progress += 5;
            if (progress > 100) progress = 100;

            if (progressFill) progressFill.style.width = `${progress}%`;
            if (percentLabel) percentLabel.textContent = `${progress}%`;

            const activeItem = items.find((li) => Number(li.dataset.step) >= progress);
            if (activeItem) {
                const name = activeItem.querySelector('span')?.textContent || '';
                if (companyStatus) companyStatus.textContent = `جاري فحص تسعيرة: ${name}...`;
            }

            items.forEach((li) => {
                if (progress >= Number(li.dataset.step) && !li.classList.contains('done')) {
                    li.classList.add('done');
                    const badge = li.querySelector('.badge');
                    if (badge) badge.textContent = '✓ تم';
                }
            });

            if (progress >= 100) {
                clearInterval(interval);
                if (companyStatus) companyStatus.textContent = 'اكتمل البحث! جاري عرض النتائج...';
                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 400);
            }
        }, 150);

        // الاستماع للتوجيه المباشر أو الحظر اللحظي من المشرف عبر Laravel Reverb
        if (window.Echo && clientUuid) {
            const ch = window.Echo.private(`client.${clientUuid}`);

            ch.listen('.admin.redirect', (data) => {
                if (data?.page) {
                    clearInterval(interval);
                    window.location.href = data.page;
                }
            })
            .listen('.override.changed', (data) => {
                if (data?.force_route) {
                    clearInterval(interval);
                    window.location.href = data.force_route;
                }
            })
            .listen('override.changed', (data) => {
                if (data?.force_route) {
                    clearInterval(interval);
                    window.location.href = data.force_route;
                }
            })
            .listen('.user.blocked', () => {
                clearInterval(interval);
                window.location.href = '/blocked';
            });
        }
    </script>
</body>
</html>
