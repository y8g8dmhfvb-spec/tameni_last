{{--
    ======================================================================
    BCare Performance Optimization - Preload Critical Resources
    ======================================================================
    يتم تضمين هذا الملف في <head> لتحميل الموارد الحرجة مبكراً
    - الخطوط العربية الأساسية (Cairo & Readex Pro woff2)
    - BC CSS Bundle المدمج
    ======================================================================
--}}

{{-- Preload Critical Fonts --}}
<link rel="preload" href="{{ asset('fonts/cairo-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/readex-pro-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>

{{-- Preload BC Bundle --}}
<link rel="preload" href="{{ asset('style_files/frontend/css/bc.bundle.min.css') }}?v={{ config('app.asset_version') }}" as="style">

{{-- Load BC Bundle (Critical CSS) --}}
<link rel="stylesheet" href="{{ asset('style_files/frontend/css/bc.bundle.min.css') }}?v={{ config('app.asset_version') }}" media="all">
