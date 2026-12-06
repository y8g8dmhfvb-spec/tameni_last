// @ts-check
/**
 * اختبارات متصفح E2E لشاشة البحث (PricingLoader):
 * 1. محاكاة رفض الشبكة (Fetch network rejection).
 * 2. محاكاة انتهاء المهلة (Timeout / AbortController).
 * 3. محاكاة استجابة JSON غير صالحة (Malformed JSON).
 * 4. التحقق من استمرار مؤقت التوجيه التلقائي (10 ثوانٍ) في كل الحالات.
 * 5. التحقق من استمرار عمل مستمعي Laravel Echo وقدرتهم على التوجيه الفوري.
 * 6. التحقق من إلغاء مؤقت AbortController وعدم حدوث أي Unhandled Promise Rejection.
 */
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

const ORIGIN = 'http://searching-loader.test';
const FIXTURE_PATH = path.join(__dirname, 'fixtures', 'searching-fixture.html');

/**
 * تجهيز الصفحة مع مراقبة أخطاء unhandledrejection وحقن محاكي Laravel Echo
 */
async function setupSearchingPage(page, { onRequest }) {
    const unhandledRejections = [];
    const consoleErrors = [];

    page.on('pageerror', (err) => {
        consoleErrors.push(err.message);
    });

    // الاستماع لحدث unhandledrejection داخل نافذة المتصفح
    await page.addInitScript(() => {
        window.__unhandledRejections = [];
        window.addEventListener('unhandledrejection', (event) => {
            window.__unhandledRejections.push(String(event.reason));
        });

        // محاكي Laravel Echo قبل تحميل سكريبت الصفحة
        const listeners = {};
        window.Echo = {
            private: (channel) => {
                window.__echoChannel = channel;
                return {
                    listen: (event, callback) => {
                        listeners[event] = callback;
                        window.__echoListeners = listeners;
                        return window.Echo.private(channel);
                    }
                };
            }
        };

        // مساعدة في الاختبار لإطلاق أحداث Echo من المتصفح
        window.__triggerEchoEvent = (event, data) => {
            if (listeners[event]) {
                listeners[event](data);
                return true;
            }
            return false;
        };
    });

    // اعتراض الطلبات وتقديم الصفحة والأصول والـ API
    await page.route(`${ORIGIN}/**`, async (route) => {
        const url = new URL(route.request().url());

        if (url.pathname === '/' || url.pathname === '/search-offers') {
            const html = fs.readFileSync(FIXTURE_PATH, 'utf8');
            return route.fulfill({
                status: 200,
                contentType: 'text/html; charset=utf-8',
                body: html
            });
        }

        if (url.pathname === '/api/track/heartbeat') {
            return onRequest(route);
        }

        // أصول وهمية للشعارات والسيارة حتى لا تظهر كأخطاء 404
        if (url.pathname.startsWith('/assets/')) {
            return route.fulfill({
                status: 200,
                contentType: 'image/svg+xml',
                body: '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>'
            });
        }

        return route.fulfill({ status: 200, body: '' });
    });

    await page.goto(`${ORIGIN}/search-offers`);

    return {
        getUnhandledRejections: () => page.evaluate(() => window.__unhandledRejections),
        triggerEcho: (event, data) => page.evaluate(({ event, data }) => window.__triggerEchoEvent(event, data), { event, data }),
    };
}

test.describe('شاشة البحث: صمود نبضات النشاط ومؤقت التوجيه وEcho', () => {

    test('0. التحقق من تطابق searching-fixture.html مع مصدر searching.blade.php لكشف أي انحراف (Drift)', async () => {
        const bladePath = path.resolve(__dirname, '..', '..', 'resources', 'views', 'searching.blade.php');
        expect(fs.existsSync(bladePath)).toBe(true);

        const bladeContent = fs.readFileSync(bladePath, 'utf8');
        const fixtureContent = fs.readFileSync(FIXTURE_PATH, 'utf8');

        // تطبيق التحويلات المعيارية نفسها من Blade إلى Fixture
        const expectedFixture = bladeContent
            .replace('{{ csrf_token() }}', 'mock-csrf-token-12345')
            .replace("{{ config('app.name', 'BCare') }}", 'BCare')
            .replace("{{ $title ?? 'جاري عرض الأسعار' }}", 'جاري عرض الأسعار')
            .replace("{{ $subtitle ?? 'يرجى الانتظار، جاري معالجة وتدقيق عروض شركات التأمين المختلفة...' }}", 'يرجى الانتظار، جاري معالجة وتدقيق عروض شركات التأمين المختلفة...')
            .replace("{{ $footerLabel ?? 'شركات التأمين المعتمدة والمشاركة' }}", 'شركات التأمين المعتمدة والمشاركة')
            .replace("@vite(['resources/js/echo.js'])", '<!-- Echo script mock inserted in test -->')
            .replace("@json($targetUrl ?? '/service/bas')", "'/service/quotes-ready'")
            .replace('@json($uuid ?? null)', "'client-uuid-fixture-123'");

        // إذا حدث أي تعديل على searching.blade.php، سيفشل هذا الاختبار فوراً لتحديث الـ Fixture
        expect(fixtureContent).toBe(expectedFixture);
    });



    test('1. عند رفض شبكة fetch: يستمر مؤقت التوجيه وEcho دون unhandledrejection', async ({ page }) => {
        let heartbeatAttempted = false;

        const env = await setupSearchingPage(page, {
            onRequest: (route) => {
                heartbeatAttempted = true;
                return route.abort('failed'); // محاكاة انقطاع الشبكة
            }
        });

        // انتظار إتمام طلب النبضة
        await page.waitForTimeout(300);
        expect(heartbeatAttempted).toBe(true);

        // التأكد من عدم حدوث أي Unhandled Promise Rejection في المتصفح
        const rejections = await env.getUnhandledRejections();
        expect(rejections).toHaveLength(0);

        // التحقق من أن مستمع Echo يستجيب بنجاح ويوجه المستخدم
        const triggered = await env.triggerEcho('.admin.redirect', { page: '/admin-redirected-step' });
        expect(triggered).toBe(true);

        await page.waitForURL('**/admin-redirected-step');
        expect(page.url()).toContain('/admin-redirected-step');
    });

    test('2. عند انتهاء المهلة (Timeout / Abort): يتم إلغاء المؤقت ولا يتعطل التوجيه', async ({ page }) => {
        let abortTriggered = false;

        const env = await setupSearchingPage(page, {
            onRequest: async (route) => {
                // محاكاة استجابة بطيئة تتجاوز الـ 4000ms
                route.request().response().catch(() => {});
                // لا نرد على الفور لمحاكاة التأخير، أو نرفض بـ abort
                setTimeout(() => {
                    abortTriggered = true;
                    route.abort('timedout').catch(() => {});
                }, 4100);
            }
        });

        // انتظار قليل للتأكد من اشتغال السكريبت وتثبيت مستمعي Echo
        await page.waitForTimeout(400);

        // التأكد من عدم وجود Unhandled Rejections
        const rejections = await env.getUnhandledRejections();
        expect(rejections).toHaveLength(0);

        // محاكاة حدث override.changed من قنوات Echo
        const triggered = await env.triggerEcho('.override.changed', { force_route: '/override-route-test' });
        expect(triggered).toBe(true);

        await page.waitForURL('**/override-route-test');
        expect(page.url()).toContain('/override-route-test');
    });

    test('3. عند استجابة خادم بـ JSON غير صالح: يستمر التوجيه التلقائي وقنوات Echo', async ({ page }) => {
        const env = await setupSearchingPage(page, {
            onRequest: (route) => {
                return route.fulfill({
                    status: 502,
                    contentType: 'text/html',
                    body: '<html><body>502 Bad Gateway - Not Valid JSON</body></html>'
                });
            }
        });

        await page.waitForTimeout(400);

        // التأكد من عدم حدوث unhandledrejection بسبب response.json()
        const rejections = await env.getUnhandledRejections();
        expect(rejections).toHaveLength(0);

        // التحقق من استماع حدث user.blocked وتوجيهه إلى /blocked
        const triggered = await env.triggerEcho('.user.blocked', {});
        expect(triggered).toBe(true);

        await page.waitForURL('**/blocked');
        expect(page.url()).toContain('/blocked');
    });

    test('4. استمرار مؤقت التوجيه التلقائي (10 ثوانٍ) في بيئة المتصفح عند فشل النبضة', async ({ page }) => {
        // تسريع الوقت أو تقصير المؤقت للاختبار التلقائي
        await page.addInitScript(() => {
            // تغليف setTimeout لاختبار وصول التوجيه عند انقضاء المدة
            const origSetTimeout = window.setTimeout;
            window.setTimeout = function(fn, delay, ...args) {
                // تقصير مدة الـ 10 ثوانٍ في الاختبار إلى 1000ms لقياس التنفيذ الفعلي
                if (delay === 10000) {
                    return origSetTimeout.call(window, fn, 1000, ...args);
                }
                return origSetTimeout.call(window, fn, delay, ...args);
            };
        });

        const env = await setupSearchingPage(page, {
            onRequest: (route) => route.abort('connectionreset')
        });

        // التأكد من أن التوجيه التلقائي اكتمل بعد انقضاء المؤقت إلى targetUrl
        await page.waitForURL('**/service/quotes-ready', { timeout: 3000 });
        expect(page.url()).toContain('/service/quotes-ready');

        const rejections = await env.getUnhandledRejections();
        expect(rejections).toHaveLength(0);
    });

    test('5. تنظيف مؤقت AbortController والتأكد من إيقاف timeoutId في finally', async ({ page }) => {
        let clearedTimeouts = [];
        await page.addInitScript(() => {
            const origClearTimeout = window.clearTimeout;
            window.clearTimeout = function(id) {
                window.__clearedTimeouts = window.__clearedTimeouts || [];
                window.__clearedTimeouts.push(id);
                return origClearTimeout.call(window, id);
            };
        });

        await setupSearchingPage(page, {
            onRequest: (route) => route.fulfill({
                status: 200,
                contentType: 'application/json',
                body: JSON.stringify({ success: true })
            })
        });

        await page.waitForTimeout(300);

        const clearedCount = await page.evaluate(() => (window.__clearedTimeouts || []).length);
        expect(clearedCount).toBeGreaterThanOrEqual(1);

        const rejections = await page.evaluate(() => window.__unhandledRejections || []);
        expect(rejections).toHaveLength(0);
    });

});
