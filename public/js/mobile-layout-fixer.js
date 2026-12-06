/**
 * 📱 Mobile Layout Fixer
 * Lightweight mobile viewport and layout optimizer
 * Optimized: No forced reflows, no querySelectorAll('*') loops
 */

(function() {
    'use strict';

    const MobileLayoutFixer = {
        init() {
            this.fixTables();
            this.fixForms();
            this.setupListeners();
        },

        setupListeners() {
            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    this.fixTables();
                    this.fixForms();
                }, 200);
            }, { passive: true });
        },

        fixTables() {
            if (window.innerWidth <= 768) {
                document.querySelectorAll('table:not(.mobile-fixed)').forEach(table => {
                    if (!table.parentElement || !table.parentElement.classList.contains('table-responsive')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'table-responsive';
                        if (table.parentNode) {
                            table.parentNode.insertBefore(wrapper, table);
                            wrapper.appendChild(table);
                        }
                    }
                    table.classList.add('mobile-fixed');
                });
            }
        },

        fixForms() {
            if (window.innerWidth <= 768) {
                document.querySelectorAll('form:not(.mobile-fixed)').forEach(form => {
                    form.classList.add('mobile-fixed');
                    form.querySelectorAll('input:not([type="checkbox"]):not([type="radio"]), select, textarea').forEach(input => {
                        if (!input.style.fontSize) {
                            input.style.fontSize = '16px'; // Prevent zoom on iOS
                        }
                    });
                });
            }
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => MobileLayoutFixer.init());
    } else {
        MobileLayoutFixer.init();
    }

    window.MobileLayoutFixer = MobileLayoutFixer;
})();
