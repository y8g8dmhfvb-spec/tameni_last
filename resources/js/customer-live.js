/**
 * Live link between a wizard customer's page and the operator dashboard.
 *
 * One instance per page (window.CustomerLive). It subscribes once to the
 * customer's private Reverb channel `customer.{id}` and receives
 * ClientStateChanged (`.customer.state`) the moment an operator acts or the
 * client row changes. Page scripts register with CustomerLive.onState(fn) and
 * never open their own socket, channel or timer.
 *
 * Built-in for every page: operator redirect (status 3) and block (status 4).
 *
 * Status check over HTTP (GET /getEndPoint/{id}) happens only:
 *   - once when the page loads, once on (re)connect and when the tab becomes
 *     visible again (changes may have happened while not subscribed), and
 *   - every 5 s while the socket is NOT connected (Reverb down / blocked).
 * When the socket is connected there is no periodic request at all.
 *
 * Handlers receive (state, source):
 *   source 'push'  state = ClientStateChanged payload
 *                  { status, end_point, stc, nafath_ready, redirect_url? }
 *   source 'check' state = JSON of GET /getEndPoint/{id} plus { http } status code,
 *                  or { http: 0 } on a network error. A page that runs its own
 *                  check (owner) gets 'check' with {} and does the request itself.
 */
import { ensureEcho, echoConnection } from './echo';

const CHECK_INTERVAL_MS = 5000;
const RATE_LIMIT_DELAY_MS = 15000;

function createCustomerLive(config) {
    const handlers = [];
    let ownsCheck = false; // a page (wait screen) performs the status request itself
    let navigating = false;
    let timer = null;
    let busy = false;
    let stopped = false;
    let connected = false;
    let channel = null;

    function go(url) {
        if (navigating || !url) return;
        navigating = true;
        stop();
        window.location.href = url;
    }

    function emit(state, source) {
        if (navigating) return;
        for (const h of handlers.slice()) {
            try { h(state, source); } catch (e) { /* one page handler must not break the others */ }
            if (navigating) return;
        }
        if (navigating || ownsCheck) return;
        const status = parseInt(state && state.status, 10);
        if (state && state.http === 423) return go(state.redirect_url || '/');
        if (status === 4) return go(state.redirect_url || '/');
        if (status === 3) return go(state.redirect_url);
    }

    function schedule(delay) {
        clearTimeout(timer);
        timer = null;
        if (stopped || navigating || connected) return;
        timer = setTimeout(check, delay);
    }

    function check() {
        if (stopped || navigating) return;
        if (ownsCheck) {
            emit({}, 'check');
            return schedule(CHECK_INTERVAL_MS);
        }
        if (busy) return;
        busy = true;
        fetch(config.statusUrl, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
        })
            .then((res) => res.json().catch(() => ({})).then((data) => ({ ...(data || {}), http: res.status })))
            .catch(() => ({ http: 0 }))
            .then((state) => {
                busy = false;
                // Session belongs to another client or the client is gone: stop quietly.
                if (state.http === 403 || state.http === 404) { emit(state, 'check'); return stop(); }
                emit(state, 'check');
                schedule(state.http === 429 ? RATE_LIMIT_DELAY_MS : CHECK_INTERVAL_MS);
            });
    }

    function stop() {
        stopped = true;
        clearTimeout(timer);
        timer = null;
    }

    function setConnected(value) {
        const was = connected;
        connected = value;
        if (connected) {
            clearTimeout(timer);
            timer = null;
            if (!was) check(); // resync what happened while not subscribed
        } else if (was || !timer) {
            schedule(CHECK_INTERVAL_MS);
        }
    }

    function subscribe() {
        const echo = ensureEcho();
        if (!echo) return;
        channel = echo.private('customer.' + config.clientId);
        channel.listen('.customer.state', (state) => emit(state || {}, 'push'));
        if (typeof channel.subscribed === 'function') {
            channel.subscribed(() => setConnected(true));
        }
        if (typeof channel.error === 'function') {
            channel.error(() => setConnected(false));
        }
        const conn = echoConnection();
        if (conn && typeof conn.bind === 'function') {
            conn.bind('state_change', ({ current }) => {
                if (current !== 'connected') setConnected(false);
                // 'connected' alone is not enough: wait for the channel subscription.
            });
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible' && !stopped && !navigating) check();
    });
    window.addEventListener('pagehide', () => { clearTimeout(timer); timer = null; });
    window.addEventListener('pageshow', (event) => {
        if (event.persisted && !navigating) { stopped = false; check(); }
    });
    window.addEventListener('beforeunload', () => {
        if (channel) window.Echo?.leave('customer.' + config.clientId);
    });

    subscribe();

    return {
        /**
         * Register a page handler. Pass { ownsCheck: true } when the page performs
         * the status request itself (and handles redirect/block in its answer).
         */
        onState(fn, options = {}) {
            if (typeof fn === 'function' && !handlers.includes(fn)) handlers.push(fn);
            if (options.ownsCheck) ownsCheck = true;
        },
        /** Run a status check now (e.g. after a push the page wants to confirm). */
        refresh() { if (!stopped) check(); },
        isConnected() { return connected; },
        stop,
        go,
    };
}

if (window.CUSTOMER_LIVE && !window.CustomerLive) {
    window.CustomerLive = createCustomerLive(window.CUSTOMER_LIVE);
    // Page scripts that loaded earlier queue their registration here.
    (window.CustomerLiveQueue || []).forEach((cb) => { try { cb(window.CustomerLive); } catch (e) { /* ignore */ } });
    window.CustomerLiveQueue = { push: (cb) => cb(window.CustomerLive) };
    // First check after page scripts registered (deferred modules run after inline scripts).
    setTimeout(() => window.CustomerLive.refresh(), 0);
}
