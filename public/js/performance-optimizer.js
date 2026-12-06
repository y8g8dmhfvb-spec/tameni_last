/**
 * ═══════════════════════════════════════════════════════════════
 * BCare Insurance - Performance Optimizer
 * Version: 2.1.0
 * Clean, safe utilities without global monkey-patching
 * ═══════════════════════════════════════════════════════════════
 */

(function() {
    'use strict';

    /* 1. PASSIVE EVENT LISTENERS SUPPORT */
    let passiveSupported = false;
    try {
        const options = {
            get passive() {
                passiveSupported = true;
                return false;
            }
        };
        window.addEventListener('test', null, options);
        window.removeEventListener('test', null, options);
    } catch (err) {
        passiveSupported = false;
    }
    window.BCarePassive = passiveSupported ? { passive: true } : false;

    /* 2. DEBOUNCE & THROTTLE UTILITIES */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    function throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    /* 3. OPTIMIZE SCROLL & RESIZE */
    const optimizeScroll = throttle(function() {
        document.dispatchEvent(new CustomEvent('optimizedScroll'));
    }, 100);
    window.addEventListener('scroll', optimizeScroll, passiveSupported ? { passive: true } : false);

    const optimizeResize = debounce(function() {
        document.dispatchEvent(new CustomEvent('optimizedResize'));
    }, 250);
    window.addEventListener('resize', optimizeResize, passiveSupported ? { passive: true } : false);

    /* 4. LAZY LOADING IMAGES */
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px',
            threshold: 0.01
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        });
    }

    /* 5. EXPORT UTILITIES */
    window.BCarePerformance = {
        debounce,
        throttle,
        passiveSupported
    };

})();
