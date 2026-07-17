@props([
    'src' => null,
    'alt' => '',
    'size' => 'md', // sm | md | lg
    'fallback' => null,
    'class' => '',
])

@php
    $sizes = [
        'sm' => 'w-6 h-6 text-[10px]',
        'md' => 'w-8 h-8 text-[11px]',
        'lg' => 'w-10 h-10 text-xs',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $ring = 'rounded-full border-2 border-surface bg-surface-container-highest';
@endphp

@if ($src)
    <img class="{{ $sizeClass }} {{ $ring }} object-cover {{ $class }}" src="{{ $src }}" data-alt="{{ $alt }}" alt="{{ $alt }}"/>
@else
    <div class="{{ $sizeClass }} {{ $ring }} flex items-center justify-center font-bold text-on-surface-variant {{ $class }}">{{ $fallback }}</div>
@endif
