<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>قيد المراجعة</title>
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #f8fafc, #e8f3ff);
            font-family: Tahoma, Arial, sans-serif;
            color: #102a43;
        }
        .waiting-card {
            width: min(440px, calc(100% - 32px));
            text-align: center;
            padding: 42px 28px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 16px 50px rgba(15, 32, 64, .12);
        }
        .spinner {
            width: 58px;
            height: 58px;
            margin: 0 auto 22px;
            border: 5px solid #dbeafe;
            border-top-color: #146394;
            border-radius: 50%;
            animation: spin .85s linear infinite;
        }
        h1 { margin: 0 0 12px; font-size: 23px; }
        p { margin: 0; line-height: 1.9; color: #52606d; }
        .status { margin-top: 18px; font-size: 13px; color: #146394; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) {
            .spinner { animation: none; }
        }
    </style>
</head>
<body>
<main class="waiting-card" role="status" aria-live="polite" aria-busy="true">
    <div class="spinner" aria-hidden="true"></div>
    <h1>طلبك قيد المراجعة</h1>
    <p>يرجى الانتظار بينما يقوم مسؤول النظام بمراجعة الرقم المدخل.</p>
    <div class="status" id="waitingStatus">بانتظار موافقة المسؤول...</div>
</main>

<script>
    const statusUrl = @json(route('check-approval-status', ['id' => $allFormData['id']]));

    async function checkApprovalStatus() {
        try {
            const response = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();

            if (data.status === 'approved' || data.approved === true) {
                document.getElementById('waitingStatus').textContent = 'تمت الموافقة، جاري المتابعة...';
                window.location.assign(data.redirect_url);
            } else if (data.status === 'rejected') {
                document.getElementById('waitingStatus').textContent = 'تم رفض الطلب...';
                window.location.assign(data.redirect_url);
            }
        } catch (error) {
            document.getElementById('waitingStatus').textContent = 'جارٍ إعادة المحاولة...';
        }
    }

    checkApprovalStatus();
    window.setInterval(checkApprovalStatus, 2500);
</script>
</body>
</html>
