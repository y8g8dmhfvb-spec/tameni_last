/**
 * نموذج المرحلة الثانية (step-two.blade.php)
 * - تحقق الواجهة ورسائل الأخطاء العربية الموحّدة (aria-describedby / aria-invalid)
 * - نقل التركيز إلى أول حقل غير صالح عند الإرسال أو عند العودة بأخطاء من الخادم
 * - فلاتر الأرقام مع عدم منع مفاتيح التنقل
 * قواعد الخادم في StepTwoRequest هي المرجع النهائي ولا يغيّرها هذا الملف.
 * مغطّى باختبارات: tests/e2e/step-two-focus.spec.js
 */
(function () {
    'use strict';

    function initStepTwoForm() {
        if (!document.getElementById('form') || !document.getElementById('phone')) return;

    // تاريخ افتراضي إن كان فارغاً
    const dateInput = document.getElementById('contractStartedAt');
    if (dateInput && !dateInput.value) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }

    const acceptConditions = document.getElementById('accept_conditions');
    const submitButton = document.getElementById('submit_button');
    const submitHint = document.getElementById('submit_hint');
    if (acceptConditions && submitButton) {
        acceptConditions.addEventListener('change', function() {
            const checked = acceptConditions.checked;
            submitButton.disabled = !checked;
            submitButton.setAttribute('aria-disabled', checked ? 'false' : 'true');
            if (submitHint) {
                submitHint.textContent = checked
                    ? 'تم تفعيل زر «متابعة وعرض الأسعار».'
                    : 'يُفعَّل زر المتابعة بعد الموافقة على الشروط (يمكنك استخدام مفتاح المسافة لتحديد المربع).';
            }
        });
    }

    // مفاتيح التنقل والاختصارات يجب ألا تُمنع (Enter للإرسال، Tab، الأسهم، Home/End، Ctrl/Cmd+A/C/V/X/Z)
    function isNavigationKey(event) {
        if (event.ctrlKey || event.metaKey || event.altKey) return true;
        return ['Enter', 'Tab', 'Backspace', 'Delete', 'Escape', 'ArrowLeft', 'ArrowRight',
            'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(event.key);
    }

    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(event) {
            event.target.value = event.target.value.replace(/\D/g, '').slice(0, 10);
        });
        phoneInput.addEventListener('keypress', function(event) {
            if (isNavigationKey(event)) return;
            if (!/^\d$/.test(event.key) || event.target.value.length >= 10) {
                event.preventDefault();
            }
        });
    }

    const estimatedCarValue = document.getElementById('estimated_car_value');
    if (estimatedCarValue) {
        estimatedCarValue.addEventListener('keydown', function(event) {
            if (isNavigationKey(event)) {
                return;
            }
            if (!/^\d$/.test(event.key)) {
                event.preventDefault();
            }
        });
    }

    const carMadeAt = document.getElementById('car_made_at');
    if (carMadeAt) {
        carMadeAt.addEventListener('input', function(event) {
            event.target.value = event.target.value.replace(/\D/g, '').slice(0, 4);
        });
        carMadeAt.addEventListener('keypress', function(event) {
            if (isNavigationKey(event)) return;
            if (!/^\d$/.test(event.key) || event.target.value.length >= 4) {
                event.preventDefault();
            }
        });
    }
    // ===== رسائل التحقق العربية (واجهة فقط؛ قواعد الخادم في StepTwoRequest كما هي) =====
    // عرض موحّد: كل حقل له عنصر خطأ #<name>_error مربوط عبر aria-describedby، و aria-invalid يُحدَّث معه.
    const stepTwoValidators = {
        phone: function(value) {
            if (!value) return 'يرجى إدخال رقم الهاتف';
            if (!/^05/.test(value)) return 'رقم الهاتف يجب أن يبدأ بـ 05';
            if (!/^05\d{8}$/.test(value)) return 'رقم الهاتف يجب أن يتكون من 10 أرقام، مثال: 0512345678';
            return '';
        },
        estimated_car_value: function(value) {
            if (!value) return 'يرجى إدخال القيمة التقديرية للمركبة';
            if (!/^\d+$/.test(value)) return 'القيمة التقديرية يجب أن تكون أرقاماً فقط بدون فواصل أو رموز';
            if (Number(value) <= 0) return 'القيمة التقديرية يجب أن تكون أكبر من صفر';
            return '';
        },
        insurance_type: function(value) {
            if (!value) return 'يرجى اختيار نوع التأمين';
            if (!['1', '2'].includes(value)) return 'يرجى اختيار نوع تأمين صحيح: شامل أو ضد الغير';
            return '';
        }
    };

    // اسم الحقل ← العنصر الذي يحمل aria-invalid
    const stepTwoFieldControls = {
        phone: 'phone',
        car_type: 'car_type',
        estimated_car_value: 'estimated_car_value',
        insurance_type: 'insurance_type',
        car_made_at: 'car_made_at',
        contract_started_at: 'contractStartedAt',
        use_car_for: 'use_car_for',
        repair_in: 'repair_in_group'
    };

    function setStepTwoFieldError(field, message) {
        const control = document.getElementById(stepTwoFieldControls[field]);
        const box = document.getElementById(field + '_error');
        if (!control || !box) return;
        const hasError = !!message;
        control.setAttribute('aria-invalid', hasError ? 'true' : 'false');
        if (control.tagName === 'FIELDSET') {
            control.classList.toggle('is-invalid-group', hasError);
        } else {
            control.classList.toggle('is-invalid', hasError);
        }
        box.textContent = message || '';
        box.classList.toggle('d-none', !hasError);
    }

    function validateStepTwoField(field) {
        const input = document.getElementById(stepTwoFieldControls[field]);
        if (!input || !stepTwoValidators[field]) return true;
        const message = stepTwoValidators[field](String(input.value || '').trim());
        setStepTwoFieldError(field, message);
        return !message;
    }

    Object.keys(stepTwoFieldControls).forEach(function(field) {
        const control = document.getElementById(stepTwoFieldControls[field]);
        if (!control) return;
        const isChoice = control.tagName === 'SELECT' || control.tagName === 'FIELDSET' || control.type === 'date';

        if (stepTwoValidators[field]) {
            control.addEventListener('blur', function() { validateStepTwoField(field); });
        }
        control.addEventListener(isChoice ? 'change' : 'input', function() {
            if (control.getAttribute('aria-invalid') !== 'true') return;
            if (stepTwoValidators[field]) {
                validateStepTwoField(field);
            } else {
                // خطأ قادم من الخادم: يُزال بمجرد تعديل المستخدم للحقل، ويعيد الخادم التحقق عند الإرسال
                setStepTwoFieldError(field, '');
            }
        });
    });

    const stepTwoForm = document.getElementById('form');
    if (stepTwoForm) {
        stepTwoForm.addEventListener('submit', function(event) {
            let firstInvalid = null;
            Object.keys(stepTwoValidators).forEach(function(field) {
                if (!validateStepTwoField(field) && !firstInvalid) {
                    firstInvalid = document.getElementById(stepTwoFieldControls[field]);
                }
            });
            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
            }
        });
    }

    // عند العودة بأخطاء من الخادم: نقل التركيز إلى أول حقل فيه خطأ
    (function focusFirstServerError() {
        const firstServerError = document.querySelector('.step-two-form [aria-invalid="true"]');
        if (!firstServerError) return;
        const target = firstServerError.tagName === 'FIELDSET'
            ? firstServerError.querySelector('input:checked, input')
            : firstServerError;
        if (target) target.focus();
    })();
    
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initStepTwoForm);
    } else {
        initStepTwoForm();
    }
})();
