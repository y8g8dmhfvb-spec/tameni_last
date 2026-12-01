@props([
    'logoUrl' => null,
    'homeUrl' => null,
])

@php
    $currentLocale = app()->getLocale();
    $logoUrl = $logoUrl ?? asset('style_files/frontend/img/Bcare-logo.svg');
    $homeUrl = $homeUrl ?? url('/');
@endphp

<header class="bcare-header responsive-container" data-mobile-header>
    <div class="header-content">
        <div class="logo-section">
            <a href="{{ $homeUrl }}" aria-label="BCare" class="logo-link">
                <img src="{{ $logoUrl }}" alt="BCare" class="logo" width="140" height="44">
            </a>
        </div>

        <div class="header-actions">
            <div class="language-section">
                <button type="button"
                        class="language-button"
                        id="langSwitchBtn"
                        aria-label="{{ $currentLocale === 'ar' ? 'Switch language to English' : 'تغيير اللغة إلى العربية' }}">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm7.5-6.923c-.67.204-1.335.82-1.887 1.855A7.97 7.97 0 0 0 5.145 4H7.5V1.077zM4.09 4a9.267 9.267 0 0 1 .64-1.539 6.7 6.7 0 0 1 .597-.933A7.025 7.025 0 0 0 2.255 4H4.09zm-.582 3.5c.03-.87.218-1.706.536-2.5H1.478A7.02 7.02 0 0 0 1 8c0 .34.028.675.08 1h2.524c-.06-.328-.094-.657-.096-1zm.39 3.5H1.478a7.02 7.02 0 0 0 2.612 2.5c-.318-.794-.506-1.63-.536-2.5zm1.539 3.5c.552 1.035 1.218 1.65 1.887 1.855V12H5.145c.148.65.378 1.272.69 1.855zM7.5 11h-3.41c-.08-.646-.124-1.312-.124-2s.044-1.354.124-2H7.5v4zm1 0V7h3.41c.08.646.124 1.312.124 2s-.044 1.354-.124 2H8.5zm0 1v2.923c.67-.204 1.335-.82 1.887-1.855.312-.583.542-1.205.69-1.855H8.5zm3.41-8H9.5V1.077c.67.204 1.335.82 1.887 1.855.312.583.542 1.205.69 1.855zm1.538-2.472A7.025 7.025 0 0 0 11.91 1.528c.205.284.412.599.597.933.25.467.464.982.64 1.539h1.835a7.02 7.02 0 0 0-2.612-2.5zM12.91 5.5c.318.794.506 1.63.536 2.5-.002.343-.036.672-.096 1h2.524c.052-.325.08-.66.08-1 0-.87-.218-1.706-.536-2.5h-2.508zm.536 3.5c-.03.87-.218 1.706-.536 2.5h2.434A7.02 7.02 0 0 0 15 8c0-.34-.028-.675-.08-1h-2.524c.06.328.094.657.096 1z"/>
                    </svg>
                    <span>{{ $currentLocale === 'ar' ? 'EN' : 'AR' }}</span>
                </button>
            </div>
        </div>

        <div class="menu-section">
            <button type="button"
                    class="menu-button"
                    id="burgerMenuBtn"
                    aria-label="{{ $currentLocale === 'ar' ? 'القائمة' : 'Menu' }}"
                    aria-controls="burgerSidebar"
                    aria-expanded="false">
                <svg aria-hidden="true" class="menu-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</header>
