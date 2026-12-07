@extends('layouts.app')

@php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    $pageTitle = $isArabic ? '404 - الصفحة غير موجودة | بي كير للتأمين' : '404 - Page Not Found | BCare Insurance';
    $defaultMessage = $isArabic
        ? 'نعتذر، لم نتمكن من العثور على الصفحة المطلوبة. قد تكون الصفحة قد نُقلت، أو حُذفت، أو تم إدخال الرابط بشكل غير صحيح.'
        : 'Sorry, we could not find the requested page. It may have been moved, deleted, or the URL entered is incorrect.';
    $displayMessage = !empty($message) && $message !== 'Not Found' ? $message : $defaultMessage;
@endphp

@section('title', $pageTitle)

@push('styles')
<style>
    /* -------------------------------------------------------------
       BCare 404 Custom Error Page
       Built strictly to match BCare Design System & Color Tokens
       Full Mobile Responsiveness & WCAG Keyboard Accessibility
       ------------------------------------------------------------- */
    :root {
        --bcare-primary: #146394;
        --bcare-primary-light: #0ea5e9;
        --bcare-primary-dark: #0c4a6e;
        --bcare-amber: #fbb034;
        --bcare-slate-900: #0f172a;
        --bcare-slate-700: #334155;
        --bcare-slate-600: #475569;
        --bcare-slate-500: #64748b;
        --bcare-slate-300: #cbd5e1;
        --bcare-slate-200: #e2e8f0;
        --bcare-slate-100: #f1f5f9;
        --bcare-slate-50: #f8fafc;
    }

    .bcare-404-page {
        min-height: 70vh;
        background: radial-gradient(circle at 50% 15%, rgba(20, 99, 148, 0.05) 0%, rgba(248, 250, 252, 0.95) 100%);
        padding: 48px 16px 80px;
        font-family: 'Cairo', 'Tajawal', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: var(--bcare-slate-900);
        overflow-x: hidden;
    }

    .bcare-404-container {
        max-width: 920px;
        margin: 0 auto;
        width: 100%;
        box-sizing: border-box;
    }

    /* Hero Card */
    .bcare-404-hero {
        text-align: center;
        background: #ffffff;
        border: 1px solid var(--bcare-slate-200);
        border-radius: 24px;
        padding: 44px 24px 36px;
        box-shadow: 0 10px 30px -5px rgba(20, 99, 148, 0.06), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
        position: relative;
        overflow: hidden;
    }

    .bcare-404-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--bcare-primary) 0%, var(--bcare-primary-light) 50%, var(--bcare-amber) 100%);
    }

    /* Badge */
    .bcare-404-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        background: rgba(20, 99, 148, 0.08);
        border: 1px solid rgba(20, 99, 148, 0.18);
        color: var(--bcare-primary);
        border-radius: 9999px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .bcare-404-badge-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: var(--bcare-amber);
        box-shadow: 0 0 0 3px rgba(251, 176, 52, 0.25);
    }

    /* Visual Graphic */
    .bcare-404-visual {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        position: relative;
        user-select: none;
    }

    .bcare-404-number {
        font-size: clamp(68px, 16vw, 136px);
        font-weight: 900;
        line-height: 1;
        letter-spacing: -2px;
        background: linear-gradient(135deg, var(--bcare-primary-dark) 0%, var(--bcare-primary) 45%, var(--bcare-primary-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-flex;
        align-items: center;
        gap: clamp(4px, 1vw, 8px);
        text-shadow: 0 12px 24px rgba(20, 99, 148, 0.15);
    }

    .bcare-404-center-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: clamp(56px, 13vw, 110px);
        height: clamp(56px, 13vw, 110px);
        background: linear-gradient(135deg, rgba(20, 99, 148, 0.1) 0%, rgba(14, 165, 233, 0.15) 100%);
        border: 2px dashed rgba(20, 99, 148, 0.35);
        border-radius: 50%;
        color: var(--bcare-primary);
        margin: 0 4px;
        animation: bcare-pulse-icon 3s ease-in-out infinite;
    }

    .bcare-404-center-icon svg {
        width: clamp(28px, 6vw, 48px);
        height: clamp(28px, 6vw, 48px);
    }

    @keyframes bcare-pulse-icon {
        0%, 100% {
            transform: scale(1);
            border-color: rgba(20, 99, 148, 0.35);
        }
        50% {
            transform: scale(1.06);
            border-color: var(--bcare-primary-light);
            box-shadow: 0 0 25px rgba(14, 165, 233, 0.25);
        }
    }

    /* Titles */
    .bcare-404-title {
        font-size: clamp(21px, 3.5vw, 30px);
        font-weight: 800;
        color: var(--bcare-primary-dark);
        margin: 0 0 12px 0;
        line-height: 1.4;
    }

    .bcare-404-message {
        font-size: clamp(14px, 1.8vw, 16px);
        color: var(--bcare-slate-600);
        max-width: 620px;
        margin: 0 auto 32px;
        line-height: 1.7;
    }

    /* Action Buttons */
    .bcare-404-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin-bottom: 8px;
    }

    .bcare-btn-primary-home {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--bcare-primary) 0%, var(--bcare-primary-light) 100%);
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 700;
        padding: 13px 28px;
        min-height: 48px;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(20, 99, 148, 0.28);
        transition: all 0.25s ease;
        border: 2px solid transparent;
        cursor: pointer;
        box-sizing: border-box;
    }

    .bcare-btn-primary-home:hover {
        background: linear-gradient(135deg, var(--bcare-primary-dark) 0%, var(--bcare-primary) 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(20, 99, 148, 0.35);
    }

    .bcare-btn-secondary-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #ffffff;
        color: var(--bcare-primary) !important;
        border: 2px solid var(--bcare-slate-300);
        font-size: 15px;
        font-weight: 700;
        padding: 12px 24px;
        min-height: 48px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.25s ease;
        cursor: pointer;
        box-sizing: border-box;
    }

    .bcare-btn-secondary-back:hover {
        background: var(--bcare-slate-50);
        border-color: var(--bcare-primary);
        color: var(--bcare-primary-dark) !important;
        transform: translateY(-2px);
    }

    /* -------------------------------------------------------------
       Keyboard Navigation & Accessibility (WCAG 2.1 AA)
       High-contrast focus rings for keyboard tab navigation
       ------------------------------------------------------------- */
    .bcare-btn-primary-home:focus-visible {
        outline: 3px solid var(--bcare-amber) !important;
        outline-offset: 3px !important;
        box-shadow: 0 0 0 5px rgba(251, 176, 52, 0.45), 0 8px 20px rgba(20, 99, 148, 0.3) !important;
        transform: translateY(-2px);
    }

    .bcare-btn-secondary-back:focus-visible {
        outline: 3px solid var(--bcare-primary) !important;
        outline-offset: 3px !important;
        border-color: var(--bcare-primary) !important;
        box-shadow: 0 0 0 5px rgba(20, 99, 148, 0.3) !important;
        transform: translateY(-2px);
    }

    .bcare-link-card:focus-visible {
        outline: 3px solid var(--bcare-primary) !important;
        outline-offset: 3px !important;
        border-color: var(--bcare-primary-light) !important;
        box-shadow: 0 0 0 5px rgba(14, 165, 233, 0.35), 0 10px 25px -4px rgba(20, 99, 148, 0.18) !important;
        transform: translateY(-3px);
    }

    .bcare-404-help-btn:focus-visible {
        outline: 3px solid var(--bcare-primary) !important;
        outline-offset: 2px !important;
        background: var(--bcare-primary) !important;
        color: #ffffff !important;
        border-color: var(--bcare-primary) !important;
        box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.3) !important;
    }

    /* Active feedback for touch & keyboard */
    .bcare-btn-primary-home:active,
    .bcare-btn-secondary-back:active,
    .bcare-link-card:active,
    .bcare-404-help-btn:active {
        transform: scale(0.98) !important;
    }

    /* Quick Links Section */
    .bcare-404-links-section {
        margin-top: 40px;
    }

    .bcare-404-links-heading {
        text-align: center;
        font-size: 18px;
        font-weight: 800;
        color: var(--bcare-slate-700);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .bcare-404-links-heading::before,
    .bcare-404-links-heading::after {
        content: '';
        height: 1px;
        background: var(--bcare-slate-200);
        flex: 1;
        max-width: 120px;
    }

    .bcare-404-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }

    .bcare-link-card {
        background: #ffffff;
        border: 1px solid var(--bcare-slate-200);
        border-radius: 18px;
        padding: 22px 20px;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.25s ease;
        position: relative;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        box-sizing: border-box;
    }

    .bcare-link-card:hover {
        border-color: var(--bcare-primary-light);
        box-shadow: 0 8px 20px -4px rgba(20, 99, 148, 0.12);
        transform: translateY(-3px);
    }

    .bcare-link-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 10px;
    }

    .bcare-link-icon-wrap {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.25s ease;
    }

    .bcare-link-card:hover .bcare-link-icon-wrap {
        transform: scale(1.08);
    }

    .bcare-icon-blue {
        background: rgba(20, 99, 148, 0.1);
        color: var(--bcare-primary);
    }

    .bcare-icon-teal {
        background: rgba(14, 165, 233, 0.1);
        color: #0284c7;
    }

    .bcare-icon-amber {
        background: rgba(251, 176, 52, 0.15);
        color: #d97706;
    }

    .bcare-icon-emerald {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
    }

    .bcare-link-card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--bcare-slate-900);
        margin: 0;
    }

    .bcare-link-card-desc {
        font-size: 13.5px;
        color: var(--bcare-slate-600);
        margin: 0 0 16px 0;
        line-height: 1.55;
    }

    .bcare-link-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--bcare-primary);
        transition: gap 0.2s ease;
    }

    .bcare-link-card:hover .bcare-link-card-cta {
        gap: 10px;
        color: var(--bcare-primary-dark);
    }

    /* Help Strip */
    .bcare-404-help-strip {
        margin-top: 32px;
        background: #ffffff;
        border: 1px dashed var(--bcare-slate-200);
        border-radius: 16px;
        padding: 18px 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .bcare-404-help-text {
        font-size: 14px;
        color: var(--bcare-slate-600);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bcare-404-help-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .bcare-404-help-btn {
        font-size: 13px;
        font-weight: 700;
        color: var(--bcare-primary);
        text-decoration: none;
        padding: 8px 16px;
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--bcare-slate-50);
        border: 1.5px solid var(--bcare-slate-200);
        border-radius: 10px;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .bcare-404-help-btn:hover {
        background: var(--bcare-primary);
        color: #ffffff;
        border-color: var(--bcare-primary);
    }

    /* -------------------------------------------------------------
       Mobile & Tablet Optimization (< 640px)
       ------------------------------------------------------------- */
    @media (max-width: 640px) {
        .bcare-404-page {
            padding: 20px 12px 48px;
        }

        .bcare-404-hero {
            padding: 28px 16px 22px;
            border-radius: 20px;
        }

        .bcare-404-badge {
            font-size: 12px;
            padding: 5px 12px;
            margin-bottom: 14px;
        }

        .bcare-404-visual {
            margin-bottom: 16px;
        }

        .bcare-404-title {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .bcare-404-message {
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .bcare-404-actions {
            flex-direction: column;
            width: 100%;
            gap: 12px;
        }

        .bcare-btn-primary-home,
        .bcare-btn-secondary-back {
            width: 100%;
            min-height: 50px;
            font-size: 15.5px;
            padding: 13px 20px;
        }

        .bcare-404-links-section {
            margin-top: 28px;
        }

        .bcare-404-links-heading {
            font-size: 16px;
            margin-bottom: 16px;
        }

        .bcare-404-links-heading::before,
        .bcare-404-links-heading::after {
            max-width: 40px;
        }

        .bcare-404-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .bcare-link-card {
            padding: 18px 16px;
            border-radius: 16px;
        }

        .bcare-link-card-header {
            margin-bottom: 8px;
            gap: 12px;
        }

        .bcare-link-icon-wrap {
            width: 42px;
            height: 42px;
            border-radius: 10px;
        }

        .bcare-link-icon-wrap svg {
            width: 22px;
            height: 22px;
        }

        .bcare-link-card-title {
            font-size: 15.5px;
        }

        .bcare-link-card-desc {
            font-size: 13px;
            margin-bottom: 12px;
        }

        .bcare-404-help-strip {
            margin-top: 24px;
            padding: 16px;
            border-radius: 14px;
            flex-direction: column;
            text-align: center;
        }

        .bcare-404-help-text {
            font-size: 13.5px;
            justify-content: center;
        }

        .bcare-404-help-actions {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .bcare-404-help-btn {
            min-height: 44px;
            padding: 10px 14px;
            font-size: 13.5px;
        }
    }

    /* -------------------------------------------------------------
       Extra Small Mobile Screens (< 380px)
       ------------------------------------------------------------- */
    @media (max-width: 380px) {
        .bcare-404-page {
            padding: 16px 8px 36px;
        }

        .bcare-404-hero {
            padding: 22px 12px 18px;
            border-radius: 16px;
        }

        .bcare-404-number {
            font-size: 58px;
        }

        .bcare-404-center-icon {
            width: 48px;
            height: 48px;
        }

        .bcare-404-center-icon svg {
            width: 24px;
            height: 24px;
        }

        .bcare-404-title {
            font-size: 18px;
        }

        .bcare-btn-primary-home,
        .bcare-btn-secondary-back {
            min-height: 48px;
            font-size: 14.5px;
            padding: 12px 16px;
        }

        .bcare-404-help-actions {
            grid-template-columns: 1fr;
        }
    }

    /* -------------------------------------------------------------
       Reduced Motion Accessibility
       ------------------------------------------------------------- */
    @media (prefers-reduced-motion: reduce) {
        .bcare-404-center-icon {
            animation: none;
        }
        .bcare-btn-primary-home,
        .bcare-btn-secondary-back,
        .bcare-link-card,
        .bcare-link-icon-wrap,
        .bcare-404-help-btn {
            transition: none !important;
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
<main class="bcare-404-page {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="bcare-404-container">

        {{-- 1. Main 404 Hero Card --}}
        <section class="bcare-404-hero" aria-labelledby="errorHeading">
            {{-- Badge --}}
            <div class="bcare-404-badge">
                <span class="bcare-404-badge-dot" aria-hidden="true"></span>
                <span>{{ $isArabic ? 'خطأ 404: صفحة غير موجودة' : 'Error 404: Page Not Found' }}</span>
            </div>

            {{-- 404 Illustration with Bcare Theme --}}
            <div class="bcare-404-visual" aria-hidden="true">
                <span class="bcare-404-number">
                    <span>4</span>
                    <span class="bcare-404-center-icon">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            <path d="M11 8v6"></path>
                            <path d="M8 11h6"></path>
                        </svg>
                    </span>
                    <span>4</span>
                </span>
            </div>

            {{-- Title & Friendly Message --}}
            <h1 id="errorHeading" class="bcare-404-title">
                {{ $isArabic ? 'عذراً، لم نتمكن من العثور على هذه الصفحة' : 'Sorry, We Couldn\'t Find This Page' }}
            </h1>

            <p class="bcare-404-message">
                {{ $displayMessage }}
            </p>

            {{-- Primary Navigation Actions --}}
            <div class="bcare-404-actions" role="group" aria-label="{{ $isArabic ? 'خيارات التنقل الأساسية' : 'Primary navigation options' }}">
                <a href="{{ url('/') }}"
                   class="bcare-btn-primary-home"
                   aria-label="{{ $isArabic ? 'العودة للصفحة الرئيسية لمنصة بي كير' : 'Back to BCare Insurance Home Page' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>{{ $isArabic ? 'العودة للصفحة الرئيسية' : 'Back to Home' }}</span>
                </a>

                <button type="button"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ url('/') }}'; }"
                        class="bcare-btn-secondary-back"
                        aria-label="{{ $isArabic ? 'الرجوع للصفحة السابقة في المتصفح' : 'Go back to previous page in browser' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="{{ $isArabic ? '' : 'transform: scaleX(-1);' }}">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>{{ $isArabic ? 'الرجوع للصفحة السابقة' : 'Go to Previous Page' }}</span>
                </button>
            </div>
        </section>

        {{-- 2. Suggested Quick Links Grid --}}
        <section class="bcare-404-links-section" aria-label="{{ $isArabic ? 'روابط سريعة مقترحة' : 'Suggested quick links' }}">
            <h2 class="bcare-404-links-heading">
                <span>{{ $isArabic ? 'روابط سريعة مقترحة للعودة' : 'Suggested Return Destinations' }}</span>
            </h2>

            <div class="bcare-404-grid">
                {{-- Link 1: Vehicle Insurance --}}
                <a href="{{ url('/') }}" class="bcare-link-card" aria-label="{{ $isArabic ? 'تأمين المركبات: مقارنة الأسعار والشراء الفوري' : 'Motor Insurance: Compare quotes and purchase online' }}">
                    <div>
                        <div class="bcare-link-card-header">
                            <div class="bcare-link-icon-wrap bcare-icon-blue" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 17a2 2 0 1 0 4 0 2 2 0 1 0-4 0m10 0a2 2 0 1 0 4 0 2 2 0 1 0-4 0"></path>
                                    <path d="M5 17H3v-4l2-5h10l2 5v4h-2m-8 0h6"></path>
                                </svg>
                            </div>
                            <h3 class="bcare-link-card-title">{{ $isArabic ? 'تأمين المركبات' : 'Motor Insurance' }}</h3>
                        </div>
                        <p class="bcare-link-card-desc">
                            {{ $isArabic ? 'مقارنة أسعار التأمين الشامل وضد الغير وإصدار وثيقتك فوراً عبر الإنترنت.' : 'Compare comprehensive and third-party insurance quotes and issue your policy online.' }}
                        </p>
                    </div>
                    <span class="bcare-link-card-cta">
                        <span>{{ $isArabic ? 'مقارنة الأسعار' : 'Compare Quotes' }}</span>
                        <span aria-hidden="true">{{ $isArabic ? '←' : '→' }}</span>
                    </span>
                </a>

                {{-- Link 2: Print Policy --}}
                <a href="{{ route('print-insurance') }}" class="bcare-link-card" aria-label="{{ $isArabic ? 'طباعة وثيقة التأمين: استعلام وتحميل الوثيقة المعتمدة' : 'Print Your Policy: Search and download certified e-copy' }}">
                    <div>
                        <div class="bcare-link-card-header">
                            <div class="bcare-link-icon-wrap bcare-icon-teal" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                    <rect x="6" y="14" width="12" height="8"></rect>
                                </svg>
                            </div>
                            <h3 class="bcare-link-card-title">{{ $isArabic ? 'طباعة وثيقة التأمين' : 'Print Your Policy' }}</h3>
                        </div>
                        <p class="bcare-link-card-desc">
                            {{ $isArabic ? 'الاستعلام الفوري عن الوثائق المصدرة وتحميل نسخة إلكترونية معتمدة.' : 'Instantly search your issued policies and download your certified e-copy.' }}
                        </p>
                    </div>
                    <span class="bcare-link-card-cta">
                        <span>{{ $isArabic ? 'اطبع وثيقتك' : 'Print Policy' }}</span>
                        <span aria-hidden="true">{{ $isArabic ? '←' : '→' }}</span>
                    </span>
                </a>

                {{-- Link 3: Help Center --}}
                <a href="{{ route('help-center') }}" class="bcare-link-card" aria-label="{{ $isArabic ? 'مركز المساعدة: الأسئلة الشائعة وإرشادات المنصة' : 'Help Center: Common questions and service guidelines' }}">
                    <div>
                        <div class="bcare-link-card-header">
                            <div class="bcare-link-icon-wrap bcare-icon-amber" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                            </div>
                            <h3 class="bcare-link-card-title">{{ $isArabic ? 'مركز المساعدة' : 'Help Center' }}</h3>
                        </div>
                        <p class="bcare-link-card-desc">
                            {{ $isArabic ? 'إجابات وافية على كافة الأسئلة الشائعة وإرشادات استخدام الخدمات.' : 'Comprehensive answers to common questions and service usage guidelines.' }}
                        </p>
                    </div>
                    <span class="bcare-link-card-cta">
                        <span>{{ $isArabic ? 'زيارة المساعدة' : 'Browse Help' }}</span>
                        <span aria-hidden="true">{{ $isArabic ? '←' : '→' }}</span>
                    </span>
                </a>

                {{-- Link 4: Complaints & Support --}}
                <a href="{{ route('complaints') }}" class="bcare-link-card" aria-label="{{ $isArabic ? 'الشكاوى والعناية بالعملاء: تقديم بلاغ والتواصل مع الدعم' : 'Customer Support: Submit ticket and contact care team' }}">
                    <div>
                        <div class="bcare-link-card-header">
                            <div class="bcare-link-icon-wrap bcare-icon-emerald" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="bcare-link-card-title">{{ $isArabic ? 'الشكاوى والعناية بالعملاء' : 'Customer Support' }}</h3>
                        </div>
                        <p class="bcare-link-card-desc">
                            {{ $isArabic ? 'فريق الدعم الفني جاهز لاستقبال ملاحظاتك وحل أي عقبة تواجهك.' : 'Our customer care team is ready to assist you and resolve any issue.' }}
                        </p>
                    </div>
                    <span class="bcare-link-card-cta">
                        <span>{{ $isArabic ? 'تقديم طلب أو شكوى' : 'Submit Request' }}</span>
                        <span aria-hidden="true">{{ $isArabic ? '←' : '→' }}</span>
                    </span>
                </a>
            </div>
        </section>

        {{-- 3. Direct Support Strip --}}
        <section class="bcare-404-help-strip" aria-label="{{ $isArabic ? 'المساعدة المباشرة' : 'Direct Support' }}">
            <p class="bcare-404-help-text">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--bcare-primary);" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>{{ $isArabic ? 'هل تعتقد أن هذا الرابط يجب أن يعمل؟ يمكنك إبلاغ فريق الدعم الفني.' : 'Do you think this link should work? You can notify our technical support team.' }}</span>
            </p>
            <div class="bcare-404-help-actions">
                <a href="{{ route('faq') }}" class="bcare-404-help-btn" aria-label="{{ $isArabic ? 'الانتقال لصفحة الأسئلة الشائعة' : 'Go to Frequently Asked Questions' }}">
                    {{ $isArabic ? 'الأسئلة الشائعة' : 'FAQ' }}
                </a>
                <a href="{{ route('complaints') }}" class="bcare-404-help-btn" aria-label="{{ $isArabic ? 'الانتقال لصفحة الشكاوى والتواصل معنا' : 'Go to Complaints and Contact Us' }}">
                    {{ $isArabic ? 'تواصل معنا' : 'Contact Support' }}
                </a>
            </div>
        </section>

    </div>
</main>
@endsection
