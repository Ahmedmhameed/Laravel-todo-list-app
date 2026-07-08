<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Notifications | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .glass-panel {
            background: rgba(19, 19, 27, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #464554;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary-fixed-variant": "#2f2ebe",
                        "on-primary": "#1000a9",
                        "surface-bright": "#393841",
                        "primary-container": "#8083ff",
                        "surface-variant": "#34343d",
                        "on-tertiary-fixed": "#301400",
                        "on-secondary-fixed-variant": "#004395",
                        "surface-container-low": "#1b1b23",
                        "error-container": "#93000a",
                        "secondary-fixed-dim": "#adc6ff",
                        "on-primary-fixed": "#07006c",
                        "secondary-fixed": "#d8e2ff",
                        "surface": "#13131b",
                        "on-background": "#e4e1ed",
                        "tertiary-fixed-dim": "#ffb783",
                        "on-error-container": "#ffdad6",
                        "secondary": "#adc6ff",
                        "primary": "#c0c1ff",
                        "on-secondary": "#002e6a",
                        "on-error": "#690005",
                        "primary-fixed": "#e1e0ff",
                        "on-tertiary": "#4f2500",
                        "tertiary-fixed": "#ffdcc5",
                        "surface-container-lowest": "#0d0d15",
                        "on-surface": "#e4e1ed",
                        "surface-container": "#1f1f27",
                        "secondary-container": "#0566d9",
                        "surface-container-high": "#292932",
                        "primary-fixed-dim": "#c0c1ff",
                        "tertiary-container": "#d97721",
                        "inverse-surface": "#e4e1ed",
                        "on-tertiary-fixed-variant": "#703700",
                        "on-secondary-container": "#e6ecff",
                        "surface-dim": "#13131b",
                        "outline": "#908fa0",
                        "surface-tint": "#c0c1ff",
                        "tertiary": "#ffb783",
                        "inverse-on-surface": "#303038",
                        "error": "#ffb4ab",
                        "on-tertiary-container": "#452000",
                        "on-secondary-fixed": "#001a42",
                        "surface-container-highest": "#34343d",
                        "inverse-primary": "#494bd6",
                        "on-surface-variant": "#c7c4d7",
                        "outline-variant": "#464554",
                        "on-primary-container": "#0d0096",
                        "background": "#13131b"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "xs": "4px",
                        "unit": "4px",
                        "lg": "24px",
                        "sm": "8px",
                        "xl": "32px",
                        "md": "16px",
                        "container-max": "1200px",
                        "2xl": "48px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "code": ["JetBrains Mono"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-primary/30">
<!-- Side Navigation Shell -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 glass-panel z-50 flex flex-col py-lg px-md">
<div class="flex items-center gap-sm mb-xl px-sm">
<div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary leading-none">Apex Task</h1>
<p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mt-1">Premium SaaS</p>
</div>
</div>
<nav class="flex-1 space-y-1">
<!-- Dashboard -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<!-- Tasks -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<!-- Projects -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<!-- Teams -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<!-- Calendar -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<!-- Reports -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">bar_chart</span>
<span class="font-body-md text-body-md">Reports</span>
</a>
<!-- Settings -->
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-4">
<div class="bg-surface-container-high p-md rounded-xl border border-outline-variant/20">
<p class="font-label-md text-label-md text-on-surface-variant mb-2">PRO PLAN</p>
<button class="w-full py-2 px-4 bg-primary text-on-primary font-bold rounded-lg text-body-md transition-all active:scale-[0.95]">Upgrade to Pro</button>
</div>
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
</div>
</aside>
<!-- Top AppBar Shell -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 border-b border-outline-variant/20 glass-panel flex items-center justify-between px-gutter">
<div class="flex items-center bg-surface-container-lowest border border-outline-variant/30 rounded-xl px-md py-1.5 w-96 group focus-within:border-primary/50 transition-all">
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-md text-on-surface placeholder:text-outline/50 w-full" placeholder="Search notifications, tasks..." type="text"/>
<kbd class="text-[10px] bg-surface-variant/50 text-on-surface-variant px-1.5 py-0.5 rounded border border-outline-variant/50 font-code">⌘K</kbd>
</div>
<div class="flex items-center gap-md">
<button class="w-10 h-10 flex items-center justify-center rounded-xl text-primary bg-surface-container-highest/50 relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2.5 right-2.5 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
</button>
<button class="bg-primary text-on-primary px-4 py-2 rounded-xl font-bold text-body-md flex items-center gap-2 hover:opacity-90 transition-opacity active:scale-[0.98]">
<span class="material-symbols-outlined text-[18px]">add</span>
                Create Task
            </button>
<div class="h-8 w-[1px] bg-outline-variant/30"></div>
<div class="flex items-center gap-sm cursor-pointer group">
<img class="w-8 h-8 rounded-full border border-outline-variant/30 group-hover:border-primary transition-colors" data-alt="A professional headshot of a software developer with a clean, tech-inspired background. The person has a friendly expression, wearing a minimalist dark gray hoodie. The lighting is soft and directional, creating a premium portrait aesthetic suitable for a high-end SaaS profile avatar." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDz0c-OooY6kvTfZ1sQ66wTL7EFkfVurYGLkO4_8ZRhyJqAUeq3FDKYzEWAlxYoGgOGsVG4KHR-_RPyeqTHjIhVMRKUSEvPF8Umjpc9CzO_joBNf5KCIrC2jqqWLpgGVfbP9Z5tYojJgEkBuSgOf_pFT8NrCDch_ApEW66f9Vq7mGHZtXH-YssInaOTmm_IlDga6XC4glPhi4d_ZmqXiueiwJvhIusKalCMv5Aolb2pGWjhg7BCxflE6A"/>
<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">expand_more</span>
</div>
</div>
</header>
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
<button class="px-4 py-2 text-body-md font-medium text-on-surface-variant hover:text-on-surface transition-colors flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">done_all</span>
                        Mark all as read
                    </button>
<button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">
<span class="material-symbols-outlined">filter_list</span>
</button>
</div>
</div>
<!-- Tabs -->
<div class="flex border-b border-outline-variant/20 mb-lg overflow-x-auto scrollbar-hide">
<button class="px-md py-sm border-b-2 border-primary text-primary font-bold text-body-md whitespace-nowrap">All Notifications</button>
<button class="px-md py-sm border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md whitespace-nowrap transition-colors flex items-center gap-2">
                    Unread
                    <span class="px-1.5 py-0.5 bg-primary-container text-on-primary-container text-[10px] rounded-full">12</span>
</button>
<button class="px-md py-sm border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md whitespace-nowrap transition-colors">Mentions</button>
<button class="px-md py-sm border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md whitespace-nowrap transition-colors">System</button>
</div>
<!-- Notifications List -->
<div class="space-y-xl">
<!-- Group: Today -->
<section>
<div class="flex items-center gap-md mb-md">
<h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-[0.1em]">Today</h3>
<div class="h-[1px] flex-1 bg-outline-variant/20"></div>
</div>
<div class="space-y-sm">
<!-- Notification Card: Mention -->
<div class="group bg-surface border border-outline-variant/10 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200 relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
<div class="w-10 h-10 rounded-full flex-shrink-0 border border-outline-variant/20 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A close-up professional avatar of a woman with glasses and dark hair, Sarah Chen. She is smiling warmly against a soft-focus office background with warm wooden textures. The aesthetic is clean, modern, and professional." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNFAQCun40-G0VZ48cQKj1qj_L1NuiUhGA3EAUDuP3JQwRnc08suvS474v1kiulMRCSpmpDGSvTQ9L3iEO2yL89Dq08eEC_iAzpI1nWxTy_0NETqclFvT0a1eF7lsrjpilyXVpvSQ_F3NAEg-QVxgJxWkFj3mRsGVBsTs_ripNwjc7flgCJTbn2ETLEBnr6M2PxUTbLmrWJenY6npUo1ahXW1Ea-HW1tanJM28JTvSaJe_parFE33YZg"/>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between mb-1">
<h4 class="text-body-md font-bold text-on-surface truncate">Sarah Chen mentioned you in <span class="text-primary cursor-pointer hover:underline">API Authentication</span></h4>
<span class="text-[12px] text-on-surface-variant whitespace-nowrap">2m ago</span>
</div>
<p class="text-body-md text-on-surface-variant line-clamp-1 mb-2">"Hey @user, can you take a look at the middleware changes? I think we might need to update the JWT secret rotation logic."</p>
<div class="flex items-center gap-4">
<button class="text-label-md font-bold text-primary hover:text-primary-container transition-colors flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">reply</span> Reply
                                    </button>
<button class="text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-colors">Mark as read</button>
</div>
</div>
</div>
<!-- Notification Card: Task Assigned -->
<div class="group bg-surface border border-outline-variant/10 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200 relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
<div class="w-10 h-10 rounded-xl bg-secondary-container/20 flex items-center justify-center flex-shrink-0 text-secondary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">assignment_ind</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between mb-1">
<h4 class="text-body-md font-bold text-on-surface">New task assigned: <span class="text-primary hover:underline cursor-pointer">Implement Webhook Security</span></h4>
<span class="text-[12px] text-on-surface-variant">45m ago</span>
</div>
<p class="text-body-md text-on-surface-variant mb-2">Assigned by <span class="font-medium text-on-surface">Marcus Thorne</span> in Backend Infrastructure.</p>
<div class="flex items-center gap-3">
<span class="px-2 py-0.5 rounded bg-error-container/20 text-error text-[10px] font-bold uppercase tracking-wider border border-error/20">High Priority</span>
<button class="text-label-md font-medium text-on-surface-variant hover:text-on-surface transition-colors">Mark as read</button>
</div>
</div>
</div>
<!-- Notification Card: System/Security -->
<div class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200 grayscale-[0.5] opacity-80">
<div class="w-10 h-10 rounded-xl bg-tertiary-container/20 flex items-center justify-center flex-shrink-0 text-tertiary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">security</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between mb-1">
<h4 class="text-body-md font-bold text-on-surface">Security Alert: New Login</h4>
<span class="text-[12px] text-on-surface-variant">3h ago</span>
</div>
<p class="text-body-md text-on-surface-variant">A new login was detected from Chrome on macOS (San Francisco, US).</p>
</div>
</div>
</div>
</section>
<!-- Group: Yesterday -->
<section>
<div class="flex items-center gap-md mb-md">
<h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-[0.1em]">Yesterday</h3>
<div class="h-[1px] flex-1 bg-outline-variant/20"></div>
</div>
<div class="space-y-sm">
<!-- Notification Card: Deadline -->
<div class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200">
<div class="w-10 h-10 rounded-xl bg-error-container/20 flex items-center justify-center flex-shrink-0 text-error">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">alarm</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between mb-1">
<h4 class="text-body-md font-bold text-on-surface">Deadline Approaching: <span class="text-primary">Q3 Performance Audit</span></h4>
<span class="text-[12px] text-on-surface-variant">Yesterday, 4:12 PM</span>
</div>
<p class="text-body-md text-on-surface-variant">The audit report is due in 24 hours. Please ensure all project logs are finalized.</p>
</div>
</div>
<!-- Notification Card: Comment -->
<div class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200">
<div class="w-10 h-10 rounded-full flex-shrink-0 border border-outline-variant/20 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A creative professional portrait of a man with a beard and artistic glasses, Alex Rivera. He's wearing a denim shirt, and the background is a blurred design studio with colorful posters and warm lights. The mood is creative and friendly." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAMqfmQF3IE36vk6c-TnCwUB9jf7fqbiBcFPeIwF4aBF3daPBYSais_ukbNCsP5lpu6wIS7UQ7xmdtDUdPiQC64u9lEMFa7OqJEQYmLd70RgaXgRoSS2sJHsz1thc4q7RC4tkVHGi1RwRSDZGHOV_5kXdFeVogmGYBLhHdsMVqAncjMx1hzTR5HNqYtLBgwrGIsEqJbJGMlpsqTBlC6AvHczPO4ik9RVhPSZ7mskwcSwRP5KXJ5weTp_g"/>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between mb-1">
<h4 class="text-body-md font-bold text-on-surface">Alex Rivera commented on your design</h4>
<span class="text-[12px] text-on-surface-variant">Yesterday, 2:30 PM</span>
</div>
<p class="text-body-md text-on-surface-variant mb-2">"The new spacing tokens look great! I've updated the Figma file to reflect these changes."</p>
<div class="flex items-center gap-4">
<button class="text-label-md font-bold text-primary hover:text-primary-container transition-colors">View comment</button>
</div>
</div>
</div>
<!-- Notification Card: Task Done -->
<div class="group bg-surface/50 border border-outline-variant/5 rounded-2xl p-md flex items-start gap-md hover:bg-surface-container-low transition-all duration-200">
<div class="w-10 h-10 rounded-xl bg-on-primary-fixed-variant/20 flex items-center justify-center flex-shrink-0 text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between mb-1">
<h4 class="text-body-md font-bold text-on-surface">Task Completed: <span class="text-primary">Stripe Integration Sandbox</span></h4>
<span class="text-[12px] text-on-surface-variant">Yesterday, 9:05 AM</span>
</div>
<p class="text-body-md text-on-surface-variant">Jordan Lee moved this task to 'Done' in the Payments Pipeline.</p>
</div>
</div>
</div>
</section>
<!-- Footer / Pagination -->
<div class="flex items-center justify-center pt-xl">
<button class="px-gutter py-md bg-surface-container-high border border-outline-variant/20 rounded-xl text-on-surface font-bold text-body-md hover:bg-surface-container-highest transition-all active:scale-[0.98]">
                        Load older notifications
                    </button>
</div>
</div>
</div>
</main>
<!-- Floating Command Palette Hint -->
<div class="fixed bottom-gutter right-gutter z-50">
<button class="flex items-center gap-md bg-primary text-on-primary px-lg py-md rounded-2xl shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all group" id="commandPaletteBtn">
<span class="material-symbols-outlined group-hover:rotate-12 transition-transform">bolt</span>
<span class="font-bold text-body-md">Quick Actions</span>
<kbd class="hidden md:inline-flex items-center justify-center px-1.5 py-0.5 bg-on-primary/10 text-on-primary text-[10px] rounded border border-on-primary/20 font-code">⌘P</kbd>
</button>
</div>
<!-- Micro-interaction Scripts -->
<script>
        // Simple notification card interactions
        document.querySelectorAll('.group').forEach(card => {
            card.addEventListener('click', function(e) {
                // If the user didn't click a button specifically, toggle a read state
                if(!e.target.closest('button')) {
                    const blueBar = this.querySelector('.absolute.bg-primary');
                    if(blueBar) {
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
</body></html>