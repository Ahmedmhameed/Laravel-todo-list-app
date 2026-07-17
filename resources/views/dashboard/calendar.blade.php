@extends('layouts.dashboard')

@section('title', 'Calendar | Apex Task')

@php $active = 'calendar'; @endphp

@section('page')
    <!-- Sidebar Navigation Shell -->

    <!-- Main Content Area -->
    <main class="ml-[240px] min-h-screen relative flex flex-col">
        <!-- Top App Bar Shell -->

        <!-- Calendar Dashboard Content -->
        <div class="flex-1 p-lg overflow-hidden flex flex-col gap-lg">
            <!-- Calendar Header / Controls -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-md">
                    <h2 class="font-headline-lg text-headline-lg">October 2024</h2>
                    <div class="flex bg-surface-container-low rounded-xl p-xs border border-outline-variant/20">
                        <button class="p-sm hover:bg-surface-container-highest/50 rounded-lg transition-colors">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button
                            class="px-md text-label-md font-label-md hover:bg-surface-container-highest/50 rounded-lg transition-colors uppercase tracking-widest">Today</button>
                        <button class="p-sm hover:bg-surface-container-highest/50 rounded-lg transition-colors">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                </div>
                <!-- Filters & View Options -->
                <div class="flex items-center gap-md">
                    <div class="flex bg-surface-container-low rounded-xl p-xs border border-outline-variant/20">
                        <button
                            class="px-md py-xs text-label-md font-label-md text-on-surface-variant hover:text-on-surface transition-colors">Day</button>
                        <button
                            class="px-md py-xs text-label-md font-label-md text-on-surface-variant hover:text-on-surface transition-colors">Week</button>
                        <button
                            class="px-md py-xs text-label-md font-label-md bg-primary-container text-on-primary-container rounded-lg shadow-sm">Month</button>
                    </div>
                    <div class="h-8 w-px bg-outline-variant/30 mx-xs"></div>
                    <div class="flex items-center gap-xs">
                        <span class="text-label-md font-label-md text-on-surface-variant">Filter:</span>
                        <select
                            class="bg-transparent border-none text-body-md font-medium text-primary focus:ring-0 cursor-pointer">
                            <option>All Projects</option>
                            <option>Marketing Website</option>
                            <option>Mobile App Dev</option>
                            <option>Q4 Strategy</option>
                        </select>
                    </div>
                </div>
            </div>
            <!-- Calendar Canvas (Bento-ish Grid) -->
            <div class="flex-1 glass-panel rounded-2xl overflow-hidden flex flex-col">
                <!-- Days Header -->
                <div class="grid grid-cols-7 border-b border-outline-variant/20 bg-surface-container-lowest/50">
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest border-r border-outline-variant/10">
                        Sun</div>
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest border-r border-outline-variant/10">
                        Mon</div>
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest border-r border-outline-variant/10">
                        Tue</div>
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest border-r border-outline-variant/10">
                        Wed</div>
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest border-r border-outline-variant/10">
                        Thu</div>
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest border-r border-outline-variant/10">
                        Fri</div>
                    <div
                        class="py-md text-center text-label-md font-label-md text-on-surface-variant uppercase tracking-widest">
                        Sat</div>
                </div>
                <!-- Grid Days -->
                <div class="flex-1 grid grid-cols-7 grid-rows-5 overflow-y-auto custom-scrollbar">
                    <!-- Week 1 - Part of Previous Month -->
                    <div
                        class="calendar-day p-sm border-r border-b border-outline-variant/10 opacity-30 bg-surface-container-lowest/20">
                        <span class="text-label-md font-label-md">29</span>
                    </div>
                    <div
                        class="calendar-day p-sm border-r border-b border-outline-variant/10 opacity-30 bg-surface-container-lowest/20">
                        <span class="text-label-md font-label-md">30</span>
                    </div>
                    <!-- October Starts -->
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">1</span>
                        <div
                            class="px-sm py-xs bg-tertiary/20 text-tertiary border border-tertiary/30 rounded-lg text-[11px] font-medium drag-handle truncate">
                            Client Call
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">2</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">3</span>
                        <div
                            class="px-sm py-xs bg-primary/20 text-primary border border-primary/30 rounded-lg text-[11px] font-medium drag-handle truncate">
                            API Documentation
                        </div>
                        <div
                            class="px-sm py-xs bg-secondary/20 text-secondary border border-secondary/30 rounded-lg text-[11px] font-medium drag-handle truncate">
                            Design Sync
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">4</span>
                    </div>
                    <div class="calendar-day p-sm border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">5</span>
                    </div>
                    <!-- Week 2 -->
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">6</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">7</span>
                        <div
                            class="px-sm py-xs bg-error/20 text-error border border-error/30 rounded-lg text-[11px] font-medium drag-handle truncate">
                            Sprint Review
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">8</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 bg-primary/5">
                        <span class="text-label-md font-label-md text-primary font-bold">9</span>
                        <div
                            class="mt-xs px-sm py-xs bg-primary text-on-primary rounded-lg text-[11px] font-bold shadow-lg shadow-primary/20 drag-handle">
                            New Release v2.4
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">10</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">11</span>
                    </div>
                    <div class="calendar-day p-sm border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">12</span>
                    </div>
                    <!-- Week 3 -->
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">13</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">14</span>
                        <div
                            class="px-sm py-xs bg-secondary/20 text-secondary border border-secondary/30 rounded-lg text-[11px] font-medium drag-handle truncate">
                            Marketing Blast
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">15</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">16</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">17</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">18</span>
                        <div
                            class="px-sm py-xs bg-primary-container text-on-primary-container rounded-lg text-[11px] font-bold drag-handle">
                            Team Offsite
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">19</span>
                    </div>
                    <!-- Week 4 -->
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">20</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">21</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">22</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">23</span>
                        <div
                            class="px-sm py-xs bg-surface-container-highest border border-outline-variant/40 text-on-surface-variant rounded-lg text-[11px] font-medium drag-handle truncate opacity-60">
                            (Draft) Proposal
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">24</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">25</span>
                    </div>
                    <div class="calendar-day p-sm border-b border-outline-variant/10">
                        <span class="text-label-md font-label-md">26</span>
                    </div>
                    <!-- Week 5 -->
                    <div class="calendar-day p-sm border-r border-outline-variant/10">
                        <span class="text-label-md font-label-md">27</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-outline-variant/10 flex flex-col gap-xs">
                        <span class="text-label-md font-label-md">28</span>
                        <div
                            class="px-sm py-xs bg-tertiary-container text-on-tertiary-container rounded-lg text-[11px] font-bold drag-handle">
                            Final Review
                        </div>
                    </div>
                    <div class="calendar-day p-sm border-r border-outline-variant/10">
                        <span class="text-label-md font-label-md">29</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-outline-variant/10">
                        <span class="text-label-md font-label-md">30</span>
                    </div>
                    <div class="calendar-day p-sm border-r border-outline-variant/10">
                        <span class="text-label-md font-label-md">31</span>
                    </div>
                    <div
                        class="calendar-day p-sm border-r border-outline-variant/10 opacity-30 bg-surface-container-lowest/20">
                        <span class="text-label-md font-label-md">1</span>
                    </div>
                    <div class="calendar-day p-sm opacity-30 bg-surface-container-lowest/20">
                        <span class="text-label-md font-label-md">2</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- FAB for Contextual Action -->
        <button
            class="fixed bottom-lg right-lg w-14 h-14 bg-primary text-on-primary rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
            <span class="material-symbols-outlined text-[32px]">calendar_add_on</span>
        </button>
    </main>
    <!-- Side Panel / Inspector (Collapsible) -->
    <div
        class="fixed right-0 top-[64px] bottom-0 w-[360px] bg-surface-container border-l border-outline-variant/30 p-lg hidden xl:flex flex-col gap-lg z-30">
        <div class="flex items-center justify-between">
            <h3 class="font-headline-sm text-headline-sm">Selected Task</h3>
            <button class="p-xs hover:bg-surface-container-highest rounded-lg">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Task Preview Card -->
        <div class="glass-panel p-md rounded-xl space-y-md">
            <div class="flex items-start justify-between">
                <span
                    class="px-md py-xs bg-primary/10 text-primary border border-primary/20 rounded-full text-label-md font-bold uppercase tracking-widest">In
                    Progress</span>
                <button class="text-on-surface-variant hover:text-on-surface"><span
                        class="material-symbols-outlined">more_horiz</span></button>
            </div>
            <div>
                <h4 class="font-body-lg text-body-lg font-bold">New Release v2.4 Deployment</h4>
                <p class="text-body-md text-on-surface-variant mt-xs">Prepare the CI/CD pipeline for the upcoming major
                    update. Ensure all environment variables are correctly mapped.</p>
            </div>
            <div class="flex items-center gap-md py-sm border-t border-outline-variant/20">
                <div class="flex flex-col">
                    <span class="text-label-md font-label-md opacity-60">Date</span>
                    <span class="text-body-md font-medium">Oct 09, 2024</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-label-md font-label-md opacity-60">Time</span>
                    <span class="text-body-md font-medium">09:00 AM</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex -space-x-2">
                    <img class="w-8 h-8 rounded-full border-2 border-surface"
                        data-alt="A stylized minimalist avatar of a software engineer with glasses, depicted in a cool charcoal and electric indigo palette. The lighting is crisp and digital, reflecting a professional high-performance environment."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAs4NZhBdASTz0ZKEMz_VNtv1lnVftswpaQvQ4ecO5po3e2d9N7qAGEaiGjdFPEXXs_vaihh1E-dU9qvJCVYyFRajZh9Fu9TfhCu7_6L4Jo4F45PCjDSK8NE8jd1mShQ9nP_uz8Ev4lmxvENDJZduWxhEPHSMOzMlsfjKaHHrQYgQes8HGJNSiqH-vKDXvwQDBPCdf_8ERQXOnkUSQ3LosrFrZr9NaFeUHxL1QjJDFKHpVZeMUM75h6Rg" />
                    <img class="w-8 h-8 rounded-full border-2 border-surface"
                        data-alt="A high-contrast digital avatar portrait of a creative professional, characterized by a sophisticated dark theme and subtle neon accents. The lighting uses soft rim lights to create depth, consistent with the glassmorphism UI of the SaaS tool."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2A-QlPL5l87mGCKIV-RYkXnJ8wrvY19CB-Y7G11akc-N_UwO8-Cb39-bqOuJX5qfZHzQ5pIcx3ndg1-cTgtK-TNLgumseFD3CoMfP70_tQeUADl1dXHqOGercspTck-tcHER6SdimcIL2Dz5Ayz2qx-Sa5DSJBsy6z8cOgCroIeflSajLqjgb0UOgCxyzc9Dlx8eZIsE26GaNkqeNa1NfZyrbR9nRYVuiVvp0RxUJVECJqSp5Mo6wPQ" />
                </div>
                <button class="text-primary text-label-md font-bold hover:underline">Edit Task</button>
            </div>
        </div>
        <!-- Mini Insights -->
        <div class="space-y-md">
            <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-widest">Upcoming Reminders</p>
            <ul class="space-y-sm">
                <li
                    class="flex items-center gap-md p-sm hover:bg-surface-container-high rounded-xl transition-all cursor-pointer">
                    <div class="w-2 h-2 rounded-full bg-tertiary"></div>
                    <span class="text-body-md flex-1">Final Design Review</span>
                    <span class="text-label-md opacity-50">2h</span>
                </li>
                <li
                    class="flex items-center gap-md p-sm hover:bg-surface-container-high rounded-xl transition-all cursor-pointer">
                    <div class="w-2 h-2 rounded-full bg-error"></div>
                    <span class="text-body-md flex-1">Database Migration</span>
                    <span class="text-label-md opacity-50">5h</span>
                </li>
            </ul>
        </div>
    </div>
    <!-- Micro-interactions Script -->
    <script>
        // Simple drag and drop placeholder visual logic
        const draggables = document.querySelectorAll('.drag-handle');
        draggables.forEach(item => {
            item.addEventListener('dragstart', () => {
                item.classList.add('opacity-50');
            });
            item.addEventListener('dragend', () => {
                item.classList.remove('opacity-50');
            });
        });

        // Hover day highlights
        const days = document.querySelectorAll('.calendar-day');
        days.forEach(day => {
            day.addEventListener('mouseenter', () => {
                if (!day.classList.contains('opacity-30')) {
                    day.style.backgroundColor = 'rgba(192, 193, 255, 0.05)';
                }
            });
            day.addEventListener('mouseleave', () => {
                day.style.backgroundColor = '';
            });
        });
    </script>
@endsection