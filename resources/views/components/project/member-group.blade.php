@props([
    'members' => [], // array of ['src' => '', 'alt' => '', 'title' => '']
    'extra' => null, // e.g. '+4'
    'size' => 'md', // md | sm
    'class' => '',
])

@php
    $spacing = $size === 'sm' ? '-space-x-1.5' : '-space-x-2';
    $avatarSize = $size === 'sm' ? 'w-6 h-6' : 'w-8 h-8';
@endphp

<div class="flex {{ $spacing }} {{ $class }}">
    @foreach ($members as $m)
        <div class="{{ $avatarSize }} rounded-full border-2 border-surface bg-slate-500 overflow-hidden" title="{{ $m['title'] ?? '' }}">
            <img class="{{ $avatarSize }} h-full object-cover" data-alt="{{ $m['alt'] ?? '' }}" src="{{ $m['src'] }}"/>
        </div>
    @endforeach
    @if ($extra)
        <div class="{{ $avatarSize }} rounded-full border-2 border-surface bg-surface-container-highest flex items-center justify-center text-[10px] font-bold text-on-surface-variant">{{ $extra }}</div>
    @endif
</div>
