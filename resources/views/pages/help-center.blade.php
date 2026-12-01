@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'مركز المساعدة - بي كير للتأمين' : 'Help Center - BCare Insurance')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<div class="page-container {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="container">
            <h1 class="hero-title">{{ $isArabic ? 'مركز المساعدة' : 'Help Center' }}</h1>
            <p class="hero-subtitle">
                {{ $isArabic ? 'كيف يمكننا مساعدتك اليوم؟' : 'How Can We Help You Today?' }}
            </p>
        </div>
    </section>

    {{-- Quick Links --}}
    <section class="quick-links-section">
        <div class="container">
            <div class="quick-links-grid">
                <a href="#insurance-guide" class="quick-link-card">
                    <div class="quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                    <h3>{{ $isArabic ? 'دليل التأمين' : 'Insurance Guide' }}</h3>
                </a>

                <a href="#how-to-claim" class="quick-link-card">
                    <div class="quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <h3>{{ $isArabic ? 'كيفية تقديم مطالبة' : 'How to File a Claim' }}</h3>
                </a>

                <a href="#payment-methods" class="quick-link-card">
                    <div class="quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                    </div>
                    <h3>{{ $isArabic ? 'طرق الدفع' : 'Payment Methods' }}</h3>
                </a>

                <a href="#contact-us" class="quick-link-card">
                    <div class="quick-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <h3>{{ $isArabic ? 'اتصل بنا' : 'Contact Us' }}</h3>
                </a>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="help-content-section">
        <div class="container">
            {{-- Insurance Guide --}}
            <div id="insurance-guide" class="help-section">
                <h2 class="section-title">{{ $isArabic ? 'دليل التأمين' : 'Insurance Guide' }}</h2>
                <div class="help-cards">
                    <div class="help-card">
                        <h3>{{ $isArabic ? 'كيفية إصدار وثيقة تأمين جديدة' : 'How to Issue a New Insurance Policy' }}</h3>
                        <ol>
                            <li>{{ $isArabic ? 'قم بزيارة الصفحة الرئيسية واختر نوع التأمين المطلوب' : 'Visit the homepage and select the desired insurance type' }}</li>
                            <li>{{ $isArabic ? 'أدخل بيانات المركبة أو البيانات المطلوبة' : 'Enter vehicle or required information' }}</li>
                            <li>{{ $isArabic ? 'اختر شركة التأمين والباقة المناسبة' : 'Choose the insurance company and suitable package' }}</li>
                            <li>{{ $isArabic ? 'أكمل عملية الدفع الإلكتروني' : 'Complete the electronic payment process' }}</li>
                            <li>{{ $isArabic ? 'ستصلك الوثيقة فوراً عبر البريد الإلكتروني والرسائل النصية' : 'You will receive the policy immediately via email and SMS' }}</li>
                        </ol>
                    </div>

                    <div class="help-card">
                        <h3>{{ $isArabic ? 'تجديد الوثيقة' : 'Policy Renewal' }}</h3>
                        <p>
                            {{ $isArabic ? 'سنرسل لك تذكيراً قبل انتهاء وثيقتك بـ 30 يوماً. يمكنك تجديد وثيقتك بنفس الطريقة السابقة أو اختيار شركة تأمين أخرى.' : 'We will send you a reminder 30 days before your policy expires. You can renew your policy the same way or choose another insurance company.' }}
                        </p>
                    </div>

                    <div class="help-card">
                        <h3>{{ $isArabic ? 'طباعة الوثيقة' : 'Print Policy' }}</h3>
                        <p>
                            {{ $isArabic ? 'يمكنك طباعة وثيقتك في أي وقت من خلال الدخول إلى حسابك واختيار "اطبع وثيقتك".' : 'You can print your policy anytime by logging into your account and selecting "Print Your Policy".' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- How to File a Claim --}}
            <div id="how-to-claim" class="help-section">
                <h2 class="section-title">{{ $isArabic ? 'كيفية تقديم مطالبة' : 'How to File a Claim' }}</h2>
                <div class="steps-container">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>{{ $isArabic ? 'التواصل الفوري' : 'Immediate Contact' }}</h4>
                            <p>{{ $isArabic ? 'اتصل بشركة التأمين مباشرة على الرقم الموجود في وثيقتك' : 'Call the insurance company directly at the number on your policy' }}</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>{{ $isArabic ? 'توثيق الحادث' : 'Document the Incident' }}</h4>
                            <p>{{ $isArabic ? 'التقط صور للأضرار واحصل على تقرير من الجهات المختصة إن لزم الأمر' : 'Take photos of damages and obtain a report from relevant authorities if needed' }}</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>{{ $isArabic ? 'تقديم المستندات' : 'Submit Documents' }}</h4>
                            <p>{{ $isArabic ? 'قدم جميع المستندات المطلوبة لشركة التأمين' : 'Submit all required documents to the insurance company' }}</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h4>{{ $isArabic ? 'متابعة المطالبة' : 'Follow Up on Claim' }}</h4>
                            <p>{{ $isArabic ? 'تابع حالة مطالبتك من خلال شركة التأمين' : 'Track your claim status through the insurance company' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Methods --}}
            <div id="payment-methods" class="help-section">
                <h2 class="section-title">{{ $isArabic ? 'طرق الدفع المتاحة' : 'Available Payment Methods' }}</h2>
                <div class="payment-grid">
                    <div class="payment-card">
                        <img src="{{ asset('style_files/shared/Icons/mada.svg') }}" alt="Mada">
                        <p>{{ $isArabic ? 'مدى' : 'Mada' }}</p>
                    </div>
                    <div class="payment-card">
                        <img src="{{ asset('style_files/shared/Icons/visa.svg') }}" alt="Visa">
                        <p>Visa</p>
                    </div>
                    <div class="payment-card">
                        <img src="{{ asset('style_files/shared/Icons/mastercard.svg') }}" alt="Mastercard">
                        <p>Mastercard</p>
                    </div>
                </div>
            </div>

            {{-- Contact Info --}}
            <div id="contact-us" class="help-section contact-section">
                <h2 class="section-title">{{ $isArabic ? 'تواصل معنا' : 'Contact Us' }}</h2>
                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <h4>{{ $isArabic ? 'الهاتف' : 'Phone' }}</h4>
                        <p dir="ltr">920012345</p>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <h4>{{ $isArabic ? 'البريد الإلكتروني' : 'Email' }}</h4>
                        <p dir="ltr">support@bcareinsurance.sa</p>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <h4>{{ $isArabic ? 'ساعات العمل' : 'Working Hours' }}</h4>
                        <p>{{ $isArabic ? 'على مدار الساعة' : '24/7' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .page-container {
        min-height: 100vh;
        background: #f8f9fa;
    }

    .page-hero {
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        padding: 120px 20px 80px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 16px;
        text-align: center;
    }

    .hero-subtitle {
        font-size: 20px;
        color: rgba(255, 255, 255, 0.9);
        text-align: center;
        margin: 0;
    }

    .quick-links-section {
        padding: 40px 20px;
        background: #ffffff;
        margin-top: -40px;
        border-radius: 20px;
        position: relative;
        z-index: 10;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .quick-links-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .quick-link-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .quick-link-card:hover {
        background: #ffffff;
        border-color: #146394;
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(20, 99, 148, 0.15);
    }

    .quick-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .quick-icon svg {
        width: 30px;
        height: 30px;
        stroke: #ffffff;
    }

    .quick-link-card h3 {
        font-size: 16px;
        font-weight: 600;
        color: #146394;
        margin: 0;
    }

    .help-content-section {
        padding: 60px 20px;
    }

    .help-section {
        margin-bottom: 60px;
    }

    .section-title {
        font-size: 32px;
        font-weight: 700;
        color: #146394;
        margin: 0 0 30px;
        padding-bottom: 15px;
        border-bottom: 3px solid #FAA62E;
        display: inline-block;
    }

    .help-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .help-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .help-card h3 {
        font-size: 20px;
        font-weight: 600;
        color: #146394;
        margin: 0 0 16px;
    }

    .help-card ol {
        padding: 0 0 0 20px;
        margin: 0;
    }

    .help-card li {
        margin-bottom: 10px;
        line-height: 1.7;
        color: #4B5563;
    }

    .help-card p {
        font-size: 15px;
        line-height: 1.7;
        color: #4B5563;
        margin: 0;
    }

    .steps-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }

    .step-item {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .step-number {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #146394 0%, #FAA62E 100%);
        color: #ffffff;
        font-size: 28px;
        font-weight: 700;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .step-content h4 {
        font-size: 18px;
        font-weight: 600;
        color: #146394;
        margin: 0 0 12px;
    }

    .step-content p {
        font-size: 14px;
        line-height: 1.6;
        color: #6B7280;
        margin: 0;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
    }

    .payment-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .payment-card img {
        height: 40px;
        margin-bottom: 12px;
    }

    .payment-card p {
        font-size: 14px;
        font-weight: 600;
        color: #4B5563;
        margin: 0;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }

    .contact-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .contact-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .contact-icon svg {
        width: 35px;
        height: 35px;
        stroke: #ffffff;
    }

    .contact-card h4 {
        font-size: 18px;
        font-weight: 600;
        color: #146394;
        margin: 0 0 12px;
    }

    .contact-card p {
        font-size: 16px;
        color: #4B5563;
        margin: 0;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 32px;
        }

        .quick-links-grid {
            grid-template-columns: 1fr 1fr;
        }

        .section-title {
            font-size: 24px;
        }
    }
</style>
@endsection
