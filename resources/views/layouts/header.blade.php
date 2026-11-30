<header class="bcare-header responsive-container">
    <div class="header-content">
        <div class="logo-section">
            <a href="{{ url('/') }}" aria-label="BCare" class="logo-link">
                <img src="{{ asset('style_files/frontend/img/Bcare-logo.svg') }}" alt="BCare" class="logo">
            </a>
        </div>

        <div class="header-segment-switch" role="group" aria-label="{{ app()->getLocale() === 'ar' ? 'نوع العميل' : 'Customer type' }}" data-home-url="{{ url('/') }}">
            <button type="button" class="header-segment-button active" data-target-tab="vehicles-tab" aria-pressed="true">
                {{ app()->getLocale() === 'ar' ? 'أفراد' : 'Individuals' }}
            </button>
            <button type="button" class="header-segment-button" data-target-tab="malpractice-tab" aria-pressed="false">
                {{ app()->getLocale() === 'ar' ? 'شركات' : 'Businesses' }}
            </button>
        </div>

        <div class="header-actions">
            <a href="{{ route('help-center') }}" class="header-help-link">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 17.5a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5Zm1.7-6.2c-.9.6-1.2 1-1.2 1.9h-2c0-1.8.7-2.6 2-3.5.9-.6 1.4-1.1 1.4-2a2 2 0 0 0-4-.1H8a4 4 0 0 1 8 0c0 1.7-.9 2.7-2.3 3.7Z"/>
                </svg>
                <span>{{ app()->getLocale() === 'ar' ? 'مركز المساعدة' : 'Help Center' }}</span>
            </a>

            <form class="header-search" action="{{ route('public.search') }}" method="GET" role="search" autocomplete="off">
                <input
                    id="headerSearchInput"
                    type="search"
                    name="q"
                    maxlength="120"
                    value="{{ request('q') }}"
                    placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن خدمة' : 'Search services' }}"
                    aria-label="{{ app()->getLocale() === 'ar' ? 'ابحث في خدمات الموقع' : 'Search site services' }}"
                    aria-autocomplete="list"
                    aria-controls="headerSearchSuggestions"
                    aria-expanded="false">
                <button type="submit" class="header-search-submit" aria-label="{{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                </button>
                <ul class="header-search-suggestions" id="headerSearchSuggestions" role="listbox" hidden></ul>
            </form>

            <div class="language-section">
                <button type="button" class="language-button" id="langSwitchBtn" aria-label="{{ app()->getLocale() === 'ar' ? 'Switch language to English' : 'تغيير اللغة إلى العربية' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: -2px; margin-inline-end: 4px;">
                        <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm7.5-6.923c-.67.204-1.335.82-1.887 1.855A7.97 7.97 0 0 0 5.145 4H7.5V1.077zM4.09 4a9.267 9.267 0 0 1 .64-1.539 6.7 6.7 0 0 1 .597-.933A7.025 7.025 0 0 0 2.255 4H4.09zm-.582 3.5c.03-.87.218-1.706.536-2.5H1.478A7.02 7.02 0 0 0 1 8c0 .34.028.675.08 1h2.524c-.06-.328-.094-.657-.096-1zm.39 3.5H1.478a7.02 7.02 0 0 0 2.612 2.5c-.318-.794-.506-1.63-.536-2.5zm1.539 3.5c.552 1.035 1.218 1.65 1.887 1.855V12H5.145c.148.65.378 1.272.69 1.855zM7.5 11h-3.41c-.08-.646-.124-1.312-.124-2s.044-1.354.124-2H7.5v4zm1 0V7h3.41c.08.646.124 1.312.124 2s-.044 1.354-.124 2H8.5zm0 1v2.923c.67-.204 1.335-.82 1.887-1.855.312-.583.542-1.205.69-1.855H8.5zm3.41-8H9.5V1.077c.67.204 1.335.82 1.887 1.855.312.583.542 1.205.69 1.855zm1.538-2.472A7.025 7.025 0 0 0 11.91 1.528c.205.284.412.599.597.933.25.467.464.982.64 1.539h1.835a7.02 7.02 0 0 0-2.612-2.5zM12.91 5.5c.318.794.506 1.63.536 2.5-.002.343-.036.672-.096 1h2.524c.052-.325.08-.66.08-1 0-.87-.218-1.706-.536-2.5h-2.508zm.536 3.5c-.03.87-.218 1.706-.536 2.5h2.434A7.02 7.02 0 0 0 15 8c0-.34-.028-.675-.08-1h-2.524c.06.328.094.657.096 1z"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}</span>
                </button>
            </div>

            <a href="{{ route('customer.policies') }}" class="header-account-link" aria-label="{{ app()->getLocale() === 'ar' ? 'وثائقي وطباعة الوثيقة' : 'My policies and print documents' }}" title="{{ app()->getLocale() === 'ar' ? 'وثائقي / طباعة الوثيقة' : 'My policies / Print documents' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>
                <span>{{ app()->getLocale() === 'ar' ? 'وثائقي' : 'My policies' }}</span>
            </a>
        </div>

        {{-- Menu Icon - تبديل المكان: يصبح في اليمين للعربي ويسار للإنجليزي --}}
        <div class="menu-section">
            <button class="menu-button" id="burgerMenuBtn" aria-label="{{ app()->getLocale() === 'ar' ? 'القائمة' : 'Menu' }}" aria-controls="burgerSidebar" aria-expanded="false">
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

    .header-content {
        gap: 12px;
    }

    .logo-section {
        flex: 0 0 auto;
        text-align: start;
    }

    .header-segment-switch {
        display: flex;
        flex: 0 0 248px;
        align-items: center;
        height: 39px;
        padding: 3px;
        border: 1px solid #d2d2d2;
        border-radius: 999px;
        background: #f7f7f7;
    }

    .header-segment-button {
        flex: 1 1 50%;
        height: 100%;
        padding: 0 10px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: #146394;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .header-segment-button.active {
        background: #146394;
        color: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.16);
    }

    .header-actions {
        display: flex;
        flex: 1 1 auto;
        min-width: 0;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .header-help-link,
    .header-account-link {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 7px 11px;
        border: 1px solid #d2d2d2;
        border-radius: 999px;
        background: #f7f7f7;
        color: #146394;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .header-help-link:hover,
    .header-account-link:hover {
        background: #eef5f9;
        color: #0f4e76;
    }

    .header-help-link svg,
    .header-account-link svg {
        width: 20px;
        height: 20px;
        flex: 0 0 auto;
        fill: currentColor;
    }

    .header-account-link svg {
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
    }

    .header-account-link {
        width: 39px;
        padding: 7px;
    }

    .header-account-link span {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .header-search {
        position: relative;
        display: flex;
        flex: 1 1 190px;
        align-items: center;
        min-width: 150px;
        max-width: 260px;
        height: 39px;
        border: 1px solid #d2d2d2;
        border-radius: 999px;
        background: #ffffff;
    }

    .header-search input {
        width: 100%;
        min-width: 0;
        height: 100%;
        padding: 0 14px;
        border: 0;
        border-radius: inherit;
        outline: 0;
        background: transparent;
        color: #333333;
        font: inherit;
        font-size: 13px;
    }

    .header-search:focus-within {
        border-color: #146394;
        box-shadow: 0 0 0 2px rgba(20, 99, 148, 0.12);
    }

    .header-search-submit {
        display: inline-flex;
        flex: 0 0 38px;
        align-items: center;
        justify-content: center;
        height: 100%;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: #707070;
        cursor: pointer;
    }

    .header-search-submit svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
    }

    .header-search-suggestions {
        position: absolute;
        z-index: 1100;
        top: calc(100% + 6px);
        inset-inline: 0;
        max-height: 320px;
        margin: 0;
        padding: 5px;
        overflow-y: auto;
        border: 1px solid #e1e5e8;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.14);
        list-style: none;
    }

    .header-search-suggestions[hidden] {
        display: none;
    }

    .header-search-suggestions a,
    .header-search-empty {
        display: block;
        padding: 10px 12px;
        border-radius: 8px;
        color: #146394;
        font-size: 13px;
        text-decoration: none;
    }

    .header-search-suggestions a:hover,
    .header-search-suggestions a:focus-visible {
        outline: none;
        background: #f1f6f9;
    }

    .header-search-empty {
        color: #707070;
    }

    .header-segment-button:focus-visible,
    .header-help-link:focus-visible,
    .header-account-link:focus-visible,
    .header-search-submit:focus-visible {
        outline: 2px solid #146394;
        outline-offset: 2px;
    }

    @media (max-width: 900px) {
        .header-content {
            flex-wrap: wrap;
        }

        .logo-section {
            order: 1;
        }

        .header-segment-switch {
            order: 2;
        }

        .menu-section {
            order: 3;
            margin-inline-start: auto;
        }

        .header-actions {
            order: 4;
            flex-basis: 100%;
            justify-content: space-between;
        }

        .header-search {
            max-width: none;
        }
    }

    @media (max-width: 480px) {
        .header-content {
            gap: 10px;
        }

        .header-actions {
            gap: 6px;
        }

        .header-segment-button {
            padding: 0 8px;
        }

        .header-help-link,
        .header-account-link {
            width: 39px;
            padding: 7px;
        }

        .header-help-link span,
        .header-account-link span {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .header-search {
            min-width: 90px;
        }

        .header-search input {
            padding-inline: 9px;
            font-size: 12px;
        }

        .language-button {
            min-width: 42px;
            padding: 7px 9px;
        }
    }
</style>

@php
    $headerSearchItems = [
        [
            'label' => app()->getLocale() === 'ar' ? 'تأمين المركبات' : 'Vehicle insurance',
            'url' => url('/') . '#vehicles-tab',
            'keywords' => 'تأمين السيارات سيارة سيارات مركبة مركبات car vehicle motor insurance',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'طباعة الوثيقة / وثائقي' : 'Print policy / My policies',
            'url' => route('customer.policies'),
            'keywords' => 'وثيقة وثائقي طباعة بوليصة policy document print my policies',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'إلغاء الوثيقة' : 'Cancel a policy',
            'url' => route('cancellation-policy'),
            'keywords' => 'إلغاء الغاء الوثيقة policy cancellation cancel',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'رفع شكوى' : 'Submit a complaint',
            'url' => route('complaints'),
            'keywords' => 'شكوى شكاوى complaint complaints support',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'الأسئلة الشائعة' : 'Frequently asked questions',
            'url' => route('faq'),
            'keywords' => 'أسئلة شائعة faq questions answers',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'مركز المساعدة' : 'Help center',
            'url' => route('help-center'),
            'keywords' => 'مساعدة دعم help center assistance',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'الأخطاء الطبية' : 'Medical malpractice',
            'url' => url('/') . '#malpractice-tab',
            'keywords' => 'طبي الطبية اخطاء malpractice medical',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'تأمين السفر' : 'Travel insurance',
            'url' => url('/') . '#travel-tab',
            'keywords' => 'سفر السفر travel insurance',
        ],
        [
            'label' => app()->getLocale() === 'ar' ? 'العمالة المنزلية' : 'Domestic workers insurance',
            'url' => url('/') . '#domestic-tab',
            'keywords' => 'عمالة منزلية domestic workers insurance',
        ],
    ];
    $searchNoResultsText = app()->getLocale() === 'ar' ? 'لا توجد اقتراحات مطابقة' : 'No matching suggestions';
@endphp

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
                burgerMenuBtn?.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
                console.log('📱 Burger menu opened');
            }
        }
        
        // Function to close sidebar
        function closeSidebar() {
            if (burgerSidebar && sidebarOverlay) {
                burgerSidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                burgerMenuBtn?.setAttribute('aria-expanded', 'false');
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

        const segmentSwitch = document.querySelector('.header-segment-switch');
        const segmentButtons = segmentSwitch?.querySelectorAll('.header-segment-button') ?? [];
        const selectSegment = (businesses) => {
            segmentButtons.forEach((button) => {
                const selected = (button.dataset.targetTab === 'malpractice-tab') === businesses;
                button.classList.toggle('active', selected);
                button.setAttribute('aria-pressed', String(selected));
            });
        };

        segmentButtons.forEach((button) => {
            button.addEventListener('click', function() {
                const targetTab = document.getElementById(button.dataset.targetTab);
                if (!targetTab) {
                    window.location.href = `${segmentSwitch.dataset.homeUrl}#${button.dataset.targetTab}`;
                    return;
                }

                selectSegment(button.dataset.targetTab === 'malpractice-tab');
                targetTab.click();
            });
        });

        document.querySelectorAll('.bcare-tab-link').forEach((tab) => {
            tab.addEventListener('click', function() {
                selectSegment(tab.id === 'malpractice-tab');
            });
        });

        const hashTab = document.getElementById(window.location.hash.slice(1));
        if (hashTab?.classList.contains('bcare-tab-link')) {
            hashTab.click();
        }

        const searchInput = document.getElementById('headerSearchInput');
        const searchSuggestions = document.getElementById('headerSearchSuggestions');
        const searchItems = @json($headerSearchItems);

        if (searchInput && searchSuggestions) {
            const normalizeSearchText = (value) => value
                .toLocaleLowerCase()
                .normalize('NFKC')
                .replace(/[\u064B-\u065F\u0670]/g, '')
                .trim();

            const hideSearchSuggestions = () => {
                searchSuggestions.hidden = true;
                searchInput.setAttribute('aria-expanded', 'false');
            };

            searchInput.addEventListener('input', function() {
                const query = normalizeSearchText(searchInput.value);
                searchSuggestions.replaceChildren();

                if (!query) {
                    hideSearchSuggestions();
                    return;
                }

                const matches = searchItems.filter((item) =>
                    normalizeSearchText(`${item.label} ${item.keywords}`).includes(query)
                ).slice(0, 6);

                if (matches.length === 0) {
                    const empty = document.createElement('li');
                    empty.className = 'header-search-empty';
                    empty.textContent = @json($searchNoResultsText);
                    searchSuggestions.append(empty);
                } else {
                    matches.forEach((item) => {
                        const listItem = document.createElement('li');
                        const link = document.createElement('a');
                        link.href = item.url;
                        link.textContent = item.label;
                        link.setAttribute('role', 'option');
                        listItem.append(link);
                        searchSuggestions.append(listItem);
                    });
                }

                searchSuggestions.hidden = false;
                searchInput.setAttribute('aria-expanded', 'true');
            });

            searchInput.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    hideSearchSuggestions();
                } else if (event.key === 'ArrowDown') {
                    searchSuggestions.querySelector('a')?.focus();
                }
            });

            document.addEventListener('click', function(event) {
                if (!event.target.closest('.header-search')) {
                    hideSearchSuggestions();
                }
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
