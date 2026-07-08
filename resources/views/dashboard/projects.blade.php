<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Projects | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
<style>
        :root {
            --surface: #13131b;
            --primary: #c0c1ff;
        }
        body {
            background-color: var(--surface);
            color: #e4e1ed;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }
        .project-card-hover:hover {
            border-color: rgba(192, 193, 255, 0.4);
            background: rgba(31, 31, 39, 0.8);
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
        .active-nav-border {
            box-shadow: inset -2px 0 0 0 #c0c1ff;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-background": "#e4e1ed",
                        "error": "#ffb4ab",
                        "on-primary-fixed": "#07006c",
                        "tertiary": "#ffb783",
                        "secondary-fixed": "#d8e2ff",
                        "primary": "#c0c1ff",
                        "inverse-primary": "#494bd6",
                        "on-surface": "#e4e1ed",
                        "surface": "#13131b",
                        "primary-fixed": "#e1e0ff",
                        "surface-dim": "#13131b",
                        "secondary": "#adc6ff",
                        "on-secondary": "#002e6a",
                        "outline": "#908fa0",
                        "secondary-container": "#0566d9",
                        "on-error-container": "#ffdad6",
                        "tertiary-fixed": "#ffdcc5",
                        "surface-container-low": "#1b1b23",
                        "on-primary-container": "#0d0096",
                        "surface-container-lowest": "#0d0d15",
                        "surface-container": "#1f1f27",
                        "inverse-surface": "#e4e1ed",
                        "inverse-on-surface": "#303038",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-tertiary-fixed": "#301400",
                        "error-container": "#93000a",
                        "primary-container": "#8083ff",
                        "on-secondary-container": "#e6ecff",
                        "on-secondary-fixed-variant": "#004395",
                        "outline-variant": "#464554",
                        "on-secondary-fixed": "#001a42",
                        "tertiary-container": "#d97721",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "surface-bright": "#393841",
                        "on-tertiary-container": "#452000",
                        "surface-tint": "#c0c1ff",
                        "secondary-fixed-dim": "#adc6ff",
                        "surface-container-high": "#292932",
                        "on-tertiary": "#4f2500",
                        "on-surface-variant": "#c7c4d7",
                        "on-primary": "#1000a9",
                        "tertiary-fixed-dim": "#ffb783",
                        "surface-container-highest": "#34343d",
                        "on-error": "#690005",
                        "on-tertiary-fixed-variant": "#703700",
                        "background": "#13131b",
                        "surface-variant": "#34343d"
                    },
                    "spacing": {
                        "lg": "24px",
                        "md": "16px",
                        "sm": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-md": ["Inter"]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-on-surface custom-scrollbar">
<!-- Side Navigation Bar -->
<aside class="w-[240px] h-screen fixed left-0 top-0 bg-surface/90 dark:bg-surface/90 border-r border-outline-variant/30 backdrop-blur-xl flex flex-col py-lg px-md z-50">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">Apex Task</h1>
<p class="text-[10px] text-on-surface-variant/60 font-medium tracking-[0.2em] uppercase mt-1">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-1">
<!-- Active Tab: Projects -->
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-primary font-bold border-r-2 border-primary bg-primary/5 transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">bar_chart</span>
<span class="font-body-md text-body-md">Reports</span>
</a>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-4">
<div class="bg-primary/10 rounded-xl p-md border border-primary/20">
<p class="text-on-surface font-bold text-body-md mb-2">Upgrade to Pro</p>
<p class="text-on-surface-variant text-[11px] mb-3 leading-relaxed">Unlock advanced analytics and team synchronization.</p>
<button class="w-full bg-primary text-on-primary py-1.5 rounded-lg text-label-md font-bold active:scale-95 transition-transform">Upgrade</button>
</div>
<a class="flex items-center gap-3 px-sm py-2.5 rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined text-[20px]">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
</div>
</aside>
<!-- Top App Bar -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 bg-surface/80 dark:bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md flex items-center justify-between px-gutter">
<div class="flex items-center w-1/2">
<div class="relative w-full max-w-md group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors text-[20px]">search</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-2 pl-10 pr-4 text-body-md focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all" placeholder="Search projects, tasks, or files..." type="text"/>
<div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 opacity-40 pointer-events-none">
<span class="border border-outline-variant px-1 rounded text-[10px]">⌘</span>
<span class="border border-outline-variant px-1 rounded text-[10px]">K</span>
</div>
</div>
</div>
<div class="flex items-center gap-md">
<button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-surface-container-highest/50 transition-colors relative group">
<span class="material-symbols-outlined text-on-surface-variant text-[22px]">notifications</span>
<span class="absolute top-2 right-2.5 w-2 h-2 bg-primary rounded-full border-2 border-surface"></span>
</button>
<div class="h-8 w-[1px] bg-outline-variant/20 mx-1"></div>
<button class="bg-primary text-on-primary px-lg py-2 rounded-xl font-bold text-body-md active:opacity-80 transition-all hover:shadow-[0_0_15px_rgba(192,193,255,0.3)]">
                Create Task
            </button>
<div class="w-9 h-9 rounded-full overflow-hidden border border-outline-variant/30 cursor-pointer hover:ring-2 hover:ring-primary/40 transition-all">
<img class="w-full h-full object-cover" data-alt="A professional user profile photo of a person in a sleek, minimalist tech office environment, high-end photography, cinematic lighting, sharp focus, professional headshot, depth of field." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCbnEnXEFNYQySoNxtXHvg4usx1vpU0bm_VYkNMj36sJ7GE9p-uydCGEQ3IdPVvkNmNmW3alm5-f_w3ySjeJADqRnMJ8PomjDsuEET60TTAQIvdyC8QAC2qsfv94ppgTM9O1u_NeguvOR3lePl2UFGZEXno-mjdYF4hS7so6wJdf_zPLkmf5fc0UUwmzL7LAX-sLBlPb_dyH3Npaa0QhODGh_LORZH7L88fKIllbWWDT_kU5yKhC3ESA"/>
</div>
</div>
</header>
<!-- Main Content -->
<main class="ml-[240px] pt-[64px] min-h-screen p-lg bg-background relative overflow-hidden">
<!-- Ambient background glow -->
<div class="absolute top-[-10%] right-[-5%] w-[400px] h-[400px] bg-primary/10 rounded-full blur-[100px] pointer-events-none"></div>
<div class="absolute bottom-[-10%] left-[-5%] w-[300px] h-[300px] bg-secondary/10 rounded-full blur-[80px] pointer-events-none"></div>
<section class="max-w-[1200px] mx-auto space-y-xl relative z-10">
<!-- Page Header -->
<div class="flex items-end justify-between">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-2">Projects</h2>
<p class="text-on-surface-variant font-body-md max-w-md">Manage your ongoing development cycles and coordinate with cross-functional teams.</p>
</div>
<div class="flex gap-sm">
<div class="flex bg-surface-container-low p-1 rounded-xl border border-outline-variant/20">
<button class="px-md py-1.5 rounded-lg bg-surface-container-high text-on-surface text-label-md font-bold shadow-sm">Active</button>
<button class="px-md py-1.5 rounded-lg text-on-surface-variant text-label-md font-medium hover:text-on-surface transition-colors">Archived</button>
</div>
<button class="flex items-center gap-2 px-md py-2 rounded-xl border border-outline-variant/30 text-on-surface-variant hover:border-primary/50 hover:text-on-surface transition-all">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
<span class="text-label-md font-medium">Filter</span>
</button>
</div>
</div>
<!-- Projects Grid (Asymmetric Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
<!-- Project Card 1 (Large Featured) -->
<div class="md:col-span-8 group relative bg-surface-container-low border border-outline-variant/20 rounded-2xl p-lg project-card-hover transition-all duration-300">
<div class="flex justify-between items-start mb-lg">
<div class="flex gap-md items-start">
<div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-all duration-500 shadow-inner">
<span class="material-symbols-outlined text-[32px]">deployed_code</span>
</div>
<div>
<h3 class="text-headline-sm font-headline-sm text-on-surface group-hover:text-primary transition-colors">Cloud Nexus Alpha</h3>
<div class="flex items-center gap-2 mt-1">
<span class="bg-primary/10 text-primary px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">Internal</span>
<span class="text-on-surface-variant text-body-md">•</span>
<span class="text-on-surface-variant text-body-md">Updated 2h ago</span>
</div>
</div>
</div>
<div class="flex items-center gap-2">
<button class="w-8 h-8 rounded-lg hover:bg-surface-container-highest flex items-center justify-center transition-colors text-on-surface-variant">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</div>
</div>
<p class="text-on-surface-variant font-body-md mb-xl max-w-xl line-clamp-2 leading-relaxed">
                        Scaleable backend architecture for global node distribution. Focusing on reducing latency for Asia-Pacific regions and optimizing database query sharding.
                    </p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-xl items-end">
<div class="space-y-sm">
<div class="flex justify-between items-center mb-1">
<span class="text-label-md font-bold text-on-surface/80">Project Progress</span>
<span class="text-label-md font-bold text-primary">74%</span>
</div>
<div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full w-[74%] shadow-[0_0_8px_rgba(192,193,255,0.4)]"></div>
</div>
</div>
<div class="flex justify-between items-center">
<div class="flex -space-x-2">
<div class="w-8 h-8 rounded-full border-2 border-surface bg-slate-500 overflow-hidden" title="Sarah">
<img class="w-full h-full object-cover" data-alt="Close up portrait of a professional female software engineer with glasses, soft studio lighting, tech workspace background, high definition photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6i3Z3fBWymRFPsH6w4uS7tX6z66VIaTZasgVYl2H2FYDf7nBNzP4Xa_3ox_15yRBf3vngPSD8dhvm0eyvVBN4fVZUYihJZSsT0c2E426ARO7lDO6Do212lAa0n5mzGWtw2jKeMvLlNdKTH30C-j69R62i9DI0oyO6XY407YO3tkTZPYxFzspVESWr8fvirZ1jW4Tp9YpFv_dS-7f67joVSK_dYuXQgW0JC1fV4on-YTqCv4sPDAZ1cw"/>
</div>
<div class="w-8 h-8 rounded-full border-2 border-surface bg-slate-600 overflow-hidden" title="Mark">
<img class="w-full h-full object-cover" data-alt="Portrait of a male UI designer with a modern haircut, smiling, blurred office window in background, natural morning light, cinematic sharp focus." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnLe7031jGjihlPVSDVXkBuVBnsQ7D4DAF-iFLgveHWxN1Ce4RCfkz_-l0qMkaqkIgsy3QRWu6W408FUVN1XkTi1MMn0wf9OFYVOizOLnaPxGbZLv1PrJudNPcNtSs43jxZJw9YOENX1xFVgb0uI_qw6e9gUuCppiwVoomLgaYE3e2ZSojvvg4qSnHi-6x_sRlFkLx6cvB-yk_uxmy3L9dQKY4ciySNHRS4kR53hMc2i4Ge_h3BWKaxA"/>
</div>
<div class="w-8 h-8 rounded-full border-2 border-surface bg-slate-700 overflow-hidden" title="Lena">
<img class="w-full h-full object-cover" data-alt="Headshot of a senior project manager with a calm expression, professional attire, neutral modern background, high contrast, studio quality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxk_1JMi6dQwsS_5HFqbP-AldN8PeoqjvNI-ksK8LxMNGBqJ9yAzGIJP97sxSFFe8Z6jpdwgn91Jvqg2aMHWw9JtXJn2DyuJjbf9SxanngXyVmNeSb_yXchFQcQB9ZTS1UTgmQxssZ-JtoKVR_xnB18-qryAJMYBNYHL6NuyfJrpzGTXbRBrDlr6xuRKX-feEAVlSg6awjLroLLA4tMQTaOgGqwhGGIV2g0OSuyfKW0KWuMUwV4k7heg"/>
</div>
<div class="w-8 h-8 rounded-full border-2 border-surface bg-surface-container-highest flex items-center justify-center text-[10px] font-bold text-on-surface-variant">+4</div>
</div>
<div class="text-right">
<span class="block text-[10px] text-on-surface-variant font-medium uppercase tracking-widest mb-1">Deadline</span>
<span class="text-label-md font-bold text-on-surface">Oct 24, 2024</span>
</div>
</div>
</div>
<!-- Quick Actions Hover Layer -->
<div class="absolute bottom-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity translate-y-2 group-hover:translate-y-0 duration-300">
<button class="h-9 px-4 rounded-xl bg-surface-container-highest text-on-surface text-label-md font-bold flex items-center gap-2 hover:bg-primary hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
                            View Board
                        </button>
</div>
</div>
<!-- Project Card 2 (Small Sidebar) -->
<div class="md:col-span-4 group bg-surface-container-low border border-outline-variant/20 rounded-2xl p-lg project-card-hover transition-all duration-300 flex flex-col">
<div class="flex justify-between mb-md">
<div class="w-12 h-12 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-[24px]">brush</span>
</div>
<span class="h-fit bg-tertiary/10 text-tertiary px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">Design</span>
</div>
<h3 class="text-headline-sm font-headline-sm text-on-surface mb-2 group-hover:text-tertiary transition-colors">UI Redesign V2</h3>
<p class="text-on-surface-variant font-body-md text-sm mb-lg line-clamp-2">Complete overhaul of the core workspace experience focusing on user ergonomics.</p>
<div class="mt-auto space-y-lg">
<div class="space-y-sm">
<div class="flex justify-between items-center mb-1">
<span class="text-label-md font-bold text-on-surface/80 text-[11px]">32/40 Tasks Done</span>
<span class="text-label-md font-bold text-tertiary text-[11px]">80%</span>
</div>
<div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-tertiary rounded-full w-[80%]"></div>
</div>
</div>
<div class="flex justify-between items-center">
<div class="flex -space-x-1.5">
<div class="w-6 h-6 rounded-full border border-surface bg-slate-500 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Portrait of a young woman with curly hair, designer workspace, soft warm lighting, professional bokeh photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPkQgSRt3FDIo55GLTT1WOtLTK2fr-l1CbeRtz1gIbneR7P-WCMXcGAPtJnzcmGIHXNfkOMZ4Q622bDmJ48IbDXY5m9Y3pobT1tjXghAU9GPPSuWPZG58GoRkQx6FkzrsuDwrTcOiGAcUVdB6LgVJzPgJFPYZnmSGTIM8Xy1Oz9o8l36UzkjjZJKm1JGj8df1qnQDrholyzeuUfgNT6RJyckdDrGSGEY1rVT7fkcXuYgBAJvaauA50jw"/>
</div>
<div class="w-6 h-6 rounded-full border border-surface bg-slate-600 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Close up of a creative director in a studio setting, minimalist black outfit, cinematic moody lighting, high resolution." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCDigFpusEvKrg8QmB-dkIp-KLR2ci7QBgj1ds3qOMMCWzMw8H7Tx_emh8fxolQMlHOo2ripm9FQXCWLuLVniOhebmJUKXteO2uY6jGr61R47k5Az-qbbpTRJZ6Rlidc1NjzkU8WvfVHKRN8NMevKSi1gwPbqqOyUX7S4FcPP3F7zm2P7pd2xeWBbhSAOLZtrnbH4NRcivJu62MfKhOZ2kHVf1bjTbFT7ecJhTJrDwRt71ddv9Zk6mp1Q"/>
</div>
</div>
<span class="text-[11px] font-bold text-error">Tomorrow</span>
</div>
</div>
</div>
<!-- Project Card 3 (Standard) -->
<div class="md:col-span-4 group bg-surface-container-low border border-outline-variant/20 rounded-2xl p-lg project-card-hover transition-all duration-300 flex flex-col">
<div class="flex justify-between mb-md">
<div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">database</span>
</div>
<span class="h-fit bg-secondary/10 text-secondary px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">Dev</span>
</div>
<h3 class="text-headline-sm font-headline-sm text-on-surface mb-2 group-hover:text-secondary transition-colors">Data Migration</h3>
<p class="text-on-surface-variant font-body-md text-sm mb-lg line-clamp-2">Legacy SQL to NoSQL transition for the real-time analytics module.</p>
<div class="mt-auto space-y-lg">
<div class="space-y-sm">
<div class="flex justify-between items-center mb-1">
<span class="text-label-md font-bold text-on-surface/80 text-[11px]">12/50 Tasks Done</span>
<span class="text-label-md font-bold text-secondary text-[11px]">24%</span>
</div>
<div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-secondary rounded-full w-[24%]"></div>
</div>
</div>
<div class="flex justify-between items-center">
<div class="flex -space-x-1.5">
<div class="w-6 h-6 rounded-full border border-surface bg-slate-500 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Portrait of a software developer with a focused expression, dark room with screen glow reflecting on face, modern tech aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD1nu1yDvQfOavHTNtGWcHiG5xx0KFlTKv0QQZvRUVJbSjquZzcDyNdYjsixlMQxweuH3h-JuoK5ns_cV7qEy3scmEId-mI00a9xl_GwiKfz2MO3knyGtKFY3kln1WzK7xAoIG5dNMJJsB50y-9S1VqY6mMuile7MBt1PZK9YK4VTMrjaCJNmJvqsvG2lQa0zB9gN-Hv3urrF8jlLhQW9yydRyPo3ktRbUAfVLE_DGqlV9bLWej-ZWaeg"/>
</div>
</div>
<span class="text-[11px] font-bold text-on-surface-variant">Nov 12</span>
</div>
</div>
</div>
<!-- Project Card 4 (Standard) -->
<div class="md:col-span-4 group bg-surface-container-low border border-outline-variant/20 rounded-2xl p-lg project-card-hover transition-all duration-300 flex flex-col">
<div class="flex justify-between mb-md">
<div class="w-12 h-12 rounded-xl bg-on-background/10 flex items-center justify-center text-on-background">
<span class="material-symbols-outlined text-[24px]">terminal</span>
</div>
<span class="h-fit bg-on-background/10 text-on-background px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">QA</span>
</div>
<h3 class="text-headline-sm font-headline-sm text-on-surface mb-2 group-hover:text-primary transition-colors">API Stress Test</h3>
<p class="text-on-surface-variant font-body-md text-sm mb-lg line-clamp-2">Simulating 1M concurrent connections to verify load balancer stability.</p>
<div class="mt-auto space-y-lg">
<div class="space-y-sm">
<div class="flex justify-between items-center mb-1">
<span class="text-label-md font-bold text-on-surface/80 text-[11px]">Progress</span>
<span class="text-label-md font-bold text-on-surface-variant text-[11px]">95%</span>
</div>
<div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-on-background rounded-full w-[95%]"></div>
</div>
</div>
<div class="flex justify-between items-center">
<div class="flex -space-x-1.5">
<div class="w-6 h-6 rounded-full border border-surface bg-slate-700 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Professional portrait of an IT specialist, clean minimalist office setting, sharp focus, professional lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxK-TBYfcX10UBwCkOukIOpF4f62yfEt78Zx2xwD1P_g3n0Lk70Tbdc2tVfu-pnjHcUGFYHFxA_WZupplgNFqhIFQAqn0b1RxFVJx37I7DEMkMd0_xWU5me0WjcWKc3HBAB0WuiSwAdy7Y79DdQWjj_WMMoDCRlzZYAyt4qUR3q7gK0K5M9WU_PUx3ZmYHZ50MMn5ZCwYYFmoVqnQxKwm1x5roJNxbrO_Yd2foXgbyoCC3wUGdRUrXHQ"/>
</div>
</div>
<span class="text-[11px] font-bold text-on-surface-variant">Oct 15</span>
</div>
</div>
</div>
<!-- Empty State / Add Project Card -->
<div class="md:col-span-4 group cursor-pointer border-2 border-dashed border-outline-variant/30 rounded-2xl p-lg flex flex-col items-center justify-center text-center gap-4 hover:border-primary/50 hover:bg-primary/5 transition-all">
<div class="w-14 h-14 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors">
<span class="material-symbols-outlined text-[28px]">add_circle</span>
</div>
<div>
<p class="text-on-surface font-bold text-body-md">New Project</p>
<p class="text-on-surface-variant text-[12px]">Start a new cycle</p>
</div>
</div>
</div>
<!-- Dashboard Secondary Metrics (Bento Bottom) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<div class="bg-surface-container-lowest border border-outline-variant/10 rounded-2xl p-md flex items-center gap-md">
<div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined">analytics</span>
</div>
<div>
<p class="text-[10px] text-on-surface-variant font-bold uppercase tracking-widest">Efficiency</p>
<p class="text-headline-sm font-headline-sm text-on-surface">94.2%</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant/10 rounded-2xl p-md flex items-center gap-md">
<div class="w-10 h-10 rounded-xl bg-tertiary/10 flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined">timer</span>
</div>
<div>
<p class="text-[10px] text-on-surface-variant font-bold uppercase tracking-widest">Avg Cycle Time</p>
<p class="text-headline-sm font-headline-sm text-on-surface">4.5 Days</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant/10 rounded-2xl p-md flex items-center gap-md">
<div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined">bolt</span>
</div>
<div>
<p class="text-[10px] text-on-surface-variant font-bold uppercase tracking-widest">Velocity</p>
<p class="text-headline-sm font-headline-sm text-on-surface">+12%</p>
</div>
</div>
</div>
</section>
</main>
<!-- Floating Action Button (only for home/dashboard type screens) -->
<button class="fixed bottom-lg right-lg w-14 h-14 bg-primary text-on-primary rounded-2xl shadow-xl hover:shadow-[0_0_20px_rgba(192,193,255,0.5)] active:scale-95 transition-all flex items-center justify-center z-50 group">
<span class="material-symbols-outlined text-[28px] group-hover:rotate-90 transition-transform duration-300">add</span>
</button>
<script>
        // Micro-interactions and effects
        document.querySelectorAll('.project-card-hover').forEach(card => {
            card.addEventListener('mousemove', e => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
            });
        });

        // Search bar shortcut hint disappearance on focus
        const searchInput = document.querySelector('input');
        const shortcutHints = document.querySelector('.pointer-events-none');
        searchInput.addEventListener('focus', () => {
            shortcutHints.classList.add('opacity-0');
        });
        searchInput.addEventListener('blur', () => {
            shortcutHints.classList.remove('opacity-0');
        });
    </script>
</body></html>