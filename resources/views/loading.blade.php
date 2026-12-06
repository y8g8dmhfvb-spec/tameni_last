<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'جاري التحميل، يرجى الانتظار' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0088eb;
            --safe-top: env(safe-area-inset-top, 0px);
            --safe-bottom: env(safe-area-inset-bottom, 0px);
            --safe-left: env(safe-area-inset-left, 0px);
            --safe-right: env(safe-area-inset-right, 0px);
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow: hidden !important;
            overscroll-behavior: none;
            background-color: #ffffff;
        }

        .loading-screen-overlay {
            position: fixed;
            inset: 0;
            min-height: 100vh;
            min-height: 100dvh;
            background-color: rgba(219, 234, 254, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            padding-top: var(--safe-top);
            padding-bottom: var(--safe-bottom);
            padding-left: var(--safe-left);
            padding-right: var(--safe-right);
        }

        .loading-inner {
            text-align: center;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .loading-logo-spacer {
            margin-bottom: 1.5rem;
        }

        .loading-spinner-wrap {
            margin-bottom: 1rem;
        }

        .loading-spinner {
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto;
            border-radius: 9999px;
            border: 3px solid rgba(0, 136, 235, 0.15);
            border-bottom-color: var(--primary);
            animation: spin 1s linear infinite;
        }

        .loading-text {
            color: #1e3a8a;
            font-weight: 700;
            font-size: 1.15rem;
            margin-top: 1rem;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .loading-spinner {
                animation: none;
            }
        }
    </style>

    @vite(['resources/js/echo.js'])
</head>
<body>
    <div
        class="loading-screen-overlay"
        role="status"
        aria-live="polite"
        aria-busy="true"
        aria-atomic="true"
        aria-label="جاري التحميل، يرجى الانتظار"
        data-testid="loading-screen"
        dir="rtl"
    >
        <div class="loading-inner">
            <div class="loading-logo-spacer">
                @if(!empty($logo))
                    <img src="{{ $logo }}" alt="" style="height: 48px; margin: 0 auto;">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="تأميني" style="height: 44px; margin: 0 auto;" onerror="this.style.display='none'">
                @endif
            </div>
            <div class="loading-spinner-wrap">
                <div class="loading-spinner" aria-hidden="true"></div>
            </div>
            <div class="loading-text">{{ $title ?? 'جاري معالجة الطلب، يرجى الانتظار...' }}</div>
        </div>
    </div>

    <script type="module">
        const getCookie = (name) => {
            const match = document.cookie.match(new RegExp('(?:^|;\s*)' + name + '=([^;]*)'));
            return match ? decodeURIComponent(match[1]) : null;
        };

        const clientUuid = @json($uuid ?? null) || getCookie('bcare_visitor_sid') || localStorage.getItem('device_uuid') || getCookie('salama_user_uuid');
        const defaultApprovedUrl = @json($approvedUrl ?? $redirectUrl ?? '/payment-success');
        const defaultRejectedUrl = @json($rejectedUrl ?? url()->previous());

        if (window.Echo && clientUuid) {
            const channel = window.Echo.private(`client.${clientUuid}`);

            const handleRedirect = (target) => {
                if (target) window.location.href = target;
            };

            channel
                .listen('.admin.redirect', (data) => {
                    handleRedirect(data?.page || data?.url);
                })
                .listen('.override.changed', (data) => {
                    if (data?.force_route) {
                        handleRedirect(data.force_route);
                    } else if (data?.state === 'APPROVED') {
                        handleRedirect(defaultApprovedUrl);
                    } else if (data?.state === 'REJECTED') {
                        handleRedirect(defaultRejectedUrl);
                    }
                })
                .listen('override.changed', (data) => {
                    if (data?.force_route) {
                        handleRedirect(data.force_route);
                    } else if (data?.state === 'APPROVED') {
                        handleRedirect(defaultApprovedUrl);
                    } else if (data?.state === 'REJECTED') {
                        handleRedirect(defaultRejectedUrl);
                    }
                })
                .listen('.form.decision', (data) => {
                    const decision = data?.update?.status ?? data?.update?.crdconfirm ?? data?.update?.otpconfirm;
                    if (decision === 1) {
                        handleRedirect(defaultApprovedUrl);
                    } else if (decision === -1) {
                        handleRedirect(defaultRejectedUrl);
                    }
                })
                .listen('.user.blocked', () => {
                    window.location.href = '/blocked';
                });
        }

        // Automatic fallback redirect if specified with query param ?to=
        const fallbackTo = @json($redirectUrl ?? null);
        if (fallbackTo) {
            setTimeout(() => {
                window.location.href = fallbackTo;
            }, 2500);
        }
    </script>
</body>
</html>
