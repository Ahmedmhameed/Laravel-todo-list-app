@props([
    'icon' => 'folder_special',
    'iconColor' => 'text-primary',
    'iconBg' => 'bg-primary/10',
    'title' => '',
    'tag' => null,
    'tagColor' => 'text-primary',
    'tagBg' => 'bg-primary/10',
    'description' => null,
    'progress' => null, // int
    'progressColor' => 'bg-primary',
    'progressLabel' => 'Progress',
    'members' => [], // array of ['src','alt','title']
    'extra' => null,
    'deadline' => null,
    'deadlineColor' => 'text-on-surface-variant',
    'span' => 'md:col-span-4',
    'class' => '',
])

<div class="{{ $span }} group bg-surface-container-low border border-outline-variant/20 rounded-2xl p-lg project-card-hover transition-all duration-300 flex flex-col">
    <div class="flex justify-between mb-md">
        <div class="w-12 h-12 rounded-xl {{ $iconBg }} flex items-center justify-center {{ $iconColor }}">
            <span class="material-symbols-outlined text-[24px]">{{ $icon }}</span>
        </div>
        @if ($tag)
            <span class="h-fit {{ $tagBg }} {{ $tagColor }} px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">{{ $tag }}</span>
        @endif
    </div>
    <h3 class="text-headline-sm font-headline-sm text-on-surface mb-2 group-hover:text-primary transition-colors">{{ $title }}</h3>
    @if ($description)
        <p class="text-on-surface-variant font-body-md text-sm mb-lg line-clamp-2">{{ $description }}</p>
    @endif
    <div class="mt-auto space-y-lg">
        @if ($progress !== null)
            <x-project.progress :label="$progressLabel" :value="$progress" :color="$progressColor" />
        @endif
        <div class="flex justify-between items-center">
            @if (count($members))
                <x-project.member-group :members="$members" :extra="$extra" size="sm" />
            @endif
            @if ($deadline)
                <span class="text-[11px] font-bold {{ $deadlineColor }}">{{ $deadline }}</span>
            @endif
        </div>
    </div>
</div>
