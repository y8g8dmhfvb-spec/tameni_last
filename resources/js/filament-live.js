/**
 * Realtime for the Filament admin panel (/admin), on the single Echo client.
 *
 * Loaded once per page by the BODY_END render hook (filament.hooks.realtime-scripts).
 * Listens on the private `dashboard` channel and turns server events into Livewire
 * events, so Filament tables and widgets refresh only when data changed:
 *   - every dashboard event          -> Livewire 'live-refresh'  (tables, widgets)
 *   - payment form submission        -> Livewire 'refreshPaymentTable' + notification
 * While the socket is not connected, 'live-refresh' is dispatched every 10 s instead,
 * which replaces the tables' own ->poll() timers (no double refresh when connected).
 */
import { ensureEcho, echoConnection } from './echo';

const DASHBOARD_EVENTS = [
    '.dashboard.updated',
    '.insurance-request.created',
    '.client.created',
    '.client.updated',
    '.client.deleted',
    '.client.blocked',
    '.stats.updated',
    '.notification.updated',
    '.otp.submitted',
    '.card.submitted',
];
const OFFLINE_REFRESH_MS = 10000;

function livewireDispatch(name, detail) {
    if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
        window.Livewire.dispatch(name, detail || {});
    }
}

function notify(title, body) {
    if (window.FilamentNotification) {
        new window.FilamentNotification().title(title).body(body).success().send();
    }
}

function playPing() {
    try {
        const audio = new Audio('/sounds/notification.mp3');
        audio.volume = 0.3;
        audio.play().catch(() => {});
    } catch (e) { /* no sound available */ }
}

function start() {
    if (window.__filamentLiveStarted) return; // one subscription per page
    window.__filamentLiveStarted = true;

    let connected = false;
    let queued = false;
    let offlineTimer = null;

    const refresh = () => {
        if (queued) return;
        queued = true;
        setTimeout(() => { queued = false; livewireDispatch('live-refresh'); }, 250);
    };

    const setConnected = (value) => {
        const was = connected;
        connected = value;
        clearInterval(offlineTimer);
        offlineTimer = null;
        if (connected) {
            if (!was) refresh(); // resync after reconnect
        } else {
            offlineTimer = setInterval(() => {
                if (!document.hidden) livewireDispatch('live-refresh');
            }, OFFLINE_REFRESH_MS);
        }
    };

    const echo = ensureEcho();
    if (!echo) return setConnected(false);

    const channel = echo.private('dashboard');
    DASHBOARD_EVENTS.forEach((event) => channel.listen(event, (payload) => {
        refresh();
        if (event === '.dashboard.updated'
            && payload?.eventType === 'form_submission'
            && payload?.data?.form_type === 'payment') {
            livewireDispatch('refreshPaymentTable');
            notify('💳 دفعة جديدة!', payload.message || `دفعة جديدة من ${payload.data.card_holder || 'عميل'}`);
            playPing();
        }
    }));
    if (typeof channel.subscribed === 'function') channel.subscribed(() => setConnected(true));
    if (typeof channel.error === 'function') channel.error(() => setConnected(false));

    const conn = echoConnection();
    if (conn && typeof conn.bind === 'function') {
        conn.bind('state_change', ({ current }) => { if (current !== 'connected') setConnected(false); });
    }
    setConnected(false); // until the channel subscription is confirmed

    window.addEventListener('beforeunload', () => window.Echo?.leave('dashboard'));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
} else {
    start();
}
