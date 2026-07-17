@props([
    'status' => 'todo', // todo | in-progress | completed | review
])

@php
    $map = [
        'backlog' => 'bg-surface-container-highest text-on-surface-variant',
        'todo' => 'bg-surface-container-highest text-on-surface-variant',
        'in-progress' => 'bg-primary/10 text-primary',
        'in_progress' => 'bg-primary/10 text-primary',
        'completed' => 'bg-primary/10 text-primary',
        'review' => 'bg-tertiary-container/20 text-tertiary',
    ];
    $cls = $map[$status] ?? $map['backlog'];
    $label = str_replace(['_', '-'], ' ', $status);
@endphp

<span class="px-2 py-1 {{ $cls }} rounded-lg text-[11px] font-bold uppercase border border-outline-variant/20">{{ $label }}</span>
