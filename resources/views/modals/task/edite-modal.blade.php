<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task - Edit Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 1);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 10px;
        }
    </style>
<!-- Tailwind Config Verbatim -->
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#c0c1ff",
                        "on-secondary-fixed": "#001a42",
                        "on-error-container": "#ffdad6",
                        "error": "#ffb4ab",
                        "secondary": "#adc6ff",
                        "on-surface-variant": "#c7c4d7",
                        "surface-container-high": "#292932",
                        "secondary-container": "#0566d9",
                        "surface-container-low": "#1b1b23",
                        "secondary-fixed": "#d8e2ff",
                        "surface-container-highest": "#34343d",
                        "secondary-fixed-dim": "#adc6ff",
                        "tertiary-fixed": "#ffdcc5",
                        "tertiary-container": "#d97721",
                        "on-background": "#e4e1ed",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "surface-container": "#1f1f27",
                        "surface": "#13131b",
                        "outline": "#908fa0",
                        "on-tertiary": "#4f2500",
                        "on-primary": "#1000a9",
                        "on-tertiary-container": "#452000",
                        "on-surface": "#e4e1ed",
                        "primary-fixed": "#e1e0ff",
                        "surface-dim": "#13131b",
                        "on-secondary-container": "#e6ecff",
                        "primary-container": "#8083ff",
                        "background": "#13131b",
                        "surface-tint": "#c0c1ff",
                        "inverse-primary": "#494bd6",
                        "on-secondary-fixed-variant": "#004395",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-primary-fixed": "#07006c",
                        "tertiary-fixed-dim": "#ffb783",
                        "inverse-on-surface": "#303038",
                        "outline-variant": "#464554",
                        "surface-container-lowest": "#0d0d15",
                        "surface-bright": "#393841",
                        "on-error": "#690005",
                        "on-tertiary-fixed": "#301400",
                        "on-primary-container": "#0d0096",
                        "inverse-surface": "#e4e1ed",
                        "tertiary": "#ffb783",
                        "on-secondary": "#002e6a",
                        "on-tertiary-fixed-variant": "#703700",
                        "error-container": "#93000a",
                        "surface-variant": "#34343d"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "unit": "4px",
                        "xs": "4px",
                        "md": "16px",
                        "sm": "8px",
                        "lg": "24px",
                        "2xl": "48px",
                        "xl": "32px",
                        "gutter": "24px",
                        "container-max": "1200px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "code": ["JetBrains Mono"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md overflow-hidden">
<!-- Global Layout Shell -->
<div class="flex min-h-screen">
<!-- SideNavBar (Shared Component) -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 flex flex-col py-lg px-md z-50">
<div class="flex items-center gap-sm mb-2xl">
<div class="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary-container" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="font-label-md text-label-md text-on-surface-variant opacity-70">Premium SaaS</p>
</div>
</div>
<nav class="flex-1 space-y-xs">
<!-- Project Logic: Tasks is active -->
<a class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 text-on-surface-variant font-medium group" href="#">
<span class="material-symbols-outlined text-xl group-hover:text-primary">dashboard</span>
<span class="font-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-primary font-bold border-r-2 border-primary bg-surface-container-high/30" href="#">
<span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span class="font-body-md">Tasks</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 text-on-surface-variant font-medium group" href="#">
<span class="material-symbols-outlined text-xl group-hover:text-primary">folder_special</span>
<span class="font-body-md">Projects</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 text-on-surface-variant font-medium group" href="#">
<span class="material-symbols-outlined text-xl group-hover:text-primary">groups</span>
<span class="font-body-md">Teams</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 text-on-surface-variant font-medium group" href="#">
<span class="material-symbols-outlined text-xl group-hover:text-primary">calendar_month</span>
<span class="font-body-md">Calendar</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 text-on-surface-variant font-medium group" href="#">
<span class="material-symbols-outlined text-xl group-hover:text-primary">bar_chart</span>
<span class="font-body-md">Reports</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 text-on-surface-variant font-medium group" href="#">
<span class="material-symbols-outlined text-xl group-hover:text-primary">settings</span>
<span class="font-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-md">
<div class="p-md rounded-xl bg-gradient-to-br from-primary-container/20 to-secondary-container/20 border border-outline-variant/30">
<p class="font-label-md text-on-surface mb-sm">Upgrade to Pro</p>
<button class="w-full py-sm bg-primary text-on-primary font-label-md rounded-lg active:scale-[0.98] transition-transform">Unlock Features</button>
</div>
<div class="flex items-center gap-md px-md py-sm rounded-xl hover:bg-surface-container-high/50 cursor-pointer">
<span class="material-symbols-outlined text-on-surface-variant">help</span>
<span class="font-body-md text-on-surface-variant">Help Center</span>
</div>
</div>
</aside>
<!-- Main Canvas -->
<main class="ml-[240px] flex-1 flex flex-col min-h-screen">
<!-- TopAppBar (Shared Component) -->
<header class="h-[64px] flex items-center justify-between px-gutter border-b border-outline-variant/20 backdrop-blur-md bg-surface/80 sticky top-0 z-40">
<div class="flex items-center gap-lg flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant text-lg">search</span>
<input class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl py-sm pl-2xl pr-md focus:outline-none focus:border-primary transition-colors font-body-md" placeholder="Search tasks, docs, or people..." type="text"/>
</div>
</div>
<div class="flex items-center gap-md">
<button class="p-sm hover:bg-surface-container-highest/50 rounded-xl transition-colors active:opacity-80">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="bg-primary-container text-on-primary-container px-md py-sm rounded-lg font-label-md hover:bg-primary-container/90 transition-colors">
                        Create Task
                    </button>
<div class="w-8 h-8 rounded-full bg-surface-container-highest border border-outline-variant/30 overflow-hidden cursor-pointer">
<img class="w-full h-full object-cover" data-alt="A professional headshot of a software developer with a focused expression, softly lit by blue and purple ambient office light. The aesthetic is clean and modern, representing a high-performance technical user. Dark, minimalist background with subtle bokeh." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDgikg8byK1tcNob9hYy9rOjgaTkTsBnOZtXJp8NDOLT1PIHxU19T0KzYLqPDT0g8EFKw1KeQKErbZSX58My0CfcTkRYcTIw54H4F8lRxy5WtVruezKptaGxkUQ7UINVvO5TrS_WTKm9Lepdn0V_6jCBfPEVKnAWV7IXVOnUJIf9tOtrV2cqVUqF-AlUfWQZqfug1DPSXHxUSKE-dMGlDx8Z5DKRXPjzRt1WbLS7ugyZR6tFRBk-CBKig"/>
</div>
</div>
</header>
<!-- Content Area (Blurred behind modal) -->
<div class="p-gutter space-y-xl blur-[2px] pointer-events-none opacity-40">
<div class="flex justify-between items-end">
<div>
<nav class="flex gap-xs text-label-md text-on-surface-variant mb-xs">
<span>Projects</span>
<span>/</span>
<span>Core Infrastructure</span>
</nav>
<h2 class="font-headline-lg text-headline-lg">Refactor Authentication Middleware</h2>
</div>
<div class="flex gap-sm">
<button class="px-md py-sm border border-outline-variant/30 rounded-lg font-label-md">Delete</button>
<button class="px-md py-sm bg-primary text-on-primary rounded-lg font-label-md">Edit Task</button>
</div>
</div>
<div class="grid grid-cols-12 gap-lg">
<div class="col-span-8 space-y-lg">
<div class="glass-panel p-lg rounded-xl">
<h3 class="font-headline-sm text-headline-sm mb-md text-primary">Description</h3>
<p class="text-on-surface-variant leading-relaxed">The current JWT implementation is becoming monolithic. We need to split the logic into smaller, testable middleware components for refresh tokens, session persistence, and role-based access control (RBAC).</p>
</div>
</div>
<div class="col-span-4 space-y-lg">
<div class="glass-panel p-lg rounded-xl space-y-md">
<div>
<label class="block font-label-md text-on-surface-variant mb-xs">Status</label>
<span class="bg-secondary-container/20 text-secondary px-sm py-xs rounded text-label-md border border-secondary/30">In Progress</span>
</div>
</div>
</div>
</div>
</div>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-[60] flex items-center justify-center bg-background/60 backdrop-blur-sm p-md">
<!-- Edit Task Modal -->
<div class="w-full max-w-2xl bg-surface-container-low border border-outline-variant/30 rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
<!-- Modal Header -->
<div class="px-lg py-md border-b border-outline-variant/20 flex items-center justify-between">
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary">edit_square</span>
<h3 class="font-headline-sm text-headline-sm">Edit Task</h3>
</div>
<button class="p-sm hover:bg-surface-container-high rounded-lg transition-colors text-on-surface-variant">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Modal Body (Scrollable) -->
<div class="flex-1 overflow-y-auto px-lg py-lg space-y-xl custom-scrollbar">
<!-- Task Title Input -->
<div class="space-y-sm">
<label class="font-label-md text-on-surface-variant">Task Title</label>
<input class="w-full bg-surface border border-outline-variant/40 rounded-xl px-md py-sm text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all font-headline-sm" type="text" value="Refactor Authentication Middleware"/>
</div>
<!-- Properties Grid -->
<div class="grid grid-cols-2 gap-lg">
<div class="space-y-sm">
<label class="font-label-md text-on-surface-variant">Project</label>
<div class="relative">
<select class="w-full appearance-none bg-surface border border-outline-variant/40 rounded-xl px-md py-sm text-on-surface focus:outline-none focus:border-primary pr-2xl">
<option>Core Infrastructure</option>
<option>Web Dashboard</option>
<option>Mobile App</option>
</select>
<span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
</div>
</div>
<div class="space-y-sm">
<label class="font-label-md text-on-surface-variant">Due Date</label>
<div class="relative">
<input class="w-full bg-surface border border-outline-variant/40 rounded-xl px-md py-sm text-on-surface focus:outline-none focus:border-primary" type="text" value="Oct 24, 2023"/>
<span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant">calendar_today</span>
</div>
</div>
</div>
<!-- Assigned Users -->
<div class="space-y-sm">
<label class="font-label-md text-on-surface-variant">Assignees</label>
<div class="flex flex-wrap gap-sm">
<div class="flex items-center gap-xs bg-surface-container-high border border-outline-variant/30 rounded-full pl-xs pr-sm py-[2px]">
<div class="w-6 h-6 rounded-full overflow-hidden bg-primary-container">
<img class="w-full h-full object-cover" data-alt="Close-up headshot of a developer with glasses and a friendly expression. Digital art style with vibrant cyan and magenta backlighting, high contrast, technical minimalist vibe." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfG5L95REjsL4Oy-TbE9JLHZWV7RYsmG4e9VzQ0OdbCi4nEuYfHliehGT4uciHmvYYB_kBQRJRpjYNSmE3uJKpu-GcNU_2C-guM70kRiu1Jbw5qs-cY3WUkSa4d4bt0_JweFkgr-wSBqd7xY0AWHoU448h6L4SMc1LogD4fKtQWawQdTa2fi2WXVtxTfDU2LSiSwK3eagxbky_mNukv33elYKvaZh4bg2KwgIveSGB-VWh-FOuPU4v0Q"/>
</div>
<span class="text-label-md">Alex Rivera</span>
<span class="material-symbols-outlined text-sm cursor-pointer hover:text-error">close</span>
</div>
<div class="flex items-center gap-xs bg-surface-container-high border border-outline-variant/30 rounded-full pl-xs pr-sm py-[2px]">
<div class="w-6 h-6 rounded-full overflow-hidden bg-tertiary-container">
<img class="w-full h-full object-cover" data-alt="Portrait of a female systems architect in a dark room illuminated by code reflections on her face. Modern cinematic lighting, deep blacks, high detail, professional tech aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOSYqBncAcTpNn5tA3y5ZbLQ2wO6FQ2tuwjY3X8URek4s1FNnygZ6Od-mSQT3ejirv2kSNWpFEEpSIknnBYBmckWyLUzAUAWp5VNV6WE3_GOe-6Q4rbptBs-1XPbSEV-O7YFl7ifVyhgWJwkBZBW2u6gvIN_jkQHnmJnHS7dcInhcYzzAq64DJ3AaUm1fl07uiW47zErcQtRm_K8D5cSJvUtGavotuBBQ807ggmOWIL5wGGPfiXWoIdw"/>
</div>
<span class="text-label-md">Sarah Chen</span>
<span class="material-symbols-outlined text-sm cursor-pointer hover:text-error">close</span>
</div>
<button class="flex items-center justify-center w-8 h-8 rounded-full border border-dashed border-outline-variant hover:border-primary transition-colors text-on-surface-variant hover:text-primary">
<span class="material-symbols-outlined text-sm">add</span>
</button>
</div>
</div>
<!-- Labels -->
<div class="space-y-sm">
<label class="font-label-md text-on-surface-variant">Labels</label>
<div class="flex flex-wrap gap-sm">
<span class="bg-error/10 text-error px-sm py-1 rounded-lg text-label-md border border-error/20 flex items-center gap-xs">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                                    High Priority
                                </span>
<span class="bg-primary/10 text-primary px-sm py-1 rounded-lg text-label-md border border-primary/20 flex items-center gap-xs">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    Backend
                                </span>
<span class="bg-tertiary/10 text-tertiary px-sm py-1 rounded-lg text-label-md border border-tertiary/20 flex items-center gap-xs">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                                    Security
                                </span>
<button class="bg-surface-container-highest/30 text-on-surface-variant px-sm py-1 rounded-lg text-label-md border border-outline-variant/30 hover:bg-surface-container-highest transition-colors">
                                    + Add Label
                                </button>
</div>
</div>
<!-- Checklist -->
<div class="space-y-md">
<div class="flex items-center justify-between">
<label class="font-label-md text-on-surface-variant">Checklist (2/3)</label>
<span class="text-label-md text-primary">66%</span>
</div>
<div class="w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full transition-all duration-500" style="width: 66%"></div>
</div>
<div class="space-y-sm">
<div class="flex items-center gap-md group">
<div class="w-5 h-5 rounded border border-primary bg-primary flex items-center justify-center cursor-pointer">
<span class="material-symbols-outlined text-on-primary text-xs">check</span>
</div>
<span class="text-on-surface-variant line-through decoration-outline-variant">Audit existing JWT flow</span>
</div>
<div class="flex items-center gap-md group">
<div class="w-5 h-5 rounded border border-primary bg-primary flex items-center justify-center cursor-pointer">
<span class="material-symbols-outlined text-on-primary text-xs">check</span>
</div>
<span class="text-on-surface-variant line-through decoration-outline-variant">Create session persistence schema</span>
</div>
<div class="flex items-center gap-md group">
<div class="w-5 h-5 rounded border border-outline-variant group-hover:border-primary transition-colors cursor-pointer"></div>
<span class="text-on-surface">Implement RBAC gates in router</span>
</div>
<div class="flex items-center gap-md pt-xs">
<span class="material-symbols-outlined text-primary text-sm">add</span>
<input class="bg-transparent border-none p-0 focus:ring-0 text-body-md text-on-surface-variant w-full" placeholder="Add an item..." type="text"/>
</div>
</div>
</div>
<!-- Description Area -->
<div class="space-y-sm">
<label class="font-label-md text-on-surface-variant">Description</label>
<textarea class="w-full bg-surface border border-outline-variant/40 rounded-xl px-md py-sm text-on-surface-variant focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all font-body-md resize-none" rows="4">The current JWT implementation is becoming monolithic. We need to split the logic into smaller, testable middleware components for refresh tokens, session persistence, and role-based access control (RBAC).</textarea>
</div>
</div>
<!-- Modal Footer -->
<div class="px-lg py-md border-t border-outline-variant/20 flex items-center justify-end gap-md bg-surface-container-low">
<button class="px-lg py-md text-on-surface-variant hover:text-on-surface font-label-md transition-colors active:scale-95">Cancel</button>
<button class="px-xl py-md bg-primary text-on-primary font-label-md rounded-xl shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all active:scale-95">Save Changes</button>
</div>
</div>
</div>
</main>
</div>
<!-- Command Palette (Atmospheric Layer) -->
<div class="fixed bottom-lg left-1/2 -translate-x-1/2 z-[100] group pointer-events-none">
<div class="pointer-events-auto flex items-center gap-md bg-surface-container-highest/80 backdrop-blur-xl border border-outline-variant/30 px-lg py-sm rounded-full shadow-2xl opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
<span class="text-label-md text-on-surface-variant">Press <kbd class="bg-surface px-xs py-[2px] rounded border border-outline-variant/50 font-code text-[10px]">⌘</kbd> <kbd class="bg-surface px-xs py-[2px] rounded border border-outline-variant/50 font-code text-[10px]">K</kbd> to search</span>
<div class="w-[1px] h-4 bg-outline-variant/50"></div>
<div class="flex gap-sm">
<span class="material-symbols-outlined text-on-surface-variant text-sm">history</span>
<span class="material-symbols-outlined text-on-surface-variant text-sm">comment</span>
</div>
</div>
</div>
<script>
        // Micro-interactions and UI State
        document.addEventListener('keydown', function(e) {
            // Close modal on Escape
            if (e.key === 'Escape') {
                const modal = document.querySelector('.fixed.inset-0.z-\\[60\\]');
                if (modal) modal.style.display = 'none';
                document.querySelector('main > .p-gutter').classList.remove('blur-[2px]', 'opacity-40');
            }
        });

        // Toggle Checklist Item (Simplified)
        document.querySelectorAll('.group').forEach(item => {
            item.addEventListener('click', () => {
                const check = item.querySelector('.material-symbols-outlined');
                if (check) {
                    // Toggle logic placeholder
                }
            });
        });
    </script>
</body></html>