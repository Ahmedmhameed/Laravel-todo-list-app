@props([
    'title' => '',
    'priority' => 'medium',
    'priorityLabel' => null,
    'meta' => null, // array of [text, icon] pairs or html string
    'completed' => false,
    'avatars' => [], // array of ['src' => '', 'alt' => '']
    'extra' => null, // +N string e.g. '+2'
    'class' => '',
])

<div class="glass-panel p-4 rounded-xl flex items-center group hover:border-primary/50 transition-all cursor-pointer {{ $completed ? 'opacity-70' : '' }}">
    <button class="w-5 h-5 rounded border-2 {{ $completed ? 'border-primary bg-primary flex items-center justify-center' : 'border-outline-variant group-hover:border-primary' }} flex items-center justify-center transition-colors">
        <span class="material-symbols-outlined text-[14px] {{ $completed ? 'text-on-primary' : 'opacity-0 group-hover:opacity-100 text-primary transition-opacity' }}">check</span>
    </button>
    <div class="flex-1 ml-4">
        <p class="font-body-lg text-body-lg text-on-surface font-medium {{ $completed ? 'line-through decoration-on-surface-variant' : '' }}">{{ $title }}</p>
        @if ($completed)
            <div class="flex items-center gap-4 mt-1">
                <span class="text-[11px] text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full uppercase font-bold">Completed</span>
            </div>
        @else
            <div class="flex items-center gap-4 mt-1">
                @if ($priorityLabel)
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-error"></span>
                        <span class="text-[11px] text-on-surface-variant uppercase font-bold tracking-tight">{{ $priorityLabel }}</span>
                    </div>
                @endif
                @if (is_array($meta))
                    @foreach ($meta as $m)
                        <div class="flex items-center gap-1.5 text-on-surface-variant">
                            @if (!empty($m['icon']))<span class="material-symbols-outlined text-[14px]">{{ $m['icon'] }}</span>@endif
                            <span class="text-[11px]">{{ $m['text'] }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        @endif
    </div>
    @if (count($avatars))
        <div class="flex -space-x-2">
            @foreach ($avatars as $a)
                <img class="w-7 h-7 rounded-full border-2 border-surface bg-surface-container-high" data-alt="{{ $a['alt'] ?? '' }}" src="{{ $a['src'] }}"/>
            @endforeach
            @if ($extra)
                <div class="w-7 h-7 rounded-full border-2 border-surface bg-surface-container-high flex items-center justify-center text-[10px] font-bold text-on-surface-variant">{{ $extra }}</div>
            @endif
        </div>
    @endif
</div>
