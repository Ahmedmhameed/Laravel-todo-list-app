@extends('layouts.dashboard')

@section('title', 'Reports | Apex Task')

@php $active = 'reports'; @endphp

@section('page')
    <!-- Sidebar Navigation -->

    <!-- Main Content Shell -->
    <main class="ml-[240px] min-h-screen flex flex-col">
        <!-- TopAppBar -->

        <!-- Content Canvas -->
        <div class="mt-[64px] p-lg flex-1 overflow-y-auto custom-scrollbar">
            <div class="max-w-container-max mx-auto space-y-lg">
                <!-- Page Header & Filters -->
                <section class="flex flex-col md:flex-row md:items-end justify-between gap-lg">
                    <div>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface">Performance Reports</h2>
                        <p class="text-on-surface-variant mt-xs">Deep dive into your team's productivity and project health.
                        </p>
                    </div>
                    <div
                        class="flex items-center gap-sm bg-surface-container-low p-xs rounded-xl border border-outline-variant/20">
                        <button
                            class="px-md py-sm rounded-lg text-label-md font-label-md bg-surface-container-highest text-primary transition-all">Week</button>
                        <button
                            class="px-md py-sm rounded-lg text-label-md font-label-md text-on-surface-variant hover:text-on-surface transition-all">Month</button>
                        <button
                            class="px-md py-sm rounded-lg text-label-md font-label-md text-on-surface-variant hover:text-on-surface transition-all">Year</button>
                        <div class="w-px h-6 bg-outline-variant/20 mx-sm"></div>
                        <button
                            class="flex items-center gap-xs px-md py-sm rounded-lg text-label-md font-label-md text-on-surface-variant border border-outline-variant/30 hover:border-primary hover:text-primary transition-all">
                            <span class="material-symbols-outlined text-[18px]"
                                data-icon="file_download">file_download</span>
                            Export
                        </button>
                    </div>
                </section>
                <!-- Bento Grid Content -->
                <div class="grid grid-cols-12 gap-lg h-auto lg:h-[700px]">
                    <!-- Main Chart: Tasks Completed -->
                    <div
                        class="col-span-12 lg:col-span-8 glass-card rounded-2xl p-xl flex flex-col relative overflow-hidden group">
                        <div class="flex items-center justify-between mb-xl">
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Tasks Completed</h3>
                                <div class="flex items-center gap-sm text-tertiary">
                                    <span class="material-symbols-outlined text-[16px]"
                                        data-icon="trending_up">trending_up</span>
                                    <span class="text-label-md font-label-md">+12% from last week</span>
                                </div>
                            </div>
                            <div class="flex gap-md">
                                <div class="flex items-center gap-xs">
                                    <div class="w-3 h-3 rounded-full bg-primary"></div>
                                    <span class="text-label-md font-label-md text-on-surface-variant">Completed</span>
                                </div>
                                <div class="flex items-center gap-xs">
                                    <div class="w-3 h-3 rounded-full bg-outline-variant"></div>
                                    <span class="text-label-md font-label-md text-on-surface-variant">Planned</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 flex items-end justify-between gap-sm pt-xl">
                            <!-- Visual Chart Mockup -->
                            <div class="flex-1 flex items-end justify-around h-full gap-lg">
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[40%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[60%] chart-bar group-hover:h-[65%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">MON</span>
                                </div>
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[50%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[75%] chart-bar group-hover:h-[80%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">TUE</span>
                                </div>
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[45%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[40%] chart-bar group-hover:h-[45%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">WED</span>
                                </div>
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[60%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[85%] chart-bar group-hover:h-[90%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">THU</span>
                                </div>
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[30%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[55%] chart-bar group-hover:h-[60%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">FRI</span>
                                </div>
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[20%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[35%] chart-bar group-hover:h-[40%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">SAT</span>
                                </div>
                                <div class="flex flex-col items-center gap-sm w-full">
                                    <div class="w-full max-w-[40px] bg-outline-variant/20 rounded-t-lg h-[15%]"></div>
                                    <div
                                        class="w-full max-w-[40px] bg-primary rounded-t-lg h-[25%] chart-bar group-hover:h-[30%]">
                                    </div>
                                    <span
                                        class="text-label-md font-label-md text-on-surface-variant mt-sm font-code">SUN</span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-primary/5 to-transparent pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                        </div>
                    </div>
                    <!-- Time Tracking Stats -->
                    <div class="col-span-12 lg:col-span-4 grid grid-rows-2 gap-lg">
                        <div class="glass-card rounded-2xl p-xl flex flex-col justify-center border-l-4 border-l-tertiary">
                            <div class="flex items-center justify-between mb-sm">
                                <span
                                    class="text-on-surface-variant text-label-md font-label-md uppercase tracking-wider">Avg.
                                    Time / Task</span>
                                <span class="material-symbols-outlined text-tertiary" data-icon="timer">timer</span>
                            </div>
                            <div class="flex items-baseline gap-sm">
                                <span class="text-display-lg font-display-lg text-on-surface">1.4</span>
                                <span class="text-headline-sm font-headline-sm text-on-surface-variant">hrs</span>
                            </div>
                            <div class="mt-md text-label-md font-label-md text-error flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[16px]"
                                    data-icon="trending_down">trending_down</span>
                                <span>8% slower than average</span>
                            </div>
                        </div>
                        <div class="glass-card rounded-2xl p-xl flex flex-col justify-center border-l-4 border-l-primary">
                            <div class="flex items-center justify-between mb-sm">
                                <span
                                    class="text-on-surface-variant text-label-md font-label-md uppercase tracking-wider">Total
                                    Active Hours</span>
                                <span class="material-symbols-outlined text-primary" data-icon="schedule">schedule</span>
                            </div>
                            <div class="flex items-baseline gap-sm">
                                <span class="text-display-lg font-display-lg text-on-surface">42.5</span>
                                <span class="text-headline-sm font-headline-sm text-on-surface-variant">hrs</span>
                            </div>
                            <div class="mt-md text-label-md font-label-md text-primary flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[16px]" data-icon="check">check</span>
                                <span>Reached weekly goal</span>
                            </div>
                        </div>
                    </div>
                    <!-- Project Progress & Team Distribution -->
                    <div class="col-span-12 lg:col-span-5 glass-card rounded-2xl p-xl">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xl">Project Progress</h3>
                        <div class="space-y-xl">
                            <!-- Project Item -->
                            <div class="space-y-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-body-md font-body-md text-on-surface">Skyline Redesign</span>
                                    <span class="text-label-md font-label-md text-primary">82%</span>
                                </div>
                                <div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-primary w-[82%] rounded-full shadow-[0_0_8px_rgba(192,193,255,0.4)]">
                                    </div>
                                </div>
                            </div>
                            <!-- Project Item -->
                            <div class="space-y-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-body-md font-body-md text-on-surface">Mobile App V2</span>
                                    <span class="text-label-md font-label-md text-tertiary">45%</span>
                                </div>
                                <div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-tertiary w-[45%] rounded-full shadow-[0_0_8px_rgba(255,183,131,0.4)]">
                                    </div>
                                </div>
                            </div>
                            <!-- Project Item -->
                            <div class="space-y-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-body-md font-body-md text-on-surface">Backend Refactor</span>
                                    <span class="text-label-md font-label-md text-on-surface-variant">12%</span>
                                </div>
                                <div class="h-2 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                    <div class="h-full bg-on-surface-variant w-[12%] rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Team Performance Table (Condensed) -->
                    <div class="col-span-12 lg:col-span-7 glass-card rounded-2xl p-xl flex flex-col overflow-hidden">
                        <div class="flex items-center justify-between mb-lg">
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Top Contributors</h3>
                            <button class="text-label-md font-label-md text-primary hover:underline transition-all">View
                                All</button>
                        </div>
                        <div class="overflow-x-auto flex-1">
                            <table class="w-full text-left border-separate border-spacing-y-2">
                                <thead
                                    class="text-label-md font-label-md text-on-surface-variant uppercase tracking-widest">
                                    <tr>
                                        <th class="pb-md px-md">Member</th>
                                        <th class="pb-md px-md">Tasks</th>
                                        <th class="pb-md px-md">Workload</th>
                                        <th class="pb-md px-md text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-body-md">
                                    <tr class="group hover:bg-surface-container-high/30 transition-colors">
                                        <td class="py-sm px-md rounded-l-xl">
                                            <div class="flex items-center gap-md">
                                                <img class="w-8 h-8 rounded-full"
                                                    data-alt="Close up portrait of a professional woman with glasses, neutral background, digital art style, soft cinematic lighting, warm tones."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJTSikUxvvpMc4CbYgsH5GqrZVsNHFsAtYApBho6sOHgZTzEzIMvK9AHxaX23xiPki5xoDp4BwJtIFX5F0oB6d0AZ0VrwIjLjDpBOLEE2zGN7EQbemqG3ZkcT6dMi3EutF_0ogDrXRT5t2tli-zqZGsE65qAc25RIt3rmPiL9Bgc-Gf5ZbHuZ7C9WstbxdwDkPkqr7OHWnfxVy24PMF5jeBpmWYcJ8PsU0s0NcfI0MM5hcLzjSvcpJhw" />
                                                <span class="font-medium">Elena Vance</span>
                                            </div>
                                        </td>
                                        <td class="py-sm px-md font-code">24</td>
                                        <td class="py-sm px-md">
                                            <div class="flex gap-1">
                                                <div class="w-3 h-1.5 rounded-full bg-primary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-primary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-primary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-surface-container-highest"></div>
                                            </div>
                                        </td>
                                        <td class="py-sm px-md rounded-r-xl text-right">
                                            <span
                                                class="px-sm py-xs bg-primary/10 text-primary text-[10px] font-bold rounded-full uppercase">On
                                                Track</span>
                                        </td>
                                    </tr>
                                    <tr class="group hover:bg-surface-container-high/30 transition-colors">
                                        <td class="py-sm px-md rounded-l-xl">
                                            <div class="flex items-center gap-md">
                                                <img class="w-8 h-8 rounded-full"
                                                    data-alt="Portrait of a creative professional male with a short beard, wearing a minimalist dark shirt, soft side lighting, high end studio shot."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC12ji7LUFXasGzjl1GdtBm0ze6WX5LXcfuJuXMAvoL0kyQCz9pbXDvSvI81vvaCDmeTrrAbBJOOh1ZFvhRT8UuUWgmPEGP8Zhm-Fk5hEPMRoytiBH0-c3AM25WHP9173kSZW-VG2xX-pwfxy6rCxDy5f11QEbZgtL3bDFv-XfBtE4P-sznhsndY8hy4KvhXNN3swRsTqPXr9EHDpTo-QRsRDv06qq3_i4Q0xs1bhi5A06YemI7wGPHAg" />
                                                <span class="font-medium">Marcus Chen</span>
                                            </div>
                                        </td>
                                        <td class="py-sm px-md font-code">18</td>
                                        <td class="py-sm px-md">
                                            <div class="flex gap-1">
                                                <div class="w-3 h-1.5 rounded-full bg-tertiary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-tertiary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-tertiary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-tertiary"></div>
                                            </div>
                                        </td>
                                        <td class="py-sm px-md rounded-r-xl text-right">
                                            <span
                                                class="px-sm py-xs bg-tertiary/10 text-tertiary text-[10px] font-bold rounded-full uppercase">Busy</span>
                                        </td>
                                    </tr>
                                    <tr class="group hover:bg-surface-container-high/30 transition-colors">
                                        <td class="py-sm px-md rounded-l-xl">
                                            <div class="flex items-center gap-md">
                                                <img class="w-8 h-8 rounded-full"
                                                    data-alt="Portrait of a young developer looking at the camera, modern office background with soft bokeh, high resolution, soft color palette."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYZ-uGesi-uUnB13wkUnfFXz7i9N9xrKFaCMi4zNbPf86vSUvlrY7gC6EzdE2sRZDAl4KUg5nE8W3KAiyGN12T9I12w3qFhkqoj0x2K5glAb_jSAZR6ffixpnOVxvX2lwJQN8YYNCZ7AU_k7OsdvCHH3PzBUm4-kFYw2j6O-qPwvlPbF4RTl1lLCQWa_GitWcR4-c-vRBG92BwnwDngIdOFQLSR_jBKc2R3ibug-5TeieYbQD7yKy5Bw" />
                                                <span class="font-medium">Sarah Jenkins</span>
                                            </div>
                                        </td>
                                        <td class="py-sm px-md font-code">31</td>
                                        <td class="py-sm px-md">
                                            <div class="flex gap-1">
                                                <div class="w-3 h-1.5 rounded-full bg-primary"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-surface-container-highest"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-surface-container-highest"></div>
                                                <div class="w-3 h-1.5 rounded-full bg-surface-container-highest"></div>
                                            </div>
                                        </td>
                                        <td class="py-sm px-md rounded-r-xl text-right">
                                            <span
                                                class="px-sm py-xs bg-secondary/10 text-secondary text-[10px] font-bold rounded-full uppercase">Available</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Activity Feed / Secondary Insights -->
                <section class="grid grid-cols-1 md:grid-cols-3 gap-lg pb-xl">
                    <div class="glass-card rounded-2xl p-lg flex items-center gap-lg">
                        <div
                            class="w-12 h-12 rounded-xl bg-error/10 flex items-center justify-center text-error border border-error/20">
                            <span class="material-symbols-outlined" data-icon="warning">warning</span>
                        </div>
                        <div>
                            <p class="text-on-surface font-medium">Overdue Tasks</p>
                            <p class="text-display-lg font-display-lg text-on-surface leading-none">04</p>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-lg flex items-center gap-lg">
                        <div
                            class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20">
                            <span class="material-symbols-outlined" data-icon="task_alt">task_alt</span>
                        </div>
                        <div>
                            <p class="text-on-surface font-medium">Efficiency Rate</p>
                            <p class="text-display-lg font-display-lg text-on-surface leading-none">94%</p>
                        </div>
                    </div>
                    <div class="glass-card rounded-2xl p-lg flex items-center gap-lg">
                        <div
                            class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary border border-primary/20">
                            <span class="material-symbols-outlined" data-icon="rocket_launch">rocket_launch</span>
                        </div>
                        <div>
                            <p class="text-on-surface font-medium">Sprint Velocity</p>
                            <p class="text-display-lg font-display-lg text-on-surface leading-none">12</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    <!-- Command Palette Overlay (Mock) -->
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300"
        id="command-palette">
        <div
            class="glass-card w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden scale-95 transition-transform duration-300">
            <div class="flex items-center gap-md p-lg border-b border-outline-variant/30">
                <span class="material-symbols-outlined text-primary" data-icon="search">search</span>
                <input class="w-full bg-transparent border-none text-body-lg focus:ring-0 p-0"
                    placeholder="Type a command or search..." type="text" />
                <span
                    class="text-label-md font-label-md px-sm py-xs bg-surface-container-highest text-on-surface-variant rounded">ESC</span>
            </div>
            <div class="p-md max-h-96 overflow-y-auto custom-scrollbar">
                <div class="px-md py-sm text-label-md font-label-md text-on-surface-variant uppercase tracking-widest">
                    Recent Reports</div>
                <div class="space-y-xs">
                    <button
                        class="w-full flex items-center justify-between px-md py-sm rounded-xl hover:bg-primary/10 text-on-surface transition-colors">
                        <div class="flex items-center gap-md">
                            <span class="material-symbols-outlined text-primary" data-icon="description">description</span>
                            <span>Q3 Product Roadmap Efficiency</span>
                        </div>
                        <span class="text-on-surface-variant text-label-md font-label-md">Report</span>
                    </button>
                    <button
                        class="w-full flex items-center justify-between px-md py-sm rounded-xl hover:bg-primary/10 text-on-surface transition-colors">
                        <div class="flex items-center gap-md">
                            <span class="material-symbols-outlined text-tertiary" data-icon="history">history</span>
                            <span>Team Time Tracking - Last 7 Days</span>
                        </div>
                        <span class="text-on-surface-variant text-label-md font-label-md">Sheet</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Micro-interactions Script -->
    <script>
        // Simple Command Palette Toggle
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                const palette = document.getElementById('command-palette');
                palette.classList.toggle('opacity-0');
                palette.classList.toggle('pointer-events-none');
                palette.children[0].classList.toggle('scale-95');
                palette.children[0].classList.toggle('scale-100');
            }
            if (e.key === 'Escape') {
                const palette = document.getElementById('command-palette');
                if (! palette) {
                    return;
                }

                palette.classList.add('opacity-0');
                palette.classList.add('pointer-events-none');
                palette.children[0].classList.add('scale-95');
                palette.children[0].classList.remove('scale-100');
            }
        });

        // Mock Chart Pulse Effect
        const chartBars = document.querySelectorAll('.chart-bar');
        setInterval(() => {
            chartBars.forEach(bar => {
                const randomShift = (Math.random() - 0.5) * 4;
                const currentHeight = parseFloat(bar.style.height) || 50;
                // Just a visual vibe - don't actually change logic
            });
        }, 3000);
    </script>
@endsection