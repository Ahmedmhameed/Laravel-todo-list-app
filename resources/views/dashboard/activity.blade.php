@extends('layouts.dashboard')

@section('title', 'Activity Timeline - Apex Task')

@php $active = NULL; @endphp

@section('page')
    <!-- Side Navigation Shell -->

    <!-- Top App Bar -->

    <!-- Main Content Canvas -->
    <main class="ml-[240px] pt-[64px] min-h-screen">
        <div class="p-gutter max-w-5xl mx-auto">
            <!-- Page Header -->
            <div class="flex items-end justify-between mb-xl">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Activity Timeline</h2>
                    <p class="text-on-surface-variant font-body-md text-body-md">Review every pulse of your workspace
                        productivity.</p>
                </div>
                <div class="flex gap-sm">
                    <button
                        class="px-md py-sm bg-surface-container text-on-surface-variant border border-outline-variant/30 rounded-xl font-label-md text-label-md flex items-center gap-xs hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[18px]">filter_list</span> Filter
                    </button>
                    <button
                        class="px-md py-sm bg-surface-container text-on-surface-variant border border-outline-variant/30 rounded-xl font-label-md text-label-md flex items-center gap-xs hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[18px]">download</span> Export
                    </button>
                </div>
            </div>
            <!-- Timeline Content -->
            <div class="space-y-2xl relative">
                <!-- Timeline Vertical Line -->
                <div class="absolute left-[23px] top-4 bottom-0 w-[2px] timeline-gradient opacity-30 rounded-full"></div>
                <!-- Date Group: Today -->
                <section>
                    <div class="flex items-center gap-md mb-xl relative z-10">
                        <div
                            class="w-12 h-12 rounded-full bg-surface-container border border-outline-variant/30 flex items-center justify-center shadow-lg">
                            <span class="material-symbols-outlined text-primary">calendar_today</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm text-primary uppercase tracking-widest opacity-80">
                            Today</h3>
                    </div>
                    <div class="ml-12 space-y-lg">
                        <!-- Event 1: Project Update -->
                        <div
                            class="glass-card p-md rounded-2xl flex gap-md items-start transition-all duration-300 hover:translate-x-1 hover:border-primary/50 group">
                            <img class="w-10 h-10 rounded-full border border-outline-variant/20"
                                data-alt="Close-up avatar of a female product manager with a bright smile, natural lighting, professional and modern style, wearing a cream sweater. Cinematic lighting, bokeh background of a modern office environment with indigo accents."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJ_EK1Vi1RalUtjUUypNwohPM0HKWqnFPRg6JrU5Zps-ovPV-Lgo_xpkmLB4eTah3-BJlkjK5HyZdSrKCj5ydkOG7sAkmNqRezW_7-iFI4OFX29OD_t6wCT5U0GQmM7Pm260h3CsZrtcW5X6n85di__-YzfyqzfY--eNhBOcAWDkPh1fz0JNmZu8FUFJSHj-kDaPyjVfhZfiwnzl2rDhyEy_yV56XwxNeSAU3XdNmw2qzXhnre_ZnO-A" />
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-on-surface font-body-md text-body-md">
                                        <span class="font-bold">Sarah Jenkins</span> moved <span
                                            class="font-bold text-primary">Mobile Onboarding</span> to <span
                                            class="px-sm py-[2px] bg-secondary-container/20 text-secondary border border-secondary-container rounded-md text-[10px] font-bold">Review</span>
                                    </p>
                                    <span class="text-on-surface-variant font-label-md text-label-md">24m ago</span>
                                </div>
                                <div
                                    class="mt-sm p-sm bg-surface-container-lowest rounded-lg border border-outline-variant/10">
                                    <p class="text-on-surface-variant font-body-md text-body-md italic text-sm">"Finished
                                        the Lottie animations for the welcome screens. Ready for final QA."</p>
                                </div>
                                <div class="mt-md flex gap-sm">
                                    <a class="text-primary font-label-md text-label-md flex items-center gap-xs hover:underline"
                                        href="#">
                                        View Project <span
                                            class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- Event 2: Task Creation -->
                        <div
                            class="glass-card p-md rounded-2xl flex gap-md items-start transition-all duration-300 hover:translate-x-1 hover:border-primary/50 group">
                            <div
                                class="w-10 h-10 rounded-full bg-primary-container/20 flex items-center justify-center text-primary font-bold">
                                AJ</div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-on-surface font-body-md text-body-md">
                                        <span class="font-bold">Alex Johnson</span> created <span
                                            class="font-bold text-primary">API Endpoint Security Audit</span>
                                    </p>
                                    <span class="text-on-surface-variant font-label-md text-label-md">2h ago</span>
                                </div>
                                <div class="mt-md flex gap-sm items-center">
                                    <span
                                        class="px-sm py-[2px] bg-error-container/20 text-error border border-error-container/50 rounded-full text-[10px] font-bold flex items-center gap-xs uppercase">
                                        <span class="w-1.5 h-1.5 bg-error rounded-full"></span> High Priority
                                    </span>
                                    <span class="text-on-surface-variant text-[11px]">•</span>
                                    <a class="text-primary font-label-md text-label-md hover:underline" href="#">Open
                                        Task</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Date Group: Yesterday -->
                <section>
                    <div class="flex items-center gap-md mb-xl relative z-10">
                        <div
                            class="w-12 h-12 rounded-full bg-surface-container border border-outline-variant/30 flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-surface-variant">history</span>
                        </div>
                        <h3
                            class="font-headline-sm text-headline-sm text-on-surface-variant uppercase tracking-widest opacity-60">
                            Yesterday</h3>
                    </div>
                    <div class="ml-12 space-y-lg">
                        <!-- Event 3: Team Join -->
                        <div
                            class="glass-card p-md rounded-2xl flex gap-md items-start transition-all duration-300 hover:translate-x-1 hover:border-primary/50 group">
                            <img class="w-10 h-10 rounded-full border border-outline-variant/20"
                                data-alt="Artistic profile picture of a male software engineer, side profile, cool blue and dark background lighting, wearing a tactical tech-wear jacket. Minimal and sharp aesthetic with high contrast shadow details."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkYOzO26geblevvSk5Qpji4zoXzXY9-vkqkGPowSi4Kg9LfgA5_iNOYweHRpndCs40JWR4stld8KR7-jH-uob8FPFq0jWcgiW_lpg2vbe57HSzfQqD0c8svRdgQJ3vuirh3jRtoJ4WlGI37UIjAMtQ9DNY-yDq-Z-lBI3l7bQsu_bePalB_iRuxw9Y3smlpp2WfTgPh7--5-1oQI4WMEGx2YtAiih3XNGcKd-Gd8lt079KAlR2clXZ4w" />
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-on-surface font-body-md text-body-md">
                                        <span class="font-bold">David Chen</span> joined the <span
                                            class="font-bold text-primary">Core Infrastructure</span> team
                                    </p>
                                    <span class="text-on-surface-variant font-label-md text-label-md">1d ago</span>
                                </div>
                                <div class="mt-md flex -space-x-2">
                                    <div
                                        class="w-6 h-6 rounded-full border-2 border-surface bg-primary-container/40 flex items-center justify-center text-[10px]">
                                        SC</div>
                                    <div
                                        class="w-6 h-6 rounded-full border-2 border-surface bg-secondary-container/40 flex items-center justify-center text-[10px]">
                                        MW</div>
                                    <div
                                        class="w-6 h-6 rounded-full border-2 border-surface bg-tertiary-container/40 flex items-center justify-center text-[10px]">
                                        +8</div>
                                </div>
                            </div>
                        </div>
                        <!-- Event 4: Status Change -->
                        <div
                            class="glass-card p-md rounded-2xl flex gap-md items-start transition-all duration-300 hover:translate-x-1 hover:border-primary/50 group">
                            <img class="w-10 h-10 rounded-full border border-outline-variant/20"
                                data-alt="Portrait of a young creative professional woman with curly hair, wearing a stylish denim jacket, soft afternoon sunlight coming from a window. The style is modern, approachable, and high-fidelity, set against a minimal concrete wall background."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBHjJQ0BJ4pqy0zPyT0iCS6xuiDrRQwynCZqn16lfksXw6X5jCXr3y0JRxwtbptt3LGDiUrnyfeh5TksT2cvitU-Y_5Rcv1dlAXeYoIDE4zbesNalx83k_s-Iui_kxkerwegmTRkTyKM0wNctnSuc-AHgp0wspqHRxBJePoSCHTxrXi8PDr4t7k8gtFBPAmbiJBX5n6eTdi4oZzAzDyOsE-NQ8XBtZ_IERbZ0LmV5zfsGDvcrK-mvk4rg" />
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-on-surface font-body-md text-body-md">
                                        <span class="font-bold">Elena Rodriguez</span> completed task <span
                                            class="font-bold text-primary line-through opacity-50">Draft Q4 Budget
                                            Proposal</span>
                                    </p>
                                    <span class="text-on-surface-variant font-label-md text-label-md">1d ago</span>
                                </div>
                                <div class="mt-md">
                                    <div
                                        class="bg-primary/10 border border-primary/20 rounded-lg p-sm inline-flex items-center gap-sm">
                                        <span class="material-symbols-outlined text-primary text-[18px]"
                                            style="font-variation-settings: 'FILL' 1;">stars</span>
                                        <span class="text-primary font-label-md text-label-md">+50 XP Earned</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Date Group: Oct 24 -->
                <section>
                    <div class="flex items-center gap-md mb-xl relative z-10">
                        <div
                            class="w-12 h-12 rounded-full bg-surface-container border border-outline-variant/30 flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-surface-variant">event</span>
                        </div>
                        <h3
                            class="font-headline-sm text-headline-sm text-on-surface-variant uppercase tracking-widest opacity-60">
                            Oct 24</h3>
                    </div>
                    <div class="ml-12 space-y-lg">
                        <!-- Event 5: Large File Upload -->
                        <div
                            class="glass-card p-md rounded-2xl flex gap-md items-start transition-all duration-300 hover:translate-x-1 hover:border-primary/50 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant">
                                <span class="material-symbols-outlined">description</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-on-surface font-body-md text-body-md">
                                        <span class="font-bold">System</span> archived <span
                                            class="font-bold text-primary">v1.2 Project Assets</span>
                                    </p>
                                    <span class="text-on-surface-variant font-label-md text-label-md">3d ago</span>
                                </div>
                                <div
                                    class="mt-md flex items-center gap-sm p-sm bg-surface-container-low rounded-xl border border-outline-variant/20 w-fit">
                                    <span class="material-symbols-outlined text-on-surface-variant">folder_zip</span>
                                    <span class="font-code text-code text-on-surface-variant">assets_final_v1.zip
                                        (240MB)</span>
                                    <button
                                        class="ml-md text-primary font-label-md text-label-md hover:underline">Download</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Load More -->
            <div class="mt-2xl flex justify-center pb-2xl">
                <button
                    class="px-xl py-md bg-surface-container-high text-on-surface font-headline-sm text-headline-sm rounded-2xl border border-outline-variant/30 hover:border-primary/50 transition-all flex items-center gap-md active:scale-95 group">
                    Load More Activity
                    <span
                        class="material-symbols-outlined group-hover:translate-y-1 transition-transform">keyboard_arrow_down</span>
                </button>
            </div>
        </div>
    </main>
    <!-- Background Elements -->
    <div class="fixed top-0 left-0 w-full h-full pointer-events-none -z-10 opacity-30">
        <div class="absolute top-[-10%] right-[-10%] w-[600px] h-[600px] bg-primary/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-5%] left-[20%] w-[400px] h-[400px] bg-secondary/10 blur-[100px] rounded-full"></div>
    </div>
    <!-- Command Palette (Static Placeholder for UI Depth) -->
    <div class="hidden fixed inset-0 z-[100] flex items-start justify-center pt-[15vh] px-md" id="command-palette">
        <div class="fixed inset-0 bg-background/80 backdrop-blur-sm"></div>
        <div
            class="relative w-full max-w-2xl bg-surface/90 border border-outline-variant/30 rounded-2xl shadow-2xl overflow-hidden glass-card">
            <div class="flex items-center p-md border-b border-outline-variant/20">
                <span class="material-symbols-outlined text-primary mr-md">search</span>
                <input class="flex-1 bg-transparent border-none text-body-lg focus:ring-0 p-0 text-on-surface"
                    placeholder="Type a command or search..." type="text" />
                <kbd
                    class="px-sm py-[2px] bg-surface-container-highest rounded text-[10px] font-bold border border-outline-variant/30 text-on-surface-variant">ESC</kbd>
            </div>
            <div class="p-sm max-h-[400px] overflow-y-auto custom-scrollbar">
                <div
                    class="px-md py-sm text-label-md font-bold text-on-surface-variant uppercase tracking-widest opacity-50">
                    Quick Actions</div>
                <div class="px-md py-sm flex items-center gap-md hover:bg-primary/10 rounded-xl cursor-pointer group">
                    <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">add_task</span>
                    <span class="text-body-md text-on-surface">Create New Task</span>
                    <span class="ml-auto font-label-md text-on-surface-variant opacity-50">N</span>
                </div>
                <div class="px-md py-sm flex items-center gap-md hover:bg-primary/10 rounded-xl cursor-pointer group">
                    <span
                        class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">person_add</span>
                    <span class="text-body-md text-on-surface">Invite Member</span>
                    <span class="ml-auto font-label-md text-on-surface-variant opacity-50">I</span>
                </div>
            </div>
        </div>
    </div>
@endsection