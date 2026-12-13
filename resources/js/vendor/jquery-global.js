/**
 * The page's single jQuery, re-exported for bundled code.
 *
 * jQuery itself is loaded ONCE per page as a classic (synchronous) script built
 * by Vite from node_modules/jquery — see resources/views/partials/jquery.blade.php.
 * It has to be classic, not a module, because inline Blade scripts and legacy
 * plugins (jquery-validation, steps.js, main.js) call $ while the page parses.
 *
 * vite.config.js aliases the bare specifier `jquery` to this file, so bundled
 * plugins (slick-carousel) attach to that same window.jQuery instead of shipping
 * and decorating a second private copy.
 */
const jQuery = window.jQuery;

if (!jQuery) {
    // eslint-disable-next-line no-console
    console.error('[jquery-global] window.jQuery is missing: include partials.jquery before this bundle runs.');
}

export default jQuery;
