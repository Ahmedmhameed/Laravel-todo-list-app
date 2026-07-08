<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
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
            background: #464554;
            border-radius: 10px;
        }
        .primary-gradient {
            background: linear-gradient(135deg, #8083ff 0%, #494bd6 100%);
        }
    </style>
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
<!-- Dashboard Background Canvas -->
<div class="flex h-screen w-screen overflow-hidden">
<!-- SideNavBar Anchor -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 flex flex-col h-full py-lg px-md z-10">
<div class="mb-xl">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="font-body-md text-on-surface-variant/70">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-sm">
<div class="flex items-center gap-md px-md py-sm rounded-xl text-primary font-bold border-r-2 border-primary bg-surface-container-high/30">
<span class="material-symbols-outlined">dashboard</span>
<span>Dashboard</span>
</div>
<div class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200">
<span class="material-symbols-outlined">check_circle</span>
<span>Tasks</span>
</div>
<div class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200">
<span class="material-symbols-outlined">folder_special</span>
<span>Projects</span>
</div>
<div class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200">
<span class="material-symbols-outlined">groups</span>
<span>Teams</span>
</div>
</nav>
<div class="mt-auto space-y-md">
<button class="w-full primary-gradient text-on-primary py-sm rounded-xl font-bold active:scale-[0.98] transition-transform">
                    Upgrade to Pro
                </button>
<div class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50">
<span class="material-symbols-outlined">help</span>
<span>Help Center</span>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-[240px] flex-1 bg-background relative p-gutter">
<!-- TopAppBar Anchor -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 border-b border-outline-variant/20 backdrop-blur-md bg-surface/80 flex items-center justify-between px-gutter">
<div class="flex items-center bg-surface-container-low border border-outline-variant/30 rounded-xl px-md py-xs w-96">
<span class="material-symbols-outlined text-outline">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-md w-full" placeholder="Search tasks..." type="text"/>
</div>
<div class="flex items-center gap-lg">
<button class="material-symbols-outlined text-on-surface-variant hover:text-on-surface">notifications</button>
<div class="flex items-center gap-md">
<button class="primary-gradient text-on-primary font-bold px-lg py-sm rounded-xl active:opacity-80 transition-all">
                            Create Task
                        </button>
<img class="w-10 h-10 rounded-full border-2 border-primary/20" data-alt="A professional headshot of a female software engineer in her early 30s, neutral studio lighting, soft depth of field background, high-end commercial photography style with a focus on technical leadership and professional elegance. The lighting is crisp and the overall aesthetic is minimalist and high-performance." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDdBfYxEXr5Ol3j-vE0YMsiQn6rgZCK1GVzjDGQrO-BN-WK5si0tVFI1xRclQailmyMHyDPaHbTeAn6GgUyTMwP40NlUfwC7g3K0m9pwNXMACMEO71qYx4cYviNFP1iJE9EwHWKxztjRIZdO3SG2preWg939JZGe6lUIHj6aAq7ImsVc4X-RGmDwhMMi0U362-JQQoMp9jhl4v0TpOMt6VAwHMt20f7e2KToXsc81V5NVCmlCdm-qRZ6g"/>
</div>
</div>
</header>
<!-- Dashboard Content Placeholder (Blurred Background) -->
<div class="mt-[64px] grid grid-cols-12 gap-lg opacity-40 grayscale pointer-events-none">
<div class="col-span-8 space-y-lg">
<div class="h-64 bg-surface-container rounded-xl border border-outline-variant/20"></div>
<div class="grid grid-cols-2 gap-lg">
<div class="h-48 bg-surface-container rounded-xl border border-outline-variant/20"></div>
<div class="h-48 bg-surface-container rounded-xl border border-outline-variant/20"></div>
</div>
</div>
<div class="col-span-4 h-full bg-surface-container rounded-xl border border-outline-variant/20"></div>
</div>
</main>
</div>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-md bg-black/60 backdrop-blur-sm" id="modal-container">
<!-- The Modal Content -->
<div class="glass-panel w-full max-w-[800px] max-h-[90vh] rounded-xl flex flex-col shadow-2xl animate-in fade-in zoom-in duration-300">
<!-- Modal Header -->
<div class="px-xl py-lg flex items-center justify-between border-b border-outline-variant/20">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Create Task</h2>
<p class="font-label-md text-on-surface-variant uppercase tracking-wider">Project Workspace / Tasks</p>
</div>
<button class="material-symbols-outlined hover:bg-surface-container-highest p-sm rounded-full transition-colors" onclick="document.getElementById('modal-container').classList.add('hidden')">close</button>
</div>
<!-- Modal Body (Scrollable) -->
<div class="flex-1 overflow-y-auto px-xl py-lg custom-scrollbar">
<div class="space-y-xl">
<!-- Title & Description -->
<div class="space-y-md">
<div class="group">
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Task Title</label>
<input class="w-full bg-surface-container-low border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary/20 rounded-lg px-md py-sm font-body-lg text-on-surface transition-all" placeholder="e.g. Implement WebGL background shaders" type="text"/>
</div>
<div class="group">
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Description</label>
<textarea class="w-full bg-surface-container-low border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary/20 rounded-lg px-md py-sm font-body-md text-on-surface transition-all resize-none" placeholder="Provide detailed context for this task..." rows="3"></textarea>
</div>
</div>
<!-- Meta Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<div>
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Project</label>
<select class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-md py-sm focus:ring-primary">
<option>Apex Dashboard</option>
<option>Internal Tooling</option>
<option>Client Portal</option>
</select>
</div>
<div>
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Status</label>
<div class="relative">
<select class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-md py-sm focus:ring-primary appearance-none">
<option>Backlog</option>
<option>Todo</option>
<option>In Progress</option>
</select>
<span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
<div>
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Priority</label>
<select class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-md py-sm focus:ring-primary">
<option class="text-error">High</option>
<option class="text-tertiary">Medium</option>
<option class="text-primary">Low</option>
</select>
</div>
</div>
<!-- Dates & Time -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<div>
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Start Date</label>
<div class="relative">
<input class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-md py-sm focus:ring-primary" type="date"/>
<span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">calendar_today</span>
</div>
</div>
<div>
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Due Date</label>
<div class="relative">
<input class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-md py-sm focus:ring-primary" type="date"/>
<span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">event</span>
</div>
</div>
<div>
<label class="block font-label-md text-on-surface-variant mb-xs ml-1">Est. Time (Hrs)</label>
<input class="w-full bg-surface-container-low border border-outline-variant/50 rounded-lg px-md py-sm focus:ring-primary" placeholder="0.0" type="number"/>
</div>
</div>
<!-- Interactive Components -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-xl">
<!-- Assigned Users -->
<div>
<label class="block font-label-md text-on-surface-variant mb-md ml-1">Assigned Users</label>
<div class="flex items-center gap-sm">
<div class="flex -space-x-3">
<img class="w-10 h-10 rounded-full border-2 border-surface bg-surface-container-highest" data-alt="A focused male developer in a black hoodie, studio lighting, professional headshot with cool blue tones, minimalist aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD2ksvI5CbMcMcNkFzpS0G5bqzyXXAiyGrc5qQsFXabjZ8DjzKVDxNW-PTeb6o7saZgyqBrqa8AL6_enNPs33vLHyIQzA0ZqAht2X7J7YacZZQN_qvVtIlEZHc42hQdlIdzpxP9FzKC8BCh-ThLTYDiAbDDbdYXWkrJMTsaQPWIFBjVjfhaeYB7BpbzrzVx9pfPYyI1xQL2tbnLBY-v4EtzDRstf4dE9EY822ci_wP0Oi2JiTlrwbTmhQ"/>
<img class="w-10 h-10 rounded-full border-2 border-surface bg-surface-container-highest" data-alt="A smiling female project manager with glasses, warm studio lighting, professional portrait with high-key background, modern business aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD9wgYa7obMzD-CB5cW1hVCoUdkuWsmz7KY6IEpLjddqnUJ_KO7rrcXUPo_Rz09F6yIn8GM44gAi__dMjmIVXVgF1TSMmOOwSafxQ8V5bj1gbXnkJumRt8RqLWeCo3ptaK0kWs7PTsNfEpv2OacJfJjaFmN4t78Na9RFGB3y1x38MUM0expTgN9wEk95pVP5fNvzTZ2F4P_A0osc4F_nwPuHA-maE8PpOamnYU5ygmlfoX9w57LRbqb1w"/>
<div class="w-10 h-10 rounded-full border-2 border-surface bg-surface-container-highest flex items-center justify-center text-xs font-bold text-on-surface-variant">+2</div>
</div>
<button class="w-10 h-10 rounded-full border-2 border-dashed border-outline-variant flex items-center justify-center hover:border-primary hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
<!-- Labels -->
<div>
<label class="block font-label-md text-on-surface-variant mb-md ml-1">Labels</label>
<div class="flex flex-wrap gap-sm">
<span class="px-sm py-1 bg-primary/10 text-primary border border-primary/20 rounded-full text-[11px] font-bold uppercase tracking-widest flex items-center gap-xs">
                                    Frontend <span class="material-symbols-outlined text-[14px] cursor-pointer">close</span>
</span>
<span class="px-sm py-1 bg-tertiary/10 text-tertiary border border-tertiary/20 rounded-full text-[11px] font-bold uppercase tracking-widest flex items-center gap-xs">
                                    Refactor <span class="material-symbols-outlined text-[14px] cursor-pointer">close</span>
</span>
<button class="px-sm py-1 border border-outline-variant border-dashed rounded-full text-[11px] font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary hover:border-primary">
                                    + Add Label
                                </button>
</div>
</div>
</div>
<!-- Checklist -->
<div class="space-y-md">
<div class="flex items-center justify-between">
<label class="block font-label-md text-on-surface-variant ml-1">Task Checklist</label>
<span class="text-xs text-on-surface-variant">2 of 4 complete</span>
</div>
<div class="space-y-sm bg-surface-container-low/50 p-md rounded-xl border border-outline-variant/20">
<div class="flex items-center gap-md group">
<input checked="" class="w-5 h-5 rounded border-outline-variant bg-transparent text-primary focus:ring-primary focus:ring-offset-background" type="checkbox"/>
<span class="text-body-md text-on-surface-variant line-through">Research shader implementation</span>
<span class="material-symbols-outlined ml-auto opacity-0 group-hover:opacity-100 cursor-pointer text-on-surface-variant hover:text-error">delete</span>
</div>
<div class="flex items-center gap-md group">
<input checked="" class="w-5 h-5 rounded border-outline-variant bg-transparent text-primary focus:ring-primary focus:ring-offset-background" type="checkbox"/>
<span class="text-body-md text-on-surface-variant line-through">Draft UI components</span>
<span class="material-symbols-outlined ml-auto opacity-0 group-hover:opacity-100 cursor-pointer text-on-surface-variant hover:text-error">delete</span>
</div>
<div class="flex items-center gap-md group">
<input class="w-5 h-5 rounded border-outline-variant bg-transparent text-primary focus:ring-primary focus:ring-offset-background" type="checkbox"/>
<span class="text-body-md text-on-surface">Write animation logic</span>
<span class="material-symbols-outlined ml-auto opacity-0 group-hover:opacity-100 cursor-pointer text-on-surface-variant hover:text-error">delete</span>
</div>
<div class="flex items-center gap-md pt-sm border-t border-outline-variant/10">
<span class="material-symbols-outlined text-primary text-[20px]">add</span>
<input class="bg-transparent border-none focus:ring-0 p-0 text-body-md text-on-surface w-full" placeholder="Add a sub-task..." type="text"/>
</div>
</div>
</div>
<!-- Attachments -->
<div class="space-y-md">
<label class="block font-label-md text-on-surface-variant ml-1">Attachments</label>
<div class="border-2 border-dashed border-outline-variant/40 rounded-xl p-xl flex flex-col items-center justify-center gap-sm hover:border-primary/50 transition-colors cursor-pointer group bg-surface-container-high/20">
<div class="w-12 h-12 rounded-full bg-surface-container-highest flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">upload_file</span>
</div>
<div class="text-center">
<p class="text-body-md font-bold text-on-surface">Drop files here or click to upload</p>
<p class="text-xs text-on-surface-variant mt-1">PDF, PNG, JPG or MP4 (Max 20MB)</p>
</div>
</div>
</div>
</div>
</div>
<!-- Modal Footer -->
<div class="px-xl py-lg bg-surface-container/30 border-t border-outline-variant/20 flex items-center justify-between rounded-b-xl">
<div class="flex items-center gap-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">info</span>
<span class="text-xs">Saved as draft automatically</span>
</div>
<div class="flex items-center gap-md">
<button class="px-xl py-sm font-bold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest rounded-xl transition-colors" onclick="document.getElementById('modal-container').classList.add('hidden')">
                        Cancel
                    </button>
<button class="primary-gradient text-on-primary font-bold px-2xl py-sm rounded-xl active:scale-95 transition-all shadow-lg shadow-primary/10">
                        Create Task
                    </button>
</div>
</div>
</div>
</div>
<script>
        // Micro-interactions for modal elements
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('focus', () => {
                // Potential focus logic
            });
        });

        // Simple toggle for the create task modal (demo purposes)
        window.toggleModal = () => {
            const modal = document.getElementById('modal-container');
            modal.classList.toggle('hidden');
        }
    </script>
</body></html>