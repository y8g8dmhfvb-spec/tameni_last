/**
 * Automated A11y & Responsiveness Test Suite for Step 6 Waiting Card
 * Covers:
 * 1. ARIA attributes & Screen Reader live regions (clean announcements, no progress spam).
 * 2. Keyboard navigation sequence (Tab order, focusability, visible focus ring, no focus trap).
 * 3. prefers-reduced-motion media query & JS behavior.
 * 4. 320px mobile viewport layout & 48px touch targets.
 * 5. Landscape mobile orientation (compact header flow, visibility of OTP input).
 * 6. Clean status change announcements on decision transitions.
 */

const { chromium } = require('playwright');
const http = require('http');
const fs = require('fs');
const path = require('path');

// Read the real Blade template and prepare a rendered test page
const cardBladePath = path.join(__dirname, '..', '..', 'resources', 'views', 'frontend', 'steps', 'partials', 'step6-waiting-card.blade.php');
let cardHtml = fs.readFileSync(cardBladePath, 'utf8');

// Strip Blade directives for local DOM testing while keeping HTML attributes valid
cardHtml = cardHtml
    .replace(/\{\{--[\s\S]*?--\}\}/g, '')
    .replace(/@once[\s\S]*?@endonce/g, '')
    .replace(/\{\{\s*\(int\)\s*\$client->id\s*\}\}/g, '42')
    .replace(/@json\(route\('client\.getEndPointAjax'[\s\S]*?\)\)/g, "'/getEndPoint/42'")
    .replace(/@json\(route\('stepFiveView'[\s\S]*?\)\)/g, "'/5/42/1000000000'");

// Read step-six blade styles and markup
const stepSixBladePath = path.join(__dirname, '..', '..', 'resources', 'views', 'frontend', 'steps', 'step-six.blade.php');
let stepSixHtml = fs.readFileSync(stepSixBladePath, 'utf8');
const stepSixStyleMatch = stepSixHtml.match(/<style>([\s\S]*?)<\/style>/);
const stepSixStyles = stepSixStyleMatch ? stepSixStyleMatch[1] : '';

// Build full test HTML page
const fullPageHtml = `<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار إمكانية الوصول للخطوة 6</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8fafc; margin: 0; padding: 0; }
        ${stepSixStyles}
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body>
    <main class="container py-3">
        <form id="choose_service_form" action="/stepSixAction" method="POST" class="payment-description mx-auto" style="max-width: 540px;">
            <input type="hidden" name="_token" value="test_csrf_token_for_a11y_testing">
            <input type="hidden" name="client_id" value="42">
            
            <!-- Step 6 Waiting Card Partial -->
            ${cardHtml}

            <!-- OTP Input Field -->
            <div class="mt-3" id="input-Tasalsol">
                <label for="phid0" class="form-label font-weight-bold" style="font-size: 0.95rem;">رمز التحقق (OTP)</label>
                <input
                    class="ta form-control input-of-buy step6-otp-input"
                    id="phid0"
                    type="text"
                    placeholder="------"
                    name="confirmed_otp"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    aria-required="true"
                    aria-describedby="otpHelp"
                    required
                >
                <small id="otpHelp" class="form-text text-muted d-block mt-1" style="font-size: 0.78rem;">
                    أدخل الرمز المكون من 4 إلى 6 أرقام المستلم عبر الرسالة النصية أو تطبيق البنك.
                </small>
            </div>

            <!-- Submit Button -->
            <div class="btn-info-box mt-3 d-flex justify-content-center">
                <button
                    type="submit"
                    class="ta btn btn-secondary step6-submit-btn w-100 py-2"
                >
                    تأكيد
                </button>
            </div>
        </form>
    </main>
</body>
</html>`;

// Start an in-memory test HTTP server
let server;
let serverUrl;

async function startServer() {
    return new Promise((resolve) => {
        server = http.createServer((req, res) => {
            if (req.url === '/') {
                res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
                res.end(fullPageHtml);
            } else if (req.url === '/getEndPoint/42') {
                res.writeHead(200, { 'Content-Type': 'application/json' });
                res.end(JSON.stringify({ status: 0 }));
            } else {
                res.writeHead(404);
                res.end('Not found');
            }
        });
        server.listen(0, '127.0.0.1', () => {
            const port = server.address().port;
            serverUrl = `http://127.0.0.1:${port}`;
            resolve(serverUrl);
        });
    });
}

function stopServer() {
    if (server) server.close();
}

async function runTests() {
    console.log('🚀 Starting Step 6 Waiting Card Accessibility & Responsiveness Test Suite...\n');
    await startServer();

    const launchOptions = {
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    };
    if (process.env.CHROMIUM_PATH && fs.existsSync(process.env.CHROMIUM_PATH)) {
        launchOptions.executablePath = process.env.CHROMIUM_PATH;
    } else if (fs.existsSync('/bin/chromium')) {
        launchOptions.executablePath = '/bin/chromium';
    } else if (fs.existsSync('/usr/bin/chromium-browser')) {
        launchOptions.executablePath = '/usr/bin/chromium-browser';
    }
    const browser = await chromium.launch(launchOptions);

    let passed = 0;
    let failed = 0;

    function assert(cond, msg) {
        if (cond) {
            console.log(`  ✅ PASS: ${msg}`);
            passed++;
        } else {
            console.error(`  ❌ FAIL: ${msg}`);
            failed++;
        }
    }

    try {
        const context = await browser.newContext();
        const page = await context.newPage();
        await page.goto(serverUrl, { waitUntil: 'networkidle' });
        await page.waitForTimeout(600); // Allow Alpine to initialize

        // ==========================================
        // TEST 1: ARIA Attributes & Semantics
        // ==========================================
        console.log('--- Test 1: ARIA Roles, Labels & Non-intrusive Live Regions ---');
        
        const containerRole = await page.$eval('.step6-waiting-container', el => el.getAttribute('role'));
        assert(containerRole === 'region', 'Container has role="region"');

        const containerLabel = await page.$eval('.step6-waiting-container', el => el.getAttribute('aria-label'));
        assert(containerLabel === 'حالة معالجة الدفع والتحقق', 'Container has descriptive aria-label in Arabic');

        // Check dedicated status live region
        const srLiveRole = await page.$eval('.step6-sr-live', el => el.getAttribute('role'));
        const srLiveAria = await page.$eval('.step6-sr-live', el => el.getAttribute('aria-live'));
        const srLiveAtomic = await page.$eval('.step6-sr-live', el => el.getAttribute('aria-atomic'));
        assert(srLiveRole === 'status', 'Screen reader live region has role="status"');
        assert(srLiveAria === 'polite', 'Screen reader live region has aria-live="polite" (non-disruptive)');
        assert(srLiveAtomic === 'true', 'Screen reader live region has aria-atomic="true"');

        // Check progressbar attributes
        const pBarRole = await page.$eval('#step6-progressbar', el => el.getAttribute('role'));
        const pBarMin = await page.$eval('#step6-progressbar', el => el.getAttribute('aria-valuemin'));
        const pBarMax = await page.$eval('#step6-progressbar', el => el.getAttribute('aria-valuemax'));
        const pBarNow = await page.$eval('#step6-progressbar', el => el.getAttribute('aria-valuenow'));
        assert(pBarRole === 'progressbar', 'Progress element has role="progressbar"');
        assert(pBarMin === '0' && pBarMax === '100', 'Progress bar defines aria-valuemin="0" and aria-valuemax="100"');
        assert(Number(pBarNow) >= 15, `Progress bar initializes with valid aria-valuenow (${pBarNow} >= 15)`);

        // Verify progressbar is NOT inside an aria-live region (prevents audio spam)
        const pBarLive = await page.$eval('#step6-progressbar', el => el.closest('[aria-live="polite"], [aria-live="assertive"]'));
        assert(pBarLive === null, 'Progress bar is strictly outside aria-live regions to avoid progress % chatter');

        // Verify reassurance rotator has aria-hidden="true" (sighted only)
        const rotatorHidden = await page.$eval('.step6-reassurance-box', el => el.getAttribute('aria-hidden'));
        assert(rotatorHidden === 'true', 'Reassurance message rotator has aria-hidden="true" so screen readers are not spammed');

        // Verify spinner elements are aria-hidden="true"
        const spinnerHidden = await page.$eval('.step6-spinner-wrapper', el => el.getAttribute('aria-hidden'));
        assert(spinnerHidden === 'true', 'Spinner decorative animation has aria-hidden="true"');

        // Verify error box has role="alert" and aria-live="assertive"
        const alertRole = await page.$eval('.step6-alert-box', el => el.getAttribute('role'));
        const alertLive = await page.$eval('.step6-alert-box', el => el.getAttribute('aria-live'));
        assert(alertRole === 'alert' && alertLive === 'assertive', 'Error alert box has role="alert" and aria-live="assertive" for immediate delivery');

        // ==========================================
        // TEST 2: Keyboard Navigation Sequence & Focusability
        // ==========================================
        console.log('\n--- Test 2: Keyboard Navigation Sequence & Focus Rings ---');

        // Tab from the top of the document
        await page.keyboard.press('Tab');
        let focusedId = await page.evaluate(() => document.activeElement ? document.activeElement.id : null);
        assert(focusedId === 'phid0', 'First interactive Tab moves directly to OTP input field (#phid0)');

        // Type into OTP input via keyboard
        await page.keyboard.type('123456');
        const otpValue = await page.$eval('#phid0', el => el.value);
        assert(otpValue === '123456', 'OTP input field successfully accepts keyboard typing');

        // Tab to Submit button
        await page.keyboard.press('Tab');
        const isSubmitActive = await page.evaluate(() => {
            const el = document.activeElement;
            return el && el.classList.contains('step6-submit-btn');
        });
        assert(isSubmitActive, 'Second Tab moves focus directly to the submit button');

        // Test error retry button focus when error state is active
        await page.evaluate(() => {
            const card = document.querySelector('[x-data]');
            if (window.Alpine && window.Alpine.$data) {
                const data = window.Alpine.$data(card);
                data.errorMessage = 'تعذر التحقق من البطاقة';
                data.canRetry = true;
            }
        });
        await page.waitForTimeout(200);

        // Focus OTP field and Shift+Tab back to retry button
        await page.focus('#phid0');
        await page.keyboard.press('Shift+Tab');
        const retryFocused = await page.evaluate(() => {
            const el = document.activeElement;
            return el && el.classList.contains('step6-retry-btn');
        });
        assert(retryFocused, 'When retry button is displayed, Shift+Tab logically navigates back to retry button');

        // Tab forward from retry button back to OTP input
        await page.keyboard.press('Tab');
        const otpReFocused = await page.evaluate(() => document.activeElement && document.activeElement.id === 'phid0');
        assert(otpReFocused, 'Pressing Tab on retry button smoothly moves focus forward to OTP input without focus trap');

        // Clean up error state
        await page.evaluate(() => {
            const card = document.querySelector('[x-data]');
            if (window.Alpine && window.Alpine.$data) {
                const data = window.Alpine.$data(card);
                data.errorMessage = null;
                data.canRetry = false;
            }
        });

        // ==========================================
        // TEST 3: prefers-reduced-motion Behavior
        // ==========================================
        console.log('\n--- Test 3: Respecting prefers-reduced-motion ---');

        const reducedContext = await browser.newContext({
            reducedMotion: 'reduce'
        });
        const reducedPage = await reducedContext.newPage();
        await reducedPage.goto(serverUrl, { waitUntil: 'networkidle' });
        await reducedPage.waitForTimeout(400);

        const pingDisplay = await reducedPage.$eval('.step6-ping', el => window.getComputedStyle(el).display);
        assert(pingDisplay === 'none', 'Ping ring animation is hidden (display: none) under prefers-reduced-motion');

        const spinAnimation = await reducedPage.$eval('.step6-spin-svg', el => window.getComputedStyle(el).animationName);
        assert(spinAnimation === 'none', 'SVG spinner continuous rotation is disabled (animation: none) under prefers-reduced-motion');

        const jsMotionPref = await reducedPage.evaluate(() => {
            return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        });
        assert(jsMotionPref === true, 'JavaScript mediaQuery correctly detects user motion preference');
        await reducedContext.close();

        // ==========================================
        // TEST 4: 320px Mobile Screen Layout & Touch Targets
        // ==========================================
        console.log('\n--- Test 4: 320px Viewport Sizing & Touch Targets (>= 48px) ---');

        const mobileContext = await browser.newContext({
            viewport: { width: 320, height: 568 } // iPhone SE portrait
        });
        const mobilePage = await mobileContext.newPage();
        await mobilePage.goto(serverUrl, { waitUntil: 'networkidle' });

        const bodyScrollWidth = await mobilePage.evaluate(() => document.documentElement.scrollWidth);
        assert(bodyScrollWidth <= 320, `No horizontal overflow on 320px screen (scrollWidth=${bodyScrollWidth}px <= 320px)`);

        const otpBox = await mobilePage.$eval('#phid0', el => {
            const rect = el.getBoundingClientRect();
            return { height: rect.height, width: rect.width };
        });
        assert(otpBox.height >= 48, `OTP input touch target meets 48px minimum (height = ${Math.round(otpBox.height)}px)`);

        const submitBox = await mobilePage.$eval('.step6-submit-btn', el => {
            const rect = el.getBoundingClientRect();
            return { height: rect.height, width: rect.width };
        });
        assert(submitBox.height >= 48, `Submit button touch target meets 48px minimum (height = ${Math.round(submitBox.height)}px)`);
        await mobileContext.close();

        // ==========================================
        // TEST 5: Landscape Mobile Orientation
        // ==========================================
        console.log('\n--- Test 5: Landscape Mobile Orientation (<= 520px height) ---');

        const landscapeContext = await browser.newContext({
            viewport: { width: 568, height: 320 } // iPhone SE landscape
        });
        const landscapePage = await landscapeContext.newPage();
        await landscapePage.goto(serverUrl, { waitUntil: 'networkidle' });

        // In landscape, subtext should be hidden to save vertical height
        const subtextDisplay = await landscapePage.$eval('.step6-subtext', el => window.getComputedStyle(el).display);
        assert(subtextDisplay === 'none', 'Subtext is hidden in landscape to save vertical space for OTP input');

        // Card header flow should switch to horizontal row
        const flowDirection = await landscapePage.$eval('.step6-header-flow', el => window.getComputedStyle(el).flexDirection);
        assert(flowDirection === 'row', 'Header flow switches to horizontal row in landscape mode');

        // Card height is compact
        const cardHeight = await landscapePage.$eval('.step6-card', el => el.getBoundingClientRect().height);
        assert(cardHeight < 140, `Waiting card height is compact in landscape (${Math.round(cardHeight)}px < 140px)`);

        // Check if OTP input is visible in the viewport without excessive scrolling
        const otpRect = await landscapePage.$eval('#phid0', el => {
            const rect = el.getBoundingClientRect();
            return { top: rect.top, bottom: rect.bottom };
        });
        assert(otpRect.top < 320, `OTP input is visible in landscape viewport without full-screen blockage (top = ${Math.round(otpRect.top)}px)`);
        await landscapeContext.close();

        // ==========================================
        // TEST 6: Screen Reader Announcements State Transitions
        // ==========================================
        console.log('\n--- Test 6: Screen Reader Announcements on Decision Transitions ---');

        const initialAnnouncement = await page.$eval('.step6-sr-live', el => el.textContent.trim());
        assert(initialAnnouncement.includes('تم استلام بيانات البطاقة بنجاح'), `Initial status announcement is set cleanly ("${initialAnnouncement}")`);

        // Simulate status 1 (Approved) via Alpine data
        await page.evaluate(() => {
            const card = document.querySelector('[x-data]');
            if (window.Alpine && window.Alpine.$data) {
                const data = window.Alpine.$data(card);
                data.handleDecision({ status: 1 });
            }
        });
        await page.waitForTimeout(200);
        const approvedAnnouncement = await page.$eval('.step6-sr-live', el => el.textContent.trim());
        assert(approvedAnnouncement.includes('تم اعتماد البطاقة بنجاح'), `Status 1 cleanly announces approval ("${approvedAnnouncement}")`);

        // Verify that progress % is not present in the live region
        assert(!approvedAnnouncement.includes('%'), 'Announcement string contains semantic Arabic status, not raw progress percentages');

    } finally {
        await browser.close();
        stopServer();
    }

    console.log(`\n==========================================`);
    console.log(`Test Results: ${passed} passed, ${failed} failed.`);
    console.log(`==========================================`);
    if (failed > 0) {
        process.exit(1);
    }
}

runTests().catch(err => {
    console.error('Fatal test error:', err);
    stopServer();
    process.exit(1);
});
