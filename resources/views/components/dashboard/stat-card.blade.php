@props([
    'label' => '',
    'value' => '',
    'icon' => 'assignment',
    'iconColor' => 'text-primary',
    'trend' => null,
    'trendColor' => 'text-primary',
    'progress' => null,
    'progressColor' => 'bg-tertiary',
    'subtext' => null,
    'subtextColor' => 'text-on-surface-variant',
    'borderClass' => '',
])

<div class="glass-card p-lg rounded-xl flex flex-col justify-between group hover:border-primary/40 transition-all {{ $borderClass }}">
    <div class="flex justify-between items-start">
        <span class="text-on-surface-variant font-label-md uppercase tracking-wider">{{ $label }}</span>
        <span class="material-symbols-outlined {{ $iconColor }} opacity-70">{{ $icon }}</span>
    </div>
    <div class="mt-md">
        <span class="text-display-lg font-display-lg text-on-surface">{{ $value }}</span>
        @if ($trend)
            <div class="font-body-md flex items-center gap-1 mt-1 {{ $trendColor }}">
                <span class="material-symbols-outlined text-sm">trending_up</span>
                <span>{{ $trend }}</span>
            </div>
        @elseif ($progress !== null)
            <div class="w-full bg-surface-container-highest rounded-full h-1.5 mt-2">
                <div class="{{ $progressColor }} h-1.5 rounded-full" style="width: {{ $progress }}%"></div>
            </div>
        @elseif ($subtext)
            <div class="font-body-md mt-1 {{ $subtextColor }}">{{ $subtext }}</div>
        @endif
    </div>
</div>
