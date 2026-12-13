/**
 * E2E Browser Test for Bcare Motor Form Interactions:
 * 1. Purpose tab toggle: 'تأمين جديد' (New) vs 'نقل ملكية' (Transfer)
 * 2. Registration type toggle: 'استمارة' (Istimara) vs 'بطاقة جمركية' (Customs Card)
 * 3. Serial Number Guide Modal: Click info icon -> Modal opens with car-id illustration -> Close modal
 */

const { chromium } = require('playwright');
const http = require('http');
const { spawn } = require('child_process');
const fs = require('fs');

const PORT = 8769;
const BASE_URL = `http://127.0.0.1:${PORT}`;

function resolveChromium() {
    const candidates = [
        process.env.CHROMIUM_PATH,
        '/bin/chromium',
        '/usr/bin/chromium',
        '/usr/bin/chromium-browser',
        '/snap/bin/chromium'
    ].filter(Boolean);

    for (const c of candidates) {
        if (fs.existsSync(c)) return c;
    }
    return undefined;
}

function waitForServer(url, timeoutMs = 25000) {
    const start = Date.now();
    return new Promise((resolve, reject) => {
        function check() {
            http.get(url, (res) => {
                resolve();
            }).on('error', () => {
                if (Date.now() - start > timeoutMs) {
                    reject(new Error(`Server at ${url} did not respond within ${timeoutMs}ms`));
                } else {
                    setTimeout(check, 400);
                }
            });
        }
        check();
    });
}

async function run() {
    console.log('🚀 Starting test PHP server on port ' + PORT + '...');
    const server = spawn('php', ['artisan', 'serve', '--host=127.0.0.1', `--port=${PORT}`], {
        stdio: 'ignore'
    });

    let browser;
    try {
        await waitForServer(BASE_URL);
        console.log('🌐 Server ready, launching Chromium...');

        const execPath = resolveChromium();
        const launchOpts = {
            headless: true,
            args: ['--no-sandbox', '--disable-setuid-sandbox']
        };
        if (execPath) launchOpts.executablePath = execPath;

        for (let attempt = 1; attempt <= 3; attempt++) {
            try {
                browser = await chromium.launch(launchOpts);
                break;
            } catch (err) {
                if (attempt === 3) throw err;
                console.log(`⚠️  Chromium launch attempt ${attempt} failed, retrying in 500ms...`);
                await new Promise(r => setTimeout(r, 500));
            }
        }

        const context = await browser.newContext({
            viewport: { width: 393, height: 852 }, // iPhone 16 Pro mockup viewport
            isMobile: true,
            hasTouch: true
        });

        const page = await context.newPage();
        console.log(`📄 Navigating to ${BASE_URL}/test-bcare-form...`);
        await page.goto(`${BASE_URL}/test-bcare-form`, { waitUntil: 'networkidle' });

        // 1. Verify Purpose Toggle ('تأمين جديد' vs 'نقل ملكية')
        console.log('🧪 1. Testing Purpose Tabs (Insurance Purpose Toggle)...');
        const newInsuranceBtn = page.locator('button[data-form-type="new"]');
        const transferBtn = page.locator('button[data-form-type="transfer"]');
        const sellerGroup = page.locator('#seller_identity_group');

        // Initially 'new' is active, seller ID group is hidden (has class d-none)
        const initialSellerHidden = await sellerGroup.evaluate(el => el.classList.contains('d-none') || el.hidden);
        console.log(`   Initial state (تأمين جديد): seller ID hidden = ${initialSellerHidden}`);
        if (!initialSellerHidden) throw new Error('Seller ID should be hidden initially');

        // Click Transfer ownership ('نقل ملكية')
        await transferBtn.click();
        await page.waitForTimeout(300);
        const sellerVisibleAfterTransfer = await sellerGroup.evaluate(el => !el.classList.contains('d-none') && !el.hidden);
        console.log(`   After clicking نقل ملكية: seller ID visible = ${sellerVisibleAfterTransfer}`);
        if (!sellerVisibleAfterTransfer) throw new Error('Seller ID should become visible after clicking نقل ملكية');

        // Switch back to New ('تأمين جديد')
        await newInsuranceBtn.click();
        await page.waitForTimeout(300);
        const sellerHiddenAgain = await sellerGroup.evaluate(el => el.classList.contains('d-none') || el.hidden);
        console.log(`   Switched back to تأمين جديد: seller ID hidden = ${sellerHiddenAgain}`);
        if (!sellerHiddenAgain) throw new Error('Seller ID should be hidden again');

        // 2. Verify Registration Type Toggle ('استمارة' vs 'بطاقة جمركية')
        console.log('🧪 2. Testing Registration Type Switcher...');
        const istimaraRadio = page.locator('input[type="radio"][value="serial"]');
        const customsRadio = page.locator('input[type="radio"][value="customs"]');
        const serialGroup = page.locator('#serial_number_group');
        const customsGroup = page.locator('#customs_fields_group');

        // Select 'بطاقة جمركية' (customs)
        await customsRadio.check();
        await page.waitForTimeout(300);
        const customsVisible = await customsGroup.evaluate(el => !el.classList.contains('d-none'));
        const serialHidden = await serialGroup.evaluate(el => el.classList.contains('d-none'));
        console.log(`   Selected بطاقة جمركية: customs fields visible = ${customsVisible}, serial hidden = ${serialHidden}`);
        if (!customsVisible || !serialHidden) throw new Error('Customs fields must be visible and serial hidden');

        // Select 'استمارة' (serial)
        await istimaraRadio.check();
        await page.waitForTimeout(300);
        const serialVisible = await serialGroup.evaluate(el => !el.classList.contains('d-none'));
        const customsHidden = await customsGroup.evaluate(el => el.classList.contains('d-none'));
        console.log(`   Selected استمارة: serial visible = ${serialVisible}, customs fields hidden = ${customsHidden}`);
        if (!serialVisible || !customsHidden) throw new Error('Serial fields must be visible and customs hidden');

        // 3. Verify Serial Number Info Modal
        console.log('🧪 3. Testing Serial Number Guide Modal...');
        // Trigger click via evaluate to bypass any overlay intercepts
        await page.evaluate(() => {
            const btn = document.getElementById('serial_info_btn');
            if (btn) btn.click();
        });
        await page.waitForTimeout(400);

        const modalState = await page.evaluate(() => {
            const modal = document.getElementById('serial_modal');
            if (!modal) return { exists: false };
            const isHidden = modal.hasAttribute('hidden') || getComputedStyle(modal).display === 'none';
            const img = modal.querySelector('img[src*="car-id.png"]');
            return {
                exists: true,
                isVisible: !isHidden,
                hasCarIdImage: !!img,
                imgSrc: img ? img.getAttribute('src') : null
            };
        });

        console.log(`   Modal exists: ${modalState.exists}, isVisible: ${modalState.isVisible}, hasCarIdImage: ${modalState.hasCarIdImage}`);
        if (!modalState.isVisible) throw new Error('Serial info modal is not visible after click!');
        if (!modalState.hasCarIdImage) throw new Error('Serial guide modal is missing car-id.png illustration!');

        // Close modal via data-close-modal button click
        await page.evaluate(() => {
            const modal = document.getElementById('serial_modal');
            const closeBtn = modal ? modal.querySelector('[data-close-modal]') : null;
            if (closeBtn) closeBtn.click();
        });
        await page.waitForTimeout(300);

        const modalClosed = await page.evaluate(() => {
            const modal = document.getElementById('serial_modal');
            return modal ? (modal.hasAttribute('hidden') || getComputedStyle(modal).display === 'none') : false;
        });
        console.log(`   Modal closed successfully: ${modalClosed}`);
        if (!modalClosed) throw new Error('Modal did not close properly after close button click!');

        console.log('🎉 All Bcare form interactive tests passed successfully!');
    } catch (err) {
        console.error('❌ Test failed:', err);
        process.exitCode = 1;
    } finally {
        if (browser) await browser.close();
        server.kill();
    }
}

run();
