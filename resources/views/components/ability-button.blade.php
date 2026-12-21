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
<span class="inline-flex flex-col items-start gap-0.5 {{ $wrapperClass }}" data-ability="{{ $ability }}"
    data-target="{{ $target }}" data-allowed="{{ $allowed ? 'true' : 'false' }}">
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
        <span id="{{ $reasonId }}" class="max-w-[16rem] text-[11px] leading-snug text-on-surface-variant">
            @if ($reasonHref)
                <a href="{{ $reasonHref }}" class="underline underline-offset-2 hover:text-on-surface"
                    onclick="document.querySelector('{{ $reasonHref }}')?.focus()">{{ $reason }}</a>
            @else
                {{ $reason }}
            @endif
        </span>
    @endunless
</span>
