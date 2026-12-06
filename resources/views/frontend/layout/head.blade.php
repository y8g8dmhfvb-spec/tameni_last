<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Insurance Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- custom style -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/style.css">
    <!-- Styles ============================================ -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/src/css/theme/bootstrap.min.css">
    <link href="{{ asset('frontend') }}/src/css/custom/defaultAR.css" rel="stylesheet">
    <!-- <link rel="preload" href="{{ asset('frontend') }}/src/css/custom/homeAr.css" as="style"> -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/src/css/custom/homeAr.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/src/css/custom/style.rtl.css">
    <!-- Modern Libraries CSS (Toastify + Swiper + Datepicker) -->
    <link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/libraries.css">
    <link rel="stylesheet" href="{{ asset('style_files/frontend/css/bcare-footer.css') }}?v={{ config('app.asset_version') }}">
    @yield('style')

    {{-- 🔍 Browser Error Logger — يظهر الأخطاء والمشاكل في console --}}
    @if (config('app.debug'))
        <script>
            (function() {
                const PREFIX = '🛑 [تأمينون]';

                // 1. التقاط أخطاء JavaScript العامة
                window.onerror = function(msg, url, line, col, error) {
                    console.error(PREFIX, 'خطأ JS:', msg, '\n📍 الملف:', url, '\n📍 السطر:', line + ':' + col);
                    if (error && error.stack) console.error(PREFIX, 'Stack:', error.stack);
                    return false;
                };

                // 2. التقاط Promise rejections غير المعالجة
                window.addEventListener('unhandledrejection', function(e) {
                    console.error(PREFIX, 'Promise مرفوض:', e.reason);
                });

                // 3. التقاط أخطاء تحميل الموارد (صور، CSS، JS)
                window.addEventListener('error', function(e) {
                    if (e.target !== window && e.target.tagName) {
                        var src = e.target.src || e.target.href || 'غير معروف';
                        console.warn(PREFIX, '⚠️ فشل تحميل', e.target.tagName + ':', src);
                    }
                }, true);

                // 4. مراقبة AJAX/Fetch errors
                var origFetch = window.fetch;
                window.fetch = function() {
                    return origFetch.apply(this, arguments).then(function(response) {
                        if (!response.ok) {
                            console.warn(PREFIX, '⚠️ Fetch فشل:', response.status, response.statusText, response
                                .url);
                        }
                        return response;
                    }).catch(function(err) {
                        console.error(PREFIX, '❌ Fetch خطأ شبكة:', err.message);
                        throw err;
                    });
                };

                // 5. مراقبة jQuery AJAX errors (إذا موجود)
                document.addEventListener('DOMContentLoaded', function() {
                    if (window.jQuery) {
                        jQuery(document).ajaxError(function(event, xhr, settings) {
                            console.warn(PREFIX, '⚠️ AJAX فشل:', settings.type, settings.url, '→', xhr
                                .status, xhr.statusText);
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                console.warn(PREFIX, '   الرسالة:', xhr.responseJSON.message);
                            }
                        });
                    }

                    // 6. فحص الصور المفقودة
                    document.querySelectorAll('img').forEach(function(img) {
                        if (img.complete && img.naturalWidth === 0 && img.src) {
                            console.warn(PREFIX, '⚠️ صورة مفقودة:', img.src);
                        }
                    });

                    console.info('🔍 [تأمينون] مراقب الأخطاء نشط — الصفحة:', location.pathname);
                });
            })();
        </script>
    @endif

    <style>
        html {}

        body {
            -webkit-text-size-adjust: 100%;
        }

        input {
            font-size: 16px;

        }
    </style>
    @include('partials.recaptcha-v3')
</head>

<body style="padding-top: var(--fixedTopH, 64px);">
    @include('sweetalert::alert')
