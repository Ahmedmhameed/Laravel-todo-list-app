@props([
    'label' => null,
    'name' => null,
    'form' => null, // names the form, so that ids stay unique on the page (G55)
    'type' => 'text',
    'placeholder' => '',
    'value' => null,
    'model' => null, // Alpine.js x-model binding
    'required' => false,
    'icon' => null,
    'class' => '',
    'rows' => null,
    'min' => null,
    'max' => null,
    'multiple' => false,
    'options' => [], // For select fields: [['value' => '', 'label' => '']]
    'help' => null,
    'error' => null,
])

@php
    $fieldId = \App\Services\Display::fieldId($form, $name);
    $inputClasses = 'w-full h-11 rounded-lg bg-surface-variant border border-outline/50 px-3 text-sm text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all';

    if ($type === 'textarea') {
        $inputClasses = 'w-full rounded-lg bg-surface-variant border border-outline/50 px-3 py-2.5 text-sm text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-y min-h-[120px]';
    }

    if ($type === 'select') {
        $inputClasses = 'w-full h-11 rounded-lg bg-surface-variant border border-outline/50 px-3 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none cursor-pointer';
    }
@endphp

<div class="space-y-1.5 {{ $class }}">
    @if ($label)
        <label for="{{ $fieldId }}" class="block text-sm font-medium text-on-surface-variant">
            {{ $label }}
            @if ($required)
                <span class="text-error ml-0.5">*</span>
            @endif
        </label>
    @endif

    @if ($type === 'select')
        <div class="relative">
            <select
                id="{{ $fieldId }}"
                name="{{ $name }}"
                @if ($model) x-model="{{ $model }}" @endif
                @if ($required) required @endif
                @if ($multiple) multiple @endif
                class="{{ $inputClasses }} {{ $icon ? 'pl-10' : '' }} {{ $multiple ? 'min-h-[64px]' : '' }}"
                {{ $attributes }}
            >
                {{ $slot ?? '' }}
                @if (empty($slot))
                    @foreach ($options as $option)
                        <option value="{{ $option['value'] }}" @if (isset($option['selected']) && $option['selected']) selected @endif>
                            {{ $option['label'] }}
                        </option>
                    @endforeach
                @endif
            </select>
            @if (!$multiple)
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-lg">expand_more</span>
            @endif
            @if ($icon)
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">{{ $icon }}</span>
            @endif
        </div>
    @elseif ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @if ($model) x-model="{{ $model }}" @endif
            @if ($required) required @endif
            @if ($rows) rows="{{ $rows }}" @endif
            placeholder="{{ $placeholder }}"
            class="{{ $inputClasses }}"
        >{{ $value }}</textarea>
    @elseif ($type === 'checkbox')
        <label class="flex items-center gap-3 cursor-pointer">
            <input
                type="checkbox"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                value="{{ $value ?? '1' }}"
                @if ($model) x-model="{{ $model }}" @endif
                class="w-4 h-4 rounded border-outline/50 text-primary focus:ring-primary/20 bg-surface-variant"
            />
            <span class="text-sm text-on-surface-variant">{{ $placeholder }}</span>
        </label>
    @else
        <div class="relative">
            @if ($icon)
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">{{ $icon }}</span>
            @endif
            <input
                type="{{ $type }}"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                value="{{ $value }}"
                @if ($model) x-model="{{ $model }}" @endif
                @if ($required) required @endif
                @if ($min !== null) min="{{ $min }}" @endif
                @if ($max !== null) max="{{ $max }}" @endif
                @if ($multiple) multiple @endif
                placeholder="{{ $placeholder }}"
                class="{{ $inputClasses }} {{ $icon ? 'pl-10' : '' }}"
            />
        </div>
    @endif

    @if ($help)
        <p class="text-xs text-on-surface-variant/60 mt-1">{{ $help }}</p>
    @endif

    @if ($error)
        <p class="text-xs text-error mt-1">{{ $error }}</p>
    @endif
</div>