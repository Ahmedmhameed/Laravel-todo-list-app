@extends('layouts.dashboard')

@section('title', 'Search | Apex Task')

@php $active = NULL; @endphp

@section('page')
    <!-- Side Navigation Shell -->

    <!-- Top App Bar Shell -->

    <!-- Main Content Canvas -->
    <main class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-hidden flex flex-col">
        <!-- Filter Bar -->
        <section
            class="px-gutter py-md border-b border-outline-variant/10 bg-surface-container-lowest/50 flex items-center justify-between">
            <div class="flex items-center gap-md">
                <div class="flex items-center bg-surface-container rounded-lg p-1 border border-outline-variant/20">
                    <button
                        class="px-md py-1 text-label-md font-label-md rounded-md bg-primary text-on-primary shadow-sm transition-all">All</button>
                    <button
                        class="px-md py-1 text-label-md font-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all">Tasks</button>
                    <button
                        class="px-md py-1 text-label-md font-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all">Projects</button>
                    <button
                        class="px-md py-1 text-label-md font-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all">Teams</button>
                </div>
                <div class="h-6 w-[1px] bg-outline-variant/20"></div>
                <button
                    class="flex items-center gap-xs px-md py-1.5 border border-outline-variant/30 rounded-lg text-label-md font-label-md hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                    <span>Any date</span>
                    <span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span>
                </button>
                <button
                    class="flex items-center gap-xs px-md py-1.5 border border-outline-variant/30 rounded-lg text-label-md font-label-md hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                    <span>Any member</span>
                    <span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span>
                </button>
            </div>
            <div class="flex items-center gap-sm">
                <span class="text-label-md font-label-md text-on-surface-variant">Sort by:</span>
                <button class="flex items-center gap-xs text-label-md font-label-md font-bold text-on-surface">
                    Relevance
                    <span class="material-symbols-outlined text-[18px]">expand_more</span>
                </button>
            </div>
        </section>
        <!-- Search Results Scrollable Area -->
        <section class="flex-1 overflow-y-auto custom-scrollbar p-gutter space-y-xl" id="resultsContainer">
            <!-- Category: Tasks -->
            <div class="space-y-md">
                <div class="flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm flex items-center gap-sm">
                        Tasks
                        <span
                            class="px-sm py-0.5 bg-surface-container-high text-on-surface-variant rounded-full text-[10px] font-bold">12</span>
                    </h3>
                    <button class="text-primary text-label-md font-label-md hover:underline">View all tasks</button>
                </div>
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-md">
                    <!-- Task Card -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors group cursor-pointer active:scale-[0.99] transition-transform">
                        <div class="flex items-start justify-between mb-sm">
                            <div class="flex items-center gap-sm">
                                <span class="material-symbols-outlined text-primary"
                                    style="font-variation-settings: 'FILL' 1;">radio_button_checked</span>
                                <h4 class="font-body-md font-bold text-on-surface">Optimize Database Queries</h4>
                            </div>
                            <span
                                class="px-sm py-1 bg-error-container/20 text-error text-[10px] font-bold uppercase rounded border border-error/20">High</span>
                        </div>
                        <p class="text-body-md text-on-surface-variant line-clamp-1 mb-md">Refactor the main dashboard
                            queries to reduce load time by 40% using specialized indexing...</p>
                        <div class="flex items-center justify-between border-t border-outline-variant/10 pt-md">
                            <div class="flex items-center gap-md">
                                <div class="flex items-center gap-xs text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">folder</span>
                                    <span class="text-[12px]">Infrastructure</span>
                                </div>
                                <div class="flex items-center gap-xs text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                    <span class="text-[12px]">Oct 24</span>
                                </div>
                            </div>
                            <div class="flex -space-x-2">
                                <div
                                    class="h-6 w-6 rounded-full border-2 border-surface bg-primary-container text-[10px] flex items-center justify-center font-bold">
                                    JD</div>
                                <div
                                    class="h-6 w-6 rounded-full border-2 border-surface bg-secondary-container text-[10px] flex items-center justify-center font-bold">
                                    AM</div>
                            </div>
                        </div>
                    </div>
                    <!-- Task Card 2 -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors group cursor-pointer active:scale-[0.99] transition-transform">
                        <div class="flex items-start justify-between mb-sm">
                            <div class="flex items-center gap-sm">
                                <span
                                    class="material-symbols-outlined text-on-surface-variant">radio_button_unchecked</span>
                                <h4 class="font-body-md font-bold text-on-surface">Update API Documentation</h4>
                            </div>
                            <span
                                class="px-sm py-1 bg-surface-container-highest text-on-surface-variant text-[10px] font-bold uppercase rounded border border-outline-variant/30">Low</span>
                        </div>
                        <p class="text-body-md text-on-surface-variant line-clamp-1 mb-md">Document the new webhook
                            endpoints and update the SDK integration guides for version 2.4.</p>
                        <div class="flex items-center justify-between border-t border-outline-variant/10 pt-md">
                            <div class="flex items-center gap-md">
                                <div class="flex items-center gap-xs text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">folder</span>
                                    <span class="text-[12px]">Docs &amp; QA</span>
                                </div>
                                <div class="flex items-center gap-xs text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                    <span class="text-[12px]">Nov 02</span>
                                </div>
                            </div>
                            <div
                                class="h-6 w-6 rounded-full border-2 border-surface bg-tertiary-container text-[10px] flex items-center justify-center font-bold">
                                RS</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Category: Projects -->
            <div class="space-y-md">
                <div class="flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm flex items-center gap-sm">
                        Projects
                        <span
                            class="px-sm py-0.5 bg-surface-container-high text-on-surface-variant rounded-full text-[10px] font-bold">3</span>
                    </h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
                    <!-- Project Card -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:border-primary/40 transition-all cursor-pointer">
                        <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center text-primary mb-md">
                            <span class="material-symbols-outlined">rocket_launch</span>
                        </div>
                        <h4 class="font-body-lg font-bold text-on-surface mb-xs">Marketing Rebrand 2024</h4>
                        <p class="text-label-md text-on-surface-variant mb-md">Full overhaul of brand assets and website.
                        </p>
                        <div class="space-y-sm">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-on-surface-variant uppercase tracking-wider">Progress</span>
                                <span class="text-primary">68%</span>
                            </div>
                            <div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                <div class="h-full bg-primary" style="width: 68%;"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Project Card 2 -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:border-secondary/40 transition-all cursor-pointer">
                        <div
                            class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary mb-md">
                            <span class="material-symbols-outlined">shield</span>
                        </div>
                        <h4 class="font-body-lg font-bold text-on-surface mb-xs">Security Compliance</h4>
                        <p class="text-label-md text-on-surface-variant mb-md">SOC2 Type II certification and audit
                            preparation.</p>
                        <div class="space-y-sm">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-on-surface-variant uppercase tracking-wider">Progress</span>
                                <span class="text-secondary">42%</span>
                            </div>
                            <div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                <div class="h-full bg-secondary" style="width: 42%;"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Project Card 3 -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:border-tertiary/40 transition-all cursor-pointer">
                        <div
                            class="w-10 h-10 bg-tertiary/10 rounded-lg flex items-center justify-center text-tertiary mb-md">
                            <span class="material-symbols-outlined">auto_awesome</span>
                        </div>
                        <h4 class="font-body-lg font-bold text-on-surface mb-xs">AI Assistant Beta</h4>
                        <p class="text-label-md text-on-surface-variant mb-md">Integrating LLM features into core task
                            workflow.</p>
                        <div class="space-y-sm">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-on-surface-variant uppercase tracking-wider">Progress</span>
                                <span class="text-tertiary">15%</span>
                            </div>
                            <div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
                                <div class="h-full bg-tertiary" style="width: 15%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Category: Members -->
            <div class="space-y-md">
                <div class="flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm flex items-center gap-sm">
                        Members
                        <span
                            class="px-sm py-0.5 bg-surface-container-high text-on-surface-variant rounded-full text-[10px] font-bold">5</span>
                    </h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
                    <!-- Member Card -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
                        <div class="relative">
                            <div class="h-12 w-12 rounded-full border border-outline-variant/30 overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    data-alt="A professional headshot of a female software engineer, Sarah Jenkins, smiling warmly. She has dark hair and wears professional office attire. The lighting is soft and natural, against a modern, minimal interior office background with a color palette of soft greys and deep indigo accents."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuALljn9QQ2s3wLI8TgeYaDYgInfBgb6wd_vwfGt8gpjZlmYnKfldqJsFdedwy4gtUMpKumWNHFoF1N8dYZLphM3wO_1nwkn5J6hGKcLJE9hLMMPyRy9iFc0PCVUb5DGb28fiN5d8LwjRNwiF4SOJFR6Mfg3RV3Yo16M7h03ss7atT_IAboEpy6l3RzAr89dEQ1ipbswbVrK-yXqooJJsMu2ng_zdFB_m9Zth3n963JsJmzmKPuRR-mcmg" />
                            </div>
                            <div
                                class="absolute bottom-0 right-0 h-3.5 w-3.5 bg-green-500 border-2 border-surface rounded-full">
                            </div>
                        </div>
                        <div>
                            <h4 class="font-body-md font-bold text-on-surface">Sarah Jenkins</h4>
                            <p class="text-[11px] text-on-surface-variant">Senior Lead Developer</p>
                        </div>
                        <button
                            class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
                    </div>
                    <!-- Member Card 2 -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
                        <div class="relative">
                            <div class="h-12 w-12 rounded-full border border-outline-variant/30 overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    data-alt="A portrait of Alex Chen, a product designer, looking creative and professional. He is wearing a dark charcoal sweater against a blurred architectural background. The mood is sophisticated and technical, utilizing the indigo and dark surface colors of the Apex Task design system."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDlGabR4t_P2OELdilNOHUlvvLD65ei_7QeT_VjQipHKLsKvEkSKnUKaSyn57lCjjtmzyE7vUjp5-Laka1uXGF_rLaDMLoFI3diJmNcYp-YNP-T6QN1oLdHJ_UIelETa4o76jp8lSax_yaEaot5DnbFkB92tuNjrEdLcpXjtu8IK_QY0K_OLp7Roy41blTR_lRJR8FutFyK_WttpKLa72-Nk2Q4b2pPiq9mqSk_EUCKhwyIRk5Jochg5g" />
                            </div>
                            <div
                                class="absolute bottom-0 right-0 h-3.5 w-3.5 bg-green-500 border-2 border-surface rounded-full">
                            </div>
                        </div>
                        <div>
                            <h4 class="font-body-md font-bold text-on-surface">Alex Chen</h4>
                            <p class="text-[11px] text-on-surface-variant">Product Designer</p>
                        </div>
                        <button
                            class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
                    </div>
                    <!-- Member Card 3 -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
                        <div
                            class="h-12 w-12 rounded-full border border-outline-variant/30 bg-tertiary-container flex items-center justify-center text-on-tertiary-container font-bold text-headline-sm">
                            MK
                        </div>
                        <div>
                            <h4 class="font-body-md font-bold text-on-surface">Mila Kunis</h4>
                            <p class="text-[11px] text-on-surface-variant">QA Engineer</p>
                        </div>
                        <button
                            class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
                    </div>
                    <!-- Member Card 4 -->
                    <div
                        class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
                        <div class="relative">
                            <div class="h-12 w-12 rounded-full border border-outline-variant/30 overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    data-alt="A professional close-up of Marcus Thorne, a project manager, in a modern tech-focused environment. He has a focused, reliable expression. The lighting uses sharp highlights and deep shadows to create a high-contrast dark mode aesthetic, emphasizing professional technical excellence."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpRdh8aWhh736i6oAEQJZQHgnyAkG0ayUc59VYYMIjSTAAomjZ7bfZaGfQfT2efDj0hmCda6JViyuA4Wq5eeMZCgsqwBj77wmhHyH037PuPauHrQpPnhRj-_Jmty2MFe4PTJtCtESCqifD0bPalmKpCu5FbPgIe6LSlvfZUPKTxebZTdKvOcDkS5ExeNtxKTpmWkiwn9_A9ARvS6mLVbNbrusCHCYNuAWuyyALkLq2EzS3rph12oOtCg" />
                            </div>
                            <div
                                class="absolute bottom-0 right-0 h-3.5 w-3.5 bg-surface-container-highest border-2 border-surface rounded-full">
                            </div>
                        </div>
                        <div>
                            <h4 class="font-body-md font-bold text-on-surface">Marcus Thorne</h4>
                            <p class="text-[11px] text-on-surface-variant">Project Manager</p>
                        </div>
                        <button
                            class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
                    </div>
                </div>
            </div>
            <!-- Empty State Illustration (Hidden by default) -->
            <div class="hidden flex flex-col items-center justify-center py-2xl" id="emptyState">
                <div class="w-64 h-64 mb-xl relative">

                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[80px] text-outline-variant/40">manage_search</span>
                    </div>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mb-sm">No results found</h3>
                <p class="text-on-surface-variant text-center max-w-sm mb-xl">We couldn't find any tasks, projects, or
                    members matching your search. Try adjusting your filters or searching for something else.</p>
                <button
                    class="px-xl py-md bg-surface-container-high border border-outline-variant/30 text-on-surface rounded-xl font-bold hover:bg-surface-container-highest transition-colors active:scale-95"
                    onclick="resetSearch()">
                    Clear Search Query
                </button>
            </div>
        </section>
    </main>
    <script>
        const searchInput = document.getElementById('globalSearchInput');
        const resultsContainer = document.getElementById('resultsContainer');
        const emptyState = document.getElementById('emptyState');
        const resultSections = resultsContainer ? resultsContainer.querySelectorAll('.space-y-md') : [];

        searchInput?.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();

            if (query.length > 0 && query === 'nonexistentquery') {
                resultSections.forEach(section => section.classList.add('hidden'));
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
            } else {
                resultSections.forEach(section => section.classList.remove('hidden'));
                emptyState.classList.add('hidden');
                emptyState.classList.remove('flex');
            }
        });

        function resetSearch() {
            if (! searchInput) {
                return;
            }

            searchInput.value = '';
            resultSections.forEach(section => section.classList.remove('hidden'));
            emptyState.classList.add('hidden');
            emptyState.classList.remove('flex');
            searchInput.focus();
        }

        // Shortcut listener
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                searchInput?.focus();
            }
        });
    </script>
@endsection