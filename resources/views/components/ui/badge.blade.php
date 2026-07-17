@props([
    'color' => 'primary', // primary | secondary | tertiary | error | surface
    'class' => '',
])

@php
    $colors = [
        'primary' => 'bg-primary/10 text-primary border-primary/20',
        'secondary' => 'bg-secondary/10 text-secondary border-secondary/20',
        'tertiary' => 'bg-tertiary/10 text-tertiary border-tertiary/20',
        'error' => 'bg-error/10 text-error border-error/20',
        'surface' => 'bg-surface-container-highest text-on-surface-variant border-outline-variant/20',
    ];
    $classes = 'inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-widest border ' . ($colors[$color] ?? $colors['primary']) . ' ' . $class;
@endphp

<span class="{{ $classes }}">{{ $slot }}</span>
