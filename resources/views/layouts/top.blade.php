<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $direction ?? 'rtl' }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="BCare Insurance">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#146394" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0b0f1a" media="(prefers-color-scheme: dark)">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('style_files/frontend/img/Logo.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('style_files/frontend/img/Logo.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('style_files/frontend/img/Logo.png') }}">    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="alternate" hreflang="ar" href="{{ url('/ar' . request()->getPathInfo()) }}">
    <link rel="alternate" hreflang="en" href="{{ url('/en' . request()->getPathInfo()) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('/ar' . request()->getPathInfo()) }}">
    <meta name="description" content="{{ __('messages.meta_description', [], app()->getLocale()) }}">
    <meta name="keywords" content="{{ __('messages.meta_keywords', [], app()->getLocale()) }}">
    <meta name="author" content="BCare Insurance">
    <meta name="robots" content="index, follow">
    <meta name="language" content="{{ app()->getLocale() === 'ar' ? 'Arabic' : 'English' }}">
    <meta name="revisit-after" content="7 days">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ __('messages.og_title', [], app()->getLocale()) }}">
    <meta property="og:description" content="{{ __('messages.og_description', [], app()->getLocale()) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="BCare Insurance">
    <meta property="og:image" content="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_SA' : 'en_US' }}">
    <meta name="twitter:title" content="{{ __('messages.og_title', [], app()->getLocale()) }}">
    <meta name="twitter:description" content="{{ __('messages.og_description', [], app()->getLocale()) }}">
    <meta name="twitter:image" content="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    @if(Request::is('/'))
        {{-- Removed hero-image preload to fix 404 errors --}}
    @endif

    {{-- 🎨 Official Typography - Cairo, Readex Pro, Noto Sans Arabic --}}
    <link rel="preload" href="{{ asset('fonts/cairo-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/readex-pro-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cairo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/readex-pro.css') }}">
    
    {{-- 🎨 Google Fonts Typography Fallback --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Readex+Pro:wght@200;300;400;500;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bcare-live-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bcare-mobile-rtl-fix.css') }}">
    <link rel="stylesheet" href="{{ asset('style_files/frontend/css/bcare-footer.css') }}?v={{ config('app.asset_version') }}">
    
    {{-- 🎨 Tevnoreest Style - Extracted Components --}}
    <link rel="stylesheet" href="{{ asset('css/tevnoreest-style.css') }}">

    <title>@hasSection('title')@yield('title')@else{{ __('messages.page_title', [], app()->getLocale()) }}@endif</title>
    <link rel="shortcut icon" href="{{ asset('style_files/frontend/img/Logo.png') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('style_files/frontend/img/Logo.png') }}" type="image/png">

    @stack('head-critical')
    {{-- Single jQuery for every page on this layout, before any page script uses $ --}}
    @include('partials.jquery')
    @if (app()->environment('local') && file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link rel="preload" 
          href="{{ asset('css/bcare-design-system.css') }}?v={{ config('app.asset_version') }}"
          as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('css/bcare-design-system.css') }}?v={{ config('app.asset_version') }}"></noscript>
    <link rel="preload" 
          href="{{ asset('css/mobile-organization.css') }}" 
          as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('css/mobile-organization.css') }}"></noscript>
    <link rel="preload" 
          href="{{ asset('css/ios-optimizations.css') }}" 
          as="style"
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('css/ios-optimizations.css') }}"></noscript>
    <link rel="preload" 
          href="{{ asset('style_files/frontend/css/normalize.css') }}" 
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('style_files/frontend/css/normalize.css') }}"></noscript>

    <link rel="preload" 
          href="{{ asset('style_files/frontend/css/bc.fonts.css') }}" 
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('style_files/frontend/css/bc.fonts.css') }}"></noscript>
    <link rel="preload" 
          href="https://fonts.googleapis.com/icon?family=Material+Icons" 
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons"></noscript>

    <link rel="preload" 
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" 
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css"></noscript>

    <link rel="preload" 
          href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.0.0/animate.compat.css" 
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.0.0/animate.compat.css"></noscript>

    {{-- Styles pushed from partials (e.g., homeHeader) --}}
    @stack('styles')

    @stack('page-vendors-css')

    @stack('page-css')

    {{-- ⚡ Defer utility CSS (Load after critical content is painted) --}}
    <link rel="preload" 
          href="{{ asset('style_files/frontend/css/tailwind.css') }}?v={{ config('app.asset_version') }}"
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('style_files/frontend/css/tailwind.css') }}?v={{ config('app.asset_version') }}"></noscript>

    <link rel="preload" 
          href="{{ asset('style_files/frontend/css/responsive.css') }}?v={{ config('app.asset_version') }}"
          as="style" 
          onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('style_files/frontend/css/responsive.css') }}?v={{ config('app.asset_version') }}"></noscript>
    
    {{-- 🎨 Inline Critical CSS (Above-the-fold styles) --}}
    <style>
        /* Critical CSS - Inline for fastest FCP */
        body{margin:0;padding:0;font-family:'Cairo','Noto Sans Arabic',Tajawal,sans-serif;background:#fff;color:#1a1a1a}
        .bcare-header{background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.08);padding:12px 0;position:sticky;top:0;z-index:1000}
        .bcare-btn{display:inline-flex;align-items:center;justify-content:center;padding:12px 24px;border-radius:8px;font-weight:600;transition:all .3s;cursor:pointer;border:none}
        .bcare-btn-primary{background:linear-gradient(135deg,#1e40af,#3b82f6);color:#fff}
        .bcare-btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(30,64,175,.3)}
    </style>
    @include('partials.recaptcha-v3')
</head>

<body>
