// @ts-check
/**
 * اختبارات E2E لإيقاف مؤقّت الاستعلام في شاشتي الانتظار (الخطوتان 7 و11)
 * بعد انتهاء المسار، لمنع الطلبات المتكررة إلى /getEndPoint/{id}:
 *
 *  1. بعد الموافقة (status: 1): يُرسل النموذج مرة واحدة ولا يُرسل أي استعلام بعدها.
 *  2. بعد رفض البطاقة (status: 2): لا استعلام أثناء رسالة الرفض ولا بعد بدء التحويل.
 *  3. إرسال النموذج يدوياً (بدون رد من المشرف) يوقف الاستعلام نهائياً.
 *  4. العودة إلى التبويب (visibilitychange) بعد اكتمال المسار لا تعيد الاستعلام.
 *  5. مغادرة الصفحة (pagehide) توقف المؤقت وتلغي الطلب الجاري.
 *  6. الرجوع للصفحة من ذاكرة المتصفح (pageshow persisted) يستأنف الانتظار فقط إن لم يكتمل المسار.
 *  7. الرجوع من ذاكرة المتصفح بعد اكتمال المسار لا يعيد الاستعلام.
 *  8. الانتقال الفعلي إلى صفحة أخرى لا يترك أي طلب استعلام بعده.
 *
 * ملاحظة: رد 204 على إرسال النموذج يُبقي الصفحة الحالية حيّة (لا يحدث تنقّل)،
 * فنستطيع التأكد من أن السكربت نفسه أوقف المؤقت، لا أن المتصفح أغلق الصفحة.
 */

const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

const ORIGIN = 'http://wait-polling.test';
const PARTIAL_PATH = path.resolve(__dirname, '..', '..', 'resources', 'views', 'frontend', 'steps', 'partials', 'wait-polling.blade.php');
const JQUERY_PATH = path.resolve(__dirname, '..', '..', 'public', 'frontend', 'assets', 'js', 'jquery-3.7.1.min.js');

function buildWaitPollingHtml() {
    let partialCode = fs.readFileSync(PARTIAL_PATH, 'utf8');
    partialCode = partialCode.replace(/\{\{--[\s\S]*?--\}\}/g, '');
    partialCode = partialCode.replace(
        /@json\(route\('client\.getEndPointAjax',\s*\$client->id\)\)/g,
        JSON.stringify('/getEndPoint/42')
    );
    partialCode = partialCode.replace(
        /@json\(route\('client\.decisionStream',\s*\$client->id\)\)/g,
        JSON.stringify('/client-events/42')
    );
    // These specs cover the polling fallback: hide EventSource so the page polls.
    partialCode = '<script>window.EventSource = undefined;</script>' + partialCode;
    partialCode = partialCode.replace(
        /@json\(route\('stepFiveView',\s*\[.*?\]\)\)/g,
        JSON.stringify('/5/42/1098765432')
    );

    return `<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>الرجاء الانتظار</title>
    <script src="/assets/jquery.js"></script>
</head>
<body>
    <form action="/stepSevenAction" method="post" id="form" hidden>
        <input type="hidden" name="client_id" value="42">
        <button type="submit" id="submit_button"></button>
    </form>
    <div class="loading-container">
        <div class="loading-card" role="status" aria-live="polite">
            <h5 class="loading-title">الرجاء الانتظار</h5>
            <div class="spinner-wrapper"><div class="spinner-border" aria-hidden="true"></div></div>
            <p class="loading-text">جاري المعالجة يرجى الانتظار...</p>
        </div>
    </div>
    <a id="leave" href="/elsewhere">صفحة أخرى</a>
    ${partialCode}
</body>
</html>`;
}

/**
 * يجهّز خادماً وهمياً. statusFor(n) تُرجع حالة الاستعلام رقم n (يبدأ من 1).
 * إرسال النموذج والتحويل للخطوة 5 يُرَد عليهما بـ 204 حتى تبقى الصفحة حيّة.
 */
async function setup(page, { statusFor = () => 0, delayPollMs = 0 } = {}) {
    await page.clock.install();
    const counts = { polls: 0, submits: 0, stepFive: 0 };

    await page.route(`${ORIGIN}/**`, async (route) => {
        const url = new URL(route.request().url());
        if (url.pathname === '/assets/jquery.js') {
            return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
        }
        if (url.pathname === '/getEndPoint/42') {
            counts.polls++;
            const status = statusFor(counts.polls);
            if (delayPollMs) await new Promise((r) => setTimeout(r, delayPollMs));
            return route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify({ status }) }).catch(() => {});
        }
        if (url.pathname === '/stepSevenAction') {
            counts.submits++;
            return route.fulfill({ status: 204, body: '' });
        }
        if (url.pathname.startsWith('/5/')) {
            counts.stepFive++;
            return route.fulfill({ status: 204, body: '' });
        }
        if (url.pathname === '/elsewhere') {
            return route.fulfill({ status: 200, contentType: 'text/html', body: '<h1>صفحة أخرى</h1>' });
        }
        return route.fulfill({ status: 200, contentType: 'text/html', body: buildWaitPollingHtml() });
    });

    await page.goto(`${ORIGIN}/step-seven`);
    await expect(page.locator('.loading-card')).toBeVisible();
    return counts;
}

/** يقدّم الساعة على دفعات حتى تُنفَّذ المؤقتات والطلبات المتتالية. */
async function advance(page, totalMs, stepMs = 5000) {
    for (let t = 0; t < totalMs; t += stepMs) {
        await page.clock.fastForward(stepMs);
        await page.waitForTimeout(20);
    }
}

async function setVisibility(page, state) {
    await page.evaluate((s) => {
        Object.defineProperty(document, 'visibilityState', { configurable: true, get: () => s });
        Object.defineProperty(document, 'hidden', { configurable: true, get: () => s === 'hidden' });
        document.dispatchEvent(new Event('visibilitychange'));
    }, state);
}

async function firePageShow(page, persisted) {
    await page.evaluate((p) => window.dispatchEvent(new PageTransitionEvent('pageshow', { persisted: p })), persisted);
}

test.describe('شاشتا الانتظار 7 و11: إيقاف مؤقّت الاستعلام بعد انتهاء المسار', () => {

    test('1. بعد الموافقة (status: 1) يُرسل النموذج مرة واحدة ويتوقف الاستعلام نهائياً', async ({ page }) => {
        const counts = await setup(page, { statusFor: (n) => (n >= 2 ? 1 : 0) });

        await advance(page, 10000);
        await expect.poll(() => counts.submits).toBe(1);
        const pollsAtFinish = counts.polls;
        expect(pollsAtFinish).toBe(2);

        await advance(page, 60000);
        expect(counts.polls).toBe(pollsAtFinish);
        expect(counts.submits).toBe(1);
        await expect(page.locator('.loading-text')).toHaveText('تمت الموافقة، جاري تحويلك...');
    });

    test('2. بعد رفض البطاقة (status: 2) لا يُرسل أي استعلام أثناء رسالة الرفض أو بعد التحويل', async ({ page }) => {
        const counts = await setup(page, { statusFor: () => 2 });

        await expect(page.locator('#wait-feedback-text')).toContainText('تعذّر قبول بيانات البطاقة');
        expect(counts.polls).toBe(1);

        await advance(page, 3000, 1000);
        await expect.poll(() => counts.stepFive).toBe(1);

        await advance(page, 60000);
        expect(counts.polls).toBe(1);
        expect(counts.stepFive).toBe(1);
        expect(counts.submits).toBe(0);
    });

    test('3. إرسال النموذج يدوياً يوقف الاستعلام حتى بدون رد من المشرف', async ({ page }) => {
        const counts = await setup(page);
        expect(counts.polls).toBe(1);

        await page.evaluate(() => document.getElementById('form').requestSubmit());
        await expect.poll(() => counts.submits).toBe(1);

        await advance(page, 60000);
        expect(counts.polls).toBe(1);
    });

    test('4. العودة إلى التبويب بعد اكتمال المسار لا تعيد الاستعلام', async ({ page }) => {
        const counts = await setup(page, { statusFor: () => 1 });
        await expect.poll(() => counts.submits).toBe(1);
        const pollsAtFinish = counts.polls;

        await setVisibility(page, 'hidden');
        await setVisibility(page, 'visible');
        await advance(page, 30000);

        expect(counts.polls).toBe(pollsAtFinish);
        expect(counts.submits).toBe(1);
    });

    test('5. مغادرة الصفحة (pagehide) توقف المؤقت وتلغي الطلب الجاري دون احتسابه خطأ اتصال', async ({ page }) => {
        const counts = await setup(page);
        expect(counts.polls).toBe(1);

        await page.evaluate(() => window.dispatchEvent(new PageTransitionEvent('pagehide', { persisted: true })));
        await advance(page, 60000);

        expect(counts.polls).toBe(1);
        await expect(page.locator('#wait-feedback')).toBeHidden();
    });

    test('6. الرجوع للصفحة من ذاكرة المتصفح قبل اكتمال المسار يستأنف الانتظار فوراً', async ({ page }) => {
        const counts = await setup(page);
        await page.evaluate(() => window.dispatchEvent(new PageTransitionEvent('pagehide', { persisted: true })));
        await advance(page, 20000);
        expect(counts.polls).toBe(1);

        await firePageShow(page, true);
        await expect.poll(() => counts.polls).toBe(2);

        await advance(page, 10000);
        expect(counts.polls).toBeGreaterThanOrEqual(3);
    });

    test('7. الرجوع للصفحة من ذاكرة المتصفح بعد اكتمال المسار لا يعيد الاستعلام', async ({ page }) => {
        const counts = await setup(page, { statusFor: () => 1 });
        await expect.poll(() => counts.submits).toBe(1);
        const pollsAtFinish = counts.polls;

        await page.evaluate(() => window.dispatchEvent(new PageTransitionEvent('pagehide', { persisted: true })));
        await firePageShow(page, true);
        await advance(page, 30000);

        expect(counts.polls).toBe(pollsAtFinish);
        expect(counts.submits).toBe(1);
    });

    test('8. الانتقال الفعلي إلى صفحة أخرى لا يترك أي طلب استعلام بعده', async ({ page }) => {
        const counts = await setup(page);
        await advance(page, 10000);
        const pollsBeforeLeave = counts.polls;
        expect(pollsBeforeLeave).toBeGreaterThanOrEqual(2);

        await Promise.all([page.waitForURL('**/elsewhere'), page.locator('#leave').click()]);
        await advance(page, 60000);

        expect(counts.polls).toBe(pollsBeforeLeave);
    });
});
