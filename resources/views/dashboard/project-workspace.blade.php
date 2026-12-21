@extends('layouts.dashboard')

@section('title', 'Apex Task | Project Workspace')

@php $active = NULL; @endphp

@section('page')
    <!-- Left Sidebar Navigation -->

    <!-- Main Content Area -->
    <main class="flex-1 ml-[240px] flex flex-col h-full relative overflow-hidden">
        <!-- Top App Bar -->

        <!-- Main Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto scroll-smooth">
            @isset($project)
                <x-lifecycle.panel :model="$project" />
            @endisset
            <!-- Project Header Banner Section -->
            <div class="relative h-48 w-full overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-700"></div>
                <div class="absolute inset-0 opacity-30 mix-blend-overlay">

                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent"></div>
            </div>
            <div class="px-gutter -mt-16 relative z-10">
                <div class="flex flex-col md:flex-row gap-lg items-end justify-between">
                    <div class="flex gap-lg items-end">
                        <div
                            class="w-24 h-24 rounded-2xl bg-surface-container border-4 border-background flex items-center justify-center shadow-xl">
                            <span class="material-symbols-outlined text-[48px] text-primary"
                                style="font-variation-settings: 'FILL' 1;">rocket_launch</span>
                        </div>
                        <div class="pb-2">
                            <div class="flex items-center gap-3">
                                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Cloud Nexus
                                    Alpha</h1>
                                <span
                                    class="bg-primary/20 text-primary px-3 py-0.5 rounded-full text-label-md font-bold">Active</span>
                            </div>
                            <p class="text-on-surface-variant font-body-md text-body-md mt-1">Next-gen distributed
                                infrastructure layer for global orchestration.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-sm mb-2">
                        <button
                            class="p-2.5 rounded-xl border border-outline-variant/30 hover:bg-surface-container-high transition-colors"><span
                                class="material-symbols-outlined">settings</span></button>
                        <button
                            class="p-2.5 rounded-xl border border-outline-variant/30 hover:bg-surface-container-high transition-colors"><span
                                class="material-symbols-outlined">edit</span></button>
                        <button
                            class="px-4 py-2.5 rounded-xl border border-outline-variant/30 hover:bg-surface-container-high font-label-md text-label-md transition-colors">Invite</button>
                    </div>
                </div>
                <!-- Stats Bar -->
                <div class="mt-lg glass-panel rounded-2xl p-lg flex flex-wrap gap-xl divide-x divide-outline-variant/20">
                    <div class="flex flex-col gap-2 min-w-[200px]">
                        <div class="flex justify-between items-center">
                            <span class="text-on-surface-variant font-label-md text-label-md">Completion Progress</span>
                            <span class="text-primary font-bold font-label-md text-label-md">74%</span>
                        </div>
                        <div class="w-full bg-surface-container rounded-full h-1.5">
                            <div class="bg-gradient-to-r from-primary to-inverse-primary h-full rounded-full"
                                style="width: 74%"></div>
                        </div>
                    </div>
                    <div class="pl-xl flex flex-col gap-1">
                        <span class="text-on-surface-variant font-label-md text-label-md">Due Date</span>
                        <div class="flex items-center gap-2">
                            <span
                                class="material-symbols-outlined text-[18px] text-on-surface-variant">calendar_today</span>
                            <span class="font-body-md text-body-md text-on-surface font-medium">Oct 24, 2024</span>
                        </div>
                    </div>
                    <div class="pl-xl flex flex-col gap-1">
                        <span class="text-on-surface-variant font-label-md text-label-md">Project Owner</span>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    data-alt="Professional avatar of a woman with glasses, light skin, and professional attire, focused and friendly, set against a dark architectural background with subtle indigo neon accents."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBbJac9Mr3j-TkBjjTArjooMr_hK2sxxvb7MsNy_zz3ew1cFyZEsIr2BFPbSfp3JVJb437ASVKInd8jpHfaTCgTtfs597_5UFDzu6yStMnMnNo393sC07DokDjgFiknPQp6QE6S9iZr2rtBruugeOBb3w2d9h_fqawr_W_oYPCww86IhTTwnMjrBUOqS9IHeo4yKHPmux6X1KHngUse5RlNsKbsVg_ZzOLjFZGawvbiFuAf0Axs38R6cQ" />
                            </div>
                            <span class="font-body-md text-body-md text-on-surface font-medium">Elena Vance</span>
                        </div>
                    </div>
                    <div class="pl-xl flex flex-col gap-1">
                        <span class="text-on-surface-variant font-label-md text-label-md">Priority</span>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-error"></span>
                            <span class="font-body-md text-body-md text-on-surface font-medium">Critical Path</span>
                        </div>
                    </div>
                </div>
                <!-- Main Tabs Navigation -->
                <div class="mt-xl border-b border-outline-variant/20 flex gap-lg">
                    <button
                        class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Overview</button>
                    <button class="pb-4 font-label-md text-label-md px-2 active-tab transition-colors">Tasks</button>
                    <button
                        class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Members</button>
                    <button
                        class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Activity</button>
                    <button
                        class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Analytics</button>
                    <button
                        class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Settings</button>
                </div>
                <!-- Tab Content: Tasks (Kanban View) -->
                <section class="mt-lg pb-xl">
                    <!-- Tasks Toolbar -->
                    <div class="flex items-center justify-between mb-lg">
                        <div class="flex items-center gap-md">
                            <div class="flex p-1 bg-surface-container rounded-lg border border-outline-variant/30">
                                <button class="p-1.5 rounded bg-surface-container-highest text-on-surface shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">view_kanban</span>
                                </button>
                                <button class="p-1.5 rounded hover:bg-surface-container-highest text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[18px]">view_list</span>
                                </button>
                                <button class="p-1.5 rounded hover:bg-surface-container-highest text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[18px]">table_chart</span>
                                </button>
                            </div>
                            <div class="h-6 w-px bg-outline-variant/30"></div>
                            <button
                                class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-outline-variant/30 text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-[18px]">filter_list</span>
                                <span>Filter</span>
                            </button>
                            <button
                                class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-outline-variant/30 text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-[18px]">sort</span>
                                <span>Sort</span>
                            </button>
                        </div>
                        <div class="flex items-center gap-md">
                            <p class="text-on-surface-variant font-label-md text-label-md italic">42 active tasks</p>
                        </div>
                    </div>
                    <!-- Kanban Board -->
                    <div class="flex gap-lg overflow-x-auto pb-6 -mx-gutter px-gutter">
                        <!-- Column: To Do -->
                        <div class="kanban-col flex flex-col gap-md">
                            <div class="flex items-center justify-between px-2 mb-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">To
                                        Do</span>
                                    <span
                                        class="w-5 h-5 flex items-center justify-center rounded-full bg-surface-container-highest text-[10px] text-on-surface-variant font-bold">12</span>
                                </div>
                                <button class="text-on-surface-variant hover:text-on-surface transition-colors"><span
                                        class="material-symbols-outlined text-[20px]">add</span></button>
                            </div>
                            <!-- Task Card 1 -->
                            <div
                                class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-error-container/20 text-error text-[10px] font-bold uppercase tracking-tighter">High
                                        Priority</span>
                                    <button class="opacity-0 group-hover:opacity-100 transition-opacity"><span
                                            class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
                                </div>
                                <h3 class="font-headline-sm text-[15px] leading-tight mb-3">Refactor auth middleware for
                                    multi-region clustering</h3>
                                <div class="flex items-center justify-between mt-4">
                                    <div class="flex -space-x-2">
                                        <div
                                            class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden">
                                            <img class="w-full h-full object-cover"
                                                data-alt="Avatar of a male developer with short beard and glasses, high-key lighting, focused look, professional headshot in a dark modern UI theme."
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjF6Kk8IZi054_fFQLhwZo9CWI9V3bgQuIIhOU5CYSLaCNFkO6p2QW0RVrnehD6jOQYluVETIw2l6JZuXfSyWgwOXHWI5WUYHylmKijU3FocnR-wuoCyWh_QK9HPqNRDfhzgORRDkiMZe6KV8mwGXUTq5BRVzQNeY9FuTVzu9UBdyNYVHyTwI9Qf1rLYJj94SeNxRxOdVIGfB5YyEmOxBEs5sTGsJJ_h7Mu56JxbeY__7ukNJFo4Rruw" />
                                        </div>
                                        <div
                                            class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden">
                                            <img class="w-full h-full object-cover"
                                                data-alt="Avatar of a creative professional woman with curly hair, smiling, modern lighting, professional office context, dark background."
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSoTYx8lKazX7SShsbMsGlQbQvdi0SmFsv-ql1WUPhjpHX-GSuE_MPvw84UAdT1an1Y-Pxd_c4TzmBk06Iwr_bpaUYoHZ5KZyvg_e4J58SVqezRSFgGeCJ5VjvkmMQn7mPrtQfVLQEX_T-_omsjIzMEL2eRHbzgsDM3ub2iN7-IaslGdbkaV-UUqYfPE0jrOITzrqJeD6CDWhSh6eQSw8Dm2Jyju44ov3wXtrpDcUuGYw6L-x5-NGL_g" />
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 text-on-surface-variant">
                                        <div class="flex items-center gap-1 text-[11px] font-medium"><span
                                                class="material-symbols-outlined text-[14px]">chat_bubble_outline</span><span>3</span>
                                        </div>
                                        <div class="flex items-center gap-1 text-[11px] font-medium"><span
                                                class="material-symbols-outlined text-[14px]">check_box</span><span>2/5</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Task Card 2 -->
                            <div
                                class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant text-[10px] font-bold uppercase tracking-tighter">Medium
                                        Priority</span>
                                    <button class="opacity-0 group-hover:opacity-100 transition-opacity"><span
                                            class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
                                </div>
                                <h3 class="font-headline-sm text-[15px] leading-tight mb-3">Update CI/CD pipeline
                                    documentation for new contributors</h3>
                                <div class="flex items-center justify-between mt-4">
                                    <div class="flex -space-x-2">
                                        <div
                                            class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden">
                                            <img class="w-full h-full object-cover"
                                                data-alt="Avatar portrait of a young male software engineer, smiling slightly, tech environment, cool tones, dark mode aesthetic."
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBW3KmEA_-3slUupzZp7Y1AY3oPzbkg1SBkA2tn0Z_7shBbqudow8Y9LUGoq-luxUITROgc2sK-vsRcLWGdNs_zYYngCqPRJw4KUeD3KoKWxvcJft3NAMjBv6W1opMaM0RkMOYuK09pgAwgOS4ZEWNNwHla5-FfNyAnwB5CQOe3OenleXvo1twj8KWlK6D2Be796P0zaJBJjYD0j3kH6ZOpM7OBsyE61XKFKoFegedYVdcVnfoxMcnQsg" />
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 text-on-surface-variant">
                                        <div class="flex items-center gap-1 text-[11px] font-medium text-error"><span
                                                class="material-symbols-outlined text-[14px]">event_busy</span><span>Oct
                                                12</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Column: In Progress -->
                        <div class="kanban-col flex flex-col gap-md">
                            <div class="flex items-center justify-between px-2 mb-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">In
                                        Progress</span>
                                    <span
                                        class="w-5 h-5 flex items-center justify-center rounded-full bg-primary/20 text-[10px] text-primary font-bold">8</span>
                                </div>
                                <button class="text-on-surface-variant hover:text-on-surface transition-colors"><span
                                        class="material-symbols-outlined text-[20px]">add</span></button>
                            </div>
                            <!-- Task Card 3 -->
                            <div
                                class="glass-panel p-md rounded-xl hover:border-primary/50 border-l-2 border-l-primary cursor-grab active:cursor-grabbing group transition-all">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-error-container/20 text-error text-[10px] font-bold uppercase tracking-tighter">High
                                        Priority</span>
                                    <button class="opacity-0 group-hover:opacity-100 transition-opacity"><span
                                            class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
                                </div>
                                <h3 class="font-headline-sm text-[15px] leading-tight mb-3">Implement real-time
                                    observability dashboards</h3>
                                <div class="w-full bg-surface-container rounded-full h-1 mt-2 mb-4">
                                    <div class="bg-primary h-full rounded-full" style="width: 45%"></div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div
                                        class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden">
                                        <img class="w-full h-full object-cover"
                                            data-alt="Close up of a professional female lead developer with dark glasses, thoughtful expression, background featuring matrix-like digital code blurred in deep blues and violets."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuACwfjIO4UmpmaSknZcANnrQi_QU1r3Dj-mlhr3Q5mLiTEd0Nd_CEEk6qtFl49FXWrmPRX3GDkzTPVWksKZaWay0kwc_FSjA4a91i_4HHD7ezDu0J0zET_TGWZ0g9AJRWVdssopW9MT_GH4d51NwM1n6oBvu4T5FHM38tnRuYiDxwUW5XYgIocuv0MAmdtvD8zZj5d7GOjTJ_UVpy3Cj0dWdfz5ZDZNocxFM8JwfFBAQiNZJAINYQ9qGQ" />
                                    </div>
                                    <div class="flex items-center gap-3 text-on-surface-variant">
                                        <div class="flex items-center gap-1 text-[11px] font-medium"><span
                                                class="material-symbols-outlined text-[14px]">chat_bubble_outline</span><span>12</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Column: Review -->
                        <div class="kanban-col flex flex-col gap-md">
                            <div class="flex items-center justify-between px-2 mb-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">Review</span>
                                    <span
                                        class="w-5 h-5 flex items-center justify-center rounded-full bg-tertiary-container/20 text-[10px] text-tertiary font-bold">5</span>
                                </div>
                                <button class="text-on-surface-variant hover:text-on-surface transition-colors"><span
                                        class="material-symbols-outlined text-[20px]">add</span></button>
                            </div>
                            <!-- Task Card 4 -->
                            <div
                                class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase tracking-tighter">Review
                                        Needed</span>
                                    <button class="opacity-0 group-hover:opacity-100 transition-opacity"><span
                                            class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
                                </div>
                                <h3 class="font-headline-sm text-[15px] leading-tight mb-3">Schema migration for legacy
                                    analytics data</h3>
                                <div class="flex items-center justify-between mt-4">
                                    <div
                                        class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden">
                                        <img class="w-full h-full object-cover"
                                            data-alt="Avatar of a male data engineer, intense focus, tech-wear aesthetic, neon atmospheric lighting in a dark office room."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDFO4f7IJmkpU0b4uh-frtRSW13WbP0LTYwpLrkgfJAVBhw_Q17xPHw6krmBtcaUBsVqjYjnIp72CBcAZugc9gYYqxdt5qsPxSVUSHbL4IYhxu1Sf-lhw2Va160DhkWNT_I4PrpaQVqolXkIcECFHUyWITR4dC7Gs6DISLUHRH6sPl1O2AhH4TJGn-3YbXr6EBmiYDxAIrERS5bqeLxVxzJxPXVt1ys39_8Uaop4flATBX09Yl2sLevGQ" />
                                    </div>
                                    <div class="flex items-center gap-1 text-on-surface-variant text-[11px] font-medium">
                                        <span
                                            class="material-symbols-outlined text-[14px] text-tertiary">warning</span><span>Blocking
                                            Task</span></div>
                                </div>
                            </div>
                        </div>
                        <!-- Column: Done -->
                        <div class="kanban-col flex flex-col gap-md opacity-60">
                            <div class="flex items-center justify-between px-2 mb-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">Done</span>
                                    <span
                                        class="w-5 h-5 flex items-center justify-center rounded-full bg-secondary-container/20 text-[10px] text-secondary font-bold">17</span>
                                </div>
                                <button class="text-on-surface-variant hover:text-on-surface transition-colors"><span
                                        class="material-symbols-outlined text-[20px]">history</span></button>
                            </div>
                            <!-- Task Card 5 -->
                            <div
                                class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase tracking-tighter">Completed</span>
                                    <span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
                                </div>
                                <h3 class="font-headline-sm text-[15px] leading-tight mb-1 line-through">Establish
                                    multi-cloud peering links</h3>
                                <p class="text-on-surface-variant text-[12px] font-body-md">Completed by @vance yesterday
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- FAB for New Task (Contextual) -->
        <button
            class="fixed bottom-lg right-lg w-14 h-14 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-primary/20 flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
            <span class="material-symbols-outlined text-white text-[32px]">add</span>
        </button>
        <!-- Right Side Task Preview (Collapsed by default, shown as an indicator) -->
        <aside
            class="absolute right-0 top-[64px] bottom-0 w-0 md:w-16 border-l border-outline-variant/20 bg-surface-container-lowest/50 backdrop-blur-md flex flex-col items-center py-md gap-lg hover:w-320 transition-all group/sidebar cursor-pointer">
            <div class="p-2 rounded-xl bg-surface-container-high text-primary">
                <span class="material-symbols-outlined">chevron_left</span>
            </div>
            <div
                class="flex flex-col gap-md items-center group-hover/sidebar:items-start group-hover/sidebar:px-md group-hover/sidebar:w-full">
                <div
                    class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px]">assignment</span>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px]">forum</span>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px]">attachment</span>
                </div>
            </div>
            <!-- Hidden detail labels that show on hover expansion could be here -->
        </aside>
    </main>
@endsection