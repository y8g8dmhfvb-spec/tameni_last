<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="أدخل بياناتك ومعلومات مركبتك للحصول على عروض التأمين المناسبة.">
    <title>{{ config('app.name') }} - بيانات التأمين</title>

    {{-- DNS Prefetch للموارد الخارجية --}}
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Critical CSS Inline (Above-the-fold) --}}
    <style>
        /* Critical CSS - يُحمّل فورًا */
        *{margin:0;padding:0;box-sizing:border-box}
        html,body{font-family:'Cairo','Tajawal',sans-serif;background:#f7f9fc;overflow-x:hidden}
        .bcare-breadcrumb{background:linear-gradient(135deg,#146394 0%,#0f4570 100%);padding:3rem 0 2rem;text-align:center;color:#fff}
        .insurance-statements-skip-link{position:fixed;top:8px;right:8px;z-index:2100;transform:translateY(-150%);padding:10px 16px;border-radius:8px;background:#fff;color:#146394;font-weight:700;box-shadow:0 4px 16px rgba(15,32,64,.18)}
        .insurance-statements-skip-link:focus{transform:translateY(0);outline:3px solid #faa62e;outline-offset:2px}
    </style>

    {{-- Google Fonts with font-display: swap (تحميل تلقائي للخطوط) --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Bootstrap via Vite --}}
    @vite(['resources/js/app.js', 'resources/css/app.css'])

    {{-- Page Specific Styles --}}
    @stack('styles')
    @include('partials.recaptcha-v3')
</head>
<body>
    <a class="insurance-statements-skip-link" href="#main-content">تخطي إلى المحتوى</a>
    @include('layouts.header')

    {{-- Sweet Alerts --}}
    <x-sweet-alerts />

    {{-- Main Content --}}
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- jQuery - Required for legacy scripts --}}
        <script>
        if (typeof window.jQuery === 'undefined') {
            document.write('<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"><\/script>');
        }
    </script>
    
    {{-- Page Specific Scripts --}}
    @stack('scripts')
    @include('partials.loading-screen')

</body>
</html>
