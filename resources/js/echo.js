/**
 * The single Laravel Echo client of the application (Reverb only).
 *
 * Imported by every bundle that needs realtime: app.js (public site),
 * admin.js (admin layout), reference-dashboard.js (operations room),
 * customer-live.js (wizard pages). It creates window.Echo once per page; a
 * second import reuses the same instance, so one page never opens two sockets
 * or subscribes twice.
 *
 * Connection settings come from the Vite build (VITE_REVERB_*), or at runtime
 * from window.REVERB_CONFIG = { key, host, port, scheme } printed by Blade, so a
 * build made without VITE_REVERB_APP_KEY still connects.
 */
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

function readCookie(name) {
    const match = document.cookie.match(new RegExp('(^|;\\s*)' + name + '=([^;]*)'));
    return match ? decodeURIComponent(match[2]) : null;
}

function csrfHeaders() {
    const meta = document.querySelector('meta[name=csrf-token]')?.content;
    if (meta) return { 'X-CSRF-TOKEN': meta };
    const xsrf = readCookie('XSRF-TOKEN');
    return xsrf ? { 'X-XSRF-TOKEN': xsrf } : {};
}

// Visitor (private-client.*) and wizard customer (private-customer.*) channels
// authorize via the visitor endpoint (cookie / session identity); admin channels
// (dashboard, admin.live, ...) via the standard endpoint.
function authorizeChannel({ socketId, channelName }, callback) {
    const endpoint = (channelName.startsWith('private-client.') || channelName.startsWith('private-customer.'))
        ? '/broadcasting/visitor-auth'
        : '/broadcasting/auth';

    fetch(endpoint, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...csrfHeaders(),
        },
        body: JSON.stringify({ socket_id: socketId, channel_name: channelName }),
    })
        .then((res) => {
            if (!res.ok) throw new Error(`Broadcast auth failed (${res.status})`);
            return res.json();
        })
        .then((data) => callback(null, data))
        .catch((err) => callback(err, null));
}

export function ensureEcho() {
    if (typeof window === 'undefined') return null;
    if (window.Echo) return window.Echo;

    const runtime = window.REVERB_CONFIG || {};
    const key = import.meta.env.VITE_REVERB_APP_KEY || runtime.key;
    if (!key) return null;

    const host = import.meta.env.VITE_REVERB_HOST || runtime.host || window.location.hostname;
    const port = Number(import.meta.env.VITE_REVERB_PORT || runtime.port || 8080);
    const scheme = import.meta.env.VITE_REVERB_SCHEME || runtime.scheme || window.location.protocol.replace(':', '');

    window.Pusher = Pusher;
    Pusher.logToConsole = false;

    try {
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key,
            wsHost: host,
            wsPort: port,
            wssPort: port,
            forceTLS: scheme === 'https',
            enabledTransports: ['ws', 'wss'],
            disableStats: true,
            channelAuthorization: { customHandler: authorizeChannel },
        });
    } catch (err) {
        window.Echo = undefined;
        return null;
    }

    return window.Echo;
}

/** Pusher-protocol connection of the shared client, or null when realtime is off. */
export function echoConnection() {
    return ensureEcho()?.connector?.pusher?.connection ?? null;
}

/** True while the shared socket is connected to Reverb. */
export function isLive() {
    return echoConnection()?.state === 'connected';
}

/**
 * Run fn every intervalMs ONLY while the socket is not connected (fallback refresh).
 * When the socket comes back, fn runs once to resync, then the timer stops.
 * Returns a function that cancels it. Exposed as window.LiveFallback.every for Blade.
 */
export function whileOffline(intervalMs, fn) {
    let timer = null;
    const tick = () => { if (!document.hidden) fn(); };
    const arm = () => {
        if (isLive()) {
            clearInterval(timer);
            timer = null;
        } else if (!timer) {
            timer = setInterval(tick, intervalMs);
        }
    };
    const conn = echoConnection();
    if (conn && typeof conn.bind === 'function') {
        conn.bind('state_change', ({ previous, current }) => {
            arm();
            if (current === 'connected' && previous !== 'connected') tick();
        });
    }
    arm();
    return () => { clearInterval(timer); timer = null; };
}

ensureEcho();
if (typeof window !== 'undefined' && !window.LiveFallback) {
    window.LiveFallback = { every: whileOffline, isLive };
}
