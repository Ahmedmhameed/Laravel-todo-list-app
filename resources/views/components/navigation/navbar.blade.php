@props(['project' => null])
{{--
Top-bar Create Task: the same ability rule as the create actions on the pages. On a project
page it follows ProjectPolicy::createTask (viewers are denied with the reason), elsewhere
independent tasks are open to everyone. A page that owns a create dialog handles the
`open-task-create` event; on any other page the button goes to /tasks with the dialog open.
--}}
<header data-app-header class="h-[64px] fixed top-0 right-0 left-0 md:left-[240px] z-40 bg-surface/80 dark:bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md flex items-center justify-between gap-sm px-sm md:px-gutter">
    <div class="flex min-w-0 flex-1 items-center gap-sm md:w-1/2 md:flex-none">
        <button type="button" data-nav-toggle aria-label="Menu" aria-controls="app-sidebar" :aria-expanded="navOpen" @click="navOpen = true"
            class="md:hidden shrink-0 rounded-xl p-2 text-on-surface-variant hover:bg-surface-container-highest/50">
            <span class="material-symbols-outlined">menu</span>
        </button>
        {{-- Global search (P2-14). Enter submits; Ctrl or Cmd+K focuses the box. --}}
        <form method="GET" action="{{ route('dashboard.search') }}" role="search" class="relative w-full max-w-md group" data-global-search>
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors text-[20px]">search</span>
            <input type="search" name="search" maxlength="100" aria-label="Search tasks, projects, teams and events" placeholder="Search tasks, projects, teams, events..."
                value="{{ request()->routeIs('dashboard.search') && is_string(request('search')) ? request('search') : '' }}"
                x-data @keydown.window.ctrl.k.prevent="$el.focus()" @keydown.window.meta.k.prevent="$el.focus()"
                class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-2 pl-10 pr-4 text-body-md focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all" />
            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 opacity-40 pointer-events-none max-md:hidden">
                <span class="border border-outline-variant px-1 rounded text-[10px]">⌘</span>
                <span class="border border-outline-variant px-1 rounded text-[10px]">K</span>
            </div>
        </form>
    </div>
    <div class="flex shrink-0 items-center gap-sm md:gap-md">
        <x-navigation.notifications />
        <div class="h-8 w-[1px] bg-outline-variant/20 mx-1 max-md:hidden"></div>
        <x-ability-button :ability="$project instanceof \App\Models\Project ? 'createTask' : 'create'"
            :model="$project instanceof \App\Models\Project ? $project : \App\Models\Task::class" variant="primary" wrapperClass="shrink-0" class="whitespace-nowrap"
            onclick="const opened = new CustomEvent('open-task-create', { cancelable: true }); window.dispatchEvent(opened); if (! opened.defaultPrevented) { window.location.href = '{{ route('tasks.index', ['create' => 1]) }}'; }">Create Task</x-ability-button>
        <x-navigation.user-menu />
    </div>
</header>
