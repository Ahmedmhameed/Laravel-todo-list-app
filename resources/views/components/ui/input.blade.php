@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'placeholder' => '',
    'icon' => null,
    'value' => null,
    'class' => '',
])

<div class="space-y-xs">
    @if ($label)
        <label class="block font-label-md text-label-md text-on-surface-variant ml-1">{{ $label }}</label>
    @endif
    <div class="relative group">
        @if ($icon)
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">{{ $icon }}</span>
        @endif
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            class="w-full bg-surface-container-low border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary/20 rounded-lg px-md py-sm font-body-md text-on-surface transition-all {{ $icon ? 'pl-10' : '' }} {{ $class }}"
        />
    </div>
</div>
