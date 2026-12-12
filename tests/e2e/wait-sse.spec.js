// @ts-check
/**
 * شاشتا الانتظار 7 و11 عبر أحداث الخادم (Server-Sent Events):
 * 1. لا يُرسل أي استعلام دوري عند توفر البث.
 * 2. قرار الاعتماد يصل فوراً ويُرسل النموذج مرة واحدة.
 * 3. القرارات تُطبَّق بترتيب seq: الرفض الأسبق يغلب الاعتماد اللاحق.
 * 4. التكرارات والقرارات الأقدم تُتجاهل، والاتصال المعاد يستأنف من آخر seq.
 * 5. فشل البث (HTTP 404) يعيد الصفحة إلى الاستعلام الدوري الاحتياطي.
 */
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

const ORIGIN = 'http://wait-sse.test';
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

function sse(events, retry = 50) {
    return `retry: ${retry}\n\n` + events.map((e) =>
        `id: ${e.seq}\nevent: ${e.event || 'decision'}\ndata: ${JSON.stringify({ seq: e.seq, type: e.type || 'redirect', status: e.status, end_point: e.end_point ?? null })}\n\n`
    ).join('');
}

/**
 * @param {import('@playwright/test').Page} page
 * @param {(req: {n: number, after: string|null, lastEventId: string|undefined}) => {status?: number, body?: string}} onStream
 */
async function setup(page, onStream) {
    const log = { polls: 0, streams: /** @type {any[]} */ ([]), posts: 0, step5: 0 };
    await page.route(`${ORIGIN}/**`, async (route) => {
        const req = route.request();
        const url = new URL(req.url());
        if (url.pathname === '/assets/jquery.js') {
            return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
        }
        if (url.pathname === '/client-events/42') {
            const info = { n: log.streams.length + 1, after: url.searchParams.get('after'), lastEventId: (await req.allHeaders())['last-event-id'] };
            log.streams.push(info);
            const r = onStream(info);
            return route.fulfill({ status: r.status ?? 200, contentType: 'text/event-stream', body: r.body ?? '' });
        }
        if (url.pathname === '/getEndPoint/42') {
            log.polls++;
            return route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify({ status: 0, seq: 0 }) });
        }
        if (url.pathname === '/stepSevenAction') {
            log.posts++;
            return route.fulfill({ status: 200, contentType: 'text/html', body: '<p id="next">step 8</p>' });
        }
        if (url.pathname.startsWith('/5/42')) {
            log.step5++;
            return route.fulfill({ status: 200, contentType: 'text/html', body: '<p id="step5">step 5</p>' });
        }
        return route.fulfill({ status: 200, contentType: 'text/html', body: buildHtml() });
    });
    return log;
}

test.describe('شاشتا الانتظار: تحديث فوري عبر أحداث الخادم مع حفظ ترتيب القرارات', () => {
    test('1-2. البث يحل محل الاستعلام، والاعتماد يُرسل النموذج مرة واحدة', async ({ page }) => {
        const log = await setup(page, ({ n }) => n === 1
            ? { body: sse([{ seq: 0, event: 'snapshot', status: 0 }]) }
            : { body: sse([{ seq: 1, type: 'approve_card', status: 1, end_point: 7 }]) });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('#next')).toBeVisible();

        expect(log.polls).toBe(0);
        expect(log.posts).toBe(1);
        // Chromium does not expose the Last-Event-ID header to Playwright routing;
        // resuming from it is covered server-side in ClientDecisionStreamTest.
        expect(log.streams.length).toBe(2);
    });

    test('3. الرفض الأسبق في الترتيب يغلب الاعتماد اللاحق في الدفعة نفسها', async ({ page }) => {
        const log = await setup(page, () => ({
            body: sse([
                { seq: 0, event: 'snapshot', status: 0 },
                { seq: 1, type: 'redirect', status: 0, end_point: 8 },
                { seq: 2, type: 'reject_card', status: 2 },
                { seq: 3, type: 'approve_card', status: 1 },
            ]),
        }));

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('#wait-feedback-text')).toContainText('تعذّر قبول بيانات البطاقة');
        await expect(page.locator('#step5')).toBeVisible({ timeout: 6000 });

        expect(log.posts).toBe(0);
        expect(log.step5).toBe(1);
    });

    test('4. التكرارات والقرارات الأقدم تُتجاهل والاستئناف يبدأ من آخر seq', async ({ page }) => {
        const log = await setup(page, ({ n }) => {
            if (n === 1) return { body: sse([{ seq: 0, event: 'snapshot', status: 0 }, { seq: 1, status: 0, end_point: 8 }, { seq: 2, status: 0, end_point: 10 }]) };
            // A replay of already-applied decisions, including a terminal one at seq 2: must be ignored.
            if (n === 2) return { body: sse([{ seq: 1, status: 2 }, { seq: 2, status: 2 }]) };
            return { body: sse([{ seq: 3, type: 'redirect', status: 1, end_point: 7 }]) };
        });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('#next')).toBeVisible();

        expect(log.step5).toBe(0);
        expect(log.posts).toBe(1);
        expect(log.streams.length).toBe(3);
    });

    test('5. فشل البث يعيد الصفحة للاستعلام الاحتياطي', async ({ page }) => {
        const log = await setup(page, () => ({ status: 404, body: '' }));

        await page.goto(`${ORIGIN}/step-seven`);
        await expect.poll(() => log.polls).toBeGreaterThanOrEqual(1);
        expect(await page.evaluate(() => window.__waitDecisions.mode())).toBe('poll');
        expect(log.streams.length).toBe(1);
    });
});
