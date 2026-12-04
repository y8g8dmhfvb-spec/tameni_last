<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <!-- ========== الإعدادات الأساسية ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- ========== SEO الأساسي ========== -->
    <title>B-Care Insurance System | نظام التأمين الشامل</title>
    <meta name="description" content="نظام B-Care لإدارة طلبات التأمين - مقارنة أسعار التأمين على السيارات في السعودية">
    <meta name="keywords" content="تأمين, سيارات, بي كير, السعودية, مقارنة الأسعار, تأمين شامل, تأمين ضد الغير">
    <meta name="author" content="B-Care Insurance System">
    <meta name="robots" content="noindex,nofollow">
    <meta name="language" content="ar">
    <meta name="direction" content="rtl">
    <link rel="canonical" href="{{ url()->current() }}" />
    
    <!-- ========== دعم iOS الكامل ========== -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="B-Care Insurance">
    <meta name="format-detection" content="telephone=no">
    <link rel="apple-touch-icon" href="{{ asset('favicon.ico') }}">
    <link rel="mask-icon" href="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}" color="#0F2040">
    
    <!-- ========== الثيم والألوان (Dark/Light Mode) ========== -->
    <meta name="theme-color" content="#0F2040" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0B0F1A" media="(prefers-color-scheme: dark)">
    <meta name="color-scheme" content="light dark">
    
    <!-- ========== Favicons متعددة الأحجام ========== -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}">
    
    <!-- ========== PWA Manifest ========== -->
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="application-name" content="B-Care">
    
    <!-- ========== Open Graph / Facebook / WhatsApp ========== -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="B-Care Insurance System | نظام التأمين الشامل">
    <meta property="og:description" content="نظام متكامل لإدارة ومقارنة أسعار التأمين على السيارات في السعودية">
    <meta property="og:image" content="{{ asset('style_files/shared/og/cover.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="ar_SA">
    
    <!-- ========== Twitter Card ========== -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="B-Care Insurance System">
    <meta name="twitter:description" content="نظام متكامل لإدارة ومقارنة أسعار التأمين على السيارات">
    <meta name="twitter:image" content="{{ asset('style_files/shared/og/cover.jpg') }}">
    
    <!-- ========== تحسين الأداء - Preconnect ========== -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    
    <!-- ========== خطوط اللغة العربية ========== -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    {{-- Data Table --}}
    <link href="{{ asset('style_files/backend/src/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" rel="stylesheet">

    {{-- Sweet Alert --}}
    <link href="{{ asset('style_files/backend/src/assets/libs/sweetalert2/dist/sweetalert2.min.css') }}"
        rel="stylesheet">

    <!-- Custom CSS -->
    @if (\Request::route()?->getName() == 'super_admin.dashboard')
        <link rel="stylesheet" href="{{ asset('style_files/backend/src/assets/libs/apexcharts/dist/apexcharts.css') }}">
    @endif

    {{-- Multiple Select  --}}
    <link rel="stylesheet" type="text/css"
        href="{{ asset('style_files/backend/src/assets/libs/select2/dist/css/select2.min.css') }}">

    {{-- Main Style --}}
    <link href="{{ asset('style_files/backend/dist/css/style.css') }}" rel="stylesheet">

    {{-- Custom Style By Layth Al-Dwairi (L.R.A) --}}
    <link href="{{ asset('style_files/backend/dist/css/custom.css') }}" rel="stylesheet">
    
    {{-- Arabic Font Styles --}}
    <style>
        body, html, * {
            font-family: 'Cairo', 'Tajawal', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif !important;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', 'Tajawal', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif !important;
            font-weight: 700;
        }
        
        .btn, button, input, select, textarea {
            font-family: 'Cairo', 'Tajawal', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif !important;
        }
        
        .table {
            font-family: 'Cairo', 'Tajawal', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif !important;
        }
        
        /* تحسين قراءة النصوص العربية */
        body {
            letter-spacing: 0.02em;
            line-height: 1.8;
        }
    </style>
    
    {{-- Page-specific styles --}}
    @stack('styles')
    
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <svg class="tea lds-ripple" width="37" height="48" viewbox="0 0 37 48" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M27.0819 17H3.02508C1.91076 17 1.01376 17.9059 1.0485 19.0197C1.15761 22.5177 1.49703 29.7374 2.5 34C4.07125 40.6778 7.18553 44.8868 8.44856 46.3845C8.79051 46.79 9.29799 47 9.82843 47H20.0218C20.639 47 21.2193 46.7159 21.5659 46.2052C22.6765 44.5687 25.2312 40.4282 27.5 34C28.9757 29.8188 29.084 22.4043 29.0441 18.9156C29.0319 17.8436 28.1539 17 27.0819 17Z"
                stroke="#009efb" stroke-width="2"></path>
            <path
                d="M29 23.5C29 23.5 34.5 20.5 35.5 25.4999C36.0986 28.4926 34.2033 31.5383 32 32.8713C29.4555 34.4108 28 34 28 34"
                stroke="#009efb" stroke-width="2"></path>
            <path id="teabag" fill="#009efb" fill-rule="evenodd" clip-rule="evenodd"
                d="M16 25V17H14V25H12C10.3431 25 9 26.3431 9 28V34C9 35.6569 10.3431 37 12 37H18C19.6569 37 21 35.6569 21 34V28C21 26.3431 19.6569 25 18 25H16ZM11 28C11 27.4477 11.4477 27 12 27H18C18.5523 27 19 27.4477 19 28V34C19 34.5523 18.5523 35 18 35H12C11.4477 35 11 34.5523 11 34V28Z">
            </path>
            <path id="steamL" d="M17 1C17 1 17 4.5 14 6.5C11 8.5 11 12 11 12" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" stroke="#009efb"></path>
            <path id="steamR" d="M21 6C21 6 21 8.22727 19 9.5C17 10.7727 17 13 17 13" stroke="#009efb"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
