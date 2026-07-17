@props([
    'variant' => 'primary', // primary | secondary | ghost | danger | danger-ghost
    'type' => 'button',
    'href' => null,
    'class' => '',
    'size' => 'md', // sm | md | lg
    'disabled' => false,
    'loading' => false,
    'icon' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-all active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary/20';

    $sizes = [
        'sm' => 'h-9 px-3 text-xs',
        'md' => 'h-11 px-4 text-sm',
        'lg' => 'h-12 px-6 text-base',
    ];

    $variants = [
        'primary' => 'bg-primary text-on-primary hover:brightness-110 shadow-lg shadow-primary/10',
        'secondary' => 'bg-surface-variant text-on-surface hover:bg-surface-variant/80 border border-outline/20',
        'ghost' => 'text-on-surface-variant hover:text-on-surface hover:bg-surface-variant',
        'danger' => 'bg-error text-on-error hover:brightness-110 shadow-lg shadow-error/10',
        'danger-ghost' => 'text-error hover:bg-error/10 border border-error/20',
    ];

    $classes = trim("{$baseClasses} {$sizes[$size]} {$variants[$variant]} {$class}");

    if ($disabled) {
        $classes .= ' opacity-50 cursor-not-allowed active:scale-100';
    }
@endphp
@if ($href)
    <a href="{{ $disabled ? '#' : $href }}" class="{{ $classes }}" @if ($disabled) tabindex="-1" @endif {{ $attributes }}>
        @if ($icon && $loading)
            <span class="material-symbols-outlined animate-spin text-base">{{ $icon }}</span>
        @elseif ($icon)
            <span class="material-symbols-outlined text-base">{{ $icon }}</span>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $classes }}" @if ($disabled) disabled @endif {{ $attributes }}>
        @if ($loading)
            <span class="material-symbols-outlined animate-spin text-base">refresh</span>
        @elseif ($icon)
            <span class="material-symbols-outlined text-base">{{ $icon }}</span>
        @endif
        {{ $slot }}
    </button>
@endif