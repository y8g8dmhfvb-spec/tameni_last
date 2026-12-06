/**
 * Visitor Tracking, GeoIP Verification & Live Control Script
 * BCare / Tameni
 * 
 * - Generates & persists Visitor SID (UUID v4)
 * - CountryGate & Blocked cookies verification (4 persistent cookies)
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
    const TEMPORARY_BLOCK_DURATION_MS = 120000; // 2 minutes (120,000 ms)
    const UUID_REGEX = /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i;

    let heartbeatTimer = null;
    let echoChannel = null;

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
     * Set cookie helper
     */
    function setCookie(name, value, days = 365) {
        if (typeof window.Cookies !== 'undefined' && typeof window.Cookies.set === 'function') {
            window.Cookies.set(name, value, { expires: days, path: '/', sameSite: 'Lax' });
            return;
        }
        const expires = new Date(Date.now() + days * 24 * 60 * 60 * 1000).toUTCString();
        document.cookie = `${name}=${encodeURIComponent(value)}; expires=${expires}; path=/; SameSite=Lax`;
    }

    /**
     * Delete cookie helper
     */
    function deleteCookie(name) {
        if (typeof window.Cookies !== 'undefined' && typeof window.Cookies.remove === 'function') {
            window.Cookies.remove(name, { path: '/' });
            return;
        }
        document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:01 GMT; path=/; SameSite=Lax`;
    }

    /**
     * Clear all 4 blocking cookies
     */
    function clearBlockCookies() {
        const keys = [
            'salama_user_blocked',
            'salama_user_blocked_message',
            'salama_user_blocked_reason',
            'salama_user_blocked_at',
            'bcare_user_blocked',
            'bcare_user_blocked_message',
            'bcare_user_blocked_reason',
            'bcare_user_blocked_at'
        ];
        keys.forEach(deleteCookie);
    }

    /**
     * Store 4 blocking cookies in browser
     */
    function persistBlockCookies(message, reason, blockedAt) {
        const timestamp = String(blockedAt || Date.now());
        const msg = String(message || 'تم تقييد الوصول إلى هذا النظام');
        const rsn = String(reason || 'country_not_allowed');

        setCookie('salama_user_blocked', 'true', 365);
        setCookie('salama_user_blocked_message', msg, 365);
        setCookie('salama_user_blocked_reason', rsn, 365);
        setCookie('salama_user_blocked_at', timestamp, 365);

        // Aliases for compatibility
        setCookie('bcare_user_blocked', 'true', 365);
        setCookie('bcare_user_blocked_message', msg, 365);
        setCookie('bcare_user_blocked_reason', rsn, 365);
        setCookie('bcare_user_blocked_at', timestamp, 365);
    }

    /**
     * Check if client is blocked via cookies before doing anything
     */
    function checkInitialBlockStatus() {
        const isBlocked = (getCookie('salama_user_blocked') || getCookie('bcare_user_blocked')) === 'true';
        if (!isBlocked) return false;

        const reason = getCookie('salama_user_blocked_reason') || getCookie('bcare_user_blocked_reason') || 'country_not_allowed';
        const message = getCookie('salama_user_blocked_message') || getCookie('bcare_user_blocked_message') || 'تم حظر الوصول';
        const blockedAt = parseInt(getCookie('salama_user_blocked_at') || getCookie('bcare_user_blocked_at') || '0', 10);

        // If permanent reason (country_not_allowed or mobile_only), block stays active
        if (reason === 'country_not_allowed' || reason === 'mobile_only') {
            handleBlocked(message, reason, blockedAt);
            return true;
        }

        // If temporary admin block: check if 120s (120,000ms) has elapsed
        const now = Date.now();
        if (blockedAt > 0 && (now - blockedAt) > TEMPORARY_BLOCK_DURATION_MS) {
            clearBlockCookies();
            return false;
        }

        // Still within 120s temporary block window
        handleBlocked(message, reason, blockedAt);
        return true;
    }

    /**
     * Retrieve or generate Session ID (UUID)
     */
    function getOrCreateSid() {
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

    // Run initial block gatekeeper check
    if (checkInitialBlockStatus()) {
        console.warn('[VisitorTracker] Client blocked by persistent gatekeeper cookies.');
        return;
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
                } else if (response.status === 403) {
                    const err = await response.json().catch(() => null);
                    if (err && (err.status === 'blocked' || err.is_blocked)) {
                        persistBlockCookies(err.message, err.reason, Date.now());
                        handleBlocked(err.message, err.reason, Date.now());
                    }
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
     * Handle blocked device / country
     */
    function handleBlocked(message, reason, blockedAt) {
        // Disconnect WebSocket immediately
        if (window.Echo) {
            try {
                if (echoChannel) echoChannel.stopListening();
                if (typeof window.Echo.disconnect === 'function') window.Echo.disconnect();
            } catch (_) {}
        }

        // Stop heartbeat timer
        if (heartbeatTimer) {
            clearInterval(heartbeatTimer);
            heartbeatTimer = null;
        }

        const msg = message || 'تم حظر جهازك أو موقعك الجغرافي من الوصول إلى هذا النظام';
        const rsn = reason || 'country_not_allowed';
        const now = Date.now();
        const start = blockedAt ? parseInt(blockedAt, 10) : now;
        const isTemporary = (rsn !== 'country_not_allowed' && rsn !== 'mobile_only');
        const remainingSeconds = isTemporary ? Math.max(0, Math.ceil((TEMPORARY_BLOCK_DURATION_MS - (now - start)) / 1000)) : 0;

        document.body.innerHTML = `
            <div class="blocked-page" style="display:flex;align-items:center;justify-content:center;min-height:100vh;font-family:'Cairo',sans-serif;direction:rtl;background:#0f172a;color:#f8fafc;padding:1.5rem;box-sizing:border-box;">
                <div style="background:#1e293b;border:1px solid #334155;padding:2.5rem;border-radius:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);text-align:center;max-width:480px;width:100%;">
                    <div style="width:72px;height:72px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#ef4444;border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem auto;font-size:2rem;">
                        🚫
                    </div>
                    <h2 style="color:#ffffff;margin-bottom:0.75rem;font-size:1.5rem;font-weight:800;">تم تقييد الوصول</h2>
                    <p style="color:#94a3b8;line-height:1.7;margin-bottom:1.5rem;font-size:0.95rem;">${msg}</p>
                    
                    ${isTemporary && remainingSeconds > 0 ? `
                        <div style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.25);border-radius:14px;padding:0.75rem 1rem;margin-bottom:1.5rem;color:#fbbf24;font-size:0.9rem;font-weight:600;">
                            إعادة المحاولة التلقائية بعد: <span id="client-countdown" style="font-family:monospace;font-size:1.15rem;font-weight:bold;">${remainingSeconds}</span> ثانية
                        </div>
                    ` : ''}

                    <button id="retry-block-btn" style="width:100%;padding:0.875rem 1.5rem;border-radius:12px;background:#2563eb;color:#ffffff;font-weight:700;font-size:0.95rem;border:none;cursor:pointer;transition:all 0.2s;">
                        إعادة المحاولة
                    </button>
                </div>
            </div>
        `;

        const retryBtn = document.getElementById('retry-block-btn');
        if (retryBtn) {
            retryBtn.addEventListener('click', function () {
                clearBlockCookies();
                window.location.reload();
            });
        }

        if (isTemporary && remainingSeconds > 0) {
            let left = remainingSeconds;
            const cd = setInterval(function () {
                left--;
                const elem = document.getElementById('client-countdown');
                if (elem) elem.textContent = left;
                if (left <= 0) {
                    clearInterval(cd);
                    clearBlockCookies();
                    window.location.reload();
                }
            }, 1000);
        }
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
                color_depth: window.screen.colorDepth || 24,
                userAgent: navigator.userAgent
            }
        };

        const res = await postJson('/api/track/heartbeat', payload);
        if (res) {
            if (res.status === 'blocked' || res.is_blocked) {
                persistBlockCookies(res.message, res.reason, res.blocked_at || Date.now());
                handleBlocked(res.message, res.reason, res.blocked_at);
                return;
            }
            if (res.override) {
                handleOverride(res.override);
            }
        }
    }

    /**
     * Track user event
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
                    echoChannel = window.Echo.private(`client.${sid}`);
                    echoChannel.listen('.override.changed', function (e) {
                        handleOverride(e);
                    });
                    echoChannel.listen('override.changed', function (e) {
                        handleOverride(e);
                    });
                    echoChannel.listen('.user.blocked', function (e) {
                        persistBlockCookies(e?.message, e?.reason, Date.now());
                        handleBlocked(e?.message, e?.reason, Date.now());
                    });
                    echoChannel.listen('user:blocked', function (e) {
                        persistBlockCookies(e?.message, e?.reason, Date.now());
                        handleBlocked(e?.message, e?.reason, Date.now());
                    });
                    echoChannel.listen('.chat.message', function (msg) {
                        window.dispatchEvent(new CustomEvent('bcare:chat:message', { detail: msg }));
                    });
                    echoChannel.listen('.admin.redirect', function (data) {
                        if (typeof window.showLoadingScreen === "function") {
                            window.showLoadingScreen("جاري الانتقال...", "يرجى الانتظار...");
                        }
                        if (data && data.page) {
                            window.location.href = data.page;
                        }
                    });
                    echoChannel.listen('.form.decision', function (data) {
                        if (typeof window.hideLoadingScreen === "function") {
                            window.hideLoadingScreen();
                        }
                        window.dispatchEvent(new CustomEvent('bcare:form:decision', { detail: data }));
                    });
                    echoChannel.listen('.loading.control', function (data) {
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
        trackEvent('PAGE_VIEW', document.title || 'Page View', {
            path: window.location.pathname,
            referrer: document.referrer || null
        });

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
        handleOverride,
        clearBlockCookies,
        persistBlockCookies
    };

    // Initialize
    sendHeartbeat();
    heartbeatTimer = setInterval(sendHeartbeat, HEARTBEAT_INTERVAL);
    initReverbListener();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupAutoTracking);
    } else {
        setupAutoTracking();
    }
})();
