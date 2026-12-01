{{-- //komponen komponen input teks/textarea inset dengan fokus ring biru --}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'hint' => null,
    'id' => null,
    'rows' => 4,
])

@php
    $inputId = $id ?? 'field_' . str_replace(['[', ']'], '_', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $currentValue = $type === 'password' ? '' : old($errorKey, $value);
    $fieldClass = 'nm-input ' . ($hasError ? 'nm-input-error' : '');
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-[var(--nm-text)]">
            {{ $label }}
            @if ($required)
                <span class="text-[var(--nm-danger)] font-bold" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea
            id="{{ $inputId }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            {{ $attributes->except(['class', 'type', 'value'])->merge(['class' => $fieldClass]) }}
        >{{ $currentValue }}</textarea>
    @else
        <input
            id="{{ $inputId }}"
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ $currentValue }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            {{ $attributes->except(['class', 'type', 'value'])->merge(['class' => $fieldClass . ' min-h-[44px]']) }}
        >
    @endif

    @if ($hint && !$hasError)
        <p class="text-xs text-[var(--nm-text-muted)]">{{ $hint }}</p>
    @endif

    @error($errorKey)
        <p class="flex items-center gap-1.5 text-xs font-semibold text-[var(--nm-danger)]" role="alert">
            <x-icon name="alert-circle" class="w-4 h-4 shrink-0" />
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
