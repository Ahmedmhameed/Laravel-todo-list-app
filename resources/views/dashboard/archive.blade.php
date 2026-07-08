<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Archive - Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
<style>
        body {
            background-color: #13131b;
            color: #e4e1ed;
            font-family: 'Inter', sans-serif;
        }
        .glass-card {
            background: rgba(24, 24, 27, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(39, 39, 42, 0.5);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            background: rgba(39, 39, 42, 0.4);
            border-color: rgba(192, 193, 255, 0.3);
        }
        .sidebar-active {
            color: #c0c1ff;
            font-weight: 700;
            border-right: 2px solid #c0c1ff;
        }
        .tab-active {
            color: #c0c1ff;
            border-bottom: 2px solid #c0c1ff;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
    </style>
</head>
<body class="overflow-x-hidden">
<!-- Side Navigation -->
<aside class="w-[240px] h-screen fixed left-0 top-0 bg-surface/90 dark:bg-surface/90 border-r border-outline-variant/30 backdrop-blur-xl flex flex-col h-full py-lg px-md z-50">
<div class="mb-xl flex items-center gap-sm">
<div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary text-[20px]">folder_special</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary leading-none">Apex Task</h1>
<p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mt-1">Premium SaaS</p>
</div>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl sidebar-active bg-primary/10 transition-all duration-200" href="#">
<span class="material-symbols-outlined">archive</span>
<span class="font-body-md text-body-md">Archive</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-4">
<div class="p-md rounded-xl bg-primary/5 border border-primary/20">
<p class="font-label-md text-label-md text-primary font-bold mb-xs">Upgrade to Pro</p>
<p class="text-[11px] text-on-surface-variant mb-md">Get unlimited storage and advanced analytics.</p>
<button class="w-full py-xs px-sm bg-primary text-on-primary font-bold rounded-lg text-xs active:scale-[0.98] transition-transform">Upgrade Now</button>
</div>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface" href="#">
<span class="material-symbols-outlined">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
<div class="flex items-center gap-md p-sm">
<div class="w-8 h-8 rounded-full overflow-hidden bg-surface-container-highest">
<img class="w-full h-full object-cover" data-alt="Close up portrait of a professional modern user, minimalist lighting, dark background, technical aesthetic, high quality cinematic photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBFJYwog00m6QEjJyuFbg8tohqMZa0MjwjPCuzyezURxTxDFXUsqGWoSWGgDLZyUHVSc-9xxYx4s2hkY1yHS1u76Iud2DY45B3yaiMir6JS7iTzP0FfvQtfjlvzKt9wrom8uMamAPZrkmXT4iAV6muazSodi012o8ifXxdTuj1l2XXJLLYu3WJN5cXYDurr9JYqaKmuTpeJO7IbamXJWPMI8xkEcigMLLVm8G8rsUOjS-oULAs-3s77XA"/>
</div>
<div class="overflow-hidden">
<p class="text-xs font-bold text-on-surface truncate">Alex Rivera</p>
<p class="text-[10px] text-on-surface-variant truncate">alex@apex.task</p>
</div>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-[240px] min-h-screen flex flex-col">
<!-- Top App Bar -->
<header class="h-[64px] flex items-center justify-between px-gutter w-full bg-surface/80 dark:bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md sticky top-0 z-40">
<div class="flex items-center gap-md flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl pl-10 pr-md py-xs text-body-md focus:outline-none focus:border-primary transition-colors" placeholder="Search archive..." type="text"/>
</div>
</div>
<div class="flex items-center gap-md">
<button class="p-sm text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors active:opacity-80">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="bg-primary text-on-primary font-bold px-md py-xs rounded-xl flex items-center gap-xs active:scale-[0.98] transition-transform">
<span class="material-symbols-outlined text-[20px]">add</span>
<span class="font-body-md text-body-md">Create Task</span>
</button>
</div>
</header>
<!-- Archive Content -->
<div class="flex-1 p-gutter max-w-7xl mx-auto w-full">
<div class="flex items-baseline justify-between mb-xl">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-background mb-1">Archive</h2>
<p class="text-on-surface-variant font-body-md text-body-md">Manage your historical data and completed long-term assets.</p>
</div>
<button class="text-error font-label-md text-label-md flex items-center gap-xs hover:bg-error/10 px-md py-sm rounded-lg transition-colors">
<span class="material-symbols-outlined text-[18px]">delete_sweep</span>
                    Empty Trash
                </button>
</div>
<!-- Tabs Interface -->
<div class="flex border-b border-outline-variant/20 mb-lg">
<button class="px-xl py-md font-body-md text-body-md tab-active transition-all" id="tab-tasks" onclick="switchTab('tasks')">
                    Archived Tasks <span class="ml-1 text-on-surface-variant font-normal">(42)</span>
</button>
<button class="px-xl py-md font-body-md text-body-md text-on-surface-variant hover:text-on-surface transition-all" id="tab-projects" onclick="switchTab('projects')">
                    Archived Projects <span class="ml-1 text-on-surface-variant font-normal">(12)</span>
</button>
</div>
<!-- Archived Tasks Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-md" id="content-tasks">
<!-- Task Card 1 -->
<div class="glass-card p-md rounded-xl flex flex-col gap-md group">
<div class="flex justify-between items-start">
<span class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Bug Fix</span>
<div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-1 hover:text-primary transition-colors" title="Restore"><span class="material-symbols-outlined text-[20px]">unarchive</span></button>
<button class="p-1 hover:text-error transition-colors" title="Delete Permanently"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Refactor Authentication Flow</h3>
<p class="text-on-surface-variant text-body-md line-clamp-2">Legacy auth system cleanup after the migration to OAuth 2.0 implementation last quarter.</p>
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
<span class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Design</span>
<div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-1 hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">unarchive</span></button>
<button class="p-1 hover:text-error transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Mobile App Mockups V1</h3>
<p class="text-on-surface-variant text-body-md line-clamp-2">Initial sketches and high-fidelity prototypes for the iOS 14 release period.</p>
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
<span class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Internal</span>
<div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-1 hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">unarchive</span></button>
<button class="p-1 hover:text-error transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Team Offsite Logistics</h3>
<p class="text-on-surface-variant text-body-md line-clamp-2">Planning documentation for the Lake Tahoe offsite which happened in August.</p>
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
<span class="bg-surface-container-highest text-on-surface-variant text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">DevOps</span>
<div class="flex gap-xs opacity-0 group-hover:opacity-100 transition-opacity">
<button class="p-1 hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">unarchive</span></button>
<button class="p-1 hover:text-error transition-colors"><span class="material-symbols-outlined text-[20px]">delete</span></button>
</div>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Staging Server Migration</h3>
<p class="text-on-surface-variant text-body-md line-clamp-2">Complete history of scripts and logs for the AWS to GCP migration phase 1.</p>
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
<p class="text-on-surface-variant text-body-md">Completed project: Enterprise sync engine</p>
</div>
</div>
<div class="flex gap-sm">
<button class="px-md py-sm bg-primary/10 text-primary rounded-lg font-bold text-xs hover:bg-primary hover:text-on-primary transition-all active:scale-[0.95]">Restore</button>
<button class="px-md py-sm bg-error/10 text-error rounded-lg font-bold text-xs hover:bg-error hover:text-on-error transition-all active:scale-[0.95]">Delete</button>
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
<span class="flex items-center gap-1 font-bold"><span class="material-symbols-outlined text-[16px]">account_circle</span> Admin User</span>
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
<p class="text-on-surface-variant text-body-md">Completed project: Branding &amp; Identity</p>
</div>
</div>
<div class="flex gap-sm">
<button class="px-md py-sm bg-primary/10 text-primary rounded-lg font-bold text-xs hover:bg-primary hover:text-on-primary transition-all active:scale-[0.95]">Restore</button>
<button class="px-md py-sm bg-error/10 text-error rounded-lg font-bold text-xs hover:bg-error hover:text-on-error transition-all active:scale-[0.95]">Delete</button>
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
<span class="flex items-center gap-1 font-bold"><span class="material-symbols-outlined text-[16px]">account_circle</span> Marcus Thorne</span>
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
</body></html>