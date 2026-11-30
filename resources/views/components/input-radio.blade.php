@props([
    'name' => 'radio',
    'label' => '',
    'options' => [],
    'value' => old(''),
    'required' => false,
    'inline' => true,
    'withImages' => false,
    'enhanced' => true,  // تصميم محسّن افتراضياً
    'error' => null
])

<div class="bcare-radio-wrapper mb-4">
    @if($label)
        <label class="form-label fw-bold text-bolder-gray mb-3">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
            <span class="selection-hint">(اختر نوع التأمين المناسب لك)</span>
        </label>
    @endif

    <div class="radio-options {{ $inline ? 'd-flex gap-3 flex-wrap justify-content-start' : 'd-flex flex-column gap-3' }} {{ $enhanced ? 'radio-enhanced' : '' }}">
        @foreach($options as $index => $option)
            @php
                $optionValue = is_array($option) ? ($option['value'] ?? $option['id'] ?? $index) : $option;
                $optionLabel = is_array($option) ? ($option['label'] ?? $option['name'] ?? $optionValue) : $option;
                $optionImage = is_array($option) && $withImages ? ($option['image'] ?? null) : null;
                $optionIcon = is_array($option) ? ($option['icon'] ?? null) : null;
                $optionDescription = is_array($option) ? ($option['description'] ?? null) : null;
                $isChecked = (string)$value === (string)$optionValue;
                $uniqueId = $name . '_' . $index;
            @endphp

            <div class="form-check {{ $withImages ? 'radio-with-image' : '' }} {{ $enhanced ? 'radio-card' : '' }}">
                <input
                    class="form-check-input"
                    type="radio"
                    name="{{ $name }}"
                    id="{{ $uniqueId }}"
                    value="{{ $optionValue }}"
                    {{ $isChecked ? 'checked' : '' }}
                    {{ $required && $index === 0 ? 'required' : '' }}
                >
                <label class="form-check-label" for="{{ $uniqueId }}">
                    @if($enhanced)
                        <div class="radio-card-content">
                            @if($optionIcon)
                                <div class="radio-icon">
                                    {!! $optionIcon !!}
                                </div>
                            @elseif($optionImage)
                                <div class="radio-image">
                                    <img src="{{ $optionImage }}" width="64" height="64" alt="{{ $optionLabel }}" loading="lazy">
                                </div>
                            @endif

                            <div class="radio-info">
                                <span class="radio-title">{{ $optionLabel }}</span>
                                @if($optionDescription)
                                    <span class="radio-description">{{ $optionDescription }}</span>
                                @endif
                            </div>

                            <div class="radio-check-mark">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                        </div>
                    @else
                        @if($optionImage)
                            <div class="radio-image">
                                <img src="{{ $optionImage }}" width="110" height="110" alt="{{ $optionLabel }}" loading="lazy">
                            </div>
                        @endif
                        <span class="radio-text">{{ $optionLabel }}</span>
                    @endif
                </label>
            </div>
        @endforeach
    </div>

    @if($error || $errors->has($name))
        <div class="invalid-feedback d-block mt-2">
            {{ $error ?? $errors->first($name) }}
        </div>
    @endif
</div>

<style>
.bcare-radio-wrapper {
    font-family: 'Noto Sans Arabic', sans-serif;
    position: relative;
}

.bcare-radio-wrapper .form-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.bcare-radio-wrapper .selection-hint {
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    padding: 0.3rem 0.75rem;
    border-radius: 8px;
    margin-right: auto;
    border: 1px solid #cbd5e1;
}

.radio-options .form-check {
    margin-bottom: 0;
}

/* تقليل المسافة بين البطاقات على الشاشات الصغيرة */
@media (max-width: 768px) {
    .radio-options.d-flex {
        gap: 1rem !important;
    }
    
    .bcare-radio-wrapper .selection-hint {
        font-size: 0.8rem;
        padding: 0.25rem 0.6rem;
        margin-right: 0;
        margin-top: 0.25rem;
        width: 100%;
        text-align: center;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-color: #93c5fd;
        color: #1e40af;
        font-weight: 600;
    }
}

@media (max-width: 576px) {
    .radio-options.d-flex {
        gap: 1rem !important;
    }
}

/* ========== Basic Radio Style ========== */
.form-check-input {
    width: 1.25rem;
    height: 1.25rem;
    margin-top: 0.125rem;
    cursor: pointer;
    border: 2px solid #146394;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-check-input:checked {
    background-color: #146394;
    border-color: #146394;
    box-shadow: 0 0 0 4px rgba(20, 99, 148, 0.1);
    transform: scale(1.1);
}

.form-check-input:focus {
    border-color: #0f4570;
    box-shadow: 0 0 0 0.25rem rgba(20, 99, 148, 0.25);
}

.form-check-input:hover {
    border-color: #0f4570;
    transform: scale(1.05);
}

.form-check-label {
    cursor: pointer;
    font-weight: 500;
    color: #495057;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    user-select: none;
}

.form-check-input:checked + .form-check-label {
    color: #146394;
    font-weight: 600;
}

.radio-text {
    margin-right: 0.5rem;
}

/* ========== Enhanced Radio Card Style ========== */
.radio-card {
    flex: 1 1 50%;
    min-width: 280px;
    max-width: 100%;
    position: relative;
}

/* لضمان عرض بطاقتين جنباً إلى جنب */
.radio-options.d-flex:not(.flex-column) .radio-card:nth-child(1),
.radio-options.d-flex:not(.flex-column) .radio-card:nth-child(2) {
    flex: 1 1 50%;
}

/* حواف دائرية فقط من الجهة اليمنى للبطاقة الأولى */
.radio-options.d-flex:not(.flex-column) .radio-card:first-child .form-check-label {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    border-left: 1px solid #e3e8ef;
}

/* حواف دائرية فقط من الجهة اليسرى للبطاقة الثانية */
.radio-options.d-flex:not(.flex-column) .radio-card:last-child .form-check-label {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    border-right: 1px solid #e3e8ef;
}

/* إزالة الفجوة بين البطاقات لتتصل */
.radio-options.d-flex:not(.flex-column) {
    gap: 0 !important;
}

.radio-card .form-check-input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.radio-card .form-check-label {
    display: block;
    width: 100%;
    margin: 0;
    padding: 0;
    border: 2.5px solid #cbd5e1;
    border-radius: 14px;
    background: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 2px 8px rgba(0, 0, 0, 0.08),
        inset 0 0 0 0 rgba(20, 99, 148, 0.1);
    overflow: hidden;
    position: relative;
    cursor: pointer;
}

.radio-card .form-check-label::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(145deg, 
        rgba(20, 99, 148, 0) 0%, 
        rgba(20, 99, 148, 0.03) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
}

/* مؤشر الاختيار في الأعلى */
.radio-card .form-check-label::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #146394 0%, #0a5278 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.radio-card-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.4rem;
    position: relative;
    z-index: 1;
}

.radio-icon {
    flex-shrink: 0;
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #f1f5f9 0%, #e2e8f0 100%);
    border-radius: 12px;
    color: #64748b;
    transition: all 0.3s ease;
    border: 2px solid #e2e8f0;
}

.radio-icon::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.radio-icon svg,
.radio-icon i {
    width: 28px;
    height: 28px;
    transition: all 0.3s ease;
}

.radio-image {
    flex-shrink: 0;
    width: 64px;
    height: 64px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 
        0 4px 12px rgba(0, 0, 0, 0.12),
        inset 0 1px 2px rgba(255, 255, 255, 0.3);
    transition: all 0.4s ease;
}

.radio-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.radio-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
}

.radio-title {
    font-size: 1rem;
    font-weight: 700;
    color: #334155;
    transition: all 0.3s ease;
    line-height: 1.4;
}

.radio-description {
    font-size: 0.85rem;
    color: #64748b;
    transition: all 0.3s ease;
    line-height: 1.5;
}

.radio-check-mark {
    flex-shrink: 0;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2.5px solid #cbd5e1;
    border-radius: 50%;
    background: #f8fafc;
    color: transparent;
    transition: all 0.3s ease;
    position: relative;
}

.radio-check-mark::before {
    content: 'انقر للاختيار';
    position: absolute;
    top: 50%;
    right: calc(100% + 12px);
    transform: translateY(-50%);
    font-size: 0.75rem;
    color: #94a3b8;
    white-space: nowrap;
    opacity: 1;
    transition: opacity 0.3s ease;
    font-weight: 600;
    pointer-events: none;
}

.radio-check-mark svg {
    width: 16px;
    height: 16px;
    stroke-dasharray: 24;
    stroke-dashoffset: 24;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

/* ========== Hover State ========== */
.radio-card .form-check-label:hover {
    border-color: #94a3b8;
    transform: translateY(-2px);
    box-shadow: 
        0 6px 20px rgba(20, 99, 148, 0.12),
        0 3px 8px rgba(0, 0, 0, 0.08);
}

.radio-card .form-check-label:hover::before {
    opacity: 1;
}

.radio-card .form-check-label:hover .radio-icon {
    background: linear-gradient(145deg, #e0f2fe 0%, #bae6fd 100%);
    color: #146394;
    border-color: #7dd3fc;
    transform: scale(1.05);
}

.radio-card .form-check-label:hover .radio-title {
    color: #146394;
}

.radio-card .form-check-label:hover .radio-check-mark {
    border-color: #94a3b8;
    background: #f1f5f9;
    transform: scale(1.05);
}

/* ========== Checked State ========== */
.radio-card .form-check-input:checked + .form-check-label {
    border-color: #146394;
    border-width: 2.5px;
    background: linear-gradient(145deg, #f0f9ff 0%, #e0f2fe 100%);
    box-shadow: 
        0 8px 24px rgba(20, 99, 148, 0.2),
        0 0 0 4px rgba(20, 99, 148, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    transform: translateY(0);
}

.radio-card .form-check-input:checked + .form-check-label::before {
    opacity: 1;
}

.radio-card .form-check-input:checked + .form-check-label::after {
    transform: scaleX(1);
}

.radio-card .form-check-input:checked + .form-check-label .radio-icon {
    background: linear-gradient(145deg, #146394 0%, #0a5278 100%);
    color: white;
    border-color: #146394;
    box-shadow: 0 4px 12px rgba(20, 99, 148, 0.3);
}

.radio-card .form-check-input:checked + .form-check-label .radio-icon::before {
    opacity: 1;
}

.radio-card .form-check-input:checked + .form-check-label .radio-title {
    color: #0f4570;
    font-weight: 800;
}

.radio-card .form-check-input:checked + .form-check-label .radio-description {
    color: #475569;
    font-weight: 500;
}

.radio-card .form-check-input:checked + .form-check-label .radio-check-mark {
    background: linear-gradient(145deg, #10b981 0%, #059669 100%);
    border-color: #10b981;
    color: white;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.radio-card .form-check-input:checked + .form-check-label .radio-check-mark::before {
    opacity: 0;
}

.radio-card .form-check-input:checked + .form-check-label .radio-check-mark svg {
    stroke-dashoffset: 0;
}

/* ========== Active/Focus State ========== */
.radio-card .form-check-input:focus + .form-check-label {
    box-shadow: 
        0 0 0 5px rgba(20, 99, 148, 0.2),
        0 4px 12px rgba(20, 99, 148, 0.15);
    outline: 3px solid rgba(20, 99, 148, 0.1);
    outline-offset: 2px;
}

.radio-card .form-check-label:active {
    transform: scale(0.97) translateY(-2px);
    transition: transform 0.1s ease;
}

/* ========== Radio with Images (Old Style) ========== */
.radio-with-image:not(.radio-card) .form-check-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.85rem;
    padding: 1.25rem;
    border: 2.5px solid #e3e8ef;
    border-radius: 16px;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    background: linear-gradient(145deg, #ffffff 0%, #f8fafb 100%);
    box-shadow: 
        0 4px 12px rgba(0, 0, 0, 0.06),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
}

.radio-with-image:not(.radio-card) .form-check-input {
    position: absolute;
    opacity: 0;
}

.radio-with-image:not(.radio-card) .radio-image {
    width: 110px;
    height: 110px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 
        0 6px 16px rgba(0, 0, 0, 0.12),
        inset 0 1px 2px rgba(255, 255, 255, 0.3);
    transition: all 0.4s ease;
}

.radio-with-image:not(.radio-card) .radio-image img {
    transition: transform 0.4s ease;
}

.radio-with-image:not(.radio-card) .form-check-input:checked + .form-check-label {
    border-color: #146394;
    background: linear-gradient(145deg, #ebf5fa 0%, #dceef7 100%);
    box-shadow: 
        0 8px 24px rgba(20, 99, 148, 0.2),
        0 0 0 4px rgba(20, 99, 148, 0.1);
    transform: scale(1.03);
}

.radio-with-image:not(.radio-card) .form-check-label:hover {
    border-color: #146394;
    transform: translateY(-4px);
    box-shadow: 
        0 12px 32px rgba(20, 99, 148, 0.18),
        inset 0 1px 0 rgba(255, 255, 255, 1);
}

.radio-with-image:not(.radio-card) .form-check-label:hover .radio-image {
    transform: scale(1.05);
}

.radio-with-image:not(.radio-card) .form-check-label:hover .radio-image img {
    transform: scale(1.1);
}

/* ========== Responsive ========== */
@media (min-width: 992px) {
    /* على الشاشات الكبيرة، البطاقات جنباً إلى جنب */
    .radio-options.d-flex:not(.flex-column) .radio-card {
        flex: 1 1 50%;
        max-width: 50%;
    }
}

@media (max-width: 991px) {
    .radio-card {
        min-width: calc(50% - 0.5rem);
        flex: 1 1 calc(50% - 0.5rem);
    }
    
    /* استعادة الحواف الدائرية الكاملة على الشاشات الصغيرة */
    .radio-card .form-check-label {
        border-radius: 12px !important;
    }
    
    /* استعادة المسافة بين البطاقات */
    .radio-options.d-flex:not(.flex-column) {
        gap: 0.75rem !important;
    }
    
    .radio-card-content {
        padding: 1rem 0.9rem;
        flex-direction: column;
        align-items: center;
    }
    
    .radio-info {
        text-align: center;
    }
}

    .radio-icon,
    .radio-image {
        width: 54px;
        height: 54px;
    }

    .radio-icon svg {
        width: 30px;
        height: 30px;
    }

    .radio-title {
        font-size: 1rem;
    }

    .radio-description {
        font-size: 0.85rem;
    }

    .radio-check-mark {
        width: 30px;
        height: 30px;
    }

    .radio-check-mark svg {
        width: 17px;
        height: 17px;
    }
}

@media (max-width: 768px) {
    .radio-card {
        min-width: calc(50% - 0.5rem);
        flex: 1 1 calc(50% - 0.5rem);
    }

    .radio-card .form-check-label {
        border-radius: 12px;
        border-width: 2.5px;
    }

    .radio-card-content {
        padding: 1rem 0.9rem;
        gap: 0.7rem;
        flex-direction: column;
        text-align: center;
    }

    .radio-icon,
    .radio-image {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        margin: 0 auto;
    }

    .radio-icon svg,
    .radio-icon i {
        width: 24px;
        height: 24px;
    }

    .radio-info {
        align-items: center;
    }

    .radio-title {
        font-size: 0.9rem;
        font-weight: 700;
    }

    .radio-description {
        font-size: 0.75rem;
        line-height: 1.3;
        text-align: center;
    }

    .radio-check-mark {
        width: 24px;
        height: 24px;
        border-width: 2.5px;
        margin: 0 auto;
    }
    
    .radio-check-mark::before {
        display: none; /* إخفاء نص "انقر للاختيار" */
    }

    .radio-check-mark svg {
        width: 14px;
        height: 14px;
    }

    /* تقليل التأثيرات على الشاشات الصغيرة */
    .radio-card .form-check-label:hover {
        transform: translateY(-1px);
        box-shadow: 
            0 4px 16px rgba(20, 99, 148, 0.12),
            0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .radio-card .form-check-input:checked + .form-check-label {
        transform: translateY(0);
    }
    
    /* جعل النص "انقر للاختيار" أكثر وضوحاً على الموبايل */
    .radio-card:not(:has(.form-check-input:checked)) .form-check-label::after {
        content: '← اضغط هنا';
        position: absolute;
        bottom: 0.6rem;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.7rem;
        color: #146394;
        font-weight: 700;
        animation: pulse 2s infinite;
        white-space: nowrap;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.6;
        }
    }
}

@media (max-width: 576px) {
    .radio-options.d-flex {
        flex-direction: row !important;
        gap: 0.75rem !important;
    }

    .radio-card {
        min-width: calc(50% - 0.375rem);
        flex: 1 1 calc(50% - 0.375rem);
    }

    .radio-card .form-check-label {
        border-radius: 12px;
        border-width: 3px;
    }

    .radio-card-content {
        padding: 1rem 0.8rem;
        gap: 0.6rem;
        flex-direction: column;
        align-items: center;
    }

    .radio-icon,
    .radio-image {
        width: 42px;
        height: 42px;
        border-radius: 10px;
    }

    .radio-icon svg,
    .radio-icon i {
        width: 23px;
        height: 23px;
    }

    .radio-title {
        font-size: 0.88rem;
        font-weight: 700;
        text-align: center;
    }

    .radio-description {
        font-size: 0.72rem;
        line-height: 1.3;
        text-align: center;
    }

    .radio-check-mark {
        width: 24px;
        height: 24px;
        border-width: 2.5px;
    }
    
    .radio-check-mark::before {
        display: none;
    }

    .radio-check-mark svg {
        width: 13px;
        height: 13px;
    }

    /* إزالة التحويلات الكبيرة على الشاشات الصغيرة */
    .radio-card .form-check-label:hover {
        transform: scale(1.01);
        box-shadow: 
            0 4px 16px rgba(20, 99, 148, 0.15),
            0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .radio-card .form-check-label:hover .radio-icon {
        transform: scale(1.03);
    }

    .radio-card .form-check-input:checked + .form-check-label {
        transform: scale(1);
        box-shadow: 
            0 6px 20px rgba(20, 99, 148, 0.25),
            0 0 0 3px rgba(20, 99, 148, 0.12);
    }

    .radio-card .form-check-input:checked + .form-check-label .radio-check-mark {
        transform: scale(1.08);
    }
    
    /* تسليط الضوء على الخيارات غير المختارة */
    .radio-card:not(:has(.form-check-input:checked)) .form-check-label {
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        animation: shimmerBorder 3s infinite;
    }
    
    @keyframes shimmerBorder {
        0%, 100% {
            border-color: #cbd5e1;
        }
        50% {
            border-color: #94a3b8;
        }
    }
    
    /* نص توجيهي في الأسفل */
    .radio-card:not(:has(.form-check-input:checked)) .form-check-label::after {
        content: 'اضغط';
        position: absolute;
        bottom: 0.5rem;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.68rem;
        color: #146394;
        font-weight: 800;
        background: linear-gradient(90deg, #146394, #0a5278);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: pulse 2s infinite;
    }
    
    /* نص توضيحي أكثر وضوحاً */
    .bcare-radio-wrapper .form-label {
        font-size: 1.05rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-direction: column;
    }
    
    .bcare-radio-wrapper .form-label::after {
        content: '(اختر واحداً)';
        font-size: 0.8rem;
        color: #1e40af;
        font-weight: 700;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        padding: 0.3rem 0.7rem;
        border-radius: 8px;
        margin-right: 0;
        width: 100%;
        text-align: center;
        border: 1.5px solid #93c5fd;
    }
}

@media (max-width: 420px) {
    /* للشاشات الصغيرة جداً (موبايل صغير) */
    .radio-card-content {
        padding: 0.9rem 0.7rem;
        gap: 0.5rem;
    }

    .radio-icon,
    .radio-image {
        width: 38px;
        height: 38px;
    }

    .radio-icon svg,
    .radio-icon i {
        width: 21px;
        height: 21px;
    }

    .radio-title {
        font-size: 0.82rem;
        line-height: 1.2;
    }

    .radio-description {
        font-size: 0.68rem;
        line-height: 1.25;
    }

    .radio-check-mark {
        width: 22px;
        height: 22px;
    }
    
    .radio-check-mark svg {
        width: 12px;
        height: 12px;
    }
    
    .bcare-radio-wrapper .form-label {
        font-size: 0.95rem;
    }
    
    .bcare-radio-wrapper .form-label::after {
        font-size: 0.75rem;
        padding: 0.25rem 0.6rem;
    }
}

/* ========== Animation ========== */
@keyframes radioSelect {
    0% {
        transform: scale(1) translateY(0);
    }
    25% {
        transform: scale(1.05) translateY(-6px);
    }
    50% {
        transform: scale(0.98) translateY(-3px);
    }
    75% {
        transform: scale(1.02) translateY(-5px);
    }
    100% {
        transform: scale(1.02) translateY(-4px);
    }
}

.radio-card .form-check-input:checked + .form-check-label {
    animation: radioSelect 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes iconPop {
    0% {
        transform: scale(1) rotate(0deg);
    }
    40% {
        transform: scale(1.2) rotate(-8deg);
    }
    70% {
        transform: scale(1.05) rotate(4deg);
    }
    100% {
        transform: scale(1.08) rotate(0deg);
    }
}

.radio-card .form-check-input:checked + .form-check-label .radio-icon {
    animation: iconPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes checkmarkDraw {
    0% {
        stroke-dashoffset: 24;
        opacity: 0;
        transform: scale(0.8) rotate(-10deg);
    }
    50% {
        opacity: 1;
        transform: scale(1.1) rotate(5deg);
    }
    100% {
        stroke-dashoffset: 0;
        opacity: 1;
        transform: scale(1) rotate(0deg);
    }
}

.radio-card .form-check-input:checked + .form-check-label .radio-check-mark svg {
    animation: checkmarkDraw 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes shimmer {
    0% {
        background-position: -200% center;
    }
    100% {
        background-position: 200% center;
    }
}

.radio-card .form-check-input:checked + .form-check-label::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(255, 255, 255, 0.3) 50%,
        transparent 100%
    );
    background-size: 200% 100%;
    animation: shimmer 2s ease-in-out;
    pointer-events: none;
}

/* ========== Dark Mode Support (Optional) ========== */
@media (prefers-color-scheme: dark) {
    .radio-card .form-check-label {
        background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        border-color: #334155;
        box-shadow: 
            0 4px 12px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.05);
    }

    .radio-title {
        color: #e2e8f0;
    }

    .radio-description {
        color: #94a3b8;
    }

    .radio-icon {
        background: linear-gradient(145deg, #1e3a5f 0%, #0f2744 100%);
    }

    .radio-check-mark {
        background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        border-color: #475569;
    }

    .radio-card .form-check-input:checked + .form-check-label {
        background: linear-gradient(145deg, #1e3a5f 0%, #0f2744 100%);
        border-color: #3b82f6;
    }

    .radio-card .form-check-input:checked + .form-check-label .radio-title {
        color: #60a5fa;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add keyboard navigation for radio buttons
    const radioGroups = document.querySelectorAll('.bcare-radio-wrapper');

    radioGroups.forEach(group => {
        const radios = group.querySelectorAll('.form-check-input[type="radio"]');

        radios.forEach((radio, index) => {
            radio.addEventListener('keydown', function(e) {
                let nextIndex;

                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    nextIndex = (index + 1) % radios.length;
                    radios[nextIndex].checked = true;
                    radios[nextIndex].focus();
                    radios[nextIndex].dispatchEvent(new Event('change', { bubbles: true }));
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    nextIndex = (index - 1 + radios.length) % radios.length;
                    radios[nextIndex].checked = true;
                    radios[nextIndex].focus();
                    radios[nextIndex].dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            // Add click animation
            radio.addEventListener('change', function() {
                const label = this.nextElementSibling;
                if (label && label.classList.contains('form-check-label')) {
                    label.style.animation = 'none';
                    setTimeout(() => {
                        label.style.animation = '';
                    }, 10);
                }
            });
        });
    });
});
</script>
