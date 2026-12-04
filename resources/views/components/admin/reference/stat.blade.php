@props([
    'label',
    'tone' => 'blue',
    'value' => '—',
])

<div class="reference-stat reference-stat--{{ $tone }}" aria-label="{{ $label }}">
    <span class="reference-stat__value">{{ $value }}</span>
    <span class="reference-stat__label">{{ $label }}</span>
</div>
