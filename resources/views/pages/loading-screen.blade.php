@php
    $title = isset($title) && is_string($title) ? $title : 'تأمين سيارات';
    $redirectUrl = isset($redirectUrl) && is_string($redirectUrl) ? $redirectUrl : null;
    $redirectDelay = isset($redirectDelay) && is_numeric($redirectDelay)
        ? max(0, (float) $redirectDelay)
        : 2;
@endphp
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title }}</title>
    <script id="__recaptcha_feature_shim">
        (() => {
            const normalizePermission = value =>
                String(value).replace(/\bprivate-token(?:-redemption)?\b/gi, 'private-state-token-redemption');
            const originalSetAttribute = Element.prototype.setAttribute;
            const iframeAllow = Object.getOwnPropertyDescriptor(HTMLIFrameElement.prototype, 'allow');

            Element.prototype.setAttribute = function(name, value) {
                if (this instanceof HTMLIFrameElement && String(name).toLowerCase() === 'allow') {
                    value = normalizePermission(value);
                }

                return originalSetAttribute.call(this, name, value);
            };

            if (iframeAllow?.get && iframeAllow?.set) {
                Object.defineProperty(HTMLIFrameElement.prototype, 'allow', {
                    configurable: iframeAllow.configurable,
                    enumerable: iframeAllow.enumerable,
                    get: iframeAllow.get,
                    set(value) {
                        iframeAllow.set.call(this, normalizePermission(value));
                    },
                });
            }

            window.__recaptcha_feature_shim = true;
        })();
    </script>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            background: #dbeafe;
        }

        .loading-screen {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            place-items: center;
        }

        .loading-spinner {
            width: 3rem;
            height: 3rem;
            border: 4px solid rgb(0 136 235 / 20%);
            border-top-color: #0088eb;
            border-radius: 50%;
            animation: loading-spin 0.8s linear infinite;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .continue-link {
            position: fixed;
            inset-inline: 1rem;
            bottom: 1rem;
            width: fit-content;
            margin-inline: auto;
            color: #075985;
        }

        @keyframes loading-spin {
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
</head>
<body>
    <main class="loading-screen" role="status" aria-live="polite" aria-busy="true">
        <span class="loading-spinner" aria-hidden="true"></span>
        <span class="visually-hidden">جارٍ التحميل</span>
    </main>

    @if ($redirectUrl)
        <noscript>
            <a class="continue-link" href="{{ $redirectUrl }}">متابعة</a>
        </noscript>
        <script>
            window.setTimeout(() => {
                window.location.assign(@json($redirectUrl));
            }, @json($redirectDelay * 1000));
        </script>
    @endif
</body>
</html>
