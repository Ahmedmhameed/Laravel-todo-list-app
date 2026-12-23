@php
    $navItems = [
        ['key' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard', 'route' => 'dashboard.index'],
        ['key' => 'tasks', 'icon' => 'checklist', 'label' => 'Tasks', 'route' => 'dashboard.tasks'],
        ['key' => 'projects', 'icon' => 'folder_special', 'label' => 'Projects', 'route' => 'dashboard.projects'],
        ['key' => 'teams', 'icon' => 'groups', 'label' => 'Teams', 'route' => 'dashboard.teams'],
        ['key' => 'calendar', 'icon' => 'calendar_month', 'label' => 'Calendar', 'route' => 'dashboard.calendar'],
        ['key' => 'activity', 'icon' => 'history', 'label' => 'Activity', 'route' => 'dashboard.activity'],
        ['key' => 'trash', 'icon' => 'delete', 'label' => 'Trash', 'route' => 'trash.index'],
        ['key' => 'settings', 'icon' => 'settings', 'label' => 'Settings', 'route' => 'dashboard.settings'],
    ];
@endphp

<aside id="app-sidebar" :class="{ 'max-md:flex!': navOpen }" @click="if ($event.target.closest('a')) navOpen = false"
    class="max-md:hidden overflow-y-auto w-[240px] h-screen fixed left-0 top-0 bg-surface/90 dark:bg-surface/90 border-r border-outline-variant/30 backdrop-blur-xl flex flex-col py-lg px-md z-50">
    <div class="mb-xl px-sm">
        <h1 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">Apex Task</h1>
        <p class="text-[10px] text-on-surface-variant/60 font-medium tracking-[0.2em] uppercase mt-1">Premium SaaS</p>
    </div>

    <nav class="flex-1 space-y-1">
        @foreach ($navItems as $item)
            @php
                $isActive = ($active ?? null) === $item['key'];
            @endphp
            <a href="{{ route($item['route'], [], false) }}" class="flex items-center gap-3 px-sm py-2.5 rounded-lg font-medium transition-all duration-200 active:scale-[0.98]
                                    {{ $isActive
            ? 'text-primary font-bold border-r-2 border-primary bg-primary/5'
            : 'text-on-surface-variant hover:bg-surface-container-high/50 hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                <span class="font-body-md text-body-md">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-auto space-y-4">


        <div class="flex items-center gap-3 px-sm pt-md border-t border-outline-variant/10">
            <x-user-avatar :user="Auth::user()" class="shrink-0" />
            <div class="flex-1 min-w-0">
                <p class="font-label-md text-label-md text-on-surface truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-on-surface-variant truncate">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log out"
                    class="material-symbols-outlined text-on-surface-variant text-[18px] hover:text-primary transition-colors">logout</button>
            </form>
        </div>
    </div>
</aside>