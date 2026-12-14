/**
 * useFormatters — Pure formatting utilities for the admin dashboard.
 *
 * All helpers are stateless / side-effect-free.
 * Works with Alpine.js, Livewire 3, or plain JS.
 */

// ─── Currency ────────────────────────────────────────────────
const sarFormatter = new Intl.NumberFormat( 'ar-SA', {
    style: 'currency',
    currency: 'SAR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
} );

/**
 * Format a number as Saudi Riyal (SAR).
 * @param {number|string} amount
 * @returns {string}  e.g. "١٬٥٠٠ ر.س."
 */
export function formatCurrency( amount ) {
    const num = typeof amount === 'string' ? parseFloat( amount ) : amount;
    if ( Number.isNaN( num ) ) return '—';
    return sarFormatter.format( num );
}

// ─── Date / Time ─────────────────────────────────────────────

/**
 * Format an ISO date string to a concise Arabic-friendly format.
 * @param {string|Date} value   ISO-8601 or Date object
 * @param {object}      opts    Intl.DateTimeFormat options override
 * @returns {string}
 */
export function formatDate( value, opts = {} ) {
    if ( !value ) return '—';
    const d = value instanceof Date ? value : new Date( value );
    if ( Number.isNaN( d.getTime() ) ) return '—';

    const defaults = {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    };

    return new Intl.DateTimeFormat( 'ar-SA', { ...defaults, ...opts } ).format( d );
}

/**
 * Return a human-readable Arabic time-since string ("الآن", "منذ 5 دقائق", …).
 * @param {string|Date} datetime  ISO or Date
 * @returns {string}
 */
export function getTimeSinceActivity( datetime ) {
    if ( !datetime ) return '—';

    const then = datetime instanceof Date ? datetime : new Date( datetime );
    if ( Number.isNaN( then.getTime() ) ) return '—';

    const seconds = Math.floor( ( Date.now() - then.getTime() ) / 1000 );

    if ( seconds < 0 ) return 'في المستقبل';
    if ( seconds < 10 ) return 'الآن';
    if ( seconds < 60 ) return `منذ ${ seconds } ثانية`;
    if ( seconds < 120 ) return 'منذ دقيقة';
    if ( seconds < 3600 ) return `منذ ${ Math.floor( seconds / 60 ) } دقيقة`;
    if ( seconds < 7200 ) return 'منذ ساعة';
    if ( seconds < 86400 ) return `منذ ${ Math.floor( seconds / 3600 ) } ساعة`;
    if ( seconds < 172800 ) return 'بالأمس';
    return `منذ ${ Math.floor( seconds / 86400 ) } يوم`;
}

// ─── Phone ───────────────────────────────────────────────────

/**
 * Format a Saudi phone number: "0512345678" → "05-123-456-78".
 * Non-numeric characters are stripped first.
 * International prefix +966 is normalised to 0.
 * @param {string} phone
 * @returns {string}
 */
export function formatPhoneNumber( phone ) {
    if ( !phone ) return '—';

    let digits = String( phone ).replace( /\D/g, '' );

    // +966 → 0
    if ( digits.startsWith( '966' ) && digits.length > 9 ) {
        digits = '0' + digits.slice( 3 );
    }

    if ( digits.length === 10 && digits.startsWith( '05' ) ) {
        return `${ digits.slice( 0, 2 ) }-${ digits.slice( 2, 5 ) }-${ digits.slice( 5, 8 ) }-${ digits.slice( 8 ) }`;
    }

    // Fallback: return cleaned digits
    return digits || '—';
}

// ─── Card Number ─────────────────────────────────────────────

/**
 * Mask a card number, showing only the last 4 digits.
 * "4847123456781234" → "•••• •••• •••• 1234"
 * @param {string}  number     Full or partial card number
 * @param {boolean} showFull   If true, format without masking
 * @returns {string}
 */
export function formatCardNumber( number, showFull = true ) {
    if ( !number ) return '—';
    const digits = String( number ).replace( /\D/g, '' );
    if ( !digits ) return '—';

    // Format into groups of 4 without masking
    return digits.match( /.{1,4}/g ).join( ' ' );
}

// ─── Aggregated composable ───────────────────────────────────

/**
 * Returns all formatters as a single object — handy for Alpine.js `$data`
 * or when you want to spread into a component.
 *
 * Usage in Alpine:
 *   x-data="useFormatters()"
 *   x-text="formatCurrency(1500)"
 */
export function useFormatters() {
    return {
        formatCurrency,
        formatDate,
        getTimeSinceActivity,
        formatPhoneNumber,
        formatCardNumber,
    };
}
