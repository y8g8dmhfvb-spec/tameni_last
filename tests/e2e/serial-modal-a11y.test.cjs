const http = require('http');
const { spawn } = require('child_process');
// Playwright engines loaded via ./lib/browser-engines.cjs
const path = require('path');
const fs = require('fs');

const PORT = 8771;
const BASE_URL = `http://127.0.0.1:${PORT}`;

const VIEWPORTS = [
    { name: 'mobile', width: 375, height: 812, isMobile: true, label: 'الهاتف الذكي' },
    { name: 'tablet', width: 768, height: 1024, isMobile: true, label: 'الجهاز اللوحي' },
    { name: 'desktop', width: 1280, height: 800, isMobile: false, label: 'سطح المكتب' }
];

function findChromium() {
    const candidates = [
        '/bin/chromium',
        '/usr/bin/chromium',
        '/usr/bin/chromium-browser',
        '/snap/bin/chromium'
    ];
    for (const c of candidates) {
        if (fs.existsSync(c)) return c;
    }
    return undefined;
}

function waitForServer(url, timeoutMs = 15000) {
    const start = Date.now();
    return new Promise((resolve, reject) => {
        function check() {
            http.get(url, (res) => {
                if (res.statusCode < 500) resolve();
                else setTimeout(check, 300);
            }).on('error', () => {
                if (Date.now() - start > timeoutMs) {
                    reject(new Error(`Server at ${url} did not respond within ${timeoutMs}ms`));
                } else {
                    setTimeout(check, 300);
                }
            });
        }
        check();
    });
}

const { preflightEngines } = require('./lib/browser-engines.cjs');
async function runTests() {
    console.log(`🚀 Starting test PHP server on port ${PORT}...`);
    const phpServer = spawn('php', ['artisan', 'serve', `--port=${PORT}`, '--host=127.0.0.1'], {
        env: { ...process.env, APP_ENV: 'local' },
        stdio: 'ignore'
    });

    try {
        await waitForServer(`${BASE_URL}/test-bcare-form`);
        console.log('🌐 Server ready, detecting available browser engines for modal tests...');

        const browserEngines = await preflightEngines();

        for (const { name: engineName, launch } of browserEngines) {
            console.log(`\n======================================================`);
            console.log(`🧪 Running Modal A11y & Keyboard on Engine: [${engineName.toUpperCase()}]`);
            console.log(`======================================================`);

            let browser;
            for (let attempt = 1; attempt <= 3; attempt++) {
                try {
                    browser = await launch();
                    break;
                } catch (e) {
                    if (attempt === 3) throw e;
                    await new Promise(r => setTimeout(r, 400));
                }
            }

            for (const vp of VIEWPORTS) {
                console.log(`\n📱 Testing on Viewport: ${vp.label} (${vp.width}x${vp.height})...`);
                const context = await browser.newContext({
                    viewport: { width: vp.width, height: vp.height },
                    isMobile: vp.isMobile
                });
                const page = await context.newPage();

                await page.goto(`${BASE_URL}/test-bcare-form`, { waitUntil: 'networkidle' });

                // Dismiss SweetAlert if present
                try {
                    const swalBtn = page.locator('.swal2-confirm');
                    if (await swalBtn.isVisible({ timeout: 1000 })) {
                        await swalBtn.click();
                        await page.waitForTimeout(200);
                    }
                } catch (e) {}

                const infoBtn = page.locator('#serial_info_btn');
                const modal = page.locator('#serial_modal');
                const closeBtn = modal.locator('.bcare-modal-close');
                const footerBtn = modal.locator('.bcare-modal-btn');

                // 1. Initial hidden check
                const isHiddenInitial = await modal.getAttribute('hidden');
                if (isHiddenInitial === null) throw new Error(`[${engineName}/${vp.name}] Modal must be hidden initially`);

                // 2. Open via Enter key
                await infoBtn.focus();
                await page.keyboard.press('Enter');
                await page.waitForTimeout(100);

                const isOpen = await modal.evaluate(el => !el.hasAttribute('hidden'));
                if (!isOpen) throw new Error(`[${engineName}/${vp.name}] Modal did not open via Enter key`);

                // 3. Focus trap check: first element focused
                await page.waitForTimeout(80);
                const isCloseFocused = await closeBtn.evaluate(el => document.activeElement === el);
                if (!isCloseFocused) throw new Error(`[${engineName}/${vp.name}] Initial focus was not set to close button`);

                // 4. Tab loop
                await page.keyboard.press('Tab');
                await page.waitForTimeout(50);
                const isFooterFocused = await footerBtn.evaluate(el => document.activeElement === el);
                if (!isFooterFocused) throw new Error(`[${engineName}/${vp.name}] Tab did not move focus to footer button`);

                await page.keyboard.press('Tab');
                await page.waitForTimeout(50);
                const isWrapToClose = await closeBtn.evaluate(el => document.activeElement === el);
                if (!isWrapToClose) throw new Error(`[${engineName}/${vp.name}] Tab did not wrap around inside modal`);

                // 5. Escape key and focus restoration
                await page.keyboard.press('Escape');
                await page.waitForTimeout(100);

                const isHiddenAfterEscape = await modal.getAttribute('hidden');
                if (isHiddenAfterEscape === null) throw new Error(`[${engineName}/${vp.name}] Modal did not close on Escape key`);

                const isFocusRestored = await infoBtn.evaluate(el => document.activeElement === el);
                if (!isFocusRestored) throw new Error(`[${engineName}/${vp.name}] Focus was not restored to info button`);

                console.log(`   ✅ Viewport [${vp.name}] verified: open, focus trap, tab wrap, escape & return OK.`);

                await context.close();
            }

            await browser.close();
        }

        console.log('\n🎉 Multi-engine and multi-viewport modal accessibility tests passed successfully!');
    } finally {
        phpServer.kill('SIGTERM');
    }
}

runTests().catch(err => {
    console.error('❌ Modal multi-engine test failed:', err);
    process.exit(1);
});
