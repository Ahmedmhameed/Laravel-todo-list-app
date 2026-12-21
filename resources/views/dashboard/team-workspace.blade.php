@extends('layouts.dashboard')

@section('title', 'Apex Task Team | Engineering Core')

@php $active = 'teams'; @endphp

@section('page')
    <!-- SideNavBar -->

    <!-- Main Wrapper -->
    <div class="ml-[240px] flex flex-col h-screen relative">
        <!-- TopAppBar -->

        <!-- Main Content Area -->
        <main class="mt-16 flex-1 overflow-y-auto custom-scrollbar bg-background">
            @isset($team)
                <x-lifecycle.panel :model="$team" />
                @if ($team instanceof \App\Models\Team)
                    <x-team.members :team="$team" />
                @endif
            @endisset
            <!-- Hero Header Section -->
            <section class="relative">
                <div class="h-48 w-full relative overflow-hidden">

                    <div class="absolute inset-0 bg-gradient-to-t from-background to-transparent"></div>
                </div>
                <div class="px-xl -mt-20 relative z-10">
                    <div class="flex flex-col md:flex-row items-end justify-between gap-lg">
                        <div class="flex items-end gap-lg">
                            <div
                                class="w-32 h-32 rounded-2xl bg-surface-container-high border-4 border-background flex items-center justify-center overflow-hidden shadow-2xl">
                                <img class="w-full h-full object-cover"
                                    data-alt="Highly detailed futuristic abstract team emblem, geometric architectural patterns, glowing cyan and indigo neon lines, 3D render, dark background, premium branding."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuANIyKG-Iv8c0O017Bc4Wt50kPKy_MIE0NTpMOEJmEzhux5H4XmOU_0ARo-Fha5yAI7YXzf4KaY6RveoTUXZ94eY3MAQpFciodtg2b4ftLwqAufA4aE8WcpHPTzcLuR2om347Uy5SXa-vA1s4Qb2z-l8PKYNLWND9MkPSkClY-54WDDcwLDRHgnCkUepLHEpmBtGGZZRC5f9QW2EeVUX38Uy8Nc0iSVyGVYsRyay5D6L7ZAkgb6EDDCfA" />
                            </div>
                            <div class="pb-2">
                                <div class="flex items-center gap-sm mb-1">
                                    <h1 class="font-display-lg text-headline-lg font-extrabold text-on-surface">Engineering
                                        Core</h1>
                                    <span
                                        class="px-2 py-0.5 bg-secondary-container/20 text-secondary text-[10px] font-bold rounded uppercase tracking-tighter border border-secondary/30">Active</span>
                                </div>
                                <p class="text-on-surface-variant text-body-md max-w-xl">
                                    The primary development team responsible for core infrastructure and scalability.
                                    Ensuring high availability and performance across the Apex ecosystem.
                                </p>
                                <div class="flex items-center gap-md mt-4 text-on-surface-variant">
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[18px]">person</span>
                                        <span class="text-label-md">Owner: <span class="text-on-surface font-medium">Alex
                                                Rivers</span></span>
                                    </div>
                                    <div class="w-1 h-1 rounded-full bg-outline-variant"></div>
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                        <span class="text-label-md">Created: Jan 12, 2024</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-sm pb-2">
                            <button
                                class="px-lg py-sm bg-primary text-on-primary font-bold rounded-lg transition-transform active:scale-95 hover:shadow-lg hover:shadow-primary/20">New
                                Project</button>
                            <button
                                class="px-lg py-sm bg-surface-container-high border border-outline-variant text-on-surface font-bold rounded-lg transition-transform active:scale-95 hover:bg-surface-variant/50">Invite
                                Member</button>
                            <button
                                class="p-sm bg-surface-container-high border border-outline-variant text-on-surface rounded-lg transition-transform active:scale-95 hover:bg-surface-variant/50">
                                <span class="material-symbols-outlined">more_horiz</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Stats Row -->
            <section class="px-xl mt-xl grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-md">
                <div
                    class="p-md rounded-xl bg-surface-container-low border border-outline-variant relative overflow-hidden group hover:border-primary transition-colors">
                    <div class="absolute -right-2 -top-2 text-primary/5 group-hover:text-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-[64px]">groups</span>
                    </div>
                    <p class="text-on-surface-variant text-label-md uppercase tracking-widest">Total Members</p>
                    <p class="text-headline-md font-bold text-on-surface mt-2">12</p>
                </div>
                <div
                    class="p-md rounded-xl bg-surface-container-low border border-outline-variant relative overflow-hidden group hover:border-secondary transition-colors">
                    <div class="absolute -right-2 -top-2 text-secondary/5 group-hover:text-secondary/10 transition-colors">
                        <span class="material-symbols-outlined text-[64px]">account_tree</span>
                    </div>
                    <p class="text-on-surface-variant text-label-md uppercase tracking-widest">Active Projects</p>
                    <p class="text-headline-md font-bold text-on-surface mt-2">4</p>
                </div>
                <div
                    class="p-md rounded-xl bg-surface-container-low border border-outline-variant relative overflow-hidden group hover:border-tertiary transition-colors">
                    <div class="absolute -right-2 -top-2 text-tertiary/5 group-hover:text-tertiary/10 transition-colors">
                        <span class="material-symbols-outlined text-[64px]">checklist</span>
                    </div>
                    <p class="text-on-surface-variant text-label-md uppercase tracking-widest">Open Tasks</p>
                    <p class="text-headline-md font-bold text-on-surface mt-2">28</p>
                </div>
                <div
                    class="p-md rounded-xl bg-surface-container-low border border-outline-variant relative overflow-hidden group hover:border-primary-container transition-colors">
                    <div
                        class="absolute -right-2 -top-2 text-primary-container/5 group-hover:text-primary-container/10 transition-colors">
                        <span class="material-symbols-outlined text-[64px]">task_alt</span>
                    </div>
                    <p class="text-on-surface-variant text-label-md uppercase tracking-widest">Completed</p>
                    <p class="text-headline-md font-bold text-on-surface mt-2">128</p>
                </div>
                <div
                    class="p-md rounded-xl bg-surface-container-low border border-outline-variant relative overflow-hidden group hover:border-secondary-container transition-colors">
                    <div
                        class="absolute -right-2 -top-2 text-secondary-container/5 group-hover:text-secondary-container/10 transition-colors">
                        <span class="material-symbols-outlined text-[64px]">trending_up</span>
                    </div>
                    <p class="text-on-surface-variant text-label-md uppercase tracking-widest">Productivity</p>
                    <p class="text-headline-md font-bold text-on-surface mt-2">94%</p>
                </div>
                <div
                    class="p-md rounded-xl bg-surface-container-low border border-outline-variant relative overflow-hidden group hover:border-tertiary-container transition-colors">
                    <div
                        class="absolute -right-2 -top-2 text-tertiary-container/5 group-hover:text-tertiary-container/10 transition-colors">
                        <span class="material-symbols-outlined text-[64px]">bolt</span>
                    </div>
                    <p class="text-on-surface-variant text-label-md uppercase tracking-widest">Workload</p>
                    <p class="text-headline-md font-bold text-on-surface mt-2">Optimal</p>
                </div>
            </section>
            <!-- Navigation Tabs -->
            <section class="px-xl mt-xl border-b border-outline-variant flex items-center gap-lg">
                <button
                    class="px-2 py-4 border-b-2 border-primary text-primary font-bold text-body-md transition-colors">Overview</button>
                <button
                    class="px-2 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Projects</button>
                <button
                    class="px-2 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Members</button>
                <button
                    class="px-2 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Tasks</button>
                <button
                    class="px-2 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Analytics</button>
                <button
                    class="px-2 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Activity</button>
                <button
                    class="px-2 py-4 border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Settings</button>
            </section>
            <!-- Grid Content for Overview -->
            <section class="p-xl grid grid-cols-12 gap-xl">
                <!-- Left Column: Summary & Activity -->
                <div class="col-span-12 lg:col-span-8 space-y-xl">
                    <!-- Team Summary -->
                    <div class="p-lg bg-surface-container-low border border-outline-variant rounded-2xl">
                        <h3 class="font-headline-sm text-headline-sm font-bold mb-md flex items-center gap-sm">
                            <span class="material-symbols-outlined text-primary">info</span>
                            Team Summary
                        </h3>
                        <div class="space-y-md">
                            <p class="text-body-lg text-on-surface-variant leading-relaxed">
                                Our mission is to maintain the backbone of Apex Task. We focus on low-latency data
                                structures, high-concurrency request handling, and robust database migrations. Currently,
                                the team is optimizing for the Q4 traffic surge.
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-md pt-md">
                                <div class="flex items-start gap-md p-md bg-surface-container rounded-xl">
                                    <div class="p-2 bg-primary/10 rounded-lg">
                                        <span class="material-symbols-outlined text-primary">speed</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-body-md">Infrastructure Goal</p>
                                        <p class="text-on-surface-variant text-label-md">Maintain 99.9% global uptime.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-md p-md bg-surface-container rounded-xl">
                                    <div class="p-2 bg-secondary/10 rounded-lg">
                                        <span class="material-symbols-outlined text-secondary">cloud_done</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-body-md">Efficiency Target</p>
                                        <p class="text-on-surface-variant text-label-md">Reduce API response time by 15%.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Recent Activity -->
                    <div class="p-lg bg-surface-container-low border border-outline-variant rounded-2xl">
                        <div class="flex items-center justify-between mb-lg">
                            <h3 class="font-headline-sm text-headline-sm font-bold flex items-center gap-sm">
                                <span class="material-symbols-outlined text-primary">history</span>
                                Recent Activity
                            </h3>
                            <button class="text-primary text-label-md font-bold hover:underline">View All</button>
                        </div>
                        <div
                            class="space-y-lg relative before:content-[''] before:absolute before:left-5 before:top-2 before:bottom-2 before:w-px before:bg-outline-variant">
                            <!-- Activity Item -->
                            <div class="flex gap-md relative">
                                <div
                                    class="w-10 h-10 rounded-full border-2 border-background bg-surface-container-high overflow-hidden z-10">
                                    <img class="w-full h-full object-cover"
                                        data-alt="Portrait of a developer woman with glasses, smiling, professional digital profile image."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZ6lEQnlqNQP53uBfOHt4SfEU-oLTPwm2Wz91R0RQHqib8SKWyaq6s1aO2QS2rQYzzxa6fzPn2W9SH6OQ6XbiVi9mYIqP-m9GHXwcpovsJtTVXPnY3_urk-FidRHiLdNtO7_iU0TtkEMfOb_NZj0DA-tUGcbaTG9ZdUGKSTX6i3leKn4ofZjmBNWMKqUfITzdIg7G9FwJxxtkW4qHhi5DI5ad-vGGL_Pm-4pwRQZXYncH1D963O83uWQ" />
                                </div>
                                <div class="flex-1 pt-1">
                                    <p class="text-body-md">
                                        <span class="font-bold text-on-surface">Sara Valen</span>
                                        <span class="text-on-surface-variant">completed</span>
                                        <span class="font-medium text-primary">Auth Module Optimization</span>
                                    </p>
                                    <p class="text-label-md text-on-surface-variant mt-1">2 hours ago • Repository:
                                        apex-core</p>
                                </div>
                            </div>
                            <!-- Activity Item -->
                            <div class="flex gap-md relative">
                                <div
                                    class="w-10 h-10 rounded-full border-2 border-background bg-surface-container-high overflow-hidden z-10">
                                    <img class="w-full h-full object-cover"
                                        data-alt="Portrait of a young tech professional man, minimal aesthetics, sharp features, soft dark lighting."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuArl8adfmK77Xi7MFo7T7zO6wcQ8FPJx_XI7vCWw23qCbOQk2x6ojK4aH2ToHADstsbIsVYdo2uF21keNcKMNGA_0lIRzumLXxDmRGel6EM8lWgedhsvADMO1gOi1BzBh4A3mqBj9-OZQfr19HObB3R1OuMXfNNRZMgOalTmGfPlCE7qmpTK3xrWzdLyCjoEB7efz_JCb0AKrBmRFvlAjtexK2dYjV33vzCJB5kGNL2Q962bhWqyp7P0g" />
                                </div>
                                <div class="flex-1 pt-1">
                                    <p class="text-body-md">
                                        <span class="font-bold text-on-surface">Ahmed Chen</span>
                                        <span class="text-on-surface-variant">created</span>
                                        <span class="font-medium text-secondary">Project Alpha: Database Sharding</span>
                                    </p>
                                    <p class="text-label-md text-on-surface-variant mt-1">5 hours ago • Team Announcement
                                    </p>
                                </div>
                            </div>
                            <!-- Activity Item -->
                            <div class="flex gap-md relative">
                                <div
                                    class="w-10 h-10 rounded-full border-2 border-background bg-surface-container-high overflow-hidden z-10 flex items-center justify-center bg-primary">
                                    <span class="material-symbols-outlined text-on-primary text-[20px]"
                                        style="font-variation-settings: 'FILL' 1;">system_update</span>
                                </div>
                                <div class="flex-1 pt-1">
                                    <p class="text-body-md">
                                        <span class="font-bold text-on-surface">System Bot</span>
                                        <span class="text-on-surface-variant">deployed</span>
                                        <span class="font-medium text-tertiary">Hotfix v2.4.1</span>
                                    </p>
                                    <p class="text-label-md text-on-surface-variant mt-1">Yesterday • Production Environment
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Column: Deadlines & Quick Stats -->
                <div class="col-span-12 lg:col-span-4 space-y-xl">
                    <!-- Upcoming Deadlines -->
                    <div class="p-lg bg-surface-container-low border border-outline-variant rounded-2xl">
                        <h3 class="font-headline-sm text-headline-sm font-bold mb-lg flex items-center gap-sm">
                            <span class="material-symbols-outlined text-primary">event_upcoming</span>
                            Deadlines
                        </h3>
                        <div class="space-y-md">
                            <div
                                class="p-md bg-surface-container rounded-xl border-l-4 border-error hover:bg-surface-variant/30 transition-colors cursor-pointer group">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="font-bold text-on-surface">API Migration</p>
                                    <span class="text-error text-[10px] font-bold uppercase tracking-widest">Oct 24</span>
                                </div>
                                <p class="text-on-surface-variant text-label-md">Switching legacy endpoints to GraphQL.</p>
                                <div class="mt-3 flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full border border-surface bg-slate-500 overflow-hidden">
                                        <img class="w-full h-full object-cover" data-alt="Small avatar of a team member."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXhUR4kwi6IJMGuSehaHV-L7jlJ228OXN3c-fRBR9rDtA5oiMhkaNKXYsXOMnjIXRkYdR_RcYRwacHgn2rCvcuYodqHM1G44sdHvXwZQ1WNtpzaSIfSvjY4UnIDoFarEEvFk1GVjL8CEKjNZfrHKweJEyX5nP4-AKU-SdLBQKFu1eLt1WKgTwpBG6iZqFo2kz6SdRpoWxZkjQ1cVPFOwbeGYBqmY512OB-bSl9L2ddq0r8Otzw8wYnkA" />
                                    </div>
                                    <div class="w-6 h-6 rounded-full border border-surface bg-slate-400 overflow-hidden">
                                        <img class="w-full h-full object-cover" data-alt="Small avatar of a team member."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjW5cZWikdfdhEIN8aCaiY6IHlYlfBRxfGOW-TMK1ZHKQ48-FO0bKlbcZuNDhp86MZbQC0bACviJ2ku1slGNsgCbl-LT04WCdp9qZWYjQ5ow9bT9PFx2o_SRSo5guvMfGDyrqZvcwVjo9e7NJ7EMfGttrzNMYsfJIT4opNqzzlhIa1PoYkwsxDuawXV_RyefbsGvGzfzFPlq-F3M_P-ZXxeo1jhgsEzfh79Xxz-PvoEagjee8MZ8a5IQ" />
                                    </div>
                                    <div
                                        class="w-6 h-6 rounded-full border border-surface bg-surface-container-highest flex items-center justify-center text-[8px]">
                                        +3</div>
                                </div>
                            </div>
                            <div
                                class="p-md bg-surface-container rounded-xl border-l-4 border-secondary hover:bg-surface-variant/30 transition-colors cursor-pointer group">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="font-bold text-on-surface">Dashboard Refresh</p>
                                    <span class="text-secondary text-[10px] font-bold uppercase tracking-widest">Oct
                                        30</span>
                                </div>
                                <p class="text-on-surface-variant text-label-md">Visual update for the metrics pane.</p>
                                <div class="mt-3 flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full border border-surface bg-slate-500 overflow-hidden">
                                        <img class="w-full h-full object-cover" data-alt="Small avatar of a team member."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDt-hr7YgO2E2ueY-j9RLB50_Hy6ek7L9xwUws60OxHL-OoPnQW1WeJM7UVRQYRiP0tUUcUawKgJyRH1W0vs2pX0XQqPVpQBBbu5zUHA-S9h9P0OyPMcIXLbrcCBUFBH7wQTQQvYl1SJ8o621U_M_X6irEus6rGWxgQadE_U-7zxZXvJKSd5t93UwfsNvQ4ZqxCxm062JIdoaEI9mZRcjyLxW_gB6ypy6LHt0EQHqx6McBmXuRLIPf5vA" />
                                    </div>
                                    <div
                                        class="w-6 h-6 rounded-full border border-surface bg-surface-container-highest flex items-center justify-center text-[8px]">
                                        +1</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Weekly Productivity -->
                    <div class="p-lg bg-surface-container-low border border-outline-variant rounded-2xl">
                        <h3 class="font-headline-sm text-headline-sm font-bold mb-md flex items-center gap-sm">
                            <span class="material-symbols-outlined text-primary">query_stats</span>
                            Productivity
                        </h3>
                        <div class="h-32 flex items-end justify-between gap-2 px-2 mt-8">
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-primary h-[60%] rounded-t-sm group-hover:h-[65%] transition-all">
                                </div>
                                <p class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant">M
                                </p>
                            </div>
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-primary h-[85%] rounded-t-sm group-hover:h-[90%] transition-all">
                                </div>
                                <p class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant">T
                                </p>
                            </div>
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-primary h-[45%] rounded-t-sm group-hover:h-[50%] transition-all">
                                </div>
                                <p class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant">W
                                </p>
                            </div>
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-primary h-[95%] rounded-t-sm group-hover:h-[100%] transition-all">
                                </div>
                                <p
                                    class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant font-bold text-primary">
                                    T</p>
                            </div>
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div
                                    class="absolute bottom-0 left-0 right-0 bg-primary h-[70%] rounded-t-sm group-hover:h-[75%] transition-all">
                                </div>
                                <p class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant">F
                                </p>
                            </div>
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div class="absolute bottom-0 left-0 right-0 bg-outline-variant h-[30%] rounded-t-sm"></div>
                                <p class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant">S
                                </p>
                            </div>
                            <div class="flex-1 bg-surface-variant/30 rounded-t-sm relative group">
                                <div class="absolute bottom-0 left-0 right-0 bg-outline-variant h-[20%] rounded-t-sm"></div>
                                <p class="absolute -top-6 left-1/2 -translate-x-1/2 text-[10px] text-on-surface-variant">S
                                </p>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-outline-variant">
                            <p class="text-label-md text-on-surface-variant text-center">Peak productivity reached on <span
                                    class="text-on-surface font-bold">Thursday</span></p>
                        </div>
                    </div>
                    <!-- Workload Distribution -->
                    <div class="p-lg bg-surface-container-low border border-outline-variant rounded-2xl">
                        <h3 class="font-headline-sm text-headline-sm font-bold mb-lg flex items-center gap-sm">
                            <span class="material-symbols-outlined text-primary">pie_chart</span>
                            Distribution
                        </h3>
                        <div class="space-y-sm">
                            <div class="flex justify-between items-center text-label-md mb-1">
                                <span class="text-on-surface-variant">Feature Dev</span>
                                <span class="text-on-surface">45%</span>
                            </div>
                            <div class="h-1.5 w-full bg-surface-variant rounded-full overflow-hidden">
                                <div class="h-full bg-primary w-[45%]"></div>
                            </div>
                            <div class="flex justify-between items-center text-label-md mt-4 mb-1">
                                <span class="text-on-surface-variant">Bug Fixing</span>
                                <span class="text-on-surface">30%</span>
                            </div>
                            <div class="h-1.5 w-full bg-surface-variant rounded-full overflow-hidden">
                                <div class="h-full bg-secondary w-[30%]"></div>
                            </div>
                            <div class="flex justify-between items-center text-label-md mt-4 mb-1">
                                <span class="text-on-surface-variant">Infrastructure</span>
                                <span class="text-on-surface">25%</span>
                            </div>
                            <div class="h-1.5 w-full bg-surface-variant rounded-full overflow-hidden">
                                <div class="h-full bg-tertiary w-[25%]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <!-- Command Palette Hint (Floating) -->
    <div
        class="fixed bottom-lg right-lg flex items-center gap-sm px-md py-sm glass rounded-xl border border-outline-variant shadow-2xl z-50">
        <span class="text-label-md text-on-surface-variant">Press</span>
        <div class="flex items-center gap-1">
            <kbd
                class="px-1.5 py-0.5 bg-surface-container-highest rounded text-[10px] border border-outline font-code">⌘</kbd>
            <kbd
                class="px-1.5 py-0.5 bg-surface-container-highest rounded text-[10px] border border-outline font-code">K</kbd>
        </div>
        <span class="text-label-md text-on-surface-variant">for quick actions</span>
    </div>
@endsection