@props([
    'value' => 0,
    'color' => 'primary', // primary | secondary | tertiary | error
    'class' => '',
])

@php
    $colors = [
        'primary' => 'bg-primary',
        'secondary' => 'bg-secondary',
        'tertiary' => 'bg-tertiary',
        'error' => 'bg-error',
    ];
    $bar = $colors[$color] ?? $colors['primary'];
@endphp

<div class="w-full bg-surface-container-highest rounded-full h-1.5 overflow-hidden {{ $class }}">
    <div class="{{ $bar }} h-full rounded-full" style="width: {{ $value }}%"></div>
</div>
