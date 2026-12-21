@props([
    'team' => null,
])

@php
    /** @var \App\Models\Team $team */
    $members = $team->members ?? collect();
    $memberCount = $members->count();
    $projectCount = method_exists($team, 'projects') ? $team->projects->count() : 0;
    $visibleMembers = $members->take(3);
    $extraMembers = max($memberCount - 3, 0);

    $accentMap = [
        'primary' => [
            'card' => 'hover:border-primary/50',
            'icon' => 'from-indigo-500/20 to-primary/40 text-primary border-primary/20',
            'dot' => 'bg-primary',
            'badge' => 'primary',
        ],
        'secondary' => [
            'card' => 'hover:border-secondary/50',
            'icon' => 'from-secondary/20 to-secondary-container/40 text-secondary border-secondary/20',
            'dot' => 'bg-secondary',
            'badge' => 'secondary',
        ],
        'tertiary' => [
            'card' => 'hover:border-tertiary/50',
            'icon' => 'from-tertiary/20 to-tertiary-container/40 text-tertiary border-tertiary/20',
            'dot' => 'bg-tertiary',
            'badge' => 'tertiary',
        ],
        'error' => [
            'card' => 'hover:border-error/50',
            'icon' => 'from-error/20 to-error-container/40 text-error border-error/20',
            'dot' => 'bg-error',
            'badge' => 'error',
        ],
    ];
    $accent = $team->color && isset($accentMap[$team->color]) ? $team->color : 'primary';
    $accentClasses = $accentMap[$accent];

    $initials = (string) \Illuminate\Support\Str::of($team->name)
        ->explode(' ')
        ->take(2)
        ->map(fn (string $word): string => \Illuminate\Support\Str::substr($word, 0, 1))
        ->join('');
    $initials = \Illuminate\Support\Str::upper($initials);

    $memberInitials = fn (\App\Models\User $user): string => \Illuminate\Support\Str::upper(
        (string) \Illuminate\Support\Str::of($user->name)
            ->explode(' ')
            ->take(2)
            ->map(fn (string $word): string => \Illuminate\Support\Str::substr($word, 0, 1))
            ->join('')
    );
@endphp

<div data-team-card
    class="glass-card rounded-xl p-lg flex flex-col transition-all duration-300 hover:-translate-y-1 {{ $accentClasses['card'] }}">
    <div class="flex justify-between items-start mb-md">
        <div
            class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $accentClasses['icon'] }} flex items-center justify-center">
            @if ($team->avatar)
                <img class="w-full h-full rounded-xl object-cover" src="{{ $team->avatar }}" alt="{{ $team->name }}" />
            @else
                <span class="font-headline-sm text-headline-sm font-bold">{{ $initials }}</span>
            @endif
        </div>

        <!-- Actions Menu -->
        <div x-data="{ menu: false }" class="relative" @click.outside="menu = false">
            <button type="button" @click="menu = !menu"
                class="text-on-surface-variant hover:text-on-surface p-1 rounded-md hover:bg-surface-variant/30 transition-colors">
                <span class="material-symbols-outlined">more_vert</span>
            </button>
            <div x-show="menu" x-cloak
                class="absolute right-0 top-9 z-30 w-64 rounded-xl border border-outline-variant/30 bg-surface-container-high shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-150">
                <div class="flex flex-col items-stretch p-xs">
                    <x-lifecycle.actions :model="$team" variant="ghost" wrapperClass="w-full items-stretch" class="w-full !justify-start" />
                    <x-ability-button ability="update" :model="$team" icon="edit" wrapperClass="w-full items-stretch"
                        class="w-full !justify-start" @click="$parent.openEdit($el); menu = false"
                        data-id="{{ $team->id }}" data-name="{{ $team->name }}"
                        data-slug="{{ $team->slug }}" data-description="{{ $team->description }}"
                        data-avatar="{{ $team->avatar }}" data-color="{{ $team->color }}">Edit Team</x-ability-button>
                    <x-ability-button ability="delete" :model="$team" icon="delete" variant="danger-ghost"
                        wrapperClass="w-full items-stretch" class="w-full !justify-start"
                        @click="$parent.openDelete($el); menu = false"
                        data-id="{{ $team->id }}" data-name="{{ $team->name }}">Delete Team</x-ability-button>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-md">
        <h3 class="font-headline-sm text-headline-sm text-on-surface leading-none mb-1">{{ $team->name }}</h3>
        <p class="text-on-surface-variant text-[12px] font-medium flex items-center gap-xs">
            <span class="w-1.5 h-1.5 rounded-full {{ $accentClasses['dot'] }}"></span>
            {{ $projectCount }} Active
            {{ \Illuminate\Support\Str::plural('Project', $projectCount) }}
        </p>
    </div>

    <p class="text-on-surface-variant text-body-md mb-lg line-clamp-2">{{ $team->description }}</p>

    <div class="flex flex-wrap gap-xs mb-lg">
        @if ($team->isArchived())
            <x-ui.badge color="surface">Archived</x-ui.badge>
        @endif
        <x-ui.badge color="surface">{{ $memberCount }}
            {{ \Illuminate\Support\Str::plural('Member', $memberCount) }}</x-ui.badge>
        <x-ui.badge color="{{ $accentClasses['badge'] }}">{{ ucfirst($accent) }}</x-ui.badge>
    </div>

    <div class="flex items-center justify-between mt-auto">
        <div class="flex -space-x-2">
            @forelse ($visibleMembers as $member)
                <x-ui.avatar size="md" fallback="{{ $memberInitials($member) }}" />
            @empty
                <x-ui.avatar size="md" fallback="0" />
            @endforelse

            @if ($extraMembers > 0)
                <x-ui.avatar size="md" fallback="+{{ $extraMembers }}" />
            @endif
        </div>
        <div class="flex items-center gap-xs">
            <a href="{{ route('teams.show', $team) }}"
                class="p-2 text-on-surface-variant hover:text-on-surface hover:bg-surface-variant/50 rounded-lg transition-colors">
                <span class="material-symbols-outlined text-[20px]">settings</span>
            </a>
            <a href="{{ route('teams.show', $team) }}"
                class="px-md py-sm bg-primary text-on-primary rounded-lg font-label-md hover:shadow-[0_0_15px_rgba(192,193,255,0.3)] transition-all">Open
                Workspace</a>
        </div>
    </div>
</div>
