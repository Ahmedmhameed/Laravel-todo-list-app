@props([
    'src' => null,
    'alt' => '',
    'size' => 'md', // sm | row | md | nav | lg | xl
    'fallback' => null,
    'class' => '',
])

@php
    $sizes = [
        'sm' => 'w-6 h-6 text-[10px]',
        'row' => 'w-7 h-7 text-[10px]',
        'md' => 'w-8 h-8 text-[11px]',
        'nav' => 'w-9 h-9 text-xs',
        'lg' => 'w-10 h-10 text-xs',
        'xl' => 'w-32 h-32 text-3xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $ring = 'rounded-full border-2 border-surface bg-surface-container-highest';
@endphp

@if ($src)
    <img class="{{ $sizeClass }} {{ $ring }} object-cover {{ $class }}" src="{{ $src }}" data-alt="{{ $alt }}" alt="{{ $alt }}"/>
@else
    <div class="{{ $sizeClass }} {{ $ring }} flex items-center justify-center font-bold text-on-surface-variant {{ $class }}" data-initials="{{ $fallback }}">{{ $fallback }}</div>
@endif
