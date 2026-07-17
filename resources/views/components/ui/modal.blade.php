@props([
    'id' => 'modal',
    'size' => 'md', // sm | md | lg | xl | 2xl
    'show' => null, // Alpine.js x-show variable (e.g., 'createOpen')
    'close' => null, // Alpine.js close action (e.g., 'createOpen = false')
    'class' => '',
])

@php
    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '5xl' => 'max-w-5xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];

    $alpineAttrs = '';
    if ($show) {
        $alpineAttrs = "x-show=\"{$show}\" x-cloak style=\"display: none;\" @click.self=\"{$close}\" @keydown.escape.window=\"{$close}\"";
    }
@endphp

<div {{ $alpineAttrs ? $alpineAttrs : '' }} id="{{ $show ? '' : $id }}"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm {{ $class }}"
    @if ($alpineAttrs) @click.self="{{ $close }}" @keydown.escape.window="{{ $close }}" @endif>

    <!-- Dialog Container -->
    <div class="relative w-full {{ $sizeClass }} max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
        x-show="{{ $show ?? 'true' }}"
        x-transition:enter="transition-all duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-[0.98]"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition-all duration-150 ease-in"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.98]">

        {{ $slot }}
    </div>
</div>