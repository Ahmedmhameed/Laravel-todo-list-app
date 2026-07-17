@props([
    'icon' => 'edit',
    'iconColor' => 'text-primary',
    'title' => '',
    'time' => '',
    'body' => null,
    'avatar' => false,
])

<div class="flex gap-md items-start group">
    <div class="h-10 w-10 rounded-full bg-primary-container/20 flex items-center justify-center shrink-0 border border-primary/20">
        <span class="material-symbols-outlined {{ $iconColor }} text-sm">{{ $icon }}</span>
    </div>
    <div class="flex-1 {{ $avatar ? '' : 'border-b border-outline-variant/10 pb-md' }}">
        <div class="flex justify-between items-center">
            <p class="font-body-md text-on-surface">{!! $title !!}</p>
            <span class="font-label-md text-on-surface-variant">{{ $time }}</span>
        </div>
        @if ($body)
            <div class="mt-sm p-sm bg-surface-container-low rounded border border-outline-variant/10 text-on-surface-variant text-body-md">
                {{ $body }}
            </div>
        @endif
    </div>
</div>
