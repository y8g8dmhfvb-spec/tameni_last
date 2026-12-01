(function () {
    'use strict';

    const page = document.getElementById('quotes-page');
    const list = document.getElementById('providers-list');

    if (!page || !list) {
        return;
    }

    const cards = Array.from(list.querySelectorAll('.offer-card'));
    const budgetInput = document.getElementById('budget-filter');
    const sortSelect = document.getElementById('sort-offers');
    const count = document.getElementById('visible-offer-count');
    const budgetEmpty = document.getElementById('budget-empty');
    const error = document.getElementById('quotes-error');
    const comparisonPanel = document.getElementById('comparison-panel');
    const comparisonRows = document.getElementById('comparison-rows');
    const vatRate = Number(page.dataset.vatRate);
    const selectedForComparison = new Set();
    const currencyFormatter = new Intl.NumberFormat('ar-SA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    function formatPrice(value) {
        return currencyFormatter.format(value) + ' ﷼';
    }

    function showError(message) {
        error.textContent = message;
        error.hidden = false;
    }

    function clearError() {
        error.textContent = '';
        error.hidden = true;
    }

    function filterOffers() {
        const rawBudget = budgetInput.value.trim();
        const budget = rawBudget === '' ? null : Number(rawBudget);
        let visibleCount = 0;

        cards.forEach(function (card) {
            const withinBudget = budget === null || Number(card.dataset.total) <= budget;
            card.hidden = !withinBudget;
            if (withinBudget) {
                visibleCount += 1;
            }
        });

        count.textContent = String(visibleCount);
        budgetEmpty.hidden = cards.length === 0 || visibleCount !== 0;
    }

    function sortOffers() {
        const direction = sortSelect.value === 'desc' ? -1 : 1;
        cards.sort(function (left, right) {
            return (Number(left.dataset.total) - Number(right.dataset.total)) * direction;
        });
        cards.forEach(function (card) {
            list.appendChild(card);
        });

        const cheapest = cards.reduce(function (current, card) {
            return !current || Number(card.dataset.total) < Number(current.dataset.total) ? card : current;
        }, null);
        cards.forEach(function (card) {
            card.classList.toggle('is-cheapest', card === cheapest);
        });
    }

    function updateAddonTotal(card) {
        const basePrice = Number(card.dataset.price);
        const addonPrice = Array.from(card.querySelectorAll('.addon-choice:checked'))
            .reduce(function (sum, input) {
                return sum + Number(input.dataset.price);
            }, 0);
        const subtotal = basePrice + addonPrice;
        const total = subtotal + Math.round(subtotal * vatRate * 100) / 100;
        const output = card.querySelector('.addons-total-value');

        if (output) {
            output.textContent = formatPrice(total);
        }
    }

    function updateComparison() {
        comparisonRows.replaceChildren();

        selectedForComparison.forEach(function (serviceId) {
            const card = cards.find(function (item) {
                return item.dataset.serviceId === serviceId;
            });
            if (!card) {
                return;
            }

            const basePrice = Number(card.dataset.price);
            const vatAmount = Math.round(basePrice * vatRate * 100) / 100;
            const values = [
                card.querySelector('.offer-name').textContent.trim(),
                formatPrice(basePrice),
                formatPrice(vatAmount),
                formatPrice(Number(card.dataset.total)),
                Array.from(card.querySelectorAll('.feature-list strong'))
                    .map(function (feature) { return feature.textContent.trim(); })
                    .join('، ') || 'لا توجد مزايا مسجلة'
            ];
            const row = document.createElement('tr');

            values.forEach(function (value) {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });
            comparisonRows.appendChild(row);
        });

        comparisonPanel.hidden = selectedForComparison.size === 0;
        cards.forEach(function (card) {
            const checkbox = card.querySelector('.compare-offer');
            checkbox.disabled = selectedForComparison.size >= 3 && !checkbox.checked;
        });
    }

    function submitSelection(button) {
        const card = button.closest('.offer-card');
        const form = document.getElementById('choose_service_form');

        if (!card || !form || form.dataset.submitting === 'true') {
            return;
        }

        clearError();
        form.dataset.submitting = 'true';
        document.getElementById('service_id').value = card.dataset.serviceId;
        form.querySelectorAll('.addon-hidden-input').forEach(function (input) {
            input.remove();
        });

        card.querySelectorAll('.addon-choice:checked').forEach(function (checkbox) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'addon_ids[]';
            input.value = checkbox.value;
            input.className = 'addon-hidden-input';
            form.appendChild(input);
        });

        document.querySelectorAll('.choose-offer').forEach(function (offerButton) {
            offerButton.disabled = true;
        });
        button.textContent = 'جارٍ المتابعة...';
        form.submit();
    }

    list.addEventListener('change', function (event) {
        const card = event.target.closest('.offer-card');
        if (!card) {
            return;
        }

        if (event.target.matches('.addon-choice')) {
            updateAddonTotal(card);
        }

        if (event.target.matches('.compare-offer')) {
            const serviceId = card.dataset.serviceId;
            if (event.target.checked && selectedForComparison.size >= 3) {
                event.target.checked = false;
                showError('يمكنك اختيار ثلاثة عروض فقط للمقارنة.');
                return;
            }

            if (event.target.checked) {
                selectedForComparison.add(serviceId);
            } else {
                selectedForComparison.delete(serviceId);
            }
            clearError();
            updateComparison();
        }
    });

    list.addEventListener('click', function (event) {
        const button = event.target.closest('.choose-offer');
        if (button) {
            submitSelection(button);
        }
    });

    budgetInput.addEventListener('input', filterOffers);
    sortSelect.addEventListener('change', sortOffers);
    document.getElementById('clear-comparison').addEventListener('click', function () {
        selectedForComparison.clear();
        cards.forEach(function (card) {
            card.querySelector('.compare-offer').checked = false;
        });
        clearError();
        updateComparison();
    });

    sortOffers();
    filterOffers();
    cards.forEach(updateAddonTotal);
})();
