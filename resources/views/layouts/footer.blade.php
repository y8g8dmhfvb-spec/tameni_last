@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
    $paymentMethods = [
        ['file' => 'tabby.svg', 'alt' => 'Tabby'],
        ['file' => 'amex.svg', 'alt' => 'American Express'],
        ['file' => 'mada.svg', 'alt' => 'Mada'],
        ['file' => 'sadad.svg', 'alt' => 'Sadad'],
        ['file' => 'visa.svg', 'alt' => 'Visa'],
        ['file' => 'mastercard.svg', 'alt' => 'Mastercard'],
        ['file' => 'applepay.png', 'alt' => 'Apple Pay'],
    ];
@endphp

<footer class="bcare-ref-footer" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="bcare-ref-footer-container">
        <section class="footer-ref-mobile-payment" aria-label="{{ $isArabic ? 'طرق الدفع' : 'Payment methods' }}">
            <p class="footer-ref-mobile-payment-title">{{ $isArabic ? 'طرق الدفع' : 'Payment methods' }}</p>
            <div class="footer-ref-payment-icons" aria-label="{{ $isArabic ? 'طرق الدفع المتاحة' : 'Available payment methods' }}">
                @foreach ($paymentMethods as $method)
                    <img
                        loading="lazy"
                        src="{{ asset('style_files/shared/Icons/payments/' . $method['file']) }}"
                        alt="{{ $method['alt'] }}"
                        width="46"
                        height="29"
                        class="footer-ref-payment-icon">
                @endforeach
            </div>
        </section>

        <div class="footer-ref-grid">
            <section class="footer-ref-brand mobile-centered" aria-label="{{ $isArabic ? 'معلومات التواصل' : 'Contact information' }}">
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
                    <a href="#" class="footer-ref-social" aria-label="{{ $isArabic ? 'فيسبوك' : 'Facebook' }}">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 320 512"><path fill="currentColor" d="M279.1 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.4 0 225.4 0c-73.22 0-121.1 44.38-121.1 124.7v70.62H22.89V288h81.39v224h100.2V288z"/></svg>
                    </a>
                    <a href="#" class="footer-ref-social" aria-label="YouTube">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 576 512"><path fill="currentColor" d="M549.7 124.1c-6.281-23.65-24.79-42.28-48.28-48.6C458.8 64 288 64 288 64S117.2 64 74.63 75.49c-23.5 6.322-42 24.95-48.28 48.6-11.41 42.87-11.41 132.3-11.41 132.3s0 89.44 11.41 132.3c6.281 23.65 24.79 41.5 48.28 47.82C117.2 448 288 448 288 448s170.8 0 213.4-11.49c23.5-6.321 42-24.17 48.28-47.82 11.41-42.87 11.41-132.3 11.41-132.3s0-89.44-11.41-132.3zm-317.5 213.5V175.2l142.7 81.21-142.7 81.2z"/></svg>
                    </a>
                    <a href="#" class="footer-ref-social" aria-label="LinkedIn">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 448 512"><path fill="currentColor" d="M100.3 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.6 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.3 61.9 111.3 142.3V448z"/></svg>
                    </a>
                    <a href="#" class="footer-ref-social" aria-label="X">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 512 512"><path fill="currentColor" d="M459.4 151.7c.325 4.548.325 9.097.325 13.65 0 138.7-105.6 298.6-298.6 298.6-59.45 0-114.7-17.22-161.1-47.11 8.447.974 16.57 1.299 25.34 1.299 49.06 0 94.21-16.57 130.3-44.83-46.13-.975-84.79-31.19-98.11-72.77 6.498.974 12.99 1.624 19.82 1.624 9.421 0 18.84-1.3 27.61-3.573-48.08-9.747-84.14-51.98-84.14-102.1v-1.299c13.97 7.797 30.21 12.67 47.43 13.32-28.26-18.84-46.78-51.01-46.78-87.39 0-19.49 5.197-37.36 14.29-52.95 51.65 63.67 129.3 105.3 216.4 109.8-1.624-7.797-2.599-15.92-2.599-24.04 0-57.83 46.78-104.9 104.9-104.9 30.21 0 57.5 12.67 76.67 33.14 23.72-4.548 46.46-13.32 66.6-25.34-7.798 24.37-24.37 44.83-46.13 57.83 21.12-2.273 41.58-8.122 60.43-16.24-14.29 20.79-32.16 39.31-52.63 54.25z"/></svg>
                    </a>
                    <a href="#" class="footer-ref-social" aria-label="Instagram">
                        <svg aria-hidden="true" focusable="false" viewBox="0 0 448 512"><path fill="currentColor" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>
                    </a>
                </div>
            </section>

            <section class="footer-ref-apps mobile-centered" aria-label="{{ $isArabic ? 'التطبيق وطرق الدفع' : 'Apps and payment methods' }}">
                <p class="footer-ref-section-label">{{ $isArabic ? 'حمّل التطبيق' : 'Download the app' }}</p>
                <div class="footer-ref-stores">
                    <img loading="lazy" src="{{ asset('style_files/frontend/img/partner/apple store.svg') }}" alt="App Store" width="96" height="32">
                    <img loading="lazy" src="{{ asset('style_files/frontend/img/partner/huawei store.svg') }}" alt="AppGallery" width="96" height="32">
                    <img loading="lazy" src="{{ asset('style_files/frontend/img/icon/google store.svg') }}" alt="Google Play" width="96" height="32">
                </div>

                <p class="footer-ref-section-label">{{ $isArabic ? 'طرق الدفع' : 'Payment methods' }}</p>
                <div class="footer-ref-payments">
                    <div class="footer-ref-payment-icons">
                        @foreach ($paymentMethods as $method)
                            <img
                                loading="lazy"
                                src="{{ asset('style_files/shared/Icons/payments/' . $method['file']) }}"
                                alt="{{ $method['alt'] }}"
                                width="46"
                                height="29"
                                class="footer-ref-payment-icon">
                        @endforeach
                    </div>
                </div>
            </section>

            <nav class="footer-ref-desktop-column" aria-label="{{ $isArabic ? 'منتجات الأفراد' : 'Personal products' }}">
                <h2 class="footer-ref-column-title mobile-centered">{{ $isArabic ? 'منتجات الأفراد' : 'Personal products' }}</h2>
                <ul class="footer-ref-links">
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'تأمين المركبات' : 'Motor insurance' }}</a></li>
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'تأمين السفر' : 'Travel insurance' }}</a></li>
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'تأمين الأخطاء الطبية' : 'Medical malpractice insurance' }}</a></li>
                    <li><a href="{{ url('/') }}">{{ $isArabic ? 'العمالة المنزلية' : 'Domestic workers insurance' }}</a></li>
                </ul>
            </nav>

            <nav class="footer-ref-desktop-column" aria-label="{{ $isArabic ? 'مصادر' : 'Resources' }}">
                <h2 class="footer-ref-column-title mobile-centered">{{ $isArabic ? 'مصادر' : 'Resources' }}</h2>
                <ul class="footer-ref-links">
                    <li><a href="{{ route('print-insurance') }}">{{ $isArabic ? 'اطبع وثيقتك' : 'Print your policy' }}</a></li>
                    <li><a href="{{ route('cancellation-policy') }}">{{ $isArabic ? 'إلغاء الوثيقة' : 'Cancel a policy' }}</a></li>
                    <li><a href="{{ route('insurance-authority-rules') }}">{{ $isArabic ? 'هيئة التأمين' : 'Insurance Authority' }}</a></li>
                </ul>
            </nav>

            <nav class="footer-ref-desktop-column" aria-label="{{ $isArabic ? 'الشركة' : 'Company' }}">
                <h2 class="footer-ref-column-title mobile-centered">{{ $isArabic ? 'الشركة' : 'Company' }}</h2>
                <ul class="footer-ref-links">
                    <li><a href="{{ route('about-us') }}">{{ $isArabic ? 'من نحن' : 'About us' }}</a></li>
                    <li><a href="{{ route('careers') }}">{{ $isArabic ? 'توظيف' : 'Careers' }}</a></li>
                    <li><a href="{{ route('help-center') }}">{{ $isArabic ? 'مركز المساعدة' : 'Help center' }}</a></li>
                    <li><a href="{{ route('faq') }}">{{ $isArabic ? 'الأسئلة الشائعة' : 'FAQ' }}</a></li>
                </ul>
            </nav>
        </div>

        <div class="footer-ref-mobile-accordions">
            <details class="footer-ref-mobile-accordion">
                <summary>
                    <span>{{ $isArabic ? 'منتجات الأفراد' : 'Personal products' }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
                    </svg>
                </summary>
                <nav aria-label="{{ $isArabic ? 'منتجات الأفراد' : 'Personal products' }}">
                    <a href="{{ url('/') }}">{{ $isArabic ? 'تأمين المركبات' : 'Motor insurance' }}</a>
                    <a href="https://travel.bcare.com.sa" target="_blank" rel="noopener noreferrer">{{ $isArabic ? 'تأمين السفر' : 'Travel insurance' }}</a>
                    <a href="https://mm.bcare.com.sa" target="_blank" rel="noopener noreferrer">{{ $isArabic ? 'تأمين الأخطاء الطبية' : 'Medical malpractice insurance' }}</a>
                    <a href="https://helpers.bcare.com.sa" target="_blank" rel="noopener noreferrer">{{ $isArabic ? 'العمالة المنزلية' : 'Domestic workers insurance' }}</a>
                </nav>
            </details>

            <details class="footer-ref-mobile-accordion">
                <summary>
                    <span>{{ $isArabic ? 'مصادر' : 'Resources' }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
                    </svg>
                </summary>
                <nav aria-label="{{ $isArabic ? 'مصادر' : 'Resources' }}">
                    <a href="https://blog.bcare.com.sa/" target="_blank" rel="noopener noreferrer">{{ $isArabic ? 'المدونة' : 'Blog' }}</a>
                    <a href="{{ route('cancellation-policy') }}">{{ $isArabic ? 'إلغاء الوثيقة' : 'Cancel a policy' }}</a>
                    <a href="{{ route('print-insurance') }}">{{ $isArabic ? 'اطبع وثيقتك' : 'Print your policy' }}</a>
                    <a href="{{ route('insurance-authority-rules') }}">{{ $isArabic ? 'هيئة التأمين' : 'Insurance Authority' }}</a>
                </nav>
            </details>

            <details class="footer-ref-mobile-accordion">
                <summary>
                    <span>{{ $isArabic ? 'الشركة' : 'Company' }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="m19.5 8.25-7.5 7.5-7.5-7.5"></path>
                    </svg>
                </summary>
                <nav aria-label="{{ $isArabic ? 'الشركة' : 'Company' }}">
                    <a href="{{ route('about-us') }}">{{ $isArabic ? 'عن بي كير' : 'About BCare' }}</a>
                    <a href="{{ route('careers') }}">{{ $isArabic ? 'توظيف' : 'Careers' }}</a>
                    <a href="{{ route('help-center') }}">{{ $isArabic ? 'مركز المساعدة' : 'Help center' }}</a>
                    <a href="{{ route('faq') }}">{{ $isArabic ? 'الأسئلة الشائعة' : 'FAQ' }}</a>
                </nav>
            </details>
        </div>

        <div class="footer-ref-legal">
            <span>© {{ date('Y') }} {{ $isArabic ? 'شركة عناية الوسيط لوساطة التأمين. جميع الحقوق محفوظة.' : 'Inaya Broker for Insurance Brokerage. All rights reserved.' }}</span>
            <div class="footer-ref-legal-links">
                <a href="{{ route('privacy-policy') }}">{{ $isArabic ? 'سياسة الخصوصية' : 'Privacy policy' }}</a>
                <a href="{{ route('terms-conditions') }}">{{ $isArabic ? 'الشروط والأحكام' : 'Terms and conditions' }}</a>
            </div>
        </div>

        <p class="footer-ref-license">
            {{ $isArabic
                ? 'شركة عناية الوسيط لوساطة التأمين ووساطة التأمين الإلكتروني شركة مرخصة من هيئة التأمين بموجب ترخيص الوساطة التأمينية والوساطة التأمينية الإلكترونية رقم (و س ط/ش/20152/80)، وتزاول أعمالها تحت إشراف ورقابة هيئة التأمين.'
                : 'Inaya Broker for insurance and electronic insurance brokerage is licensed by the Insurance Authority under insurance brokerage and electronic insurance brokerage license no. (W S T/S/20152/80), and operates under the supervision and control of the Insurance Authority.' }}
        </p>
    </div>
</footer>
