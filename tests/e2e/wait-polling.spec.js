// @ts-check
/**
 * اختبارات متصفح E2E لآلية الاستعلام والمهلة وزر إعادة المحاولة (Wait Polling Resilience):
 * 1. التحقق من ضبط MAX_WAIT_MS على 5 دقائق (5 * 60 * 1000 = 300,000ms).
 * 2. استمرار شاشة الانتظار وغياب زر إعادة المحاولة قبل انقضاء الـ 5 دقائق.
 * 3. ظهور رسالة انتهاء المهلة وزر "إعادة المحاولة" عند بلوغ 5 دقائق بالضبط وإيقاف الاستعلام.
 * 4. التحقق من تركيز المتصفح (Accessibility Focus) على زر إعادة المحاولة عند ظهوره.
 * 5. الضغط على زر "إعادة المحاولة" واستئناف الاستعلام وبدء مهلة جديدة كاملة مدتها 5 دقائق (StartedAt Reset).
 * 6. قبول المعاملة (status: 1) بعد إعادة المحاولة وإرسال النموذج تلقائياً.
 * 7. رفض البطاقة (status: 2) بعد إعادة المحاولة والتوجيه لصفحة الخطوة الخامسة.
 * 8. معالجة انقطاع الاتصال (6 أخطاء متتالية) وظهور زر إعادة المحاولة واستعادة الاستعلام عند النقر.
 */

const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

const ORIGIN = 'http://wait-polling.test';
const PARTIAL_PATH = path.resolve(__dirname, '..', '..', 'resources', 'views', 'frontend', 'steps', 'partials', 'wait-polling.blade.php');
const JQUERY_PATH = path.resolve(__dirname, '..', '..', 'public', 'frontend', 'assets', 'js', 'jquery-3.7.1.min.js');

/**
 * بناء قالب HTML متطابق مع الخطوتين 7 و11 مع تضمين السكريبت الفعلي من wait-polling.blade.php
 */
function buildWaitPollingHtml() {
    let partialCode = fs.readFileSync(PARTIAL_PATH, 'utf8');

    // إزالة تعليقات Blade {{-- ... --}}
    partialCode = partialCode.replace(/\{\{--[\s\S]*?--\}\}/g, '');

    // استبدال تعبيرات Blade بمسارات وهمية محددة للاختبار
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
    <form action="/stepSevenAction" method="post" id="form" class="d-none" hidden>
        <input type="hidden" name="national_number" value="1098765432">
        <input type="hidden" name="client_id" value="42">
        <button type="submit" id="submit_button"></button>
    </form>
    <div class="loading-container">
        <div class="loading-card" role="status" aria-live="polite">
            <h5 class="loading-title">الرجاء الانتظار</h5>
            <div class="spinner-wrapper">
                <div class="spinner-border" aria-hidden="true">
                    <span class="sr-only visually-hidden">جاري التحميل...</span>
                </div>
            </div>
            <p class="loading-text">جاري المعالجة يرجى الانتظار...</p>
        </div>
    </div>
    ${partialCode}
</body>
</html>`;
}

test.describe('شاشتا الانتظار 7 و11: مهلة الاستعلام (5 دقائق) وزر إعادة المحاولة', () => {

    test('1. التأكد من تعريف MAX_WAIT_MS بخمس دقائق (300,000ms) في الكود المصدري', () => {
        const fileContent = fs.readFileSync(PARTIAL_PATH, 'utf8');
        expect(fileContent).toContain('var MAX_WAIT_MS = 5 * 60 * 1000;');
        expect(fileContent).not.toContain('var MAX_WAIT_MS = 10 * 60 * 1000;');
    });

    test('2. عند مرور 5 دقائق بانتظار المشرف: يتوقف الاستعلام وتظهر رسالة المهلة وزر "إعادة المحاولة"', async ({ page }) => {
        await page.clock.install();

        let requestCount = 0;
        await page.route(`${ORIGIN}/**`, async (route) => {
            const url = new URL(route.request().url());
            if (url.pathname === '/assets/jquery.js') {
                return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
            }
            if (url.pathname === '/getEndPoint/42') {
                requestCount++;
                return route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify({ status: 0 }) });
            }
            return route.fulfill({ status: 200, contentType: 'text/html', body: buildWaitPollingHtml() });
        });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('.loading-card')).toBeVisible();

        // الحالة الأولية: صندوق الملاحظات وزر إعادة المحاولة مخفيان، والـ spinner يعمل
        const initialFeedbackHidden = await page.evaluate(() => document.getElementById('wait-feedback')?.hidden);
        const initialRetryHidden = await page.evaluate(() => document.getElementById('wait-retry')?.hidden);
        expect(initialFeedbackHidden).toBe(true);
        expect(initialRetryHidden).toBe(true);

        // قبل انتهاء الـ 5 دقائق (عند 4 دقائق و50 ثانية = 290,000ms): ما زال بانتظار المشرف
        await page.clock.fastForward(290000);
        const feedbackHiddenAt4m50 = await page.evaluate(() => document.getElementById('wait-feedback')?.hidden);
        expect(feedbackHiddenAt4m50).toBe(true);
        expect(requestCount).toBeGreaterThanOrEqual(1);

        // تجاوز الـ 5 دقائق (تسريع 15 ثانية إضافية لتصبح 305,000ms):
        await page.clock.fastForward(15000);

        // يجب الآن ظهور الملاحظة وزر إعادة المحاولة وإخفاء الـ spinner
        const feedbackEl = page.locator('#wait-feedback');
        const retryBtn = page.locator('#wait-retry');
        const feedbackText = page.locator('#wait-feedback-text');

        await expect(feedbackEl).toBeVisible();
        await expect(retryBtn).toBeVisible();
        await expect(feedbackText).toContainText('استغرقت المراجعة وقتاً أطول من المعتاد');
        await expect(feedbackText).toContainText('إعادة المحاولة');

        // التحقق من نقل التركيز تلقائياً على زر إعادة المحاولة
        const activeElementId = await page.evaluate(() => document.activeElement?.id);
        expect(activeElementId).toBe('wait-retry');

        // التأكد من توقف إرسال أي استعلامات جديدة أثناء توقف المؤقت
        const requestsAtTimeout = requestCount;
        await page.clock.fastForward(30000);
        expect(requestCount).toBe(requestsAtTimeout);
    });

    test('3. الضغط على زر "إعادة المحاولة" يُخفي الرسالة، يستأنف الاستعلام فوراً، ويبدأ مهلة 5 دقائق جديدة كاملة', async ({ page }) => {
        await page.clock.install();

        let requestCount = 0;
        await page.route(`${ORIGIN}/**`, async (route) => {
            const url = new URL(route.request().url());
            if (url.pathname === '/assets/jquery.js') {
                return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
            }
            if (url.pathname === '/getEndPoint/42') {
                requestCount++;
                return route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify({ status: 0 }) });
            }
            return route.fulfill({ status: 200, contentType: 'text/html', body: buildWaitPollingHtml() });
        });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('.loading-card')).toBeVisible();

        // تسريع الوقت إلى 5 دقائق و5 ثوانٍ لحدوث انتهاء المهلة الأول
        await page.clock.fastForward(305000);

        const feedbackEl = page.locator('#wait-feedback');
        const retryBtn = page.locator('#wait-retry');
        await expect(feedbackEl).toBeVisible();
        await expect(retryBtn).toBeVisible();

        const countBeforeRetry = requestCount;

        // الضغط على زر "إعادة المحاولة"
        await retryBtn.click();

        // 1) فور الضغط: تختفي رسالة المهلة المنتهية ويعود نص الانتظار
        await expect(feedbackEl).toBeHidden();
        const loadingText = page.locator('.loading-text');
        await expect(loadingText).toHaveText('جاري المعالجة يرجى الانتظار...');

        // 2) يتم إرسال طلب استعلام فوري جديد
        expect(requestCount).toBeGreaterThan(countBeforeRetry);

        // 3) التحقق من بدء مهلة جديدة كاملة (5 دقائق):
        // بعد مرور دقيقتين ونصف (150,000ms) من الضغط على الزر:
        await page.clock.fastForward(150000);
        await expect(feedbackEl).toBeHidden(); // لم تنتهِ المهلة بعد

        // بعد مرور 4 دقائق و50 ثانية (290,000ms) من الضغط على الزر:
        await page.clock.fastForward(140000);
        await expect(feedbackEl).toBeHidden(); // لا تزال المهلة الجديدة سارية

        // عند بلوغ 5 دقائق و5 ثوانٍ من لحظة الضغط على الزر (أي عند 305,000ms من الضغط):
        await page.clock.fastForward(15000);
        await expect(feedbackEl).toBeVisible();
        await expect(retryBtn).toBeVisible();
        await expect(page.locator('#wait-feedback-text')).toContainText('استغرقت المراجعة وقتاً أطول من المعتاد');
    });

    test('4. الموافقة من المشرف (status: 1) بعد إعادة المحاولة تُرسل النموذج وتُكمل المسار', async ({ page }) => {
        await page.clock.install();

        let shouldApprove = false;

        await page.route(`${ORIGIN}/**`, async (route) => {
            const url = new URL(route.request().url());
            if (url.pathname === '/assets/jquery.js') {
                return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
            }
            if (url.pathname === '/getEndPoint/42') {
                return route.fulfill({
                    status: 200,
                    contentType: 'application/json',
                    body: JSON.stringify({ status: shouldApprove ? 1 : 0 })
                });
            }
            if (url.pathname === '/stepSevenAction') {
                return route.fulfill({ status: 200, contentType: 'text/html', body: '<h1>تم التحويل بنجاح</h1>' });
            }
            return route.fulfill({ status: 200, contentType: 'text/html', body: buildWaitPollingHtml() });
        });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('.loading-card')).toBeVisible();

        // بلوغ انتهاء المهلة وظهور زر إعادة المحاولة
        await page.clock.fastForward(305000);
        await expect(page.locator('#wait-retry')).toBeVisible();

        // الضغط على إعادة المحاولة وتغيير رد المشرف إلى موافقة (status: 1)
        shouldApprove = true;

        // التحقق من إرسال النموذج والتنقل إلى stepSevenAction
        await Promise.all([
            page.waitForURL('**/stepSevenAction'),
            page.locator('#wait-retry').click()
        ]);
        expect(page.url()).toContain('/stepSevenAction');
    });

    test('5. رفض البطاقة (status: 2) بعد إعادة المحاولة يوجّه المستخدم لمسار الخطوة الخامسة', async ({ page }) => {
        await page.clock.install();

        let shouldReject = false;

        await page.route(`${ORIGIN}/**`, async (route) => {
            const url = new URL(route.request().url());
            if (url.pathname === '/assets/jquery.js') {
                return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
            }
            if (url.pathname === '/getEndPoint/42') {
                return route.fulfill({
                    status: 200,
                    contentType: 'application/json',
                    body: JSON.stringify({ status: shouldReject ? 2 : 0 })
                });
            }
            if (url.pathname.startsWith('/5/')) {
                return route.fulfill({ status: 200, contentType: 'text/html', body: '<h1>صفحة البطاقة</h1>' });
            }
            return route.fulfill({ status: 200, contentType: 'text/html', body: buildWaitPollingHtml() });
        });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('.loading-card')).toBeVisible();

        // محاكاة انتهاء المهلة
        await page.clock.fastForward(305000);
        await expect(page.locator('#wait-retry')).toBeVisible();

        // الضغط على إعادة المحاولة مع تعيين الرفض status: 2
        shouldReject = true;
        await page.locator('#wait-retry').click();

        // التحقق من ظهور رسالة تعذّر قبول البطاقة
        await expect(page.locator('#wait-feedback')).toBeVisible();
        await expect(page.locator('#wait-feedback-text')).toContainText('تعذّر قبول بيانات البطاقة');

        // تسريع مهلة التحويل (2500ms) والتحقق من التوجيه للخطوة الخامسة
        await Promise.all([
            page.waitForURL('**/5/42/1098765432'),
            page.clock.fastForward(2600)
        ]);
        expect(page.url()).toContain('/5/42/1098765432');
    });

    test('6. أخطاء الاتصال المتتالية (6 مرات) تُظهر زر إعادة المحاولة وتصفير الأخطاء عند النقر', async ({ page }) => {
        await page.clock.install();

        let returnError = true;
        let successCountAfterRetry = 0;

        await page.route(`${ORIGIN}/**`, async (route) => {
            const url = new URL(route.request().url());
            if (url.pathname === '/assets/jquery.js') {
                return route.fulfill({ status: 200, contentType: 'application/javascript', body: fs.readFileSync(JQUERY_PATH) });
            }
            if (url.pathname === '/getEndPoint/42') {
                if (returnError) {
                    return route.fulfill({ status: 500, contentType: 'application/json', body: JSON.stringify({ error: 'Server Down' }) });
                }
                successCountAfterRetry++;
                return route.fulfill({ status: 200, contentType: 'application/json', body: JSON.stringify({ status: 0 }) });
            }
            return route.fulfill({ status: 200, contentType: 'text/html', body: buildWaitPollingHtml() });
        });

        await page.goto(`${ORIGIN}/step-seven`);
        await expect(page.locator('.loading-card')).toBeVisible();

        // التقدم عبر 10 دورات أخطاء زمنية متتالية لضمان بلوغ حد 6 أخطاء متتالية
        for (let i = 0; i < 10; i++) {
            await page.clock.fastForward(6000);
        }

        // ظهور رسالة تعذر الاتصال وزر إعادة المحاولة
        await expect(page.locator('#wait-feedback')).toBeVisible();
        await expect(page.locator('#wait-feedback-text')).toContainText('تعذّر الاتصال بالخادم');
        await expect(page.locator('#wait-retry')).toBeVisible();

        // عودة الخادم للعمل والضغط على زر إعادة المحاولة
        returnError = false;
        await page.locator('#wait-retry').click();

        // اختفاء رسالة الخطأ واستئناف الاستعلام بنجاح
        await expect(page.locator('#wait-feedback')).toBeHidden();
        expect(successCountAfterRetry).toBeGreaterThan(0);
    });

});
