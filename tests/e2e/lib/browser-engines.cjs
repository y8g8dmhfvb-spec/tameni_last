/**
 * Strict multi-engine launcher for the E2E suites.
 *
 * Every engine listed in E2E_BROWSERS (default: chromium,webkit) is REQUIRED.
 * If any one of them cannot be launched the suite fails immediately with a clear
 * message — engines are never silently skipped.
 *
 *   E2E_BROWSERS=chromium,webkit        # specify target engines
 *   CHROMIUM_EXECUTABLE=/bin/chromium  # optional system Chromium instead of Playwright's
 */
const fs = require('fs');
const { chromium, firefox, webkit } = require('playwright');

const ENGINES = { chromium, firefox, webkit };
const DEFAULT_ENGINES = ['chromium', 'webkit'];

function requiredEngineNames() {
    const raw = (process.env.E2E_BROWSERS || '').trim();
    const names = raw ? raw.split(',').map(s => s.trim().toLowerCase()).filter(Boolean) : DEFAULT_ENGINES;
    const unknown = names.filter(n => !ENGINES[n]);
    if (unknown.length) {
        throw new Error(`Unknown engine(s) in E2E_BROWSERS: ${unknown.join(', ')}. Allowed: chromium, firefox, webkit`);
    }
    return [...new Set(names)];
}

function chromiumExecutable() {
    if (process.env.CHROMIUM_EXECUTABLE) return process.env.CHROMIUM_EXECUTABLE;
    try {
        if (fs.existsSync(chromium.executablePath())) return undefined;
    } catch (_) { /* not installed */ }
    return ['/bin/chromium', '/usr/bin/chromium', '/usr/bin/chromium-browser', '/snap/bin/chromium']
        .find(p => fs.existsSync(p));
}

function launchOptions(name) {
    const opts = {};
    const extraLd = process.env.E2E_ENGINE_LD_LIBRARY_PATH || (fs.existsSync('/tmp/pw_ld_path') ? fs.readFileSync('/tmp/pw_ld_path', 'utf8').trim() : '');
    if (extraLd) {
        opts.env = { ...process.env, LD_LIBRARY_PATH: extraLd + (process.env.LD_LIBRARY_PATH ? ':' + process.env.LD_LIBRARY_PATH : '') };
    }
    if (name === 'chromium') {
        opts.executablePath = chromiumExecutable();
        opts.args = ['--no-sandbox', '--disable-setuid-sandbox'];
    }
    return opts;
}

async function launchWithRetry(name, attempts = 3) {
    let lastErr;
    for (let i = 1; i <= attempts; i++) {
        try {
            return await ENGINES[name].launch(launchOptions(name));
        } catch (e) {
            lastErr = e;
            if (i < attempts) await new Promise(r => setTimeout(r, 500));
        }
    }
    throw lastErr;
}

/**
 * Launches every required engine once as a preflight. Throws (failing the suite)
 * if ANY engine is unavailable, listing all failures together.
 */
async function preflightEngines() {
    const names = requiredEngineNames();
    const failures = [];
    for (const name of names) {
        try {
            const b = await launchWithRetry(name);
            console.log(`   ✅ ${name} ${b.version()} launched`);
            await b.close();
        } catch (e) {
            failures.push(`  - ${name}: ${String(e.message).split('\n').slice(0, 3).join(' | ')}`);
        }
    }
    if (failures.length) {
        throw new Error(
            `Required browser engine(s) could not be launched:\n${failures.join('\n')}\n` +
            `Install them with: npx playwright install --with-deps ${names.join(' ')}\n` +
            `(Engines are never skipped. To run fewer on purpose, set E2E_BROWSERS, e.g. E2E_BROWSERS=chromium.)`
        );
    }
    return names.map(name => ({ name, launch: () => launchWithRetry(name) }));
}

module.exports = { preflightEngines, requiredEngineNames, launchWithRetry };
