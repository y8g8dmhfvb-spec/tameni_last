@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

<footer class="bcare-ref-footer" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="bcare-ref-footer-container">
        <div class="footer-ref-grid">
            <section class="footer-ref-brand" aria-label="{{ $isArabic ? 'معلومات التواصل' : 'Contact information' }}">
                <img
                    loading="lazy"
                    src="{{ asset('style_files/frontend/img/Logo.png') }}"
                    alt="BCare"
                    width="91"
                    height="38"
                    class="footer-ref-logo">

                <a class="footer-ref-phone" href="tel:8001180044">
                    <span class="footer-ref-phone-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 512 512" fill="currentColor">
                            <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                        </svg>
                    </span>
                    <span class="footer-ref-phone-number" dir="ltr">800 11 800 44</span>
                </a>

                <p class="footer-ref-section-label">{{ $isArabic ? 'تابعنا' : 'Follow us' }}</p>
                <div class="footer-ref-socials">
                    <a href="#" class="footer-ref-social" aria-label="{{ $isArabic ? 'فيسبوك' : 'Facebook' }}"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="#" class="footer-ref-social" aria-label="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
                    <a href="#" class="footer-ref-social" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                    <a href="#" class="footer-ref-social" aria-label="X"><i class="fa-brands fa-twitter" aria-hidden="true"></i></a>
                    <a href="#" class="footer-ref-social" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                </div>
            </section>

            <section class="footer-ref-apps" aria-label="{{ $isArabic ? 'التطبيق وطرق الدفع' : 'Apps and payment methods' }}">
                <p class="footer-ref-section-label">{{ $isArabic ? 'حمّل التطبيق' : 'Download the app' }}</p>
                <div class="footer-ref-stores">
                    <img loading="lazy" src="{{ asset('style_files/frontend/img/partner/apple store.svg') }}" alt="App Store" width="96" height="32">
                    <img loading="lazy" src="{{ asset('style_files/frontend/img/partner/huawei store.svg') }}" alt="AppGallery" width="96" height="32">
                    <img loading="lazy" src="{{ asset('style_files/frontend/img/icon/google store.svg') }}" alt="Google Play" width="96" height="32">
                </div>

                <p class="footer-ref-section-label">{{ $isArabic ? 'طرق الدفع' : 'Payment methods' }}</p>
                <div class="footer-ref-payments">
                    <img
                        loading="lazy"
                        src="{{ asset('style_files/shared/Icons/PaymentMethods1.svg') }}"
                        alt="{{ $isArabic ? 'طرق الدفع: مدى، سداد، Visa، Mastercard، Apple Pay، American Express، تابي' : 'Payment methods: Mada, Sadad, Visa, Mastercard, Apple Pay, American Express, Tabby' }}"
                        width="513"
                        height="40">
                </div>
            </section>

            <nav aria-label="{{ $isArabic ? 'منتجات الأفراد' : 'Personal products' }}">
                <h2 class="footer-ref-column-title">{{ $isArabic ? 'منتجات الأفراد' : 'Personal products' }}</h2>
                <ul class="footer-ref-links">
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'تأمين المركبات' : 'Motor insurance' }}</a></li>
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'تأمين السفر' : 'Travel insurance' }}</a></li>
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'تأمين الأخطاء الطبية' : 'Medical malpractice insurance' }}</a></li>
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'العمالة المنزلية' : 'Domestic workers insurance' }}</a></li>
                </ul>
            </nav>

            <nav aria-label="{{ $isArabic ? 'مصادر' : 'Resources' }}">
                <h2 class="footer-ref-column-title">{{ $isArabic ? 'مصادر' : 'Resources' }}</h2>
                <ul class="footer-ref-links">
                    <li><a href="{{ route('print-insurance') }}">{{ $isArabic ? 'اطبع وثيقتك' : 'Print your policy' }}</a></li>
                    <li><a href="{{ route('cancellation-policy') }}">{{ $isArabic ? 'إلغاء الوثيقة' : 'Cancel a policy' }}</a></li>
                    <li><a href="{{ route('insurance-authority-rules') }}">{{ $isArabic ? 'هيئة التأمين' : 'Insurance Authority' }}</a></li>
                </ul>
            </nav>

            <nav aria-label="{{ $isArabic ? 'الشركة' : 'Company' }}">
                <h2 class="footer-ref-column-title">{{ $isArabic ? 'الشركة' : 'Company' }}</h2>
                <ul class="footer-ref-links">
                    <li><a href="{{ route('about-us') }}">{{ $isArabic ? 'من نحن' : 'About us' }}</a></li>
                    <li><a href="{{ route('careers') }}">{{ $isArabic ? 'توظيف' : 'Careers' }}</a></li>
                    <li><a href="{{ route('help-center') }}">{{ $isArabic ? 'مركز المساعدة' : 'Help center' }}</a></li>
                    <li><a href="{{ route('faq') }}">{{ $isArabic ? 'الأسئلة الشائعة' : 'FAQ' }}</a></li>
                </ul>
            </nav>
        </div>

        <div class="footer-ref-legal">
            <span>© {{ date('Y') }} {{ $isArabic ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' }}</span>
            <div class="footer-ref-legal-links">
                <a href="{{ route('privacy-policy') }}">{{ $isArabic ? 'سياسة الخصوصية' : 'Privacy policy' }}</a>
                <a href="{{ route('terms-conditions') }}">{{ $isArabic ? 'الشروط والأحكام' : 'Terms and conditions' }}</a>
            </div>
        </div>

        <p class="footer-ref-license">
            {{ $isArabic
                ? 'شركة مرخصة لوساطة التأمين والوساطة التأمينية الإلكترونية، وتزاول أعمالها تحت إشراف ورقابة هيئة التأمين.'
                : 'Licensed for insurance brokerage and electronic insurance brokerage, operating under the supervision and control of the Insurance Authority.' }}
        </p>
    </div>
</footer>
