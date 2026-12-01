@props([
    'name' => 'car_plate',
    'required' => false,
    'plateNumberAr' => old('plate_number_ar', ''),
    'plateTextAr' => old('plate_text_ar', ''),
    'plateNumberEn' => old('plate_number_en', ''),
    'plateTextEn' => old('plate_text_en', ''),
    'label' => 'رقم لوحة السيارة',
    'error' => null
])

<div class="bcare-car-plate-wrapper mb-4">
    @if($label)
        <label class="form-label fw-bold text-bolder-gray mb-3">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="bcare-car-plate-container" dir="rtl">
        <!-- رقم اللوحة بالعربي -->
        <div class="plate-section">
            <input
                type="text"
                name="{{ $name }}_number_ar"
                id="{{ $name }}_number_ar"
                class="plate-input plate-number-ar"
                placeholder="١٢٣٤"
                value="{{ $plateNumberAr }}"
                maxlength="4"
                pattern="[٠-٩]{1,4}"
                {{ $required ? 'required' : '' }}
                data-plate-part="number-ar"
            >
            <span class="plate-label">أرقام</span>
        </div>

        <!-- النص بالعربي -->
        <div class="plate-section">
            <input
                type="text"
                name="{{ $name }}_text_ar"
                id="{{ $name }}_text_ar"
                class="plate-input plate-text-ar"
                placeholder="أ ب ج"
                value="{{ $plateTextAr }}"
                maxlength="5"
                pattern="[أ-ي\s]{1,5}"
                {{ $required ? 'required' : '' }}
                data-plate-part="text-ar"
            >
            <span class="plate-label">أحرف</span>
        </div>
    </div>

    @if($error || $errors->has($name . '_number_ar') || $errors->has($name . '_text_ar'))
        <div class="invalid-feedback d-block mt-2">
            {{ $error ?? $errors->first($name . '_number_ar') ?? $errors->first($name . '_text_ar') }}
        </div>
    @endif

    <small class="form-text text-muted d-block mt-2">
        <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
            <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
        </svg>
        مثال: ١٢٣٤ - أ ب ج
    </small>
</div>

<style>
.bcare-car-plate-wrapper {
    position: relative;
}

.bcare-car-plate-container {
    display: flex;
    gap: 12px;
    align-items: stretch;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px 15px;
    border-radius: 12px;
    border: 2px solid #dee2e6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    max-width: 400px;
    margin: 0 auto;
}

.plate-section {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    max-width: 180px;
}

.plate-input {
    width: 100%;
    padding: 14px 10px;
    border: 2px solid #146394;
    border-radius: 8px;
    font-size: 1.4rem;
    font-weight: 700;
    text-align: center;
    background: white;
    transition: all 0.3s ease;
    font-family: 'Noto Sans Arabic', 'Cairo', sans-serif;
}

.plate-input:focus {
    outline: none;
    border-color: #0f4570;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.15);
    transform: translateY(-2px);
}

.plate-input.is-invalid {
    border-color: #dc3545;
}

.plate-label {
    font-size: 0.75rem;
    color: #6c757d;
    text-align: center;
    font-weight: 600;
    text-transform: uppercase;
}

@media (max-width: 576px) {
    .bcare-car-plate-container {
        gap: 8px;
        padding: 15px 10px;
    }

    .plate-section {
        max-width: none;
    }

    .plate-input {
        font-size: 1.1rem;
        padding: 12px 8px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const plateInputs = document.querySelectorAll('.plate-input');

    plateInputs.forEach((input, index) => {
        // Auto-tab to next field
        input.addEventListener('input', function(e) {
            const maxLength = parseInt(this.getAttribute('maxlength'));
            const currentLength = this.value.length;

            if (currentLength >= maxLength && index < plateInputs.length - 1) {
                plateInputs[index + 1].focus();
            }
        });

        // Convert Arabic numbers and validate Arabic text
        input.addEventListener('input', function(e) {
            const platePart = this.getAttribute('data-plate-part');

            if (platePart === 'number-ar') {
                // Convert English digits to Arabic
                this.value = this.value.replace(/[0-9]/g, function(d) {
                    return String.fromCharCode(d.charCodeAt(0) + 1584);
                });
                // Keep only Arabic digits
                this.value = this.value.replace(/[^٠-٩]/g, '');
            } else if (platePart === 'text-ar') {
                // Keep only Arabic letters and spaces
                this.value = this.value.replace(/[^أ-ي\s]/g, '');
            }
        });

        // Prevent non-matching characters
        input.addEventListener('keypress', function(e) {
            const platePart = this.getAttribute('data-plate-part');
            const char = e.key;

            if (platePart === 'number-ar' && !/[0-9٠-٩]/.test(char) && e.key !== 'Backspace') {
                e.preventDefault();
            } else if (platePart === 'text-ar' && !/[أ-ي\s]/.test(char) && e.key !== 'Backspace') {
                e.preventDefault();
            }
        });
    });
});
</script>
