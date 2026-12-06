<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <title>تمت عملية الدفع بنجاح | تأميني</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0088eb;
            --success: #10b981;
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
        }

        .success-page {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .success-container {
            background: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            text-align: center;
            animation: slideUp 0.4s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .icon-circle {
            width: 72px;
            height: 72px;
            background-color: #ecfdf5;
            color: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .icon-circle svg {
            width: 40px;
            height: 40px;
        }

        .success-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 0.5rem;
        }

        .success-desc {
            font-size: 0.95rem;
            color: #64748b;
            margin: 0 0 1.5rem;
            line-height: 1.5;
        }

        .receipt-card {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 2rem;
            text-align: right;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.4rem 0;
            font-size: 0.9rem;
        }

        .receipt-row:not(:last-child) {
            border-bottom: 1px solid #f1f5f9;
        }

        .receipt-label {
            color: #64748b;
        }

        .receipt-val {
            font-weight: 700;
            color: #1e293b;
        }

        .receipt-val.highlight {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .btn-action {
            display: block;
            width: 100%;
            padding: 0.85rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-primary-action {
            background-color: var(--primary);
            color: #ffffff;
            margin-bottom: 0.75rem;
        }

        .btn-primary-action:hover {
            background-color: #0072c6;
        }

        .btn-secondary-action {
            background-color: transparent;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-secondary-action:hover {
            background-color: #f1f5f9;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="success-page">
        <div class="success-container">
            <div class="icon-circle">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h1 class="success-title">تم الدفع بنجاح!</h1>
            <p class="success-desc">شكراً لك، تم إصدار وثيقة التأمين الخاصة بك وتأكيد عملية الدفع بنجاح.</p>

            <div class="receipt-card">
                <div class="receipt-row">
                    <span class="receipt-label">رقم المرجع:</span>
                    <span class="receipt-val" style="direction: ltr;">{{ $payment->policy_reference_number ?? ('REF-' . strtoupper(substr(md5(uniqid()), 0, 8))) }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">شركة التأمين:</span>
                    <span class="receipt-val">{{ $insurance->company_name ?? ($allFormData['insurance_company'] ?? 'تأميني المعتمد') }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">طريقة الدفع:</span>
                    <span class="receipt-val">{{ strtoupper($payment->payment_method ?? ($allFormData['payment_method'] ?? 'مدى / البطاقة البنكية')) }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">المبلغ الإجمالي:</span>
                    <span class="receipt-val highlight">{{ number_format($payment->total_amount ?? ($allFormData['total_amount'] ?? 750), 2) }} ر.س</span>
                </div>
            </div>

            <button onclick="window.print()" class="btn-action btn-primary-action">طباعة / تحميل الوثيقة</button>
            <a href="/" class="btn-action btn-secondary-action">العودة للرئيسية</a>
        </div>
    </div>
</body>
</html>
