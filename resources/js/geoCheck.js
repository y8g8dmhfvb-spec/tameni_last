const root = document.querySelector('[data-geo-check]');

if (root) {
    const statusRegion = document.getElementById('geo-status');
    const title = document.getElementById('geo-title');
    const message = document.getElementById('geo-message');
    const spinner = document.getElementById('geo-spinner');
    const retryButton = document.getElementById('geo-retry');
    let checking = false;

    const showState = (state, details = {}) => {
        root.dataset.state = state;
        statusRegion.setAttribute('aria-busy', state === 'checking' ? 'true' : 'false');
        spinner.hidden = state !== 'checking';
        retryButton.hidden = state === 'checking';

        if (state === 'outside') {
            title.textContent = 'الخدمة متاحة داخل السعودية فقط';
            message.textContent = details.message || 'تعذر فتح صفحات العملاء لأن موقع الاتصال خارج نطاق الخدمة.';
            return;
        }

        if (state === 'unavailable') {
            title.textContent = 'تعذر التحقق من الموقع';
            message.textContent = details.message || 'تعذر تحديد موقع اتصالك حاليًا. تحقق من اتصالك ثم أعد المحاولة.';
            return;
        }

        title.textContent = 'جارٍ التحقق من الموقع';
        message.textContent = 'يرجى الانتظار لحظات حتى نتحقق من توفر الخدمة في منطقتك.';
    };

    const checkAvailability = async () => {
        if (checking) {
            return;
        }

        checking = true;
        showState('checking');

        const controller = new AbortController();
        const timeoutId = window.setTimeout(() => controller.abort(), 7000);
        const endpoint = new URL(root.dataset.checkUrl, window.location.origin);
        endpoint.searchParams.set('to', root.dataset.returnUrl || '/');

        try {
            const response = await fetch(endpoint, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller.signal,
            });
            const result = await response.json();

            if (result.status === 'available'
                && typeof result.redirectUrl === 'string'
                && result.redirectUrl.startsWith('/')
                && !result.redirectUrl.startsWith('//')) {
                window.location.replace(result.redirectUrl);
                return;
            }

            if (result.status === 'outside') {
                showState('outside', result);
            } else {
                showState('unavailable', result);
            }
        } catch {
            showState('unavailable');
        } finally {
            window.clearTimeout(timeoutId);
            checking = false;
        }
    };

    retryButton.addEventListener('click', checkAvailability);

    if (root.dataset.state === 'checking') {
        checkAvailability();
    }
}
