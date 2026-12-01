{{-- //komponen komponen select dropdown inset dengan fokus ring biru --}}
@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => '-- Pilih salah satu --',
    'required' => false,
    'hint' => null,
    'id' => null,
])

@php
    $selectId = $id ?? 'field_' . str_replace(['[', ']'], '_', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $currentValue = old($errorKey, $selected);
    $selectClass = 'nm-input min-h-[44px] ' . ($hasError ? 'nm-input-error' : '');
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $selectId }}" class="block text-sm font-semibold text-[var(--nm-text)]">
            {{ $label }}
            @if ($required)
                <span class="text-[var(--nm-danger)] font-bold" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->except(['class', 'options', 'selected'])->merge(['class' => $selectClass]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @if (!empty($options))
            @foreach ($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) $currentValue === (string) $optValue)>
                    {{ $optLabel }}
                </option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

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
