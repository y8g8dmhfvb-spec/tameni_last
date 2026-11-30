<header class="bcare-header responsive-container">
    <div class="header-content">
        {{-- Language Switcher - تبديل المكان: يصبح في اليسار للعربي ويمين للإنجليزي --}}
        <div class="language-section">
            <button type="button" class="language-button" id="langSwitchBtn" aria-label="Switch Language">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: -2px; margin-inline-end: 4px;">
                    <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm7.5-6.923c-.67.204-1.335.82-1.887 1.855A7.97 7.97 0 0 0 5.145 4H7.5V1.077zM4.09 4a9.267 9.267 0 0 1 .64-1.539 6.7 6.7 0 0 1 .597-.933A7.025 7.025 0 0 0 2.255 4H4.09zm-.582 3.5c.03-.87.218-1.706.536-2.5H1.478A7.02 7.02 0 0 0 1 8c0 .34.028.675.08 1h2.524c-.06-.328-.094-.657-.096-1zm.39 3.5H1.478a7.02 7.02 0 0 0 2.612 2.5c-.318-.794-.506-1.63-.536-2.5zm1.539 3.5c.552 1.035 1.218 1.65 1.887 1.855V12H5.145c.148.65.378 1.272.69 1.855zM7.5 11h-3.41c-.08-.646-.124-1.312-.124-2s.044-1.354.124-2H7.5v4zm1 0V7h3.41c.08.646.124 1.312.124 2s-.044 1.354-.124 2H8.5zm0 1v2.923c.67-.204 1.335-.82 1.887-1.855.312-.583.542-1.205.69-1.855H8.5zm3.41-8H9.5V1.077c.67.204 1.335.82 1.887 1.855.312.583.542 1.205.69 1.855zm1.538-2.472A7.025 7.025 0 0 0 11.91 1.528c.205.284.412.599.597.933.25.467.464.982.64 1.539h1.835a7.02 7.02 0 0 0-2.612-2.5zM12.91 5.5c.318.794.506 1.63.536 2.5-.002.343-.036.672-.096 1h2.524c.052-.325.08-.66.08-1 0-.87-.218-1.706-.536-2.5h-2.508zm.536 3.5c-.03.87-.218 1.706-.536 2.5h2.434A7.02 7.02 0 0 0 15 8c0-.34-.028-.675-.08-1h-2.524c.06.328.094.657.096 1z"/>
                </svg>
                <span>{{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}</span>
            </button>
        </div>
        
        <div class="logo-section">
            <a href="{{ url('/') }}" aria-label="BCare" class="logo-link">
                <img src="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}" alt="BCare" class="logo">
            </a>
        </div>
        
        {{-- Menu Icon - تبديل المكان: يصبح في اليمين للعربي ويسار للإنجليزي --}}
        <div class="menu-section">
            <button class="menu-button" id="burgerMenuBtn" aria-label="Menu">
                <svg class="menu-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</header>

{{-- Burger Menu Sidebar --}}
<div class="bcare-sidebar-overlay" id="sidebarOverlay"></div>
<aside class="bcare-sidebar {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" id="burgerSidebar">
    <div class="sidebar-header">
        <img src="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}" alt="BCare" class="sidebar-logo">
        <button class="sidebar-close" id="sidebarCloseBtn" aria-label="Close Menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            {{-- الرئيسية --}}
            <li class="sidebar-menu-item">
                <a href="{{ url('/') }}" class="sidebar-link active">
                    <svg class="sidebar-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-divider"></div>
        
        {{-- عن بي كير / About BCare --}}
        <div class="sidebar-section">
            <h4 class="sidebar-section-title">{{ app()->getLocale() === 'ar' ? 'عن بي كير' : 'About BCare' }}</h4>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item">
                    <a href="{{ route('about-us') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'من نحن' : 'About Us' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('vision-mission') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'رؤيتنا ورسالتنا' : 'Our Vision & Mission' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('our-team') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'فريق العمل' : 'Our Team' }}</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-divider"></div>
        
        {{-- خدماتنا / Our Services --}}
        <div class="sidebar-section">
            <h4 class="sidebar-section-title">{{ app()->getLocale() === 'ar' ? 'خدماتنا' : 'Our Services' }}</h4>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item">
                    <a href="{{ url('/') }}#vehicles-tab" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'تأمين السيارات' : 'Car Insurance' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ url('/') }}#medical-tab" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'التأمين الصحي' : 'Health Insurance' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ url('/') }}#travel-tab" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'تأمين السفر' : 'Travel Insurance' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('print-insurance') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'اطبع وثيقتك' : 'Print Your Policy' }}</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-divider"></div>
        
        {{-- الدعم والمساعدة / Support & Help --}}
        <div class="sidebar-section">
            <h4 class="sidebar-section-title">{{ app()->getLocale() === 'ar' ? 'الدعم والمساعدة' : 'Support & Help' }}</h4>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item">
                    <a href="{{ route('help-center') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'مركز المساعدة' : 'Help Center' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('faq') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'الأسئلة الشائعة' : 'FAQ' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('complaints') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'رفع شكوى' : 'Submit Complaint' }}</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-divider"></div>
        
        {{-- الشروط والسياسات / Terms & Policies --}}
        <div class="sidebar-section">
            <h4 class="sidebar-section-title">{{ app()->getLocale() === 'ar' ? 'الشروط والسياسات' : 'Terms & Policies' }}</h4>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item">
                    <a href="{{ route('terms-conditions') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('privacy-policy') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('cancellation-policy') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'سياسة الإلغاء' : 'Cancellation Policy' }}</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('insurance-authority-rules') }}" class="sidebar-link sidebar-link-small">
                        <span>{{ app()->getLocale() === 'ar' ? 'قواعد هيئة التأمين' : 'Insurance Authority Rules' }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <p class="sidebar-footer-text">{{ app()->getLocale() === 'ar' ? '© 2025 بي كير للتأمين' : '© 2025 BCare Insurance' }}</p>
        <p class="sidebar-footer-version">{{ app()->getLocale() === 'ar' ? 'الإصدار 2.0' : 'Version 2.0' }}</p>
    </div>
</aside>

<style>
    /* ═══════════════════════════════════════════════════════════════
       BCare Header - Professional Design System
       ═══════════════════════════════════════════════════════════════ */
    
    .bcare-header {
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        padding: 16px 0;
        position: sticky;
        top: 0;
        width: 100%;
        z-index: 1000;
        border-bottom: 1px solid rgba(20, 99, 148, 0.08);
        animation: headerSlideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes headerSlideDown {
        from {
            opacity: 0;
            transform: translateY(-100%);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .responsive-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 0 30px;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    /* RTL (Arabic): Menu on right, Language on left */
    html[lang="ar"] .header-content {
        direction: rtl;
    }

    /* LTR (English): Menu on left, Language on right */
    html[lang="en"] .header-content {
        direction: ltr;
    }

    /* ═══════════════════════════════════════════════════════════════
       Menu Section - BCare Style
       ═══════════════════════════════════════════════════════════════ */
    
    .menu-section {
        flex: 0 0 auto;
        position: relative;
    }

    .menu-button {
        background: transparent;
        border: none;
        padding: 0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .menu-button:hover {
        transform: scale(1.1);
    }

    .menu-button:active {
        transform: scale(0.95);
    }

    .menu-icon-svg {
        width: 28px;
        height: 28px;
        color: #275C86;
        transition: all 0.3s ease;
    }

    .menu-button:hover .menu-icon-svg {
        color: #1e4a6b;
    }

    /* ═══════════════════════════════════════════════════════════════
       Logo Section
       ═══════════════════════════════════════════════════════════════ */
    
    .logo-section {
        flex: 1 1 auto;
        text-align: center;
    }

    .logo {
        height: 44px;
        width: auto;
        max-width: 140px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.08));
    }

    .logo:hover {
        transform: scale(1.05);
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.12));
    }

    /* ═══════════════════════════════════════════════════════════════
       Language Button - BCare Professional Style
       ═══════════════════════════════════════════════════════════════ */
    
    .language-section {
        flex: 0 0 auto;
    }

    .language-button {
        background: transparent;       /* تغيير من #ffffff إلى transparent - بدون لون */
        color: #275C86;
        border: 2px solid rgba(39, 92, 134, 0.15);
        border-radius: 8px;
        padding: 10px 22px;
        font-weight: 700;
        font-size: 14px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        min-width: 65px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(39, 92, 134, 0.15);
        letter-spacing: 0.3px;
        position: relative;
        overflow: hidden;
    }

    .language-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(39, 92, 134, 0.1), transparent);
        transition: left 0.5s;
    }

    .language-button:hover::before {
        left: 100%;
    }

    .language-button:hover {
        background: rgba(39, 92, 134, 0.08);  /* خلفية خفيفة عند الـ hover بدلاً من f5f5f5 */
        color: #1e4a6b;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(39, 92, 134, 0.3);
    }

    .language-button:active {
        transform: translateY(0);
        background: rgba(39, 92, 134, 0.12);  /* خلفية أغمق قليلاً عند الضغط */
        box-shadow: 0 6px 16px rgba(39, 92, 134, 0.3);
    }

    /* ═══════════════════════════════════════════════════════════════
       Burger Menu Sidebar - Professional Design
       ═══════════════════════════════════════════════════════════════ */

    /* Overlay */
    .bcare-sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1998;
    }

    .bcare-sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    /* Sidebar Container */
    .bcare-sidebar {
        position: fixed;
        top: 0;
        width: 320px;
        max-width: 85vw;
        height: 100vh;
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        box-shadow: -4px 0 24px rgba(0, 0, 0, 0.15);
        z-index: 1999;
        transform: translateX(-100%);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-y: auto;
        overflow-x: hidden;
    }

    .bcare-sidebar.rtl {
        right: 0;
        transform: translateX(100%);
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
    }

    .bcare-sidebar.ltr {
        left: 0;
        transform: translateX(-100%);
    }

    .bcare-sidebar.active {
        transform: translateX(0);
    }

    /* Sidebar Header */
    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        border-bottom: 3px solid #FAA62E;
    }

    .sidebar-logo {
        height: 40px;
        width: auto;
        filter: brightness(0) invert(1);
    }

    .sidebar-close {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .sidebar-close svg {
        width: 20px;
        height: 20px;
        stroke: #ffffff;
    }

    .sidebar-close:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: rotate(90deg);
    }

    .sidebar-close:active {
        transform: rotate(90deg) scale(0.9);
    }

    /* Sidebar Navigation */
    .sidebar-nav {
        padding: 16px 0;
        height: calc(100vh - 160px);  /* طرح الـ header والـ footer */
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Custom Scrollbar */
    .sidebar-nav::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: rgba(20, 99, 148, 0.05);
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(20, 99, 148, 0.3);
        border-radius: 3px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb:hover {
        background: rgba(20, 99, 148, 0.5);
    }

    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sidebar-menu-item {
        margin: 0;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 24px;
        color: #1F2937;
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .sidebar-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 4px;
        height: 100%;
        background: #FAA62E;
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .bcare-sidebar.rtl .sidebar-link::before {
        left: auto;
        right: 0;
    }

    .sidebar-link:hover::before,
    .sidebar-link.active::before {
        transform: scaleY(1);
    }

    .sidebar-link:hover {
        background: rgba(20, 99, 148, 0.08);
        color: #146394;
    }

    .sidebar-link.active {
        background: rgba(20, 99, 148, 0.12);
        color: #146394;
        font-weight: 600;
    }

    .sidebar-icon {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        stroke: currentColor;
        transition: transform 0.3s ease;
    }

    .sidebar-link:hover .sidebar-icon {
        transform: scale(1.15);
    }

    .sidebar-link.active .sidebar-icon {
        stroke: #146394;
    }

    /* Sidebar Divider */
    .sidebar-divider {
        height: 1px;
        background: linear-gradient(90deg, 
            transparent 0%, 
            rgba(20, 99, 148, 0.2) 50%, 
            transparent 100%
        );
        margin: 12px 24px;
    }

    /* Sidebar Section (للأقسام الجديدة من Footer) */
    .sidebar-section {
        padding: 0;
        margin: 0;
    }

    .sidebar-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #146394;
        padding: 12px 24px 8px;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(20, 99, 148, 0.05);
    }

    /* روابط فرعية أصغر */
    .sidebar-link-small {
        padding: 10px 24px 10px 40px;  /* إزاحة لليمين للعربي */
        font-size: 14px;
        font-weight: 400;
        gap: 0;
    }

    .bcare-sidebar.ltr .sidebar-link-small {
        padding: 10px 40px 10px 24px;  /* إزاحة لليسار للإنجليزي */
    }

    .sidebar-link-small::before {
        width: 3px;  /* خط أصغر */
    }

    /* Sidebar Footer */
    .sidebar-footer {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 16px 24px;
        background: rgba(20, 99, 148, 0.05);
        border-top: 1px solid rgba(20, 99, 148, 0.1);
    }

    .sidebar-footer-text {
        font-size: 12px;
        color: #6B7280;
        margin: 0 0 4px 0;
        text-align: center;
    }

    .sidebar-footer-version {
        font-size: 11px;
        color: #9CA3AF;
        margin: 0;
        text-align: center;
        font-weight: 600;
    }

    /* ═══════════════════════════════════════════════════════════════
       Responsive Design - Mobile First
       ═══════════════════════════════════════════════════════════════ */

    /* Tablet (768px and below) */
    @media (max-width: 768px) {
        .bcare-header {
            padding: 14px 0;
        }

        .responsive-container {
            padding: 0 20px;
        }

        .header-content {
            gap: 16px;
        }

        .menu-button {
            padding: 9px;
        }

        .menu-icon-svg {
            width: 22px;
            height: 22px;
        }

        .logo {
            height: 36px;
            max-width: 100px;
        }

        .language-button {
            padding: 9px 18px;
            font-size: 13px;
            min-width: 58px;
        }
    }

    /* Mobile (480px and below) */
    @media (max-width: 480px) {
        .bcare-header {
            padding: 12px 0;
        }

        .responsive-container {
            padding: 0 16px;
        }

        .header-content {
            gap: 12px;
        }

        .menu-button {
            padding: 8px;
            border-radius: 6px;
        }

        .menu-icon-svg {
            width: 20px;
            height: 20px;
        }

        .logo {
            height: 30px;
            max-width: 80px;
        }

        .language-button {
            padding: 8px 14px;
            font-size: 12px;
            min-width: 52px;
            border-radius: 6px;
        }
    }

    /* Extra Small Mobile (380px and below) */
    @media (max-width: 380px) {
        .responsive-container {
            padding: 0 12px;
        }

        .header-content {
            gap: 10px;
        }

        .menu-button {
            padding: 7px;
        }

        .menu-icon-svg {
            width: 18px;
            height: 18px;
        }

        .logo {
            height: 26px;
            max-width: 70px;
        }

        .language-button {
            padding: 7px 12px;
            font-size: 11px;
            min-width: 48px;
        }
    }

    /* ═══════════════════════════════════════════════════════════════
       Accessibility Enhancements
       ═══════════════════════════════════════════════════════════════ */

    .menu-button:focus,
    .language-button:focus {
        outline: 2px solid #275C86;
        outline-offset: 2px;
    }

    .menu-button:focus:not(:focus-visible),
    .language-button:focus:not(:focus-visible) {
        outline: none;
    }

    /* ═══════════════════════════════════════════════════════════════
       Dark Mode Support (Future Enhancement)
       ═══════════════════════════════════════════════════════════════ */

    @media (prefers-color-scheme: dark) {
        .bcare-header {
            background: #ffffff;
            border-bottom-color: rgba(20, 99, 148, 0.08);
        }
    }
</style>

<script>
    /* ═══════════════════════════════════════════════════════════════
       BCare Header Interactive Functionality
       ═══════════════════════════════════════════════════════════════ */
    
    document.addEventListener('DOMContentLoaded', function() {
        // ═══════════════════════════════════════════════════════════
        // Burger Menu Sidebar Functionality
        // ═══════════════════════════════════════════════════════════
        
        const burgerMenuBtn = document.getElementById('burgerMenuBtn');
        const burgerSidebar = document.getElementById('burgerSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        
        // Function to open sidebar
        function openSidebar() {
            if (burgerSidebar && sidebarOverlay) {
                burgerSidebar.classList.add('active');
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
                console.log('📱 Burger menu opened');
            }
        }
        
        // Function to close sidebar
        function closeSidebar() {
            if (burgerSidebar && sidebarOverlay) {
                burgerSidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = ''; // Restore scrolling
                console.log('📱 Burger menu closed');
            }
        }
        
        // Open sidebar when burger button clicked
        if (burgerMenuBtn) {
            burgerMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                openSidebar();
            });
        }
        
        // Close sidebar when close button clicked
        if (sidebarCloseBtn) {
            sidebarCloseBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                closeSidebar();
            });
        }
        
        // Close sidebar when overlay clicked
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                closeSidebar();
            });
        }
        
        // Close sidebar when ESC key pressed
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && burgerSidebar?.classList.contains('active')) {
                closeSidebar();
            }
        });
        
        // Prevent sidebar clicks from closing the menu
        if (burgerSidebar) {
            burgerSidebar.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // ═══════════════════════════════════════════════════════════
        // Language Switcher Functionality
        // ═══════════════════════════════════════════════════════════
        
        const langButton = document.getElementById('langSwitchBtn');
        if (langButton) {
            langButton.addEventListener('click', function() {
                const currentLocale = '{{ app()->getLocale() }}';
                const newLocale = currentLocale === 'ar' ? 'en' : 'ar';
                
                // Add loading state
                langButton.disabled = true;
                langButton.style.opacity = '0.7';
                langButton.innerHTML = currentLocale === 'ar' 
                    ? '<span style="font-size:12px">⏳</span>' 
                    : '<span style="font-size:12px">⏳</span>';
                
                // Redirect to locale switch route
                window.location.href = `/locale/${newLocale}`;
            });

            // Add keyboard accessibility
            langButton.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        }

        // ═══════════════════════════════════════════════════════════
        // Logo Click Analytics (Optional)
        // ═══════════════════════════════════════════════════════════
        
        const logo = document.querySelector('.logo');
        if (logo) {
            logo.addEventListener('click', function() {
                console.log('🏠 Logo clicked - Returning to homepage');
            });
        }
    });
</script>
