// @ts-check
/**
 * قطع اتصال أحداث الخادم (SSE) ثم إعادة فتحه على خادم HTTP حقيقي (لا page.route)،
 * لأن Chromium لا يُظهر ترويسة Last-Event-ID لاعتراض Playwright:
 * 1. يرسل المتصفح Last-Event-ID بآخر seq استلمه في كل إعادة اتصال، وتُستأنف القرارات
 *    التي صدرت أثناء الانقطاع دون فقد أو تكرار، ثم يُرسل النموذج مرة واحدة.
 * 2. إذا أعاد الخادم إرسال قرارات قديمة بعد الانقطاع (ومنها قرار رفض مكرر) تتجاهلها الصفحة.
 */
const { test, expect } = require('@playwright/test');
const http = require('http');
const fs = require('fs');
const path = require('path');

const PARTIAL_PATH = path.resolve(__dirname, '..', '..', 'resources', 'views', 'frontend', 'steps', 'partials', 'wait-polling.blade.php');
const JQUERY_PATH = path.resolve(__dirname, '..', '..', 'public', 'frontend', 'assets', 'js', 'jquery-3.7.1.min.js');

function buildHtml() {
    let code = fs.readFileSync(PARTIAL_PATH, 'utf8').replace(/\{\{--[\s\S]*?--\}\}/g, '');
    code = code.replace(/@json\(route\('client\.getEndPointAjax',\s*\$client->id\)\)/g, JSON.stringify('/getEndPoint/42'));
    code = code.replace(/@json\(route\('client\.decisionStream',\s*\$client->id\)\)/g, JSON.stringify('/client-events/42'));
    code = code.replace(/@json\(route\('stepFiveView',\s*\[.*?\]\)\)/g, JSON.stringify('/5/42/1098765432'));
    return `<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><script src="/assets/jquery.js"></script></head><body>
<form action="/stepSevenAction" method="post" id="form" hidden><input type="hidden" name="client_id" value="42"></form>
<div class="loading-card"><div class="spinner-wrapper"></div><p class="loading-text">جاري المعالجة يرجى الانتظار...</p></div>
${code}</body></html>`;
}

function frame(seq, status, extra = {}) {
    const event = extra.event || 'decision';
    const data = { seq, type: extra.type || 'redirect', status, end_point: extra.end_point ?? null };
    return `id: ${seq}\nevent: ${event}\ndata: ${JSON.stringify(data)}\n\n`;
}

/** A real HTTP server: the test drives each SSE connection by hand. */
async function startServer() {
    /** @type {{res: http.ServerResponse, lastEventId: string|undefined, after: string|null}[]} */
    const streams = [];
    const waiters = [];
    const log = { polls: 0, posts: 0, step5: 0 };

    const server = http.createServer((req, res) => {
        const url = new URL(req.url || '/', 'http://localhost');
        if (url.pathname === '/assets/jquery.js') {
            res.writeHead(200, { 'Content-Type': 'application/javascript' });
            return res.end(fs.readFileSync(JQUERY_PATH));
        }
        if (url.pathname === '/client-events/42') {
            res.writeHead(200, {
                'Content-Type': 'text/event-stream; charset=UTF-8',
                'Cache-Control': 'no-cache',
                Connection: 'keep-alive',
            });
            res.write('retry: 100\n\n');
            const header = req.headers['last-event-id'];
            streams.push({ res, lastEventId: Array.isArray(header) ? header[0] : header, after: url.searchParams.get('after') });
            waiters.splice(0).forEach((w) => w());
            return;
        }
        if (url.pathname === '/getEndPoint/42') {
            log.polls++;
            res.writeHead(200, { 'Content-Type': 'application/json' });
            return res.end(JSON.stringify({ status: 0 }));
        }
        if (url.pathname === '/stepSevenAction') {
            log.posts++;
            res.writeHead(200, { 'Content-Type': 'text/html' });
            return res.end('<p id="next">step 8</p>');
        }
        if (url.pathname.startsWith('/5/42')) {
            log.step5++;
            res.writeHead(200, { 'Content-Type': 'text/html' });
            return res.end('<p id="step5">step 5</p>');
        }
        res.writeHead(200, { 'Content-Type': 'text/html; charset=UTF-8' });
        res.end(buildHtml());
    });

    await new Promise((resolve) => server.listen(0, '127.0.0.1', () => resolve(undefined)));
    const address = /** @type {import('net').AddressInfo} */ (server.address());

    return {
        url: `http://127.0.0.1:${address.port}`,
        streams,
        log,
        /** Resolve when the n-th SSE connection (1-based) is open. */
        async connection(n) {
            const deadline = Date.now() + 10000;
            while (streams.length < n) {
                if (Date.now() > deadline) throw new Error(`SSE connection #${n} never opened (have ${streams.length})`);
                await new Promise((resolve) => { waiters.push(resolve); setTimeout(resolve, 200); });
            }
            return streams[n - 1];
        },
        /** Drop the TCP connection mid-stream, as a network cut would. */
        cut(stream) {
            stream.res.socket?.destroy();
        },
        async close() {
            streams.forEach((s) => s.res.socket?.destroy());
            await new Promise((resolve) => server.close(() => resolve(undefined)));
        },
    };
}

/** @type {Awaited<ReturnType<typeof startServer>>} */
let server;

test.beforeEach(async () => {
    server = await startServer();
});

test.afterEach(async () => {
    await server.close();
});

const applied = (page) => page.evaluate(() => window.__waitDecisions.applied());

test.describe('أحداث الخادم: قطع الاتصال وإعادة فتحه مع Last-Event-ID', () => {
    test('1. يُرسل Last-Event-ID بآخر seq وتُستأنف القرارات الصادرة أثناء الانقطاع دون فقد أو تكرار', async ({ page }) => {
        // The operator's decision log on the "server".
        const decisions = [
            frame(1, 0, { end_point: 8 }),
            frame(2, 0, { end_point: 10 }),
            frame(3, 0, { end_point: 8 }),
            frame(4, 0, { end_point: 10 }),
            frame(5, 1, { type: 'approve_card', end_point: 7 }),
        ];
        const after = (lastId) => decisions.slice(Number(lastId)); // seq N is index N-1

        await page.goto(`${server.url}/step-seven`);

        // Connection 1: fresh page, no cursor -> snapshot + decisions 1, 2; then the network drops.
        const c1 = await server.connection(1);
        expect(c1.lastEventId).toBeUndefined();
        expect(c1.after).toBeNull();
        c1.res.write(frame(0, 0, { event: 'snapshot' }) + decisions[0] + decisions[1]);
        await expect.poll(() => applied(page)).toEqual([0, 1, 2]);
        server.cut(c1);
        // Decisions 3 and 4 are made while the customer is offline.

        // Connection 2: the browser resumes from seq 2 by itself.
        const c2 = await server.connection(2);
        expect(c2.lastEventId).toBe('2');
        c2.res.write(after(c2.lastEventId).slice(0, 2).join('')); // 3, 4
        await expect.poll(() => applied(page)).toEqual([0, 1, 2, 3, 4]);
        server.cut(c2);

        // Connection 3: resumes from seq 4 and receives the approval.
        const c3 = await server.connection(3);
        expect(c3.lastEventId).toBe('4');
        c3.res.write(after(c3.lastEventId).join('')); // 5
        await expect(page.locator('#next')).toBeVisible();

        expect(server.log.posts).toBe(1);
        expect(server.log.step5).toBe(0);
        expect(server.log.polls).toBe(0); // stayed on SSE across both cuts
        expect(server.streams.length).toBe(3);
    });

    test('2. القرارات المعاد إرسالها بعد الانقطاع (ومنها رفض مكرر) تُتجاهل ولا تتكرر', async ({ page }) => {
        await page.goto(`${server.url}/step-seven`);

        const c1 = await server.connection(1);
        c1.res.write(frame(0, 0, { event: 'snapshot' }) + frame(1, 0, { end_point: 8 }) + frame(2, 0, { end_point: 10 }));
        await expect.poll(() => applied(page)).toEqual([0, 1, 2]);
        server.cut(c1);

        // A misbehaving server ignores Last-Event-ID and replays from the start,
        // including a contradicting terminal "reject" under an already-applied seq.
        const c2 = await server.connection(2);
        expect(c2.lastEventId).toBe('2');
        c2.res.write(
            frame(1, 0, { end_point: 8 }) +
            frame(2, 2, { type: 'reject_card' }) +
            frame(3, 0, { end_point: 8 })
        );
        await expect.poll(() => applied(page)).toEqual([0, 1, 2, 3]);
        expect(server.log.step5).toBe(0);
        await expect(page.locator('#wait-feedback')).toBeHidden();

        server.cut(c2);
        const c3 = await server.connection(3);
        expect(c3.lastEventId).toBe('3');
        c3.res.write(frame(3, 0) + frame(4, 1, { type: 'approve_card', end_point: 7 }) + frame(4, 1));
        await expect(page.locator('#next')).toBeVisible();

        expect(server.log.posts).toBe(1);
        expect(server.log.step5).toBe(0);
    });
});
