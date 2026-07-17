@props([
    'title' => '',
    'class' => '',
])

<div class="glass-card p-lg rounded-xl flex flex-col gap-lg {{ $class }}">
    <div class="flex justify-between items-center">
        <h3 class="font-headline-sm text-on-surface">{{ $title }}</h3>
        @if ($slot->isNotEmpty())
            <span class="material-symbols-outlined text-on-surface-variant cursor-pointer">more_horiz</span>
        @endif
    </div>
    {{ $slot }}
</div>
