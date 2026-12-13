/**
 * Build-only entry: makes Vite copy node_modules/jquery/dist/jquery.min.js into
 * public/build (hashed, cache-busted) and record it in the manifest, so Blade can
 * load it with Vite::asset() as a classic script. Never included as a module.
 */
import jqueryUrl from 'jquery/dist/jquery.min.js?url';

export default jqueryUrl;
