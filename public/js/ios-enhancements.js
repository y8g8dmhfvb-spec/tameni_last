/**
 * 🍎 iOS PWA & Safari Enhancements
 * ================================
 * Handles iOS-specific features and PWA install prompts
 */

(function() {
    'use strict';

    // ========================================
    // 1. iOS Detection
    // ========================================
    const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);
    const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;
    const isiOS15Plus = /OS (1[5-9]|[2-9][0-9])_/i.test(navigator.userAgent);

    // Add iOS class to body
    if (isIOS) {
        document.documentElement.classList.add('is-ios');
        if (isStandalone) {
            document.documentElement.classList.add('is-pwa');
        }
    }

    // ========================================
    // 2. Dynamic Viewport Height Fix
    // ========================================
    function setVHProperty() {
        const vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }

    if (isIOS) {
        setVHProperty();
        window.addEventListener('resize', setVHProperty);
        window.addEventListener('orientationchange', setVHProperty);
    }

    // ========================================
    // 4. iOS Keyboard Management
    // ========================================
    function handleIOSKeyboard() {
        if (!isIOS) return;

        let lastScrollTop = 0;

        // Detect keyboard show/hide
        window.addEventListener('focusin', function(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                lastScrollTop = window.scrollY;
                
                // Add class for keyboard visible
                document.body.classList.add('keyboard-visible');

                // Scroll element into view (above keyboard)
                setTimeout(() => {
                    e.target.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center',
                        inline: 'nearest'
                    });
                }, 300);
            }
        });

        window.addEventListener('focusout', function() {
            document.body.classList.remove('keyboard-visible');
        });
    }

    // ========================================
    // 5. iOS Input Type Enhancement
    // ========================================
    function enhanceIOSInputs() {
        if (!isIOS) return;

        // Fix number inputs on iOS
        document.querySelectorAll('input[type="number"]').forEach(input => {
            // Convert to text with numeric keyboard
            input.type = 'text';
            input.inputMode = 'numeric';
            input.pattern = '[0-9]*';
        });

        // Auto-format phone numbers
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                // Format as Saudi phone: 05X XXX XXXX
                if (value.startsWith('05') && value.length > 3) {
                    value = value.substring(0, 3) + ' ' + 
                            value.substring(3, 6) + ' ' + 
                            value.substring(6, 10);
                }
                
                e.target.value = value.trim();
            });
        });

        // Better IBAN input handling
        document.querySelectorAll('input[name*="iban"]').forEach(input => {
            input.dir = 'ltr';
            input.inputMode = 'text';
            
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, '').toUpperCase();
                
                // Format with spaces every 4 chars
                value = value.match(/.{1,4}/g)?.join(' ') || value;
                
                e.target.value = value;
            });
        });

        // Better card number input
        document.querySelectorAll('input[name*="card"], input[autocomplete="cc-number"]').forEach(input => {
            input.dir = 'ltr';
            input.inputMode = 'numeric';
            input.autocomplete = 'cc-number';
            
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                // Format as: XXXX XXXX XXXX XXXX
                value = value.match(/.{1,4}/g)?.join(' ') || value;
                value = value.substring(0, 19); // Max 16 digits + 3 spaces
                
                e.target.value = value;
            });
        });
    }

    // ========================================
    // 6. iOS Scroll Performance
    // ========================================
    function optimizeIOSScroll() {
        if (!isIOS) return;

        // Add momentum scrolling to scrollable elements
        document.querySelectorAll('.overflow-auto, .overflow-x-auto, .overflow-y-auto').forEach(el => {
            el.style.webkitOverflowScrolling = 'touch';
        });

        // Prevent pull-to-refresh on PWA
        if (isStandalone) {
            document.body.addEventListener('touchmove', function(e) {
                if (document.body.scrollTop === 0) {
                    e.preventDefault();
                }
            }, { passive: false });
        }
    }

    // ========================================
    // 7. iOS Click Delay Fix (300ms)
    // ========================================
    function removeIOSClickDelay() {
        if (!isIOS) return;

        document.addEventListener('touchstart', function() {}, { passive: true });
    }

    // ========================================
    // 8. iOS Video Autoplay Handler
    // ========================================
    function handleIOSVideo() {
        if (!isIOS) return;

        document.querySelectorAll('video').forEach(video => {
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');
            
            // Auto-mute if autoplay
            if (video.hasAttribute('autoplay')) {
                video.muted = true;
            }
        });
    }

    // ========================================
    // 9. iOS Status Bar Color Handler
    // ========================================
    function updateStatusBarColor() {
        if (!isIOS) return;

        const darkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const metaTag = document.querySelector('meta[name="theme-color"]');
        
        if (metaTag) {
            metaTag.content = darkMode ? '#0b0f1a' : '#1e40af';
        }
    }

    // Listen for theme changes
    if (isIOS) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', updateStatusBarColor);
    }

    // ========================================
    // 10. iOS Link Handlers
    // ========================================
    function enhanceIOSLinks() {
        if (!isIOS) return;

        // WhatsApp links
        document.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp"]').forEach(link => {
            link.addEventListener('click', function(e) {
                // Ensure WhatsApp opens in app, not browser
                const url = new URL(this.href);
                if (!url.searchParams.has('app')) {
                    url.searchParams.set('app', '1');
                    this.href = url.toString();
                }
            });
        });

        // Phone links - add icon
        document.querySelectorAll('a[href^="tel:"]').forEach(link => {
            if (!link.querySelector('.phone-icon')) {
                const icon = document.createElement('span');
                icon.className = 'phone-icon';
                icon.innerHTML = '📞 ';
                link.prepend(icon);
            }
        });
    }

    // ========================================
    // 11. iOS Form Validation Enhancement
    // ========================================
    function enhanceIOSFormValidation() {
        if (!isIOS) return;

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const firstInvalid = form.querySelector(':invalid');
                
                if (firstInvalid) {
                    e.preventDefault();
                    
                    // Scroll to first invalid field
                    firstInvalid.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    
                    // Focus and show error
                    setTimeout(() => {
                        firstInvalid.focus();
                        firstInvalid.reportValidity();
                    }, 300);
                }
            });
        });
    }

    // ========================================
    // 12. Initialize All iOS Features
    // ========================================
    function initIOSEnhancements() {
        // Only run on iOS
        if (!isIOS) {
            console.log('Not iOS - skipping iOS optimizations');
            return;
        }

        console.log('🍎 Initializing iOS optimizations...');

        handleIOSKeyboard();
        enhanceIOSInputs();
        optimizeIOSScroll();
        removeIOSClickDelay();
        handleIOSVideo();
        updateStatusBarColor();
        enhanceIOSLinks();
        enhanceIOSFormValidation();

        console.log('✅ iOS optimizations loaded');
    }

    // ========================================
    // 13. Run on DOM Ready
    // ========================================
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initIOSEnhancements);
    } else {
        initIOSEnhancements();
    }

    // ========================================
    // 14. Export for Global Access
    // ========================================
    window.iOSEnhancements = {
        isIOS,
        isSafari,
        isStandalone,
        isiOS15Plus,
        refresh: initIOSEnhancements
    };

})();
