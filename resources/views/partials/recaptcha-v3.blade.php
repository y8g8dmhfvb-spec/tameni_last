{{-- Google reCAPTCHA v3: حماية خلفية من البوتات على مستوى الصفحات (غير مرتبطة بأي نموذج) --}}
@if(config('services.recaptcha.enabled') && config('services.recaptcha.site_key'))
    <script>
        (function () {
            if (window.__recaptchaPageGuard) { return; }
            window.__recaptchaPageGuard = true;

            var siteKey = @json(config('services.recaptcha.site_key'));
            var verifyUrl = @json(route('recaptcha.page-verify'));
            var csrfToken = @json(csrf_token());

            function verifyPage() {
                if (!window.grecaptcha || typeof window.grecaptcha.ready !== 'function') { return; }
                window.grecaptcha.ready(function () {
                    window.grecaptcha.execute(siteKey, { action: 'page_view' }).then(function (token) {
                        if (!token) { return; }
                        fetch(verifyUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({ token: token, path: window.location.pathname })
                        }).catch(function () {});
                    }).catch(function () {});
                });
            }

            if (window.grecaptcha && typeof window.grecaptcha.execute === 'function') {
                verifyPage();
                return;
            }

            var s = document.createElement('script');
            s.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(siteKey);
            s.async = true;
            s.defer = true;
            s.onload = verifyPage;
            document.head.appendChild(s);
        })();
    </script>
@endif
