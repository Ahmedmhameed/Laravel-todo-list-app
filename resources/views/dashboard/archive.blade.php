@extends('layouts.dashboard')

@section('title', 'Archive - Apex Task')

@php $active = NULL; @endphp

@section('page')
    <!-- Side Navigation -->

    <!-- Main Content Area -->
    <main class="ml-[240px] min-h-screen flex flex-col">
        <!-- Top App Bar -->

        <!-- Archive Content -->
        <div class="flex-1 p-gutter max-w-7xl mx-auto w-full">
            <div class="flex items-baseline justify-between mb-xl">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-background mb-1">Archive</h2>
                    <p class="text-on-surface-variant font-body-md text-body-md">Manage your historical data and completed
                        long-term assets.</p>
                </div>
                <button
                    class="text-error font-label-md text-label-md flex items-center gap-xs hover:bg-error/10 px-md py-sm rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[18px]">delete_sweep</span>
                    Empty Trash
                </button>
            </div>
            <!-- Tabs Interface -->
            <div class="flex border-b border-outline-variant/20 mb-lg">
                <button class="px-xl py-md font-body-md text-body-md tab-active transition-all" id="tab-tasks"
                    onclick="switchTab('tasks')">
                    Archived Tasks <span class="ml-1 text-on-surface-variant font-normal">(42)</span>
                </button>
                <button
                    class="px-xl py-md font-body-md text-body-md text-on-surface-variant hover:text-on-surface transition-all"
                    id="tab-projects" onclick="switchTab('projects')">
                    Archived Projects <span class="ml-1 text-on-surface-variant font-normal">(12)</span>
                </button>
            </div>
            <!-- Archived Tasks Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-md" id="content-tasks">
                <!-- Task Card 1 -->
                <div class="glass-card p-md rounded-xl flex flex-col gap-md group">
                    <div class="flex justify-between items-start">
                        <span
                            class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Bug
                            Fix</span>
                        <div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-1 hover:text-primary transition-colors" title="Restore"><span
                                    class="material-symbols-outlined text-[20px]">unarchive</span></button>
                            <button class="p-1 hover:text-error transition-colors" title="Delete Permanently"><span
                                    class="material-symbols-outlined text-[20px]">delete</span></button>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Refactor Authentication Flow
                        </h3>
                        <p class="text-on-surface-variant text-body-md line-clamp-2">Legacy auth system cleanup after the
                            migration to OAuth 2.0 implementation last quarter.</p>
                    </div>
                    <div class="mt-auto pt-md border-t border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                            <span>Archived on Oct 14, 2023</span>
                        </div>
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">person</span>
                            <span>Archived by Sarah Chen</span>
                        </div>
                    </div>
                </div>
                <!-- Task Card 2 -->
                <div class="glass-card p-md rounded-xl flex flex-col gap-md group">
                    <div class="flex justify-between items-start">
                        <span
                            class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Design</span>
                        <div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-1 hover:text-primary transition-colors"><span
                                    class="material-symbols-outlined text-[20px]">unarchive</span></button>
                            <button class="p-1 hover:text-error transition-colors"><span
                                    class="material-symbols-outlined text-[20px]">delete</span></button>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Mobile App Mockups V1</h3>
                        <p class="text-on-surface-variant text-body-md line-clamp-2">Initial sketches and high-fidelity
                            prototypes for the iOS 14 release period.</p>
                    </div>
                    <div class="mt-auto pt-md border-t border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                            <span>Archived on Sept 28, 2023</span>
                        </div>
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">person</span>
                            <span>Archived by Marcus Thorne</span>
                        </div>
                    </div>
                </div>
                <!-- Task Card 3 -->
                <div class="glass-card p-md rounded-xl flex flex-col gap-md group">
                    <div class="flex justify-between items-start">
                        <span
                            class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Internal</span>
                        <div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-1 hover:text-primary transition-colors"><span
                                    class="material-symbols-outlined text-[20px]">unarchive</span></button>
                            <button class="p-1 hover:text-error transition-colors"><span
                                    class="material-symbols-outlined text-[20px]">delete</span></button>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Team Offsite Logistics</h3>
                        <p class="text-on-surface-variant text-body-md line-clamp-2">Planning documentation for the Lake
                            Tahoe offsite which happened in August.</p>
                    </div>
                    <div class="mt-auto pt-md border-t border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                            <span>Archived on Aug 20, 2023</span>
                        </div>
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">person</span>
                            <span>Archived by Alex Rivera</span>
                        </div>
                    </div>
                </div>
                <!-- Task Card 4 -->
                <div class="glass-card p-md rounded-xl flex flex-col gap-md group">
                    <div class="flex justify-between items-start">
                        <span
                            class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">DevOps</span>
                        <div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-1 hover:text-primary transition-colors"><span
                                    class="material-symbols-outlined text-[20px]">unarchive</span></button>
                            <button class="p-1 hover:text-error transition-colors"><span
                                    class="material-symbols-outlined text-[20px]">delete</span></button>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Staging Server Migration</h3>
                        <p class="text-on-surface-variant text-body-md line-clamp-2">Complete history of scripts and logs
                            for the AWS to GCP migration phase 1.</p>
                    </div>
                    <div class="mt-auto pt-md border-t border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                            <span>Archived on Nov 2, 2023</span>
                        </div>
                        <div class="flex items-center gap-sm text-[11px] text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">person</span>
                            <span>Archived by Sarah Chen</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Archived Projects Grid (Hidden by Default) -->
            <div class="hidden grid grid-cols-1 md:grid-cols-2 gap-lg" id="content-projects">
                <!-- Project Card 1 -->
                <div class="glass-card p-lg rounded-xl flex flex-col gap-md border-l-4 border-l-primary/40 group">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-md">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[32px]">hub</span>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface">Nexus Integration</h3>
                                <p class="text-on-surface-variant text-body-md">Completed project: Enterprise sync engine
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-sm">
                            <button
                                class="px-md py-sm bg-primary/10 text-primary rounded-lg font-bold text-xs hover:bg-primary hover:text-on-primary transition-all active:scale-[0.95]">Restore</button>
                            <button
                                class="px-md py-sm bg-error/10 text-error rounded-lg font-bold text-xs hover:bg-error hover:text-on-error transition-all active:scale-[0.95]">Delete</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-md py-md bg-surface-container-lowest/30 rounded-lg px-md">
                        <div class="text-center">
                            <p class="text-on-surface-variant text-[10px] uppercase font-bold">Tasks</p>
                            <p class="text-on-surface font-headline-sm">158</p>
                        </div>
                        <div class="text-center border-x border-outline-variant/20">
                            <p class="text-on-surface-variant text-[10px] uppercase font-bold">Duration</p>
                            <p class="text-on-surface font-headline-sm">6mo</p>
                        </div>
                        <div class="text-center">
                            <p class="text-on-surface-variant text-[10px] uppercase font-bold">Collaborators</p>
                            <p class="text-on-surface font-headline-sm">12</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant text-xs mt-2">
                        <span>Archived on Dec 20, 2023</span>
                        <span class="flex items-center gap-1 font-bold"><span
                                class="material-symbols-outlined text-[16px]">account_circle</span> Admin User</span>
                    </div>
                </div>
                <!-- Project Card 2 -->
                <div class="glass-card p-lg rounded-xl flex flex-col gap-md border-l-4 border-l-tertiary/40 group">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-md">
                            <div class="w-12 h-12 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                                <span class="material-symbols-outlined text-[32px]">architecture</span>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface">Redesign 2022</h3>
                                <p class="text-on-surface-variant text-body-md">Completed project: Branding &amp; Identity
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-sm">
                            <button
                                class="px-md py-sm bg-primary/10 text-primary rounded-lg font-bold text-xs hover:bg-primary hover:text-on-primary transition-all active:scale-[0.95]">Restore</button>
                            <button
                                class="px-md py-sm bg-error/10 text-error rounded-lg font-bold text-xs hover:bg-error hover:text-on-error transition-all active:scale-[0.95]">Delete</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-md py-md bg-surface-container-lowest/30 rounded-lg px-md">
                        <div class="text-center">
                            <p class="text-on-surface-variant text-[10px] uppercase font-bold">Tasks</p>
                            <p class="text-on-surface font-headline-sm">84</p>
                        </div>
                        <div class="text-center border-x border-outline-variant/20">
                            <p class="text-on-surface-variant text-[10px] uppercase font-bold">Duration</p>
                            <p class="text-on-surface font-headline-sm">3mo</p>
                        </div>
                        <div class="text-center">
                            <p class="text-on-surface-variant text-[10px] uppercase font-bold">Collaborators</p>
                            <p class="text-on-surface font-headline-sm">4</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant text-xs mt-2">
                        <span>Archived on Jan 05, 2023</span>
                        <span class="flex items-center gap-1 font-bold"><span
                                class="material-symbols-outlined text-[16px]">account_circle</span> Marcus Thorne</span>
                    </div>
                </div>
            </div>
            <!-- Empty State (Placeholder) -->
            <div class="hidden flex-col items-center justify-center py-2xl opacity-50" id="empty-state">
                <span class="material-symbols-outlined text-[64px] mb-md">inventory_2</span>
                <p class="font-headline-md text-headline-md">No items found</p>
                <p class="text-on-surface-variant font-body-md">Try adjusting your filters or search terms</p>
            </div>
        </div>
        <!-- Footer Background Asset -->
        <div class="fixed bottom-0 right-0 w-[600px] h-[600px] pointer-events-none opacity-20 -mr-[300px] -mb-[300px] z-0">

        </div>
    </main>
    <script>
        function switchTab(tab) {
            const taskTab = document.getElementById('tab-tasks');
            const projTab = document.getElementById('tab-projects');
            const taskContent = document.getElementById('content-tasks');
            const projContent = document.getElementById('content-projects');

            if (tab === 'tasks') {
                taskTab.classList.add('tab-active', 'text-primary');
                taskTab.classList.remove('text-on-surface-variant');
                projTab.classList.remove('tab-active', 'text-primary');
                projTab.classList.add('text-on-surface-variant');

                taskContent.classList.remove('hidden');
                taskContent.classList.add('grid');
                projContent.classList.add('hidden');
                projContent.classList.remove('grid');
            } else {
                projTab.classList.add('tab-active', 'text-primary');
                projTab.classList.remove('text-on-surface-variant');
                taskTab.classList.remove('tab-active', 'text-primary');
                taskTab.classList.add('text-on-surface-variant');

                projContent.classList.remove('hidden');
                projContent.classList.add('grid');
                taskContent.classList.add('hidden');
                taskContent.classList.remove('grid');
            }
        }

        // Simple interactive micro-effect for cards
        document.querySelectorAll('.glass-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
            });
        });
    </script>
@endsection