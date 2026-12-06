{{--
=================================================================
BCare / Tameni - Global Synchronized Waiting & Loading Screen
=================================================================
شاشة انتظار لحظية عامة متزامنة مع أحداث السيرفر وإجراءات النماذج.
تُدار عبر JavaScript API أو أحداث Reverb / WebSocket / Form Submissions.

الاستخدام في Blade:
@include('partials.loading-screen')

الاستخدام في JavaScript:
window.showLoadingScreen('جاري التحقق من البيانات...', 'يرجى عدم إغلاق الصفحة');
window.hideLoadingScreen();
=================================================================
--}}

<div
    id="bcare-global-loading-screen"
    class="bcare-loading-overlay fixed inset-0 min-h-screen min-h-[100dvh] flex items-center justify-center safe-area-top safe-area-bottom safe-area-left safe-area-right"
    role="status"
    aria-live="polite"
    aria-busy="true"
    aria-atomic="true"
    aria-label="جاري التحميل، يرجى الانتظار"
    data-testid="loading-screen"
    dir="rtl"
    style="display: none;"
>
    <div class="bcare-loading-backdrop"></div>

    <div class="bcare-loading-card text-center px-4 max-w-md mx-auto">
        {{-- الشعار الاختياري --}}
        <div class="bcare-loading-logo mb-6 flex justify-center">
            <img
                src="{{ asset('style_files/frontend/img/Logo.png') }}"
                alt="{{ config('app.name', 'BCare') }}"
                class="bcare-logo-img"
                onerror="this.style.display='none'"
            >
        </div>

        {{-- مؤشر الدوران المتناسق مع تصميم النظام --}}
        <div class="bcare-loading-spinner-wrap mb-4">
            <div
                class="bcare-spinner animate-spin motion-reduce:animate-none rounded-full h-12 w-12 border-b-2 border-primary mx-auto"
                aria-hidden="true"
            ></div>
        </div>

        {{-- العنوان الرئيسي الديناميكي --}}
        <p id="bcare-loading-title" class="bcare-loading-title text-base font-bold text-slate-800 mt-2">
            جاري التحميل، يرجى الانتظار
        </p>

        {{-- النص الفرعي التوضيحي --}}
        <p id="bcare-loading-subtitle" class="bcare-loading-subtitle text-sm text-slate-600 mt-1" style="display: none;">
        </p>

        {{-- زر إلغاء اختياري يظهر تلقائياً بعد انتهاء مهلة الأمان (Fallback Timeout) --}}
        <div id="bcare-loading-fallback-actions" class="mt-4" style="display: none;">
            <button
                type="button"
                id="bcare-loading-dismiss-btn"
                class="text-xs text-slate-500 hover:text-slate-800 underline transition-colors duration-150 py-1 px-3 rounded"
            >
                إغلاق شاشة الانتظار والمتابعة
            </button>
        </div>
    </div>
</div>

<style>
/* ==========================================================================
   BCARE LOADING SCREEN STYLES (Self-contained & framework-independent)
   ========================================================================== */
#bcare-global-loading-screen {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    height: 100dvh;
    min-height: 100vh;
    min-height: 100dvh;
    z-index: 999999 !important;
    display: none;
    align-items: center;
    justify-content: center;
    direction: rtl;
    padding-top: env(safe-area-inset-top, 0px);
    padding-bottom: env(safe-area-inset-bottom, 0px);
    padding-left: env(safe-area-inset-left, 0px);
    padding-right: env(safe-area-inset-right, 0px);
    opacity: 0;
    transition: opacity 0.25s ease-in-out;
    pointer-events: none;
}

#bcare-global-loading-screen.is-active {
    opacity: 1;
    pointer-events: auto;
}

#bcare-global-loading-screen .bcare-loading-backdrop {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(239, 246, 255, 0.78); /* bg-blue-100/50 + soft tint */
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 1;
}

#bcare-global-loading-screen .bcare-loading-card {
    position: relative;
    z-index: 2;
    max-width: 28rem;
    width: 90%;
    margin-left: auto;
    margin-right: auto;
    padding: 2rem 1.5rem;
    text-align: center;
    font-family: 'Cairo', 'Tajawal', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    transform: scale(0.96);
    transition: transform 0.25s ease-out;
}

#bcare-global-loading-screen.is-active .bcare-loading-card {
    transform: scale(1);
}

#bcare-global-loading-screen .bcare-loading-logo {
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: center;
}

#bcare-global-loading-screen .bcare-logo-img {
    height: 48px;
    max-height: 60px;
    width: auto;
    object-fit: contain;
}

#bcare-global-loading-screen .bcare-loading-spinner-wrap {
    margin-bottom: 1rem;
    display: flex;
    justify-content: center;
}

#bcare-global-loading-screen .bcare-spinner {
    width: 48px;
    height: 48px;
    border-radius: 9999px;
    border-width: 3px;
    border-style: solid;
    border-color: rgba(0, 102, 204, 0.18);
    border-bottom-color: #0066cc; /* Brand primary */
    animation: bcare-spin 0.85s linear infinite;
    margin-left: auto;
    margin-right: auto;
}

@keyframes bcare-spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    #bcare-global-loading-screen .bcare-spinner {
        animation-duration: 2s;
    }
}

#bcare-global-loading-screen .bcare-loading-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1e293b; /* slate-800 */
    margin: 0.5rem 0 0 0;
    line-height: 1.5;
}

#bcare-global-loading-screen .bcare-loading-subtitle {
    font-size: 0.875rem;
    font-weight: 500;
    color: #64748b; /* slate-600 */
    margin: 0.4rem 0 0 0;
    line-height: 1.4;
}

#bcare-global-loading-screen #bcare-loading-dismiss-btn {
    background: transparent;
    border: 1px solid #cbd5e1;
    color: #64748b;
    border-radius: 6px;
    padding: 0.35rem 0.85rem;
    font-size: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

#bcare-global-loading-screen #bcare-loading-dismiss-btn:hover {
    background: #ffffff;
    color: #1e293b;
    border-color: #94a3b8;
}
</style>

<script>
/**
 * Global Loading Screen Controller
 * Controls display, events, safety timeouts, and WebSocket synchronization.
 */
(function() {
    'use strict';

    if (window.LoadingController) {
        return;
    }

    const DEFAULT_TITLE = 'جاري التحميل، يرجى الانتظار';
    const DEFAULT_TIMEOUT_MS = 60000; // 60s fallback timeout
    const FALLBACK_ACTION_DELAY_MS = 30000; // Show dismiss after 30s

    let rootElem = null;
    let titleElem = null;
    let subtitleElem = null;
    let fallbackActionsElem = null;
    let dismissBtn = null;

    let activeTimeoutTimer = null;
    let fallbackActionTimer = null;
    let previousOverflow = '';
    let isVisible = false;

    function getElements() {
        if (!rootElem) {
            rootElem = document.getElementById('bcare-global-loading-screen');
            if (rootElem) {
                titleElem = document.getElementById('bcare-loading-title');
                subtitleElem = document.getElementById('bcare-loading-subtitle');
                fallbackActionsElem = document.getElementById('bcare-loading-fallback-actions');
                dismissBtn = document.getElementById('bcare-loading-dismiss-btn');

                if (dismissBtn) {
                    dismissBtn.addEventListener('click', function() {
                        hideLoadingScreen();
                    });
                }
            }
        }
        return rootElem;
    }

    function lockScroll() {
        try {
            previousOverflow = document.documentElement.style.overflow;
            document.documentElement.style.overflow = 'hidden';
            if (document.body) {
                document.body.style.overflow = 'hidden';
            }
        } catch (_) {}
    }

    function unlockScroll() {
        try {
            document.documentElement.style.overflow = previousOverflow || '';
            if (document.body) {
                document.body.style.overflow = previousOverflow || '';
            }
        } catch (_) {}
    }

    function clearTimers() {
        if (activeTimeoutTimer) {
            clearTimeout(activeTimeoutTimer);
            activeTimeoutTimer = null;
        }
        if (fallbackActionTimer) {
            clearTimeout(fallbackActionTimer);
            fallbackActionTimer = null;
        }
    }

    /**
     * Show Loading Screen
     * @param {string} [title]
     * @param {string} [subtitle]
     * @param {Object} [options]
     * @param {number} [options.timeout=60000] Fallback timeout in ms (0 to disable)
     * @param {Function} [options.onTimeout] Callback on timeout
     */
    function showLoadingScreen(title, subtitle, options = {}) {
        const el = getElements();
        if (!el) return;

        clearTimers();

        const titleText = (title !== undefined && title !== null && String(title).trim() !== '')
            ? String(title)
            : DEFAULT_TITLE;
        const subtitleText = (subtitle !== undefined && subtitle !== null) ? String(subtitle).trim() : '';

        if (titleElem) {
            titleElem.textContent = titleText;
        }

        if (subtitleElem) {
            if (subtitleText) {
                subtitleElem.textContent = subtitleText;
                subtitleElem.style.display = 'block';
            } else {
                subtitleElem.textContent = '';
                subtitleElem.style.display = 'none';
            }
        }

        if (fallbackActionsElem) {
            fallbackActionsElem.style.display = 'none';
        }

        el.style.display = 'flex';
        // Force reflow for smooth transition
        void el.offsetWidth;
        el.classList.add('is-active');

        lockScroll();
        isVisible = true;

        // Fallback action button after 30 seconds
        fallbackActionTimer = setTimeout(function() {
            if (isVisible && fallbackActionsElem) {
                fallbackActionsElem.style.display = 'block';
            }
        }, FALLBACK_ACTION_DELAY_MS);

        // Safety timeout (default 60s)
        const timeoutMs = (options.timeout !== undefined) ? options.timeout : DEFAULT_TIMEOUT_MS;
        if (timeoutMs > 0) {
            activeTimeoutTimer = setTimeout(function() {
                if (isVisible) {
                    console.warn('[LoadingScreen] Reached safety timeout of ' + timeoutMs + 'ms');
                    if (typeof options.onTimeout === 'function') {
                        options.onTimeout();
                    }
                    hideLoadingScreen();
                }
            }, timeoutMs);
        }

        window.dispatchEvent(new CustomEvent('bcare:loading:shown', {
            detail: { title: titleText, subtitle: subtitleText }
        }));
    }

    /**
     * Hide Loading Screen
     */
    function hideLoadingScreen() {
        const el = getElements();
        if (!el || !isVisible) return;

        clearTimers();
        el.classList.remove('is-active');

        setTimeout(function() {
            if (!el.classList.contains('is-active')) {
                el.style.display = 'none';
                unlockScroll();
                isVisible = false;
                window.dispatchEvent(new CustomEvent('bcare:loading:hidden'));
            }
        }, 250);
    }

    /**
     * Update text while loading screen is active
     */
    function setLoadingText(title, subtitle) {
        getElements();
        if (titleElem && title !== undefined) {
            titleElem.textContent = String(title);
        }
        if (subtitleElem && subtitle !== undefined) {
            if (String(subtitle).trim()) {
                subtitleElem.textContent = String(subtitle);
                subtitleElem.style.display = 'block';
            } else {
                subtitleElem.style.display = 'none';
            }
        }
    }

    function isLoadingScreenVisible() {
        return isVisible;
    }

    // Expose globally
    window.showLoadingScreen = showLoadingScreen;
    window.hideLoadingScreen = hideLoadingScreen;
    window.setLoadingText = setLoadingText;
    window.isLoadingScreenVisible = isLoadingScreenVisible;
    window.LoadingController = {
        show: showLoadingScreen,
        hide: hideLoadingScreen,
        setText: setLoadingText,
        isVisible: isLoadingScreenVisible
    };

    /**
     * Auto-bind to DOM Forms
     */
    function initFormBindings() {
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form || form.tagName !== 'FORM') return;

            // Forms with explicit opt-in or default forms that don't opt-out
            const hasExplicitLoading = form.hasAttribute('data-loading-screen') ||
                                       form.hasAttribute('data-loading') ||
                                       form.classList.contains('js-loading-on-submit');

            if (hasExplicitLoading) {
                const title = form.getAttribute('data-loading-title') || 'جاري إرسال البيانات...';
                const subtitle = form.getAttribute('data-loading-subtitle') || 'يرجى الانتظار لحين اكتمال العملية';
                showLoadingScreen(title, subtitle);
            }
        }, true);
    }

    /**
     * Listen to Custom & Server Events
     */
    function initEventListeners() {
        // 1. Direct custom events
        window.addEventListener('bcare:loading:show', function(e) {
            const d = e.detail || {};
            showLoadingScreen(d.title, d.subtitle, d.options);
        });

        window.addEventListener('bcare:loading:hide', function() {
            hideLoadingScreen();
        });

        // 2. Admin Live Override from visitor-tracker.js
        window.addEventListener('bcare:override', function(e) {
            const override = e.detail || {};

            // If forced route is issued, show loader during transition
            if (override.force_route) {
                showLoadingScreen('جاري الانتقال...', 'يرجى الانتظار بينما يتم توجيهك');
            } else if (override.state === 'WAITING_REVIEW' || override.state === 'PENDING') {
                showLoadingScreen('جاري التحقق من البيانات...', 'يرجى عدم إغلاق الصفحة لحين اعتماد العملية');
            } else if (override.notice) {
                // Notice alert will display, release loader
                hideLoadingScreen();
            }
        });

        // 3. Connect to Reverb / Echo if available
        let reverbAttempts = 0;
        function attachReverb() {
            const sid = (window.VisitorTracker && typeof window.VisitorTracker.getSid === 'function')
                ? window.VisitorTracker.getSid()
                : (document.cookie.match(/(?:^|;\s*)bcare_visitor_sid=([^;]*)/)?.[1]);

            if (window.Echo && sid) {
                try {
                    const channel = window.Echo.private(`client.${sid}`);

                    // Remote admin redirect
                    channel.listen('.admin.redirect', function(data) {
                        console.log('[LoadingScreen] .admin.redirect received:', data);
                        showLoadingScreen('جاري الانتقال...', 'يرجى عدم إغلاق الصفحة');
                        if (data && data.page) {
                            window.location.href = data.page;
                        }
                    });

                    // Remote form decision (approval: 1, rejection: -1)
                    channel.listen('.form.decision', function(data) {
                        console.log('[LoadingScreen] .form.decision received:', data);
                        hideLoadingScreen();
                    });

                    // Remote loading control
                    channel.listen('.loading.control', function(data) {
                        console.log('[LoadingScreen] .loading.control received:', data);
                        if (data && data.action === 'show') {
                            showLoadingScreen(data.title, data.subtitle);
                        } else {
                            hideLoadingScreen();
                        }
                    });
                } catch (err) {
                    console.warn('[LoadingScreen] Echo listener error:', err);
                }
            } else if (reverbAttempts < 15) {
                reverbAttempts++;
                setTimeout(attachReverb, 600);
            }
        }

        attachReverb();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            getElements();
            initFormBindings();
            initEventListeners();
        });
    } else {
        getElements();
        initFormBindings();
        initEventListeners();
    }
})();
</script>
