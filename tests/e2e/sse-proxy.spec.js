// @ts-check
/**
 * مسار أحداث الخادم (SSE) لقرارات المشرف خلف Nginx + PHP-FPM بإعدادات الإنتاج
 * (deploy/nginx/insurance-project.conf)، لا خادم وهمي. يشغّله scripts/ci/sse-proxy/start.sh
 * ويكتب SSE_WORK/env.sh. يغطي: المصادقة، وصول القرار فوراً دون تخزين مؤقت في البروكسي،
 * الاستئناف بـ Last-Event-ID دون فقد أو تكرار، وإعادة اتصال EventSource الحقيقي في Chromium.
 *
 *   SSE_WORK=/tmp/sse-proxy scripts/ci/sse-proxy/start.sh
 *   SSE_WORK=/tmp/sse-proxy npx playwright test sse-proxy.spec.js
 *
 * بدون الخادم يُتخطى الملف، إلا عند REQUIRE_SSE_PROXY=1 فيفشل (يُستخدم في CI).
 */
const { test, expect } = require('@playwright/test');
const { execFileSync } = require('child_process');
const fs = require('fs');
const https = require('https');
const path = require('path');

const WORK = process.env.SSE_WORK || '/tmp/sse-proxy';
const ENV_FILE = path.join(WORK, 'env.sh');

/** Environment written by start.sh (APP_KEY, DB path, proxy URL...). */
function loadEnv() {
    if (!fs.existsSync(ENV_FILE)) return null;
    const env = {};
    for (const line of fs.readFileSync(ENV_FILE, 'utf8').split('\n')) {
        const m = line.match(/^export ([A-Z0-9_]+)='(.*)'$/);
        if (m) env[m[1]] = m[2];
    }
    return env;
}

const ENV = loadEnv();
if (!ENV) {
    if (process.env.REQUIRE_SSE_PROXY === '1') {
        throw new Error(`SSE proxy is required but ${ENV_FILE} is missing: run scripts/ci/sse-proxy/start.sh first`);
    }
    test.skip(true, 'SSE proxy not started (scripts/ci/sse-proxy/start.sh)');
}

const BASE = ENV ? ENV.SSE_PROXY_URL : '';
const STREAM_SECONDS = ENV ? Number(ENV.CLIENT_EVENTS_STREAM_SECONDS) : 4;
const CA = ENV ? fs.readFileSync(path.join(WORK, 'cert.pem')) : undefined;

test.describe.configure({ mode: 'serial' });

/** Runs the helper inside the real app: creates a customer session or records an operator decision. */
function app(...args) {
    const out = execFileSync(process.env.PHP_BIN || 'php', [path.join(ENV.SSE_APP_ROOT, 'scripts/ci/sse-proxy/app.php'), ...args], {
        env: { ...process.env, ...ENV },
        encoding: 'utf8',
    });
    return JSON.parse(out.trim().split('\n').pop());
}

function newCustomer() {
    const c = app('client');
    return { id: c.client_id, cookie: `${c.cookie_name}=${c.cookie}`, cookieName: c.cookie_name, cookieValue: c.cookie };
}

const decide = (clientId, type) => app('decide', String(clientId), type);

/**
 * Opens the stream through the proxy (HTTPS, verified against the test cert) and
 * records every event with the time it arrived. Resolves when the server ends it.
 */
function openStream(clientId, { cookie, lastEventId, after, accept = 'text/event-stream', acceptEncoding = 'gzip, deflate, br' } = {}) {
    const events = [];
    let resolveHeaders;
    const headersReady = new Promise((r) => (resolveHeaders = r));
    const done = new Promise((resolve, reject) => {
        const url = new URL(`/client-events/${clientId}${after != null ? `?after=${after}` : ''}`, BASE);
        const headers = { Accept: accept, 'Accept-Encoding': acceptEncoding };
        if (cookie) headers.Cookie = cookie;
        if (lastEventId != null) headers['Last-Event-ID'] = String(lastEventId);
        const req = https.get(url, { ca: CA, headers, servername: 'localhost' }, (res) => {
            resolveHeaders({ status: res.statusCode, headers: res.headers });
            let buffer = '';
            res.setEncoding('utf8');
            res.on('data', (chunk) => {
                buffer += chunk;
                let idx;
                while ((idx = buffer.indexOf('\n\n')) !== -1) {
                    const raw = buffer.slice(0, idx);
                    buffer = buffer.slice(idx + 2);
                    const ev = { at: Date.now(), comment: false };
                    for (const line of raw.split('\n')) {
                        if (line.startsWith(':')) ev.comment = true;
                        else if (line.startsWith('id: ')) ev.id = Number(line.slice(4));
                        else if (line.startsWith('event: ')) ev.event = line.slice(7);
                        else if (line.startsWith('data: ')) ev.data = JSON.parse(line.slice(6));
                        else if (line.startsWith('retry: ')) ev.retry = Number(line.slice(7));
                    }
                    events.push(ev);
                }
            });
            res.on('end', () => resolve({ status: res.statusCode, headers: res.headers, events, body: buffer }));
        });
        req.on('error', reject);
    });
    return { events, headersReady, done };
}

const named = (events) => events.filter((e) => e.event);

test('rejects a stream without the customer session, or for another customer', async () => {
    const a = newCustomer();
    const b = newCustomer();

    const anonymous = await openStream(a.id).done;
    expect(anonymous.status).toBe(403);
    expect(named(anonymous.events)).toHaveLength(0);

    const otherCustomer = await openStream(b.id, { cookie: a.cookie }).done;
    expect(otherCustomer.status).toBe(403);
    expect(named(otherCustomer.events)).toHaveLength(0);

    // A forged / unsigned cookie is not a session either.
    const forged = await openStream(a.id, { cookie: `${a.cookieName}=not-a-real-session` }).done;
    expect(forged.status).toBe(403);
});

test('streams through the proxy uncompressed and uncached, with a snapshot first', async () => {
    const c = newCustomer();
    const { status, headers, events } = await openStream(c.id, { cookie: c.cookie }).done;

    expect(status).toBe(200);
    expect(headers['content-type']).toMatch(/^text\/event-stream/);
    expect(headers['content-encoding']).toBeUndefined(); // gzip would hold events back
    expect(headers['cache-control']).toMatch(/no-cache/);
    expect(headers['cache-control']).toMatch(/no-store/);
    expect(headers['x-accel-buffering']).toBeUndefined(); // consumed by nginx, not leaked

    expect(events[0].retry).toBe(300);
    const first = named(events)[0];
    expect(first).toMatchObject({ event: 'snapshot', id: 0, data: { seq: 0, status: 0 } });
    expect(events.some((e) => e.comment)).toBe(true); // heartbeat kept the idle connection alive
});

test('delivers an operator decision as it happens, not when the stream ends', async () => {
    const c = newCustomer();
    const stream = openStream(c.id, { cookie: c.cookie });
    const head = await stream.headersReady;
    expect(head.status).toBe(200);

    await expect.poll(() => named(stream.events).length).toBe(1); // snapshot
    const decidedAt = Date.now();
    const { seq } = decide(c.id, 'redirect'); // terminal: customer proceeds
    const result = await stream.done;
    const endedAt = Date.now();

    const decision = named(result.events).find((e) => e.event === 'decision');
    expect(decision).toMatchObject({ id: seq, data: { seq, type: 'redirect', status: 1, end_point: 7 } });
    // Buffered by the proxy it would only arrive when the server closes the stream
    // (STREAM_SECONDS later). Unbuffered it arrives within a check interval or two.
    expect(decision.at - decidedAt).toBeLessThan(1500);
    expect(endedAt - decidedAt).toBeLessThan(STREAM_SECONDS * 1000 - 1000); // terminal decision ends the stream early
});

test('resumes from Last-Event-ID with exactly the decisions missed, in order', async () => {
    const c = newCustomer();

    // First connection: snapshot + one waiting-state decision, then the server ends it.
    const first = openStream(c.id, { cookie: c.cookie });
    await expect.poll(() => named(first.events).length).toBe(1);
    const d1 = decide(c.id, 'note');
    const firstResult = await first.done;
    const seen = named(firstResult.events).filter((e) => e.event === 'decision').map((e) => e.id);
    expect(seen).toEqual([d1.seq]);

    // Disconnected: three more decisions land, the last one terminal.
    const d2 = decide(c.id, 'note');
    const d3 = decide(c.id, 'note');
    const d4 = decide(c.id, 'send_otp');

    const resumed = await openStream(c.id, { cookie: c.cookie, lastEventId: d1.seq }).done;
    expect(resumed.status).toBe(200);
    const evs = named(resumed.events);
    expect(evs.some((e) => e.event === 'snapshot')).toBe(false); // a resume never re-sends state
    expect(evs.map((e) => e.id)).toEqual([d2.seq, d3.seq, d4.seq]);
    expect(evs[evs.length - 1].data).toMatchObject({ type: 'send_otp', status: 1, end_point: 5 });

    // ?after= (page re-open) and Last-Event-ID together: the larger cursor wins, nothing replayed.
    const after = await openStream(c.id, { cookie: c.cookie, lastEventId: d2.seq, after: d4.seq }).done;
    expect(named(after.events).filter((e) => e.event === 'decision')).toHaveLength(0);
});

test('Chromium EventSource reconnects through the proxy and resumes without loss or duplicates', async ({ browser }) => {
    const c = newCustomer();
    const context = await browser.newContext({ ignoreHTTPSErrors: true });
    await context.addCookies([{ name: c.cookieName, value: c.cookieValue, url: BASE, secure: true, httpOnly: true, sameSite: 'Lax' }]);
    const page = await context.newPage();
    await page.goto(`${BASE}/robots.txt`);

    await page.evaluate((clientId) => {
        const w = /** @type {any} */ (window);
        w.__sse = { opens: 0, events: [] };
        const es = new EventSource(`/client-events/${clientId}`);
        es.onopen = () => w.__sse.opens++;
        for (const name of ['snapshot', 'decision']) {
            es.addEventListener(name, (e) => {
                const data = JSON.parse(/** @type {MessageEvent} */ (e).data);
                w.__sse.events.push({ name, id: Number(/** @type {MessageEvent} */ (e).lastEventId), status: data.status });
                if (data.status !== 0) es.close();
            });
        }
        w.__es = es;
    }, c.id);

    const state = () => page.evaluate(() => /** @type {any} */ (window).__sse);
    await expect.poll(async () => (await state()).events.length).toBe(1);

    const expected = [];
    expected.push(decide(c.id, 'note').seq);
    // Let the server end the first stream (STREAM_SECONDS) so the browser reconnects by itself.
    await expect.poll(async () => (await state()).opens, { timeout: (STREAM_SECONDS + 5) * 1000 }).toBeGreaterThanOrEqual(2);
    expected.push(decide(c.id, 'note').seq);
    await expect.poll(async () => (await state()).opens, { timeout: (STREAM_SECONDS + 5) * 1000 }).toBeGreaterThanOrEqual(3);
    expected.push(decide(c.id, 'note').seq);
    expected.push(decide(c.id, 'redirect').seq); // terminal: the customer proceeds

    await expect.poll(async () => (await state()).events.at(-1)?.status, { timeout: 10000 }).toBe(1);
    const { events, opens } = await state();
    expect(opens).toBeGreaterThanOrEqual(3);
    expect(events.filter((e) => e.name === 'snapshot')).toHaveLength(1); // reconnects sent Last-Event-ID
    expect(events.filter((e) => e.name === 'decision').map((e) => e.id)).toEqual(expected);

    // The proxy saw the browser send Last-Event-ID on its reconnects.
    const log = fs.readFileSync(path.join(WORK, 'nginx-access.log'), 'utf8')
        .split('\n').filter((l) => l.startsWith(`/client-events/${c.id} `));
    expect(log.length).toBeGreaterThanOrEqual(3);
    expect(log[0]).toContain('lei="-"');
    expect(log.slice(1).every((l) => /lei="\d+"/.test(l))).toBe(true);

    await context.close();
});
