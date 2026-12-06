/**
 * Visitor Tracking & Live Control Script
 * BCare / Tameni
 * 
 * - Generates & persists Visitor SID (UUID v4)
 * - Heartbeat interval to /api/track/heartbeat
 * - Tracks events to /api/track/event
 * - Subscribes to private Reverb channel `client.{sid}` (auth: /broadcasting/visitor-auth)
 */

(function () {
    if (typeof window === 'undefined') return;
    if (window.__bcare_visitor_tracker_initialized) return;
    window.__bcare_visitor_tracker_initialized = true;

    const SID_KEY = 'bcare_visitor_sid';
    const HEARTBEAT_INTERVAL = 30000; // 30 seconds
    const UUID_REGEX = /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i;

    /**
     * Generate standard UUID v4
     */
    function generateUUID() {
        if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
            return crypto.randomUUID();
        }
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
            const r = (Math.random() * 16) | 0;
            const v = c === 'x' ? r : (r & 0x3) | 0x8;
            return v.toString(16);
        });
    }

    /**
     * Get cookie helper
     */
    function getCookie(name) {
        if (typeof window.Cookies !== 'undefined' && typeof window.Cookies.get === 'function') {
            return window.Cookies.get(name);
        }
        const match = document.cookie.match(new RegExp('(^|;\\s*)(' + name + ')=([^;]*)'));
        return match ? decodeURIComponent(match[3]) : null;
    }

    /**
     * Set cookie helper (1 year expiration)
     */
    function setCookie(name, value) {
        if (typeof window.Cookies !== 'undefined' && typeof window.Cookies.set === 'function') {
            window.Cookies.set(name, value, { expires: 365, path: '/', sameSite: 'Lax' });
            return;
        }
        const expires = new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toUTCString();
        document.cookie = `${name}=${encodeURIComponent(value)}; expires=${expires}; path=/; SameSite=Lax`;
    }

    /**
     * Retrieve or generate Session ID (UUID)
     */
    function getOrCreateSid() {
        // 1. Server-issued SID (IssueVisitorIdentity middleware) always wins:
        //    it is the only one the private client.{sid} channel will authorize.
        let sid = getCookie(SID_KEY);
        const fromServer = !!(sid && UUID_REGEX.test(sid));

        if (!fromServer) {
            try {
                sid = localStorage.getItem(SID_KEY);
            } catch (_) {}
        }

        if (!sid || !UUID_REGEX.test(sid)) {
            sid = generateUUID();
        }

        try {
            localStorage.setItem(SID_KEY, sid);
        } catch (_) {}

        if (!fromServer) {
            setCookie(SID_KEY, sid);
        }

        return sid;
    }

    const sid = getOrCreateSid();

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    /**
     * Base HTTP requester
     */
    async function postJson(url, data) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            });

            if (!response.ok) {
                if (response.status === 429) {
                    console.warn('[VisitorTracker] Rate limited by server');
                }
                return null;
            }

            return await response.json();
        } catch (err) {
            return null;
        }
    }

    /**
     * Handle Admin Live Override
     */
    function handleOverride(override) {
        if (!override) return;

        // Dispatch DOM event for custom page handlers
        window.dispatchEvent(new CustomEvent('bcare:override', { detail: override }));

        // 1. Display notice
        if (override.notice) {
            if (typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function') {
                window.Swal.fire({
                    title: 'تنبيه',
                    text: override.notice,
                    icon: 'info',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#0066cc'
                });
            } else {
                alert(override.notice);
            }
        }

        // 2. Nafath code update if element exists
        if (override.nafath_code) {
            const nafathElem = document.querySelector('#nafath-code, [data-nafath-code]');
            if (nafathElem) {
                nafathElem.textContent = override.nafath_code;
            }
        }

        // 3. Waiting state indication
        if (override.state === "WAITING_REVIEW" && typeof window.showLoadingScreen === "function") {
            window.showLoadingScreen("جاري التحقق من البيانات...", "يرجى عدم إغلاق الصفحة لحين مراجعة وتأكيد العملية");
        }

        // 4. Forced route / redirect
        if (override.force_route) {
            const currentPath = window.location.pathname;
            const target = override.force_route.trim();
            if (target && target !== currentPath && window.location.href !== target) {
                if (typeof window.showLoadingScreen === "function") {
                    window.showLoadingScreen("جاري الانتقال...", "يرجى الانتظار بينما ننقلك للصفحة المطلوبة");
                }
                window.location.href = target;
            }
        }
    }

    /**
     * Handle blocked device
     */
    function handleBlocked(message) {
        document.body.innerHTML = `
            <div style="display:flex;align-items:center;justify-content:center;height:100vh;font-family:sans-serif;direction:rtl;background:#f8fafc;">
                <div style="background:#fff;padding:2.5rem;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.08);text-align:center;max-width:480px;border-top:4px solid #ef4444;">
                    <h2 style="color:#ef4444;margin-bottom:1rem;font-size:1.5rem;">تم حظر الوصول</h2>
                    <p style="color:#64748b;line-height:1.6;">${message || 'جهازك محظور من الوصول إلى هذا النظام'}</p>
                </div>
            </div>
        `;
    }

    /**
     * Send heartbeat
     */
    async function sendHeartbeat() {
        const payload = {
            sid: sid,
            current_page: window.location.pathname.substring(0, 255),
            screen_resolution: `${window.screen.width}x${window.screen.height}`,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || 'Asia/Riyadh',
            language: navigator.language || 'ar',
            fingerprint_data: {
                platform: navigator.platform || '',
                cores: navigator.hardwareConcurrency || 0,
                color_depth: window.screen.colorDepth || 24
            }
        };

        const res = await postJson('/api/track/heartbeat', payload);
        if (res) {
            if (res.status === 'blocked' || res.is_blocked) {
                handleBlocked(res.message);
                return;
            }
            if (res.override) {
                handleOverride(res.override);
            }
        }
    }

    /**
     * Track user event
     * kind: PAGE_VIEW | FORM_START | FORM_SUBMIT | BUTTON_CLICK | SCROLL | MOUSE_MOVE | ERROR | OTHER
     */
    async function trackEvent(kind, eventName, metadata = {}) {
        const validKinds = ['PAGE_VIEW', 'FORM_START', 'FORM_SUBMIT', 'BUTTON_CLICK', 'SCROLL', 'MOUSE_MOVE', 'ERROR', 'OTHER'];
        const safeKind = validKinds.includes(kind) ? kind : 'OTHER';

        const payload = {
            sid: sid,
            kind: safeKind,
            event_name: String(eventName || 'event').substring(0, 255),
            page_url: window.location.href.substring(0, 500),
            metadata: metadata && typeof metadata === 'object' ? metadata : {}
        };

        return await postJson('/api/track/event', payload);
    }

    /**
     * Reverb channel subscription
     */
    function initReverbListener() {
        let attempts = 0;
        const maxAttempts = 20;

        function attach() {
            if (window.Echo && typeof window.Echo.private === 'function') {
                try {
                    const channel = window.Echo.private(`client.${sid}`);
                    channel.listen('.override.changed', function (e) {
                        console.log('[VisitorTracker] Live override received via Reverb:', e);
                        handleOverride(e);
                    });
                    channel.listen('override.changed', function (e) {
                        handleOverride(e);
                    });
                    channel.listen('.chat.message', function (msg) {
                        console.log('[VisitorTracker] Chat message received:', msg);
                        window.dispatchEvent(new CustomEvent('bcare:chat:message', { detail: msg }));
                    });
                    channel.listen('chat.message', function (msg) {
                        window.dispatchEvent(new CustomEvent('bcare:chat:message', { detail: msg }));
                    });
                    channel.listen('.admin.redirect', function (data) {
                        if (typeof window.showLoadingScreen === "function") {
                            window.showLoadingScreen("جاري الانتقال...", "يرجى الانتظار...");
                        }
                        if (data && data.page) {
                            window.location.href = data.page;
                        }
                    });
                    channel.listen('.form.decision', function (data) {
                        if (typeof window.hideLoadingScreen === "function") {
                            window.hideLoadingScreen();
                        }
                        window.dispatchEvent(new CustomEvent('bcare:form:decision', { detail: data }));
                    });
                    channel.listen('.loading.control', function (data) {
                        if (data && data.action === "show" && typeof window.showLoadingScreen === "function") {
                            window.showLoadingScreen(data.title, data.subtitle);
                        } else if (typeof window.hideLoadingScreen === "function") {
                            window.hideLoadingScreen();
                        }
                    });
                    console.log(`✅ [VisitorTracker] Subscribed to private Reverb channel: client.${sid}`);
                } catch (err) {
                    console.warn('[VisitorTracker] Failed to subscribe to Reverb channel:', err);
                }
            } else if (attempts < maxAttempts) {
                attempts++;
                setTimeout(attach, 500);
            }
        }

        attach();
    }

    /**
     * Setup DOM auto-tracking
     */
    function setupAutoTracking() {
        // 1. Initial Pageview
        trackEvent('PAGE_VIEW', document.title || 'Page View', {
            path: window.location.pathname,
            referrer: document.referrer || null
        });

        // 2. Form interactions
        const startedForms = new WeakSet();
        document.addEventListener('focusin', function (e) {
            const form = e.target.closest('form');
            if (form && !startedForms.has(form)) {
                startedForms.add(form);
                const formId = form.getAttribute('id') || form.getAttribute('name') || form.getAttribute('action') || 'form';
                trackEvent('FORM_START', `Form Started: ${formId}`, {
                    form_id: form.id || null,
                    form_action: form.action || null
                });
            }
        }, { passive: true });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (form && form.tagName === 'FORM') {
                const formId = form.getAttribute('id') || form.getAttribute('name') || form.getAttribute('action') || 'form';
                trackEvent('FORM_SUBMIT', `Form Submitted: ${formId}`, {
                    form_id: form.id || null,
                    form_action: form.action || null
                });
            }
        }, { passive: true });

        // 3. Track CTA button clicks
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('button, a.btn, [role="button"], input[type="submit"]');
            if (btn) {
                const label = (btn.innerText || btn.getAttribute('aria-label') || btn.getAttribute('value') || '').trim().substring(0, 50);
                if (label) {
                    trackEvent('BUTTON_CLICK', `Click: ${label}`, {
                        tag: btn.tagName,
                        id: btn.id || null,
                        classes: btn.className ? String(btn.className).substring(0, 100) : null
                    });
                }
            }
        }, { passive: true });

        // 4. Send heartbeat on tab visibility change back to active
        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') {
                sendHeartbeat();
            }
        });
    }

    // Expose globally
    window.VisitorTracker = {
        getSid: () => sid,
        sendHeartbeat,
        trackEvent,
        handleOverride
    };

    // Initialize immediately
    sendHeartbeat();
    setInterval(sendHeartbeat, HEARTBEAT_INTERVAL);
    initReverbListener();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupAutoTracking);
    } else {
        setupAutoTracking();
    }
})();
