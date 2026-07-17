@extends('layouts.dashboard')

@section('title', 'Notifications | Apex Task')

@php $active = NULL; @endphp

@section('page')
    <!-- Side Navigation Shell -->

    <!-- Top AppBar Shell -->

    <!-- Main Content Canvas -->
    <main class="ml-[240px] pt-[64px] min-h-screen bg-surface-container-lowest">
        <div class="max-w-[1000px] mx-auto px-gutter py-xl">
            <!-- Header Section -->
            <div class="flex items-end justify-between mb-xl">
                <div>
                    <nav class="flex gap-2 mb-2">
                        <span class="text-on-surface-variant font-label-md text-label-md">Main Dashboard</span>
                        <span class="text-on-surface-variant font-label-md text-label-md">/</span>
                        <span class="text-primary font-label-md text-label-md">Notifications</span>
                    </nav>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Notifications</h2>
                </div>
                <div class="flex gap-2">
                    <button
                        class="px-4 py-2 text-body-md font-medium text-on-surface-variant hover:text-on-surface transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">done_all</span>
                        Mark all as read
                    </button>
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">
                        <span class="material-symbols-outlined">filter_list</span>
                    </button>
                </div>
            </div>
            <!-- Tabs -->
            <div class="flex border-b border-outline-variant/20 mb-lg overflow-x-auto scrollbar-hide">
                <button
                    class="px-md py-sm border-b-2 border-primary text-primary font-bold text-body-md whitespace-nowrap">All
                    Notifications</button>
                <button
                    class="px-md py-sm border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md whitespace-nowrap transition-colors flex items-center gap-2">
                    Unread
                    <span
                        class="px-1.5 py-0.5 bg-primary-container text-on-primary-container text-[10px] rounded-full">12</span>
                </button>
                <button
                    class="px-md py-sm border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md whitespace-nowrap transition-colors">Mentions</button>
                <button
                    class="px-md py-sm border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md whitespace-nowrap transition-colors">System</button>
            </div>
            <!-- Notifications List -->
            <div class="space-y-xl">
                <!-- Group: Today -->
                <section>
                    <div class="flex items-center gap-md mb-md">
                        <h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-[0.1em]">Today
                        </h3>
                        <div class="h-[1px] flex-1 bg-outline-variant/20"></div>
                    </div>
                    <div class="space-y-sm">
                        <!-- Notification Card: Mention -->
                        <div
                            class="group bg-surface border border-outline-variant/10 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200 relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
                            <div
                                class="w-10 h-10 rounded-full flex-shrink-0 border border-outline-variant/20 overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    data-alt="A close-up professional avatar of a woman with glasses and dark hair, Sarah Chen. She is smiling warmly against a soft-focus office background with warm wooden textures. The aesthetic is clean, modern, and professional."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNFAQCun40-G0VZ48cQKj1qj_L1NuiUhGA3EAUDuP3JQwRnc08suvS474v1kiulMRCSpmpDGSvTQ9L3iEO2yL89Dq08eEC_iAzpI1nWxTy_0NETqclFvT0a1eF7lsrjpilyXVpvSQ_F3NAEg-QVxgJxWkFj3mRsGVBsTs_ripNwjc7flgCJTbn2ETLEBnr6M2PxUTbLmrWJenY6npUo1ahXW1Ea-HW1tanJM28JTvSaJe_parFE33YZg" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-body-md font-bold text-on-surface truncate">Sarah Chen mentioned you in
                                        <span class="text-primary cursor-pointer hover:underline">API Authentication</span>
                                    </h4>
                                    <span class="text-[12px] text-on-surface-variant whitespace-nowrap">2m ago</span>
                                </div>
                                <p class="text-body-md text-on-surface-variant line-clamp-1 mb-2">"Hey @user, can you take a
                                    look at the middleware changes? I think we might need to update the JWT secret rotation
                                    logic."</p>
                                <div class="flex items-center gap-4">
                                    <button
                                        class="text-label-md font-bold text-primary hover:text-primary-container transition-colors flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">reply</span> Reply
                                    </button>
                                    <button
                                        class="text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-colors">Mark
                                        as read</button>
                                </div>
                            </div>
                        </div>
                        <!-- Notification Card: Task Assigned -->
                        <div
                            class="group bg-surface border border-outline-variant/10 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200 relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
                            <div
                                class="w-10 h-10 rounded-xl bg-secondary-container/20 flex items-center justify-center flex-shrink-0 text-secondary">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">assignment_ind</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-body-md font-bold text-on-surface">New task assigned: <span
                                            class="text-primary hover:underline cursor-pointer">Implement Webhook
                                            Security</span></h4>
                                    <span class="text-[12px] text-on-surface-variant">45m ago</span>
                                </div>
                                <p class="text-body-md text-on-surface-variant mb-2">Assigned by <span
                                        class="font-medium text-on-surface">Marcus Thorne</span> in Backend Infrastructure.
                                </p>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="px-2 py-0.5 rounded bg-error-container/20 text-error text-[10px] font-bold uppercase tracking-wider border border-error/20">High
                                        Priority</span>
                                    <button
                                        class="text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-colors">Mark
                                        as read</button>
                                </div>
                            </div>
                        </div>
                        <!-- Notification Card: System/Security -->
                        <div
                            class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200 grayscale-[0.5] opacity-80">
                            <div
                                class="w-10 h-10 rounded-xl bg-tertiary-container/20 flex items-center justify-center flex-shrink-0 text-tertiary">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">security</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-body-md font-bold text-on-surface">Security Alert: New Login</h4>
                                    <span class="text-[12px] text-on-surface-variant">3h ago</span>
                                </div>
                                <p class="text-body-md text-on-surface-variant">A new login was detected from Chrome on
                                    macOS (San Francisco, US).</p>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Group: Yesterday -->
                <section>
                    <div class="flex items-center gap-md mb-md">
                        <h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-[0.1em]">Yesterday
                        </h3>
                        <div class="h-[1px] flex-1 bg-outline-variant/20"></div>
                    </div>
                    <div class="space-y-sm">
                        <!-- Notification Card: Deadline -->
                        <div
                            class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200">
                            <div
                                class="w-10 h-10 rounded-xl bg-error-container/20 flex items-center justify-center flex-shrink-0 text-error">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">alarm</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-body-md font-bold text-on-surface">Deadline Approaching: <span
                                            class="text-primary">Q3 Performance Audit</span></h4>
                                    <span class="text-[12px] text-on-surface-variant">Yesterday, 4:12 PM</span>
                                </div>
                                <p class="text-body-md text-on-surface-variant">The audit report is due in 24 hours. Please
                                    ensure all project logs are finalized.</p>
                            </div>
                        </div>
                        <!-- Notification Card: Comment -->
                        <div
                            class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200">
                            <div
                                class="w-10 h-10 rounded-full flex-shrink-0 border border-outline-variant/20 overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    data-alt="A creative professional portrait of a man with a beard and artistic glasses, Alex Rivera. He's wearing a denim shirt, and the background is a blurred design studio with colorful posters and warm lights. The mood is creative and friendly."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAMqfmQF3IE36vk6c-TnCwUB9jf7fqbiBcFPeIwF4aBF3daPBYSais_ukbNCsP5lpu6wIS7UQ7xmdtDUdPiQC64u9lEMFa7OqJEQYmLd70RgaXgRoSS2sJHsz1thc4q7RC4tkVHGi1RwRSDZGHOV_5kXdFeVogmGYBLhHdsMVqAncjMx1hzTR5HNqYtLBgwrGIsEqJbJGMlpsqTBlC6AvHczPO4ik9RVhPSZ7mskwcSwRP5KXJ5weTp_g" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-body-md font-bold text-on-surface">Alex Rivera commented on your design
                                    </h4>
                                    <span class="text-[12px] text-on-surface-variant">Yesterday, 2:30 PM</span>
                                </div>
                                <p class="text-body-md text-on-surface-variant mb-2">"The new spacing tokens look great!
                                    I've updated the Figma file to reflect these changes."</p>
                                <div class="flex items-center gap-4">
                                    <button
                                        class="text-label-md font-bold text-primary hover:text-primary-container transition-colors">View
                                        comment</button>
                                </div>
                            </div>
                        </div>
                        <!-- Notification Card: Task Done -->
                        <div
                            class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200">
                            <div
                                class="w-10 h-10 rounded-xl bg-on-primary-fixed-variant/20 flex items-center justify-center flex-shrink-0 text-primary">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-body-md font-bold text-on-surface">Task Completed: <span
                                            class="text-primary">Stripe Integration Sandbox</span></h4>
                                    <span class="text-[12px] text-on-surface-variant">Yesterday, 9:05 AM</span>
                                </div>
                                <p class="text-body-md text-on-surface-variant">Jordan Lee moved this task to 'Done' in the
                                    Payments Pipeline.</p>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Footer / Pagination -->
                <div class="flex items-center justify-center pt-xl">
                    <button
                        class="px-gutter py-md bg-surface-container-high border border-outline-variant/20 rounded-xl text-on-surface font-bold text-body-md hover:bg-surface-container-highest transition-all active:scale-[0.98]">
                        Load older notifications
                    </button>
                </div>
            </div>
        </div>
    </main>
    <!-- Floating Command Palette Hint -->
    <div class="fixed bottom-gutter right-gutter z-50">
        <button
            class="flex items-center gap-md bg-primary text-on-primary px-lg py-md rounded-2xl shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all group"
            id="commandPaletteBtn">
            <span class="material-symbols-outlined group-hover:rotate-12 transition-transform">bolt</span>
            <span class="font-bold text-body-md">Quick Actions</span>
            <kbd
                class="hidden md:inline-flex items-center justify-center px-1.5 py-0.5 bg-on-primary/10 text-on-primary text-[10px] rounded border border-on-primary/20 font-code">⌘P</kbd>
        </button>
    </div>
    <!-- Micro-interaction Scripts -->
    <script>
        // Simple notification card interactions
        document.querySelectorAll('.group').forEach(card => {
            card.addEventListener('click', function (e) {
                // If the user didn't click a button specifically, toggle a read state
                if (!e.target.closest('button')) {
                    const blueBar = this.querySelector('.absolute.bg-primary');
                    if (blueBar) {
                        blueBar.style.width = '0';
                        this.style.opacity = '0.7';
                        this.style.filter = 'grayscale(0.5)';
                    }
                }
            });
        });

        // Search bar interaction
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('ring-1', 'ring-primary/30');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('ring-1', 'ring-primary/30');
        });

        // Tab switching logic (visual only)
        const tabs = document.querySelectorAll('.flex.border-b button');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => {
                    t.classList.remove('border-primary', 'text-primary', 'font-bold');
                    t.classList.add('border-transparent', 'text-on-surface-variant', 'font-medium');
                });
                tab.classList.add('border-primary', 'text-primary', 'font-bold');
                tab.classList.remove('border-transparent', 'text-on-surface-variant', 'font-medium');
            });
        });
    </script>
@endsection