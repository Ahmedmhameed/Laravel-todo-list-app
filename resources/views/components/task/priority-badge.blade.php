@props([
    'priority' => 'medium', // high | medium | low
])

@php
    $map = [
        'critical' => ['color' => 'bg-error', 'icon' => 'keyboard_double_arrow_up', 'text' => 'text-error'],
        'high' => ['color' => 'bg-error', 'icon' => 'arrow_upward', 'text' => 'text-error'],
        'medium' => ['color' => 'bg-tertiary', 'icon' => 'horizontal_rule', 'text' => 'text-tertiary'],
        'low' => ['color' => 'bg-outline-variant', 'icon' => 'horizontal_rule', 'text' => 'text-on-surface-variant'],
    ];
    $cfg = $map[$priority] ?? $map['medium'];
@endphp

<span class="flex items-center gap-1.5 {{ $cfg['text'] }} text-[11px] font-bold uppercase">
    <span class="material-symbols-outlined text-[14px]">{{ $cfg['icon'] }}</span> {{ $priority }}
</span>
