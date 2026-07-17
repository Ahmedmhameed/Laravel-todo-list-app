@props([
    'label' => 'Progress',
    'value' => 0,
    'color' => 'primary', // primary | secondary | tertiary | on-background
])

@php
    $colors = [
        'primary' => 'bg-primary',
        'secondary' => 'bg-secondary',
        'tertiary' => 'bg-tertiary',
        'on-background' => 'bg-on-background',
    ];
    $bar = $colors[$color] ?? $colors['primary'];
@endphp

<div class="space-y-sm">
    <div class="flex justify-between items-center mb-1">
        <span class="text-label-md font-bold text-on-surface/80 text-[11px]">{{ $label }}</span>
        <span class="text-label-md font-bold text-on-surface text-[11px]">{{ $value }}%</span>
    </div>
    <div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
        <div class="{{ $bar }} h-full rounded-full w-[{{ $value }}%]"></div>
    </div>
</div>
