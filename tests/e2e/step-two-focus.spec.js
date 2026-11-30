// @ts-check
/**
 * نموذج المرحلة الثانية: انتقال التركيز إلى أول حقل غير صالح بعد الإرسال،
 * وعدم تعطيل التنقل بلوحة المفاتيح، ووضوح مؤشر التركيز في التباين العالي.
 *
 * التشغيل:  cd tests/e2e && npm install && npx playwright install chromium && npm test
 * النموذج في fixtures/ مُولَّد من step-two.blade.php، والسكربت المختبَر هو الملف الحقيقي
 * public/frontend/assets/js/step-two-form.js.
 */
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

const ROOT = path.resolve(__dirname, '..', '..');
const ORIGIN = 'http://step-two.test';
const FIXTURE = fs.readFileSync(path.join(__dirname, 'fixtures', 'step-two-form.html'), 'utf8');

/** يقدّم النموذج والسكربت من القرص، ويلتقط الإرسال إلى /submitted. */
async function openForm(page, html = FIXTURE) {
    const submissions = [];
    await page.route(`${ORIGIN}/**`, async (route) => {
        const url = new URL(route.request().url());
        if (url.pathname === '/' || url.pathname === '/step-two') {
            return route.fulfill({ contentType: 'text/html; charset=utf-8', body: html });
        }
        if (url.pathname === '/submitted') {
            submissions.push(route.request().postData() || '');
            return route.fulfill({ contentType: 'text/html; charset=utf-8', body: '<p id="done">ok</p>' });
        }
        const file = path.join(ROOT, url.pathname);
        if (file.startsWith(ROOT) && fs.existsSync(file)) {
            return route.fulfill({ path: file, contentType: 'application/javascript' });
        }
        return route.fulfill({ status: 404, body: '' });
    });
    await page.goto(`${ORIGIN}/step-two`);
    return submissions;
}

const focusedId = (page) => page.evaluate(() => document.activeElement && document.activeElement.id);

async function acceptAndSubmit(page) {
    await page.check('#accept_conditions');
    await page.click('#submit_button');
}

test.describe('المرحلة الثانية: التركيز بعد الإرسال', () => {
    test('الإرسال الفارغ ينقل التركيز إلى الهاتف ويربط الخطأ به', async ({ page }) => {
        const submissions = await openForm(page);
        await acceptAndSubmit(page);

        expect(await focusedId(page)).toBe('phone');
        const phone = page.locator('#phone');
        await expect(phone).toHaveAttribute('aria-invalid', 'true');
        await expect(phone).toHaveAttribute('aria-describedby', /(^|\s)phone_error(\s|$)/);
        await expect(page.locator('#phone_error')).toBeVisible();
        await expect(page.locator('#phone_error')).toHaveText('يرجى إدخال رقم الهاتف');
        await expect(page.locator('#estimated_car_value')).toHaveAttribute('aria-invalid', 'true');
        expect(submissions).toHaveLength(0);
    });

    test('ينتقل التركيز إلى أول حقل غير صالح حسب ترتيب النموذج', async ({ page }) => {
        await openForm(page);
        await page.fill('#phone', '0512345678');
        await acceptAndSubmit(page);

        expect(await focusedId(page)).toBe('estimated_car_value');
        await expect(page.locator('#phone')).toHaveAttribute('aria-invalid', 'false');
        await expect(page.locator('#phone_error')).toBeHidden();
    });

    test('تصحيح الحقل يزيل الخطأ ويعيد aria-invalid إلى false', async ({ page }) => {
        await openForm(page);
        await acceptAndSubmit(page);
        await page.locator('#phone').pressSequentially('0512345678');

        await expect(page.locator('#phone')).toHaveAttribute('aria-invalid', 'false');
        await expect(page.locator('#phone_error')).toBeHidden();
    });

    test('النموذج الصالح يُرسل كما هو', async ({ page }) => {
        const submissions = await openForm(page);
        await page.fill('#phone', '0512345678');
        await page.fill('#car_type', 'تويوتا كامري');
        await page.fill('#estimated_car_value', '85000');
        await page.fill('#car_made_at', '2022');
        await acceptAndSubmit(page);

        await expect(page.locator('#done')).toBeVisible();
        expect(submissions).toHaveLength(1);
        expect(submissions[0]).toContain('phone=0512345678');
        expect(submissions[0]).toContain('estimated_car_value=85000');
        expect(submissions[0]).toContain('insurance_type=1');
    });

    test('العودة بأخطاء من الخادم تنقل التركيز إلى أول حقل عليه خطأ', async ({ page }) => {
        const html = FIXTURE
            .replace(/(id="car_made_at"[\s\S]*?aria-invalid=")false"/, '$1true"')
            .replace(/(id="car_made_at_error" class="field-error) d-none"/, '$1"');
        await openForm(page, html);

        expect(await focusedId(page)).toBe('car_made_at');
        await page.keyboard.type('2023');
        await expect(page.locator('#car_made_at')).toHaveAttribute('aria-invalid', 'false');
    });
});

test.describe('المرحلة الثانية: لوحة المفاتيح', () => {
    test('إكمال النموذج بلوحة المفاتيح فقط: Space للموافقة وEnter للإرسال', async ({ page }) => {
        await openForm(page);
        await page.focus('#accept_conditions');
        await page.keyboard.press('Space');
        await expect(page.locator('#submit_button')).toBeEnabled();
        await expect(page.locator('#submit_button')).toHaveAttribute('aria-disabled', 'false');

        await page.keyboard.press('Tab');
        expect(await focusedId(page)).toBe('submit_button');
        await page.keyboard.press('Enter');
        expect(await focusedId(page)).toBe('phone');
    });

    test('Tab وShift+Tab يعملان بعد نقل التركيز إلى الحقل غير الصالح', async ({ page }) => {
        await openForm(page);
        await acceptAndSubmit(page);
        expect(await focusedId(page)).toBe('phone');

        await page.keyboard.press('Tab');
        expect(await focusedId(page)).toBe('car_type');
        await page.keyboard.press('Shift+Tab');
        expect(await focusedId(page)).toBe('phone');
    });

    test('Enter داخل حقل الهاتف يرسل النموذج ولا يُمنع بفلتر الأرقام', async ({ page }) => {
        await openForm(page);
        await page.check('#accept_conditions');
        await page.focus('#phone');
        await page.keyboard.type('05123');
        await page.keyboard.press('Enter');

        expect(await focusedId(page)).toBe('phone');
        await expect(page.locator('#phone_error')).toHaveText(/10 أرقام/);
    });

    test('فلاتر الأرقام لا تمنع الاختصارات ومفاتيح التنقل', async ({ page }) => {
        await openForm(page);
        await page.focus('#phone');
        await page.keyboard.type('05ab12');
        await expect(page.locator('#phone')).toHaveValue('0512');
        await page.keyboard.press('Home');
        await page.keyboard.press('ControlOrMeta+a');
        await page.keyboard.press('Backspace');
        await expect(page.locator('#phone')).toHaveValue('');
    });

    test('أزرار الاختيار تتنقل بالأسهم داخل مجموعة مكان الإصلاح', async ({ page }) => {
        await openForm(page);
        await page.focus('#flexRadioDefault2');
        await page.keyboard.press('ArrowRight');
        await expect(page.locator('#flexRadioDefault1')).toBeChecked();
    });
});

test.describe('المرحلة الثانية: مؤشر التركيز في التباين العالي', () => {
    const outlineOf = (page, selector) => page.$eval(selector, (el) => {
        const cs = getComputedStyle(el);
        return { style: cs.outlineStyle, width: parseFloat(cs.outlineWidth) };
    });

    test('forced-colors: مؤشر تركيز outline واضح على الحقول والمربعات', async ({ page }) => {
        await page.emulateMedia({ forcedColors: 'active' });
        await openForm(page);

        await page.focus('#phone');
        let o = await outlineOf(page, '#phone');
        expect(o.style).toBe('solid');
        expect(o.width).toBeGreaterThanOrEqual(3);

        await page.focus('#accept_conditions');
        await page.keyboard.press('Space');
        await page.keyboard.press('Tab');
        o = await outlineOf(page, '#submit_button');
        expect(o.style).toBe('solid');
        expect(o.width).toBeGreaterThanOrEqual(3);
    });

    test('forced-colors: الحقل غير الصالح يتميّز بإطار متقطع لا باللون وحده', async ({ page }) => {
        await page.emulateMedia({ forcedColors: 'active' });
        await openForm(page);
        await acceptAndSubmit(page);
        const border = await page.$eval('#phone', (el) => getComputedStyle(el).borderTopStyle);
        expect(border).toBe('dashed');
    });

    test('prefers-contrast: more يزيد سماكة مؤشر التركيز', async ({ page }) => {
        await page.emulateMedia({ contrast: 'more' });
        await openForm(page);
        await page.focus('#car_type');
        const o = await outlineOf(page, '#car_type');
        expect(o.style).toBe('solid');
        expect(o.width).toBeGreaterThanOrEqual(4);
    });
});
