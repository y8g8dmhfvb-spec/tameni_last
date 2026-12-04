@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الأسئلة الشائعة - بي كير للتأمين' : 'FAQ - BCare Insurance')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<div class="page-container {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="container">
            <h1 class="hero-title">{{ $isArabic ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}</h1>
            <p class="hero-subtitle">
                {{ $isArabic ? 'إجابات سريعة لأهم الأسئلة' : 'Quick Answers to Your Top Questions' }}
            </p>
        </div>
    </section>

    {{-- FAQ Content --}}
    <section class="faq-section">
        <div class="container">
            {{-- General Questions --}}
            <div class="faq-category">
                <h2 class="category-title">{{ $isArabic ? 'أسئلة عامة' : 'General Questions' }}</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'ما هي بي كير للتأمين؟' : 'What is BCare Insurance?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    بي كير هي منصة رقمية متطورة تقدم خدمات التأمين الإلكتروني في المملكة العربية السعودية. نوفر حلول تأمينية شاملة للمركبات والصحة والسفر من خلال منصة سهلة الاستخدام.
                                @else
                                    BCare is an advanced digital platform providing electronic insurance services in Saudi Arabia. We offer comprehensive insurance solutions for vehicles, health, and travel through an easy-to-use platform.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'كيف يمكنني إصدار وثيقة تأمين؟' : 'How can I issue an insurance policy?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    يمكنك إصدار وثيقة تأمين في دقائق من خلال موقعنا الإلكتروني. اختر نوع التأمين، أدخل البيانات المطلوبة، اختر الشركة والباقة المناسبة، ثم أكمل عملية الدفع.
                                @else
                                    You can issue an insurance policy in minutes through our website. Select the insurance type, enter the required information, choose the company and suitable package, then complete the payment process.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'هل خدماتكم متاحة على مدار الساعة؟' : 'Are your services available 24/7?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    نعم، منصتنا الإلكترونية متاحة على مدار الساعة لإصدار وإدارة وثائق التأمين. كما أن فريق الدعم متاح للإجابة على استفساراتك في أي وقت.
                                @else
                                    Yes, our electronic platform is available 24/7 for issuing and managing insurance policies. Our support team is also available to answer your questions anytime.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Insurance Policy Questions --}}
            <div class="faq-category">
                <h2 class="category-title">{{ $isArabic ? 'أسئلة حول الوثائق' : 'Policy Questions' }}</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'متى تصبح الوثيقة سارية المفعول؟' : 'When does the policy become effective?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    تصبح الوثيقة سارية المفعول فوراً بعد إتمام عملية الدفع واستلام تأكيد الإصدار من شركة التأمين.
                                @else
                                    The policy becomes effective immediately after completing the payment and receiving issuance confirmation from the insurance company.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'كيف أحصل على نسخة من وثيقتي؟' : 'How do I get a copy of my policy?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    تستلم نسخة إلكترونية من الوثيقة عبر البريد الإلكتروني والرسائل النصية فوراً. يمكنك أيضاً تحميلها من حسابك على المنصة في أي وقت.
                                @else
                                    You receive an electronic copy of the policy via email and SMS immediately. You can also download it from your account on the platform anytime.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'هل يمكنني إلغاء الوثيقة بعد إصدارها؟' : 'Can I cancel the policy after issuance?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    نعم، يمكنك إلغاء الوثيقة خلال فترة محددة وفقاً لشروط شركة التأمين. يرجى مراجعة سياسة الإلغاء للحصول على التفاصيل الكاملة.
                                @else
                                    Yes, you can cancel the policy within a specified period according to the insurance company's terms. Please review the cancellation policy for full details.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Questions --}}
            <div class="faq-category">
                <h2 class="category-title">{{ $isArabic ? 'أسئلة حول الدفع' : 'Payment Questions' }}</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'ما هي طرق الدفع المتاحة؟' : 'What payment methods are available?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    نقبل الدفع عبر مدى، فيزا، ماستركارد، أمريكان إكسبريس، وتابي للتقسيط.
                                @else
                                    We accept payment via Mada, Visa, Mastercard, American Express, and Tabby for installments.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'هل الدفع آمن؟' : 'Is payment secure?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    نعم، نستخدم أعلى معايير الأمان لحماية معلوماتك المالية. جميع المعاملات مشفرة وآمنة بنسبة 100%.
                                @else
                                    Yes, we use the highest security standards to protect your financial information. All transactions are encrypted and 100% secure.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'هل يمكنني الدفع بالتقسيط؟' : 'Can I pay in installments?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    نعم، نوفر خيار الدفع بالتقسيط عبر تابي لبعض أنواع التأمين والمبالغ المؤهلة.
                                @else
                                    Yes, we offer installment payment through Tabby for some insurance types and eligible amounts.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Claims Questions --}}
            <div class="faq-category">
                <h2 class="category-title">{{ $isArabic ? 'أسئلة حول المطالبات' : 'Claims Questions' }}</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'كيف أقدم مطالبة؟' : 'How do I file a claim?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    اتصل بشركة التأمين فوراً على الرقم الموجود في وثيقتك، وثّق الحادث بالصور والتقارير، ثم قدم المستندات المطلوبة.
                                @else
                                    Call the insurance company immediately at the number on your policy, document the incident with photos and reports, then submit the required documents.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>{{ $isArabic ? 'كم يستغرق معالجة المطالبة؟' : 'How long does claim processing take?' }}</h3>
                            <span class="faq-icon">+</span>
                        </div>
                        <div class="faq-answer">
                            <p>
                                @if($isArabic)
                                    تختلف المدة حسب نوع المطالبة وشركة التأمين، لكن معظم المطالبات تُعالج خلال 3-7 أيام عمل.
                                @else
                                    The duration varies depending on the claim type and insurance company, but most claims are processed within 3-7 business days.
                                @endif
                            </p>
                        </div>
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
        max-width: 1000px;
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

    .faq-section {
        padding: 60px 20px;
    }

    .faq-category {
        margin-bottom: 50px;
    }

    .category-title {
        font-size: 28px;
        font-weight: 700;
        color: #146394;
        margin: 0 0 25px;
        padding-bottom: 12px;
        border-bottom: 3px solid #FAA62E;
        display: inline-block;
    }

    .faq-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .faq-item {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .faq-question {
        padding: 20px 25px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        user-select: none;
        transition: background 0.3s ease;
    }

    .faq-question:hover {
        background: #f8f9fa;
    }

    .faq-question h3 {
        font-size: 18px;
        font-weight: 600;
        color: #146394;
        margin: 0;
        flex: 1;
    }

    .faq-icon {
        font-size: 28px;
        font-weight: 300;
        color: #146394;
        transition: transform 0.3s ease;
        width: 30px;
        text-align: center;
    }

    .faq-item.active .faq-icon {
        transform: rotate(45deg);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, padding 0.4s ease;
        padding: 0 25px;
    }

    .faq-item.active .faq-answer {
        max-height: 500px;
        padding: 0 25px 20px;
    }

    .faq-answer p {
        font-size: 16px;
        line-height: 1.8;
        color: #4B5563;
        margin: 0;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 32px;
        }

        .category-title {
            font-size: 22px;
        }

        .faq-question h3 {
            font-size: 16px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            
            question.addEventListener('click', () => {
                // Toggle current item
                item.classList.toggle('active');
                
                // Optional: Close other items
                // faqItems.forEach(otherItem => {
                //     if (otherItem !== item) {
                //         otherItem.classList.remove('active');
                //     }
                // });
            });
        });
    });
</script>
@endsection
