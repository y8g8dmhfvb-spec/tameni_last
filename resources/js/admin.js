/**
 * Dashboard Admin JS — Tabler UI + Echo/Reverb realtime.
 * Loaded only in the admin layout (admin/layout/master.blade.php).
 * Livewire 3 auto-detects window.Echo for its echo-private: listeners.
 */

import '@tabler/core/dist/js/tabler.min.js'

import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

// Suppress Pusher-js internal retry logging (prevents console spam)
Pusher.logToConsole = false

window.Pusher = Pusher

const _reverbKey = import.meta.env.VITE_REVERB_APP_KEY

if ( _reverbKey ) {
    window.Echo = new Echo( {
        broadcaster: 'reverb',
        key: _reverbKey,
        wsHost: import.meta.env.VITE_REVERB_HOST || window.location.hostname,
        wsPort: Number( import.meta.env.VITE_REVERB_PORT || 8080 ),
        wssPort: Number( import.meta.env.VITE_REVERB_PORT || 8080 ),
        forceTLS: ( import.meta.env.VITE_REVERB_SCHEME || 'http' ) === 'https',
        enabledTransports: [ 'ws', 'wss' ],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': document.querySelector( 'meta[name="csrf-token"]' )?.content || '',
            },
        },
    } )
} else {
    console.warn( '[Echo] VITE_REVERB_APP_KEY not set — realtime disabled, using polling fallback.' )
}

// ── Dashboard composables ────────────────────────────────────
// Registered on `window` so Alpine x-data="useFormatters()" works in Blade.

import {
    useFormatters,
    useCardActions,
    useVisitorTracking,
    useExportData,
} from './composables'

window.useFormatters = useFormatters
window.useCardActions = useCardActions
window.useVisitorTracking = useVisitorTracking
window.useExportData = useExportData

// ── Echo realtime listeners + Alpine bridge ──────────────────
// Livewire components handle their own #[On('echo-private:...')] refresh.
// This JS listener layer adds: toast notifications, audio alerts,
// and a custom DOM event that any Alpine component can listen to.
//
// Alpine itself is injected by @livewireScripts (Livewire 3 bundles it).
// The 'alpine:init' event fires when Livewire/Alpine starts up.

document.addEventListener( 'alpine:init', () => {

    // ── Alpine.store: shared dashboard state ─────────────
    Alpine.store( 'dashboard', {
        lastEvent: null,
        lastEventAt: null,
        wsConnected: true,
    } )

    // ── Alpine.data: liveDashboardBridge ─────────────────
    // Usage in Blade:  <div x-data="liveDashboardBridge">...</div>
    Alpine.data( 'liveDashboardBridge', () => ( {
        /** Card-actions composable (loading / lastError state) */
        cards: useCardActions(),
        /** Formatters (stateless helpers) */
        fmt: useFormatters(),

        /** @internal — stored so destroy() can remove it */
        _handler: null,

        init() {
            // ✅ FIX: listen on window (event is dispatched via window.dispatchEvent)
            this._handler = ( e ) => {
                Alpine.store( 'dashboard' ).lastEvent = e.detail
                Alpine.store( 'dashboard' ).lastEventAt = new Date()
            }
            window.addEventListener( 'client-event', this._handler )
        },

        destroy() {
            // ✅ Cleanup listener when Alpine tears down the component
            if ( this._handler ) {
                window.removeEventListener( 'client-event', this._handler )
                this._handler = null
            }
        },
    } ) )
} )

// ── Echo private channel listeners ───────────────────────────
// These run independently of Livewire — they fire browser-level
// notifications and dispatch a CustomEvent for Alpine.

let _dashboardChannel = null

if ( window.Echo ) {
    _dashboardChannel = window.Echo.private( 'dashboard' )

    const EVENTS = [
        '.client.created',
        '.client.updated',
        '.client.deleted',
        '.client.blocked',
        '.stats.updated',
        '.otp.submitted',
        '.card.submitted',
    ]

    EVENTS.forEach( ( event ) => {
        _dashboardChannel.listen( event, ( payload ) => {
            if ( import.meta.env.DEV ) {
                console.debug( `[Echo] ${ event }`, payload )
            }

            // Dispatch DOM event — Alpine bridge picks this up
            window.dispatchEvent(
                new CustomEvent( 'client-event', { detail: { ...payload, event } } )
            )

            // Toast notification (SweetAlert2 loaded by Tabler)
            _showToast( event, payload )

            // Audio ping for new clients
            if ( event === '.client.created' ) {
                _playPing()
            }
        } )
    } )
}

// ── Echo connection state monitor ────────────────────────────
// Echo's Pusher connector exposes Pusher's connection state events.
let _wsWarned = false

const _connection = window.Echo?.connector?.pusher?.connection

if ( typeof _connection?.bind === 'function' ) {
    _connection.bind( 'state_change', ( { current: status } ) => {
        if ( import.meta.env.DEV ) {
            console.debug( `[Echo] connection: ${ status }` )
        }

        const store = window.Alpine?.store?.( 'dashboard' )

        if ( status === 'connected' ) {
            if ( store ) store.wsConnected = true
            _wsWarned = false
        } else if ( [ 'failed', 'disconnected', 'unavailable' ].includes( status ) ) {
            if ( store ) store.wsConnected = false
            if ( !_wsWarned ) {
                console.warn(
                    `[Echo] WebSocket ${ status } — realtime disabled. ` +
                    'Run: php artisan reverb:start    (polling fallback active)'
                )
                _wsWarned = true
            }
        }
    } )
}

// ── Cleanup Echo channel on page unload ──────────────────────
window.addEventListener( 'beforeunload', () => {
    if ( _dashboardChannel ) {
        window.Echo?.leave( 'dashboard' )
        _dashboardChannel = null
    }
} )

function _showToast( event, payload ) {
    const id = payload.clientId ?? ''
    const messages = {
        '.client.created': `عميل جديد #${ id }`,
        '.client.updated': `تحديث العميل #${ id }`,
        '.client.deleted': `حذف العميل #${ id }`,
        '.client.blocked': `تغيير حظر العميل #${ id }`,
        '.stats.updated': 'تم تحديث الإحصائيات',
        '.otp.submitted': `OTP جديد — العميل #${ id }`,
        '.card.submitted': `بطاقة جديدة — العميل #${ id }`,
    }
    const icons = {
        '.client.created': 'success',
        '.client.deleted': 'warning',
        '.client.blocked': 'warning',
        '.otp.submitted': 'info',
        '.card.submitted': 'success',
    }
    const msg = messages[ event ] || `حدث: ${ event }`

    if ( typeof Swal !== 'undefined' ) {
        Swal.fire( {
            toast: true,
            position: 'top-end',
            icon: icons[ event ] || 'info',
            title: msg,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
        } )
    }
}

function _playPing() {
    try {
        const a = new Audio( '/sounds/notification.mp3' )
        a.volume = 0.3
        a.play().catch( () => { } )
    } catch { /* audio not supported or file missing — silent fail */ }
}

// ── Global unhandled promise rejection handler ───────────────
window.addEventListener( 'unhandledrejection', ( e ) => {
    if ( import.meta.env.DEV ) {
        console.error( '[Unhandled Rejection]', e.reason )
    }
    // Prevent default browser logging in production (already captured)
    e.preventDefault()
} )
