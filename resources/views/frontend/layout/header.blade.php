<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom" style="height: 64px;" id="main-header">
    <div class="container-fluid px-3 px-md-4 h-100">
        <div class="d-flex align-items-center justify-content-between w-100 h-100">

            <!-- Hamburger + Logo Group (right side in RTL) -->
            <div class="d-flex align-items-center">

                <!-- Hamburger Menu Button -->
                <button class="btn btn-light rounded d-flex align-items-center justify-center p-2 me-2" id="sidebar-open"
                    aria-label="Toggle navigation" style="width: 36px; height: 36px; background-color: #f1f5f9;">
                    <i class="fa-solid fa-bars fs-6"></i>
                </button>

                <!-- Logo + Category Section -->
                <div class="d-flex align-items-center">
                    <!-- Mobile Logo (Small) -->
                    <a class="navbar-brand d-md-none m-0 p-0" href="/">
                        <svg viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg" width="30"
                            height="30" style="color: #146394;">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M5.67889 9.56532H4.63534C4.46705 9.56595 4.30545 9.49853 4.18623 9.37795C4.06701 9.25737 4 9.09357 4 8.92273V3.73527C4 2.76424 4.77543 1.97707 5.73197 1.97707H10.7046C11.2572 1.97738 11.7985 1.81858 12.2657 1.5191L14.3692 0.172116C14.7281 -0.057372 15.1849 -0.057372 15.5439 0.172116L17.7715 1.59833C18.157 1.84521 18.6035 1.97624 19.0593 1.97628H24.32C25.1985 1.97628 25.9107 2.69924 25.9107 3.59107V4.95865C25.9107 5.07829 25.9154 9.57958 25.9154 9.57958C25.9555 9.98874 25.7669 10.3863 25.4268 10.6096L15.5228 17.9538C15.3897 18.0488 15.2156 18.0606 15.0713 17.9845C14.927 17.9083 14.8365 17.7568 14.8367 17.5917V15.9048C14.8368 15.5009 15.0275 15.1215 15.3495 14.8843L23.0915 9.10021C23.3945 8.88284 23.5703 8.52594 23.5598 8.1494L23.5465 5.3667C23.537 5.00717 23.3781 4.66852 23.109 4.4345C22.84 4.20049 22.486 4.09298 22.1345 4.13857L18.8759 4.16314C18.2154 4.18963 17.5615 4.02208 16.9925 3.6806L15.3183 2.61253C15.0978 2.46288 14.8096 2.4654 14.5916 2.61886L13.0782 3.55303C12.4254 3.95097 11.6792 4.16334 10.9177 4.16789L7.63175 4.1877C6.8821 4.1925 6.27738 4.8117 6.27911 5.57271L6.28848 8.94491C6.28889 9.10931 6.22485 9.26711 6.11049 9.38351C5.99612 9.4999 5.84084 9.56532 5.67889 9.56532ZM24.9793 13.0546L15.8715 19.8925C15.3289 20.3037 14.5845 20.3037 14.0419 19.8925L4.94031 13.0546C4.76141 12.9199 4.5228 12.8996 4.32429 13.0022C4.12579 13.1048 4.0016 13.3126 4.00369 13.5387V21.0335C4.00263 21.9452 4.43588 22.8012 5.16666 23.3313L13.8827 29.6518C14.5262 30.1161 15.3887 30.1161 16.0322 29.6518L24.7483 23.3313C25.4769 22.7993 25.9095 21.9445 25.9113 21.0335V13.5324C25.9114 13.3083 25.7872 13.1033 25.5902 13.0022C25.3932 12.9012 25.1569 12.9215 24.9793 13.0546ZM23.5214 20.2529C23.5471 20.8549 23.278 21.4309 22.8025 21.7916L16.1314 26.972C15.4368 27.5022 14.4805 27.5022 13.786 26.972L6.93847 21.7053C6.86574 21.6598 6.79977 21.6041 6.74256 21.5397C6.49751 21.2822 6.33951 20.9523 6.29142 20.5976C6.27128 20.5084 6.26029 20.4173 6.25864 20.3258L6.27815 18.1699C6.2753 17.9895 6.37326 17.823 6.53106 17.7401C6.68886 17.6571 6.87931 17.672 7.02277 17.7784L14.0724 22.912C14.5994 23.2966 15.3094 23.2966 15.8364 22.912L22.8407 17.8046C22.9712 17.7094 23.1431 17.6961 23.2863 17.7702C23.4294 17.8443 23.5198 17.9933 23.5206 18.1564L23.5214 20.2529Z"
                                fill="currentColor"></path>
                        </svg>
                    </a>

                    <!-- Desktop Logo (Larger with text) - Hidden on mobile -->
                    <a class="navbar-brand d-none d-md-flex align-items-center m-0 p-0" href="/">
                        <svg viewBox="86 0 27 36" fill="none" xmlns="http://www.w3.org/2000/svg" width="36"
                            height="36" style="color: #146394;">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M88.7098 11.4784H87.4576C87.2556 11.4791 87.0617 11.3982 86.9186 11.2535C86.7756 11.1088 86.6952 10.9123 86.6952 10.7073V4.48233C86.6952 3.31709 87.6257 2.37248 88.7735 2.37248H94.7407C95.4038 2.37286 96.0533 2.18229 96.614 1.82291L99.1382 0.206539C99.5689 -0.0688464 100.117 -0.0688464 100.548 0.206539L103.221 1.918C103.684 2.21425 104.219 2.37149 104.766 2.37153H111.079C112.133 2.37153 112.988 3.23909 112.988 4.30928V5.95038C112.988 6.09395 112.994 11.4955 112.994 11.4955C113.042 11.9865 112.815 12.4636 112.407 12.7315L100.522 21.5446C100.363 21.6586 100.154 21.6728 99.9808 21.5814C99.8076 21.49 99.699 21.3082 99.6992 21.1101V19.0858C99.6994 18.6011 99.9281 18.1458 100.315 17.8612L109.605 10.9203C109.969 10.6594 110.18 10.2311 110.167 9.77928L110.151 6.44004C110.14 6.00861 109.949 5.60222 109.626 5.32141C109.303 5.04059 108.878 4.91158 108.457 4.96629L104.546 4.99576C103.754 5.02756 102.969 4.8265 102.286 4.41672L100.277 3.13503C100.013 2.95546 99.6666 2.95848 99.4051 3.14264L97.589 4.26364C96.8056 4.74117 95.9102 4.99601 94.9964 5.00147L91.0533 5.02524C90.1537 5.031 89.428 5.77403 89.4301 6.68725L89.4413 10.7339C89.4418 10.9312 89.365 11.1205 89.2277 11.2602C89.0905 11.3999 89.0042 11.4784 88.7098 11.4784ZM111.87 15.6655L100.941 23.871C100.29 24.3645 99.3966 24.3645 98.7455 23.871L87.8235 15.6655C87.6089 15.5039 87.3225 15.4795 87.0843 15.6026C86.8461 15.7257 86.6971 15.9751 86.6996 16.2465V25.2402C86.6983 26.3343 87.2182 27.3615 88.0952 27.9975L98.5544 35.5821C99.3266 36.1393 100.362 36.1393 101.134 35.5821L111.593 27.9975C112.467 27.3592 112.987 26.3334 112.989 25.2402V16.2389C112.989 15.97 112.84 15.7239 112.603 15.6027C112.367 15.4815 112.083 15.5058 111.87 15.6655ZM110.121 24.3034C110.152 25.0258 109.829 25.717 109.258 26.1499L101.253 32.3663C100.42 33.0025 99.272 33.0025 98.4385 32.3663L90.2215 26.0463C90.1342 25.9917 90.0551 25.9248 89.9864 25.8475C89.6924 25.5386 89.5028 25.1426 89.445 24.717C89.4209 24.61 89.4077 24.5007 89.4057 24.3909L89.4291 21.8037C89.4257 21.5873 89.5433 21.3875 89.7326 21.288C89.922 21.1885 90.1505 21.2063 90.3227 21.334L98.7822 27.4943C99.4146 27.9558 100.267 27.9558 100.899 27.4943L109.304 21.3654C109.461 21.2512 109.667 21.2353 109.839 21.3242C110.011 21.413 110.119 21.5919 110.12 21.7876L110.121 24.3034Z"
                                fill="currentColor"></path>
                        </svg>
                    </a>

                    <!-- Divider (Hidden on mobile) -->
                    <div class="d-none d-md-block text-secondary mx-3"
                        style="width: 1px; height: 16px; background-color: #cbd5e1;"></div>

                    <!-- Category Label (Hidden on mobile) -->
                    <span class="d-none d-md-block text-secondary small fw-normal">السيارات</span>
                </div>

            </div><!-- end Hamburger + Logo Group -->

            <!-- Language Switcher Button -->
            <button class="btn btn-link text-primary p-0 m-0 text-decoration-none d-flex align-items-center"
                id="language-switcher" onclick="toggleLanguage()" aria-label="تبديل اللغة">
                <!-- Globe Icon (visible on mobile) -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" width="24" height="24"
                    class="d-sm-none" style="color: #146394;">
                    <path d="M12 3.10001C16.667 8.02701 16.667 15.973 12 20.9" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12 20.9C7.33301 15.973 7.33301 8.02701 12 3.10001" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12 3C16.982 3 21 7.018 21 12C21 16.982 16.982 21 12 21" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12 21C7.018 21 3 16.982 3 12C3 7.018 7.018 3 12 3" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M3.51 9H20.49" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path d="M3.51 15H20.49" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
                <!-- Language Text (hidden on small mobile) -->
                <span class="d-none d-sm-block small fw-semibold" id="language-text"
                    style="color: #146394;">English</span>
            </button>

        </div>
    </div>
</nav>

<style>
    /* Header Enhancements */
    .navbar {
        transition: box-shadow 0.3s ease;
    }

    #main-header {
        background: var(--bcare-motor-header-gradient, linear-gradient(180deg, #ffffff 0%, #ecf1f9 100%)) !important;
        box-shadow: var(--bcare-header-shadow, 0 5px 99px rgba(42, 101, 136, 0.188)) !important;
        border-bottom: 0 !important;
    }

    #sidebar-open:hover {
        background-color: #e2e8f0 !important;
    }

    #language-switcher:hover #language-text {
        color: #0c4a6e !important;
    }

    #language-switcher:hover svg {
        color: #0c4a6e !important;
    }
</style>

<script>
    // Language Switcher Function
    function toggleLanguage() {
        const languageText = document.getElementById('language-text');
        const currentLang = languageText.textContent;

        if (currentLang === 'English') {
            languageText.textContent = 'العربية';
            // Here you can add logic to actually change the language
            // For example: window.location.href = '/en';
            showToast('تم التبديل إلى اللغة العربية', 'info');
        } else {
            languageText.textContent = 'English';
            // window.location.href = '/ar';
            showToast('Language switched to English', 'info');
        }
    }
</script>
{{-- Header positioning: handled by promo-banner script (single source of truth).
     On pages without promo-banner, the CSS vars default to --promo-h:0 so header stays at top. --}}
<script>
    (function() {
        // Fallback: if promo-banner partial is not included on this page,
        // set header.top and body.paddingTop based on header height alone.
        function fallbackHeaderPadding() {
            if (document.getElementById('promo-banner')) return; // banner script handles it
            var wrapper = document.getElementById('fixed-top-wrapper');
            if (!wrapper) return;
            var wrapperH = wrapper.offsetHeight;
            document.documentElement.style.setProperty('--fixedTopH', wrapperH + 'px');
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fallbackHeaderPadding);
        } else {
            fallbackHeaderPadding();
        }
        window.addEventListener('load', fallbackHeaderPadding);
        window.addEventListener('resize', fallbackHeaderPadding);
    })();
</script>
