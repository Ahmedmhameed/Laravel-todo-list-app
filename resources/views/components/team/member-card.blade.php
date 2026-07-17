@props([
    'name' => '',
    'role' => '',
    'src' => null,
    'alt' => '',
    'class' => '',
])

<x-ui.avatar :src="$src" :alt="$alt" size="md" class="{{ $class }}" />
<div class="flex-1 min-w-0">
    <p class="font-label-md text-label-md text-on-surface truncate">{{ $name }}</p>
    @if ($role)
        <p class="text-[10px] text-on-surface-variant truncate">{{ $role }}</p>
    @endif
</div>
