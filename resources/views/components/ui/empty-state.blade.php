@props([
    'icon' => 'inbox',
    'title' => 'Nothing here yet',
    'description' => null,
    'class' => '',
])

<div class="flex flex-col items-center justify-center text-center gap-2 p-xl {{ $class }}">
    <span class="material-symbols-outlined text-outline/30 text-[48px]">{{ $icon }}</span>
    <p class="text-on-surface font-body-md">{{ $title }}</p>
    @if ($description)
        <p class="text-on-surface-variant text-body-md max-w-sm">{{ $description }}</p>
    @endif
</div>
