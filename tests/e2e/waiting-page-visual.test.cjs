const http = require('http');
const { spawn, execSync } = require('child_process');
// Playwright engines loaded via ./lib/browser-engines.cjs
const path = require('path');
const fs = require('fs');

const PORT = 8772;
const BASE_URL = `http://127.0.0.1:${PORT}`;

// Permissible visual deviation threshold in percent (0.5% allows minor font rendering / antialiasing differences)
const MAX_ALLOWED_DIFF_PERCENT = 0.5;

const VIEWPORTS = [
    { name: 'mobile-portrait', width: 375, height: 812, isMobile: true, label: 'الهاتف الذكي (Mobile Portrait)' },
    { name: 'tablet-portrait', width: 768, height: 1024, isMobile: true, label: 'الجهاز اللوحي (Tablet Portrait)' },
    { name: 'desktop', width: 1280, height: 800, isMobile: false, label: 'سطح المكتب (Desktop)' }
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

function comparePixelDiffPython(currentPath, baselinePath, diffPath) {
    const pythonScript = `
from PIL import Image, ImageChops
import sys, json

try:
    img1 = Image.open(sys.argv[1]).convert('RGB')
    img2 = Image.open(sys.argv[2]).convert('RGB')
    diff_out = sys.argv[3]

    if img1.size != img2.size:
        print(json.dumps({'identical': False, 'diff_percent': 100.0, 'reason': f"Size mismatch: {img1.size} vs {img2.size}"}))
        sys.exit(0)

    diff = ImageChops.difference(img1, img2)
    diff_data = diff.get_flattened_data() if hasattr(diff, 'get_flattened_data') else diff.getdata()
    differing = 0
    threshold = 12
    for r, g, b in diff_data:
        if r > threshold or g > threshold or b > threshold:
            differing += 1

    total = img1.width * img1.height
    diff_pct = (differing / total) * 100.0
    if differing > 0:
        diff.save(diff_out)

    print(json.dumps({
        'identical': differing == 0,
        'diff_percent': round(diff_pct, 4),
        'differing_pixels': differing,
        'total_pixels': total
    }))
except Exception as e:
    print(json.dumps({'error': str(e)}))
`;
    const res = execSync(`python3 -c "${pythonScript.replace(/"/g, '\\"')}" "${currentPath}" "${baselinePath}" "${diffPath}"`, {
        encoding: 'utf-8'
    });
    return JSON.parse(res.trim());
}

const { preflightEngines } = require('./lib/browser-engines.cjs');

async function runVisualTests() {
    console.log(`🚀 Starting test server on port ${PORT}...`);
    const phpServer = spawn('php', ['artisan', 'serve', `--port=${PORT}`, '--host=127.0.0.1'], {
        env: { ...process.env, APP_ENV: 'local' },
        stdio: 'ignore'
    });

    const screenshotsDir = path.join(__dirname, '../../storage/testing/screenshots');
    const baselineDir = path.join(screenshotsDir, 'baseline');
    const diffsDir = path.join(screenshotsDir, 'diffs');
    fs.mkdirSync(screenshotsDir, { recursive: true });
    fs.mkdirSync(baselineDir, { recursive: true });
    fs.mkdirSync(diffsDir, { recursive: true });

    try {
        await waitForServer(`${BASE_URL}/11/49/1145488255`);
        console.log('🌐 Server ready, detecting available browser engines (Chromium / Firefox / WebKit)...');

        const browserEngines = await preflightEngines();
        if (browserEngines.length === 0) {
            throw new Error('No browser engines available to execute tests.');
        }

        for (const { name: engineName, launch } of browserEngines) {
            console.log(`\n======================================================`);
            console.log(`🧪 Running Visual & Pixel Tests on Engine: [${engineName.toUpperCase()}]`);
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
                console.log(`\n📸 Viewport: ${vp.label} (${vp.width}x${vp.height})...`);
                const context = await browser.newContext({
                    viewport: { width: vp.width, height: vp.height },
                    isMobile: vp.isMobile
                });
                const page = await context.newPage();

                // Mock getEndPoint to keep page steadily in waiting state
                await page.route('**/getEndPoint/**', route => {
                    route.fulfill({
                        status: 200,
                        contentType: 'application/json',
                        body: JSON.stringify({ status: 0 })
                    });
                });

                await page.goto(`${BASE_URL}/11/49/1145488255`, { waitUntil: 'networkidle' });

                // Check card and spinner visibility
                const card = page.locator('.bcare-waiting-card');
                if (!await card.isVisible()) throw new Error(`Waiting card not visible on ${engineName} (${vp.name})`);

                const cardBox = await card.boundingBox();
                const cardCenter = cardBox.x + (cardBox.width / 2);
                const viewportCenter = vp.width / 2;
                const diffCenter = Math.abs(cardCenter - viewportCenter);
                if (diffCenter > 25) {
                    throw new Error(`Card is not centered on ${engineName} (${vp.name}): offset is ${diffCenter}px`);
                }
                console.log(`   ✅ Centering verified (delta: ${diffCenter.toFixed(1)}px).`);

                // Capture screenshot for comparison
                const shotFilename = `waiting-page-${vp.name}.png`;
                const currentShotPath = path.join(screenshotsDir, `${engineName}-${shotFilename}`);
                const baselineShotPath = path.join(baselineDir, `${engineName}-${shotFilename}`);
                const diffShotPath = path.join(diffsDir, `diff-${engineName}-${shotFilename}`);

                // Pause animations momentarily to ensure consistent pixel capture
                await page.evaluate(() => {
                    const el = document.querySelector('.bcare-spinner-ring');
                    if (el) el.style.animation = 'none';
                    const pulse = document.querySelector('.bcare-spinner-pulse');
                    if (pulse) pulse.style.animation = 'none';
                });

                await page.screenshot({ path: currentShotPath, fullPage: false });
                console.log(`   💾 Captured current view: ${currentShotPath}`);

                // Pixel comparison against baseline
                if (!fs.existsSync(baselineShotPath)) {
                    console.log(`   ℹ️  No existing baseline found. Establishing ${baselineShotPath} as reference.`);
                    fs.copyFileSync(currentShotPath, baselineShotPath);
                } else {
                    console.log(`   🔍 Comparing against baseline: ${baselineShotPath}...`);
                    const diffResult = comparePixelDiffPython(currentShotPath, baselineShotPath, diffShotPath);
                    if (diffResult.error) {
                        throw new Error(`Pixel comparison error: ${diffResult.error}`);
                    }

                    console.log(`   📊 Pixel diff: ${diffResult.diff_percent}% (${diffResult.differing_pixels || 0} differing pixels)`);

                    if (diffResult.diff_percent > MAX_ALLOWED_DIFF_PERCENT) {
                        throw new Error(`❌ Visual regression threshold exceeded on ${engineName} [${vp.name}]! Difference is ${diffResult.diff_percent}% (Allowed: <= ${MAX_ALLOWED_DIFF_PERCENT}%). Diff saved to ${diffShotPath}`);
                    }
                    console.log(`   ✅ Pixel difference within permissible tolerance (<= ${MAX_ALLOWED_DIFF_PERCENT}%).`);
                }

                // Check horizontal overflow
                const hasHorizontalOverflow = await page.evaluate(() => {
                    return document.documentElement.scrollWidth > window.innerWidth;
                });
                if (hasHorizontalOverflow) {
                    throw new Error(`Horizontal overflow detected on ${engineName} (${vp.name})`);
                }
                console.log(`   ✅ No horizontal overflow/scroll.`);

                await context.close();
            }

            await browser.close();
        }

        console.log('\n🎉 Multi-engine visual, layout, and pixel comparison tests passed successfully!');
    } finally {
        phpServer.kill('SIGTERM');
    }
}

runVisualTests().catch(err => {
    console.error('❌ Visual & Pixel test failed:', err);
    process.exit(1);
});
