<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 bg-surface/80 dark:bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md flex items-center justify-between px-gutter">
    <div class="flex items-center w-1/2">
        <div class="relative w-full max-w-md group">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors text-[20px]">search</span>
            <input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-2 pl-10 pr-4 text-body-md focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all" placeholder="Search tasks, docs, projects..." type="text"/>
            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 opacity-40 pointer-events-none">
                <span class="border border-outline-variant px-1 rounded text-[10px]">⌘</span>
                <span class="border border-outline-variant px-1 rounded text-[10px]">K</span>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-md">
        <x-navigation.notifications />
        <div class="h-8 w-[1px] bg-outline-variant/20 mx-1"></div>
        <button class="bg-primary text-on-primary px-lg py-2 rounded-xl font-bold text-body-md active:opacity-80 transition-all hover:shadow-[0_0_15px_rgba(192,193,255,0.3)]">
            Create Task
        </button>
        <x-navigation.user-menu />
    </div>
</header>
