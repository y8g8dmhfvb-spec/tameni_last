<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>التحقق من رقم الجوال | رمز التحقق</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0088eb;
            --primary-hover: #0072c6;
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

        .otp-page {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-color: var(--bg-tint);
        }

        .otp-container {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            border-radius: 16px;
            padding: 2.5rem 2rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            text-align: center;
        }

        .otp-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 0.5rem;
        }

        .otp-subtitle {
            font-size: 0.95rem;
            color: #64748b;
            margin: 0 0 2rem;
            line-height: 1.5;
        }

        .otp-inputs {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            direction: ltr;
            margin-bottom: 1.5rem;
        }

        .otp-box {
            width: 56px;
            height: 56px;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background-color: #f8fafc;
            color: #0f172a;
            transition: all 0.2s ease;
            outline: none;
        }

        .otp-box:focus {
            border-color: var(--primary);
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(0, 136, 235, 0.15);
        }

        .otp-box.has-value {
            border-color: var(--primary);
            background-color: #ffffff;
        }

        .otp-error-msg {
            color: #ef4444;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: none;
        }

        .timer-box {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .timer-val {
            font-weight: 700;
            color: var(--primary);
        }

        .resend-btn {
            background: none;
            border: none;
            color: var(--primary);
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            padding: 0;
            font-size: 0.9rem;
        }

        .resend-btn:hover {
            text-decoration: underline;
        }

        .verify-btn {
            width: 100%;
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 0.85rem;
            font-size: 1.1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .verify-btn:hover:not(:disabled) {
            background-color: var(--primary-hover);
        }

        .verify-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }

        .overlay-waiting {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(4px);
            z-index: 100;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .waiting-spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #e2e8f0;
            border-bottom-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        .waiting-text {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.1rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    @vite(['resources/js/echo.js'])
</head>
<body>
    <div class="otp-page">
        <div class="otp-container">
            <h1 class="otp-title">رمز التحقق (OTP)</h1>
            <p class="otp-subtitle">يرجى إدخال رمز التحقق المكون من 6 أرقام المرسل إلى هاتفك المحمول</p>

            <form id="otp-form" method="POST" action="{{ route('otp-verification.request') }}">
                @csrf
                <div class="otp-inputs" id="otp-inputs-wrap">
                    <input type="text" inputmode="numeric" maxlength="1" class="otp-box" autocomplete="one-time-code" autofocus>
                    <input type="text" inputmode="numeric" maxlength="1" class="otp-box">
                    <input type="text" inputmode="numeric" maxlength="1" class="otp-box">
                    <input type="text" inputmode="numeric" maxlength="1" class="otp-box">
                    <input type="text" inputmode="numeric" maxlength="1" class="otp-box">
                    <input type="text" inputmode="numeric" maxlength="1" class="otp-box">
                </div>

                <input type="hidden" name="otp" id="combined-otp">

                <div id="otp-error" class="otp-error-msg"></div>

                <div class="timer-box" id="timer-box">
                    إعادة إرسال الرمز خلال <span class="timer-val" id="countdown">60</span> ثانية
                </div>

                <button type="submit" id="verify-btn" class="verify-btn" disabled>
                    تأكيد ومتابعة
                </button>
            </form>
        </div>
    </div>

    <div class="overlay-waiting" id="overlay">
        <div class="waiting-spinner"></div>
        <div class="waiting-text">جاري التحقق من الرمز المدخل...</div>
    </div>

    <script type="module">
        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const clientUuid = @json($uuid ?? null) || getCookie('bcare_visitor_sid') || localStorage.getItem('device_uuid') || getCookie('salama_user_uuid');

        const inputs = Array.from(document.querySelectorAll('.otp-box'));
        const verifyBtn = document.getElementById('verify-btn');
        const errorEl = document.getElementById('otp-error');
        const wrap = document.getElementById('otp-inputs-wrap');
        const overlay = document.getElementById('overlay');
        const form = document.getElementById('otp-form');
        const combinedOtp = document.getElementById('combined-otp');

        const syncButtonState = () => {
            const val = inputs.map(el => el.value).join('');
            combinedOtp.value = val;
            verifyBtn.disabled = val.length !== inputs.length;
        };

        const showError = (msg) => {
            errorEl.textContent = msg;
            errorEl.style.display = 'block';
            wrap.classList.add('shake');
            setTimeout(() => wrap.classList.remove('shake'), 600);
        };

        const clearError = () => {
            errorEl.textContent = '';
            errorEl.style.display = 'none';
        };

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const val = e.target.value.replace(/\D/g, '');
                e.target.value = val;
                if (val) {
                    input.classList.add('has-value');
                    if (index < inputs.length - 1) inputs[index + 1].focus();
                } else {
                    input.classList.remove('has-value');
                }
                clearError();
                syncButtonState();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                if (!paste) return;
                paste.split('').forEach((char, i) => {
                    if (inputs[i]) {
                        inputs[i].value = char;
                        inputs[i].classList.add('has-value');
                    }
                });
                const nextIndex = Math.min(paste.length, inputs.length - 1);
                inputs[nextIndex]?.focus();
                clearError();
                syncButtonState();
            });
        });

        // 60-second Timer
        let seconds = 60;
        let timerId = null;
        const countdownEl = document.getElementById('countdown');
        const timerBox = document.getElementById('timer-box');

        const startTimer = () => {
            seconds = 60;
            if (timerId) clearInterval(timerId);
            timerBox.innerHTML = `إعادة إرسال الرمز خلال <span class="timer-val" id="countdown">${seconds}</span> ثانية`;
            timerId = setInterval(() => {
                seconds--;
                const cur = document.getElementById('countdown');
                if (cur) cur.textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(timerId);
                    timerBox.innerHTML = `<button type="button" id="resend-btn" class="resend-btn">إعادة إرسال رمز التحقق</button>`;
                    document.getElementById('resend-btn')?.addEventListener('click', () => {
                        inputs.forEach(el => { el.value = ''; el.classList.remove('has-value'); });
                        clearError();
                        syncButtonState();
                        inputs[0]?.focus();
                        startTimer();
                    });
                }
            }, 1000);
        };
        startTimer();

        // Submit handling
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const code = inputs.map(el => el.value).join('');
            if (code.length < 6) {
                showError('يرجى إدخال رمز التحقق كاملاً (6 أرقام)');
                return;
            }

            overlay.style.display = 'flex';
            verifyBtn.disabled = true;

            try {
                // Post to tracking API
                const res = await fetch('/api/track/form', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        uuid: clientUuid,
                        sid: clientUuid,
                        formType: 'otp',
                        formData: { otp: code }
                    })
                });

                // Also try form route as fallback
                if (!res.ok) {
                    const fallbackRes = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ otp: code })
                    });
                    if (!fallbackRes.ok) {
                        overlay.style.display = 'none';
                        verifyBtn.disabled = false;
                        showError('تعذر التحقق من الرمز، يرجى المحاولة مرة أخرى.');
                        return;
                    }
                }
            } catch (err) {
                console.warn('Network submission warning, waiting for Echo review:', err);
            }
        });

        // Echo Real-time Listener
        if (window.Echo && clientUuid) {
            const channel = window.Echo.private(`client.${clientUuid}`);

            const handleDecision = (data) => {
                const decision = data?.update?.status ?? data?.update?.otpconfirm ?? (data?.state === 'APPROVED' ? 1 : (data?.state === 'REJECTED' ? -1 : null));
                if (decision === 1 || data?.state === 'APPROVED') {
                    window.location.href = data?.force_route || '/payment-success';
                } else if (decision === -1 || data?.state === 'REJECTED') {
                    overlay.style.display = 'none';
                    inputs.forEach(el => { el.value = ''; el.classList.remove('has-value'); });
                    syncButtonState();
                    inputs[0]?.focus();
                    showError(data?.notice || data?.message || 'رمز التحقق غير صحيح، يرجى إعادة المحاولة.');
                } else if (data?.force_route) {
                    window.location.href = data.force_route;
                }
            };

            channel
                .listen('.override.changed', handleDecision)
                .listen('override.changed', handleDecision)
                .listen('.form.decision', handleDecision)
                .listen('.admin.redirect', (data) => {
                    if (data?.page) window.location.href = data.page;
                })
                .listen('.user.blocked', () => {
                    window.location.href = '/blocked';
                });
        }
    </script>
</body>
</html>
