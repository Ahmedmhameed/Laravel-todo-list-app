{{--
Ability Button (Q26)
====================
A control bound to a policy ability. Never removed: when the policy denies it, the same control
is rendered disabled, with the policy's message as a visible reason and as its accessible
description. Click handlers (@click, x-on) are not rendered on a disabled control.
--}}
@php
    $allowed = $allowed();
    $reason = $reason();
    $attributes = $allowed
        ? $attributes
        : $attributes->filter(fn ($value, $key) => ! str_starts_with($key, '@') && ! str_starts_with($key, 'x-on'));
@endphp
<span class="inline-flex {{ $wrapperClass }}" data-ability="{{ $ability }}"
    data-target="{{ $target }}" data-allowed="{{ $allowed ? 'true' : 'false' }}">
    <span class="group/ability relative inline-flex">
        <x-ui.button :variant="$variant" :size="$size" :icon="$icon" :href="$href" :type="$type" :disabled="! $allowed"
            data-ability-control
            {{ $attributes->merge($allowed ? [] : ['aria-disabled' => 'true', 'aria-describedby' => $reasonId, 'title' => $reason]) }}>
            @if ($iconOnly)
                <span class="sr-only">{{ $slot }}</span>
            @else
                {{ $slot }}
            @endif
        </x-ui.button>
        @unless ($allowed)
            {{-- The reason is a tooltip (hover or focus), never part of the row, so titles are not squeezed. --}}
            <span id="{{ $reasonId }}" role="tooltip"
                class="absolute z-50 hidden group-hover/ability:block group-focus-within/ability:block {{ str_contains($wrapperClass, 'fixed') ? 'bottom-full pb-1' : 'top-full pt-1' }} {{ $iconOnly || $size === 'sm' ? 'right-0' : 'left-0' }}">
                <span class="block w-max max-w-[16rem] rounded-lg border border-outline-variant/30 bg-surface-container-highest px-2 py-1 text-[11px] leading-snug text-on-surface-variant shadow-xl">
                    @if ($reasonHref)
                        <a href="{{ $reasonHref }}" class="underline underline-offset-2 hover:text-on-surface"
                            onclick="document.querySelector('{{ $reasonHref }}')?.focus()">{{ $reason }}</a>
                    @else
                        {{ $reason }}
                    @endif
                </span>
            </span>
        @endunless
    </span>
</span>
