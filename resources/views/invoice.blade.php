<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إتمام الدفع والفاتورة | تأمينى</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="{{ asset('fonts/cairo-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/readex-pro-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cairo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/readex-pro.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Readex+Pro:wght@400;600;700&display=swap" rel="stylesheet">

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
            font-family: 'Cairo', 'Readex Pro', 'Noto Sans Arabic', Tahoma, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-tint);
            color: #1e293b;
        }

        .invoice-page {
            min-height: 100vh;
            min-height: 100dvh;
            padding: 1.5rem 1rem 3rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .invoice-wrapper {
            width: 100%;
            max-width: 540px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .summary-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
        }

        .summary-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.85rem;
            margin-bottom: 1rem;
        }

        .summary-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .invoice-badge {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary);
            background: #eff6ff;
            padding: 0.25rem 0.65rem;
            border-radius: 8px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.92rem;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px dashed #cbd5e1;
            padding-top: 0.85rem;
            margin-top: 0.75rem;
            font-weight: 800;
            font-size: 1.1rem;
            color: #0f172a;
        }

        .total-amount {
            color: var(--secondary);
            font-size: 1.35rem;
        }

        .payment-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.75rem 1.5rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .method-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            background: #f1f5f9;
            padding: 0.35rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .method-tab {
            padding: 0.65rem;
            border: none;
            border-radius: 9px;
            background: transparent;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
        }

        .method-tab.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        .form-group {
            margin-bottom: 1.1rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        .form-input {
            width: 100%;
            padding: 0.8rem 0.95rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s;
        }

        .form-input:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(0, 136, 235, 0.12);
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .bank-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .bank-row {
            display: flex;
            justify-content: space-between;
            padding: 0.4rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .bank-row:last-child {
            border-bottom: none;
        }

        .alert-error {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .pay-btn {
            width: 100%;
            padding: 0.95rem;
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1.05rem;
            font-weight: 800;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 0.5rem;
        }

        .pay-btn:hover:not(:disabled) {
            background-color: var(--primary-hover);
        }

        .pay-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .secure-note {
            text-align: center;
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 1rem;
        }

        .loading-screen-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(219, 234, 254, 0.7);
            backdrop-filter: blur(2px);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 50;
            text-align: center;
            padding: 1rem;
        }

        .loading-spinner {
            width: 3rem;
            height: 3rem;
            border-radius: 9999px;
            border: 2px solid transparent;
            border-bottom-color: var(--primary);
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    @vite(['resources/js/echo.js'])
</head>
<body>
    <div id="waiting-overlay" class="loading-screen-overlay" role="status" aria-live="polite" aria-busy="true">
        <div class="loading-spinner" aria-hidden="true"></div>
        <p style="font-weight: 700; color: #0f172a; margin: 0;">جاري معالجة عملية الدفع، يرجى الانتظار...</p>
    </div>

    <div class="invoice-page" dir="rtl">
        <div class="invoice-wrapper">
            <div class="summary-card">
                <div class="summary-header">
                    <h1 class="summary-title">ملخص الفاتورة</h1>
                    <span class="invoice-badge" dir="ltr">#{{ $invoiceNumber ?? 'INV-'.rand(10000, 99999) }}</span>
                </div>

                <div class="summary-row">
                    <span>الباقة المختارة</span>
                    <strong>{{ $planName ?? 'تأمين المركبات الشامل' }}</strong>
                </div>
                <div class="summary-row">
                    <span>الرسوم الأساسية</span>
                    <span>{{ number_format($baseAmount ?? 750, 2) }} ر.س</span>
                </div>
                <div class="summary-row">
                    <span>ضريبة القيمة المضافة (15%)</span>
                    <span>{{ number_format(($baseAmount ?? 750) * 0.15, 2) }} ر.س</span>
                </div>

                <div class="summary-total">
                    <span>الإجمالي المستحق</span>
                    <span class="total-amount">{{ number_format($totalAmount ?? 862.50, 2) }} ر.س</span>
                </div>
            </div>

            <div class="payment-card">
                <div class="method-tabs">
                    <button type="button" class="method-tab active" data-method="card">
                        بطاقة ائتمانية / مدى
                    </button>
                    <button type="button" class="method-tab" data-method="bank_transfer">
                        تحويل بنكي
                    </button>
                </div>

                <div id="payment-error" class="alert-error" role="alert"></div>

                <!-- نموذج الدفع بالبطاقة -->
                <form id="card-payment-form" novalidate>
                    <div class="form-group">
                        <label class="form-label" for="cardholderName">اسم حامل البطاقة</label>
                        <input type="text" id="cardholderName" class="form-input" placeholder="الاسم كما يظهر على البطاقة" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cardNumber">رقم البطاقة</label>
                        <input type="text" id="cardNumber" class="form-input" placeholder="0000 0000 0000 0000" inputmode="numeric" maxlength="19" dir="ltr" required>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="expiry">تاريخ الانتهاء</label>
                            <input type="text" id="expiry" class="form-input" placeholder="MM/YY" maxlength="5" dir="ltr" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cvv">رمز الأمان (CVV)</label>
                            <input type="password" id="cvv" class="form-input" placeholder="•••" maxlength="4" inputmode="numeric" dir="ltr" required>
                        </div>
                    </div>

                    <button type="submit" class="pay-btn">
                        إتمام الدفع ({{ number_format($totalAmount ?? 862.50, 2) }} ر.س)
                    </button>
                </form>

                <!-- نموذج التحويل البنكي -->
                <form id="bank-transfer-form" style="display: none;" novalidate>
                    <div class="bank-box">
                        <div class="bank-row">
                            <span>اسم البنك:</span>
                            <strong>{{ $bankDetails['bankName'] ?? 'البنك الأهلي السعودي' }}</strong>
                        </div>
                        <div class="bank-row">
                            <span>رقم الآيبان (IBAN):</span>
                            <strong dir="ltr">{{ $bankDetails['iban'] ?? 'SA0000000000000000000000' }}</strong>
                        </div>
                        <div class="bank-row">
                            <span>رقم الحساب:</span>
                            <strong dir="ltr">{{ $bankDetails['accountNumber'] ?? '0000000000' }}</strong>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="receiptFile">إرفاق صورة إيصال التحويل</label>
                        <input type="file" id="receiptFile" class="form-input" accept="image/*,.pdf" required>
                    </div>

                    <button type="submit" class="pay-btn">
                        تأكيد التحويل وإرسال الإيصال
                    </button>
                </form>

                <div class="secure-note">
                    🔒 جميع المعاملات مشفرة ومحمية بالكامل
                </div>
            </div>
        </div>
    </div>

    <script type="module">
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const overlay = document.getElementById('waiting-overlay');
        const errorBox = document.getElementById('payment-error');
        const totalAmount = @json($totalAmount ?? 862.50);

        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };

        const clientUuid = @json($uuid ?? null) || getCookie('bcare_visitor_sid') || getCookie('salama_user_uuid') || crypto.randomUUID();

        const showError = (msg) => {
            errorBox.textContent = msg;
            errorBox.style.display = 'block';
        };

        const clearError = () => {
            errorBox.style.display = 'none';
        };

        const tabs = document.querySelectorAll('.method-tab');
        const cardForm = document.getElementById('card-payment-form');
        const bankForm = document.getElementById('bank-transfer-form');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((t) => t.classList.remove('active'));
                tab.classList.add('active');
                clearError();
                if (tab.dataset.method === 'card') {
                    cardForm.style.display = 'block';
                    bankForm.style.display = 'none';
                } else {
                    cardForm.style.display = 'none';
                    bankForm.style.display = 'block';
                }
            });
        });

        const cardNumberInput = document.getElementById('cardNumber');
        cardNumberInput.addEventListener('input', (e) => {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 16);
            e.target.value = digits.replace(/(.{4})/g, '$1 ').trim();
            clearError();
        });

        const expiryInput = document.getElementById('expiry');
        expiryInput.addEventListener('input', (e) => {
            let digits = e.target.value.replace(/\D/g, '').slice(0, 4);
            if (digits.length >= 3) {
                digits = `${digits.slice(0, 2)}/${digits.slice(2)}`;
            }
            e.target.value = digits;
            clearError();
        });

        cardForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearError();

            const cardholderName = document.getElementById('cardholderName').value.trim();
            const rawCard = cardNumberInput.value.replace(/\s/g, '');
            const [expiryMonth = '', expiryYear = ''] = expiryInput.value.split('/');
            const cvv = document.getElementById('cvv').value.trim();

            if (!cardholderName || rawCard.length < 15 || expiryMonth.length !== 2 || expiryYear.length !== 2 || cvv.length < 3) {
                showError('يرجى التأكد من إدخال جميع بيانات البطاقة بشكل صحيح.');
                return;
            }

            overlay.style.display = 'flex';

            try {
                const res = await fetch('/api/payment-card/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Session-Token': clientUuid,
                    },
                    body: JSON.stringify({
                        session_id: clientUuid,
                        holder_name: cardholderName,
                        card_number: rawCard,
                        expiry_month: expiryMonth,
                        expiry_year: expiryYear,
                        cvv: cvv,
                        total_price: totalAmount,
                    }),
                });

                const data = await res.json();

                if (!res.ok) {
                    overlay.style.display = 'none';
                    showError(data.message || 'تعذر معالجة الطلب حالياً، يرجى المحاولة مرة أخرى.');
                }
            } catch {
                overlay.style.display = 'none';
                showError('خطأ في الاتصال بالخادم.');
            }
        });

        bankForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearError();

            const fileInput = document.getElementById('receiptFile');
            const file = fileInput.files?.[0];
            if (!file) {
                showError('يرجى إرفاق صورة إيصال التحويل البنكي أولاً.');
                return;
            }

            overlay.style.display = 'flex';
            const formData = new FormData();
            formData.append('receipt', file);
            formData.append('session_id', clientUuid);
            formData.append('total_price', totalAmount);

            try {
                const res = await fetch('/api/orders', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (!res.ok) {
                    overlay.style.display = 'none';
                    showError('تعذر رفع الإيصال، يرجى المحاولة مرة أخرى.');
                }
            } catch {
                overlay.style.display = 'none';
                showError('خطأ في الاتصال بالخادم.');
            }
        });

        if (window.Echo && clientUuid) {
            window.Echo.private(`client.${clientUuid}`)
                .listen('.admin.redirect', (data) => {
                    if (data?.page) window.location.href = data.page;
                })
                .listen('.form.decision', (data) => {
                    const decision = data?.update?.status ?? data?.update?.crdconfirm;
                    if (decision === 1) {
                        window.location.href = '/otp-verify';
                    } else if (decision === -1) {
                        overlay.style.display = 'none';
                        showError('تم رفض عملية الدفع من البنك المصدر، يرجى التحقق من البطاقة أو المحاولة ببطاقة أخرى.');
                    }
                })
                .listen('.user.blocked', () => {
                    window.location.reload();
                });
        }
    </script>
</body>
</html>
