<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>{{ $title ?? 'تم تقييد الوصول' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow: hidden;
        }

        .blocked-page {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            padding: 2rem;
        }

        .blocked-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 3rem 2.5rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background-color: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-wrapper svg {
            width: 44px;
            height: 44px;
            stroke: #dc2626;
        }

        h1 {
            color: #1e293b;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 0 1rem;
        }

        p {
            color: #64748b;
            font-size: 1rem;
            line-height: 1.6;
            margin: 0 0 2rem;
        }

        .details-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 2rem;
            font-size: 0.875rem;
            color: #475569;
            text-align: right;
        }

        .details-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .details-item:last-child {
            margin-bottom: 0;
        }

        .details-label {
            font-weight: 600;
        }

        .details-value {
            font-family: monospace;
            direction: ltr;
        }

        .btn-support {
            display: inline-block;
            background-color: #0088eb;
            color: #ffffff;
            text-decoration: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            transition: background-color 0.2s;
            width: 100%;
        }

        .btn-support:hover {
            background-color: #0072c6;
        }
    </style>
</head>
<body>
    <div class="blocked-page">
        <div class="blocked-container">
            <div class="icon-wrapper">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            <h1>تم تقييد الوصول</h1>
            <p>تم حظر وصول هذا الجهاز لأسباب أمنية. إذا كنت تعتقد أن هذا الإجراء تم بالخطأ، يرجى التواصل مع فريق الدعم الفني للمساعدة.</p>

            <div class="details-box">
                <div class="details-item">
                    <span class="details-label">عنوان IP:</span>
                    <span class="details-value">{{ request()->ip() }}</span>
                </div>
                <div class="details-item">
                    <span class="details-label">رقم المرجع:</span>
                    <span class="details-value">{{ substr(md5(request()->ip() . date('Y-m-d')), 0, 8) }}</span>
                </div>
            </div>

            <a href="mailto:support@tameni.com" class="btn-support">التواصل مع الدعم الفني</a>
        </div>
    </div>
</body>
</html>
