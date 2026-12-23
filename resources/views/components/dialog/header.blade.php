@aware(['dialog' => null])

@props([
    'title' => '',
    'subtitle' => '',
    'close' => null, // Alpine.js close action or JavaScript function
    'icon' => null, // Optional icon name
])

<div class="flex items-start justify-between px-6 py-5 border-b border-outline/10 shrink-0">
    <div class="flex items-start gap-3 min-w-0">
        @if ($icon)
            <span class="material-symbols-outlined text-primary mt-0.5">{{ $icon }}</span>
        @endif
        <div class="min-w-0">
            <h2 @if ($dialog) id="{{ $dialog }}-heading" @endif class="text-xl font-semibold text-on-surface truncate">{{ $title }}</h2>
            @if ($subtitle)
                <p class="text-sm text-on-surface-variant mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @if ($close)
        <button type="button"
            @if (Str::contains($close, '(') || Str::contains($close, '='))
                @click="{{ $close }}"
            @else
                onclick="{{ $close }}"
            @endif
            class="p-2 rounded-lg hover:bg-surface-variant transition-colors text-on-surface-variant hover:text-on-surface shrink-0 -mr-1"
            aria-label="Close dialog">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    @endif
</div>