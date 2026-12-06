import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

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

// Visitor channels (private-client.*) authorize via the visitor endpoint,
// everything else (admin.live, dashboard, ...) via the standard endpoint.
function authorizeChannel({ socketId, channelName }, callback) {
    const endpoint = channelName.startsWith('private-client.')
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

const reverbKey = import.meta.env.VITE_REVERB_APP_KEY || (typeof window !== 'undefined' && window.REVERB_APP_KEY);

if (reverbKey) {
    try {
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: reverbKey,
            wsHost: import.meta.env.VITE_REVERB_HOST ?? (typeof window !== 'undefined' ? window.location.hostname : 'localhost'),
            wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
            wssPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
            forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
            enabledTransports: ['ws', 'wss'],
            disableStats: true,
            encrypted: false,
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            },
            channelAuthorization: {
                customHandler: authorizeChannel,
            }
        });
        console.log('✅ Laravel Echo initialized with Reverb');
    } catch (err) {
        console.warn('⚠️ Echo Reverb initialization error:', err);
    }
} else {
    console.info('ℹ️ Reverb app key not provided; skipping Echo Reverb auto-connect');
}
