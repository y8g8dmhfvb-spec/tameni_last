// @ts-check
/**
 * Real-browser network test: every customer-facing layout loads jQuery and
 * SweetAlert2 at most once, and jQuery comes only from the Vite build.
 *
 * It starts `php artisan serve` on the built assets (public/build, run `npm run build`
 * first), creates a wizard client through tests/helpers/reverb-helper.php, opens each
 * page in Chromium and inspects every request and every JavaScript response body:
 *   - jQuery: exactly one script carries the jQuery banner, and it is the Vite asset
 *     /build/assets/js/jquery.min-<hash>.js (no CDN, no public/ copy, no bundled copy);
 *   - SweetAlert2: at most one script contains it (exactly one where app.js runs);
 *   - window.jQuery is the package.json version, bundled slick attaches to it, and no
 *     page error says $ / jQuery / a jQuery plugin is missing.
 *
 * Env: BASE_PORT (default 8765), CHROMIUM_PATH (optional system Chromium).
 */
const { chromium } = require('playwright');
const { spawn, execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');
const http = require('http');

const ROOT = path.resolve(__dirname, '..', '..');
const PORT = Number(process.env.BASE_PORT || 8765);
const BASE = `http://127.0.0.1:${PORT}`;
const JQUERY_VERSION = require(path.join(ROOT, 'node_modules', 'jquery', 'package.json')).version;

const JQUERY_BANNER = /\/\*!\s*jQuery v\d+\.\d+\.\d+/;
const SWAL_SIGNATURE = /swal2-container/;
// A request for jQuery core (not a plugin such as jquery.validate / additional-methods).
const JQUERY_CORE_URL = /(^|\/)jquery(?:[-.]\d+(?:\.\d+)*)?(?:\.min)?(?:-[\w-]+)?\.js(\?|$)/i;
const SWAL_URL = /sweetalert/i;
const MISSING_JQUERY_ERROR = /(\$|jQuery) is not defined|\$\(\.\.\.\)\.\w+ is not a function|jQuery\.validator|\.validate is not a function/;

function helper(cmd, ...args) {
    const out = execFileSync('php', [path.join(ROOT, 'tests', 'helpers', 'reverb-helper.php'), cmd, ...args], {
        cwd: ROOT,
        encoding: 'utf8',
    });
    return JSON.parse(out.trim().split('\n').pop());
}

function waitForServer(url, timeoutMs) {
    const until = Date.now() + timeoutMs;
    return new Promise((resolve, reject) => {
        const tryOnce = () => {
            http.get(url, (res) => { res.resume(); resolve(); })
                .on('error', () => (Date.now() > until ? reject(new Error('server did not start: ' + url)) : setTimeout(tryOnce, 250)));
        };
        tryOnce();
    });
}

function chromiumOptions() {
    const options = { headless: true, args: ['--no-sandbox'] };
    const candidates = [process.env.CHROMIUM_PATH, '/bin/chromium', '/usr/bin/chromium', '/usr/bin/chromium-browser'];
    const found = candidates.find((p) => p && fs.existsSync(p));
    if (found && !process.env.PLAYWRIGHT_BUNDLED) options.executablePath = found;
    return options;
}

async function inspect(browser, page) {
    const context = await browser.newContext({ viewport: { width: 390, height: 844 } });
    const tab = await context.newPage();
    const requests = [];
    const scriptBodies = [];
    const pageErrors = [];
    const pending = [];

    let navigations = 0;
    tab.on('request', (req) => {
        // Count per document: a full reload/redirect starts a fresh page load.
        if (req.isNavigationRequest() && req.frame() === tab.mainFrame()) {
            navigations++;
            requests.length = 0;
            scriptBodies.length = 0;
            pageErrors.length = 0;
        }
        requests.push(req.url());
    });
    tab.on('pageerror', (err) => pageErrors.push(String(err && err.message || err)));
    tab.on('response', (res) => {
        const type = res.request().resourceType();
        const ct = res.headers()['content-type'] || '';
        if (type !== 'script' && !/javascript/.test(ct)) return;
        pending.push(res.text().then((body) => scriptBodies.push({ url: res.url(), body })).catch(() => {}));
    });

    const response = await tab.goto(BASE + page.path, { waitUntil: 'load', timeout: 45000 });
    await tab.waitForTimeout(1500); // let deferred / dynamically injected scripts arrive
    await Promise.all(pending);

    const finalUrl = tab.url();
    const runtime = await tab.evaluate(() => ({
        jquery: window.jQuery && window.jQuery.fn && window.jQuery.fn.jquery,
        dollarIsJquery: window.$ === window.jQuery,
        slick: !!(window.jQuery && window.jQuery.fn && window.jQuery.fn.slick),
        swal: typeof (window.Swal && window.Swal.fire) === 'function',
        swalAlias: window.Swal === window.SWal,
    }));
    await context.close();

    return { status: response ? response.status() : 0, requests, scriptBodies, pageErrors, runtime, navigations, finalUrl };
}

function check(page, result) {
    const problems = [];
    const jqueryCopies = result.scriptBodies.filter((s) => JQUERY_BANNER.test(s.body));
    const swalCopies = result.scriptBodies.filter((s) => SWAL_SIGNATURE.test(s.body));
    const jqueryRequests = result.requests.filter((u) => JQUERY_CORE_URL.test(new URL(u).pathname));
    const swalRequests = result.requests.filter((u) => SWAL_URL.test(u));

    if (page.status !== null && result.status !== page.status) problems.push(`HTTP ${result.status}, expected ${page.status}`);
    if (new URL(result.finalUrl).pathname !== page.path) problems.push(`redirected to ${result.finalUrl}: the intended page was not tested`);
    if (jqueryCopies.length !== 1) problems.push(`jQuery copies: ${jqueryCopies.length} (${jqueryCopies.map((s) => s.url).join(', ')})`);
    if (jqueryRequests.length !== 1) problems.push(`jQuery requests: ${jqueryRequests.length} (${jqueryRequests.join(', ')})`);
    for (const url of [...jqueryRequests, ...jqueryCopies.map((s) => s.url)]) {
        const u = new URL(url);
        if (u.origin !== BASE || !/^\/build\/assets\/js\/jquery\.min-[\w-]+\.js$/.test(u.pathname)) {
            problems.push(`jQuery not from the Vite build: ${url}`);
        }
    }
    if (result.runtime.jquery !== JQUERY_VERSION) problems.push(`window.jQuery is ${result.runtime.jquery}, expected ${JQUERY_VERSION}`);
    if (!result.runtime.dollarIsJquery) problems.push('window.$ !== window.jQuery');
    if (swalCopies.length > 1) problems.push(`SweetAlert2 copies: ${swalCopies.length} (${swalCopies.map((s) => s.url).join(', ')})`);
    if (swalRequests.length > 1) problems.push(`SweetAlert2 requests: ${swalRequests.length} (${swalRequests.join(', ')})`);
    if (page.appBundle) {
        if (swalCopies.length !== 1) problems.push(`app.js page must ship exactly one SweetAlert2, got ${swalCopies.length}`);
        if (!result.runtime.swal || !result.runtime.swalAlias) problems.push('window.Swal / window.SWal not the bundled SweetAlert2');
        if (!result.runtime.slick) problems.push('bundled slick-carousel did not attach to window.jQuery');
    }
    const jqueryErrors = result.pageErrors.filter((e) => MISSING_JQUERY_ERROR.test(e));
    if (jqueryErrors.length) problems.push(`jQuery-related page errors: ${jqueryErrors.join(' | ')}`);

    return {
        problems,
        summary: `jquery=${jqueryCopies.length} swal=${swalCopies.length} requests=${result.requests.length} page-loads=${result.navigations}`,
    };
}

async function main() {
    if (!fs.existsSync(path.join(ROOT, 'public', 'build', 'manifest.json'))) {
        throw new Error('public/build/manifest.json is missing: run `npm run build` first.');
    }
    if (fs.existsSync(path.join(ROOT, 'public', 'hot'))) {
        throw new Error('public/hot exists (Vite dev server mode): stop `npm run dev` and remove it to test the build.');
    }

    const client = helper('create_client');
    const wizard = (step) => `/${step}/${client.id}/${client.national_number}`;
    const pages = [
        // Main layout (layouts/top + bottom, Vite app.js). `/` redirects here.
        { name: 'home (main layout, app.js)', path: '/ar', status: 200, appBundle: true },
        { name: 'insurance type (main layout, app.js)', path: '/insuranceType', status: 200, appBundle: true },
        // The 404 view is served with HTTP 200 by the app today; only its assets are checked.
        { name: 'not-found page (main layout, app.js)', path: '/__no-such-page__', status: null, appBundle: true },
        // Wizard layout (frontend/layout/head + foot): no app.js, jQuery from partials.jquery.
        { name: 'step 1', path: wizard(1), status: 200 },
        { name: 'step 5 (jquery-validation)', path: wizard(5), status: 200 },
        { name: 'step 6 (waiting card)', path: wizard(6), status: 200 },
        { name: 'step 10 (jquery-validation)', path: wizard(10), status: 200 },
        { name: 'step 11 (wait-polling)', path: wizard(11), status: 200 },
    ];

    const server = spawn('php', ['artisan', 'serve', '--host=127.0.0.1', `--port=${PORT}`, '--no-reload'], {
        cwd: ROOT,
        env: { ...process.env, PHP_CLI_SERVER_WORKERS: '4' },
        stdio: ['ignore', 'ignore', 'pipe'],
    });
    let browser;
    let failures = 0;
    try {
        await waitForServer(BASE + '/up', 20000).catch(() => waitForServer(BASE + '/', 20000));
        browser = await chromium.launch(chromiumOptions());
        console.log(`=== Frontend asset network test (jQuery ${JQUERY_VERSION}) ===`);
        for (const page of pages) {
            const { problems, summary } = check(page, await inspect(browser, page));
            if (problems.length) {
                failures++;
                console.log(`❌ ${page.name} ${page.path}\n   ${problems.join('\n   ')}`);
            } else {
                console.log(`✅ ${page.name} ${page.path} — ${summary}`);
            }
        }
    } finally {
        if (browser) await browser.close();
        server.kill('SIGTERM');
    }
    console.log(failures ? `\n${failures} page(s) failed.` : `\nAll ${pages.length} pages passed.`);
    process.exit(failures ? 1 : 0);
}

main().catch((err) => {
    console.error(err);
    process.exit(1);
});
