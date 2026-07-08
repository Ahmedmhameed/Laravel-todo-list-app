<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task | Project Workspace</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "inverse-primary": "#494bd6",
                        "secondary-fixed": "#d8e2ff",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "on-error": "#690005",
                        "secondary-container": "#0566d9",
                        "primary": "#c0c1ff",
                        "on-secondary-container": "#e6ecff",
                        "surface-container": "#1f1f27",
                        "on-secondary-fixed-variant": "#004395",
                        "surface-bright": "#393841",
                        "outline": "#908fa0",
                        "surface-container-highest": "#34343d",
                        "on-surface": "#e4e1ed",
                        "surface-tint": "#c0c1ff",
                        "on-tertiary": "#4f2500",
                        "error": "#ffb4ab",
                        "on-secondary": "#002e6a",
                        "on-error-container": "#ffdad6",
                        "tertiary-container": "#d97721",
                        "on-tertiary-container": "#452000",
                        "primary-fixed": "#e1e0ff",
                        "tertiary-fixed": "#ffdcc5",
                        "secondary": "#adc6ff",
                        "on-primary": "#1000a9",
                        "surface-variant": "#34343d",
                        "error-container": "#93000a",
                        "background": "#13131b",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-secondary-fixed": "#001a42",
                        "on-primary-fixed": "#07006c",
                        "on-primary-container": "#0d0096",
                        "surface-container-low": "#1b1b23",
                        "inverse-surface": "#e4e1ed",
                        "surface-container-high": "#292932",
                        "on-tertiary-fixed": "#301400",
                        "surface": "#13131b",
                        "outline-variant": "#464554",
                        "on-background": "#e4e1ed",
                        "on-surface-variant": "#c7c4d7",
                        "secondary-fixed-dim": "#adc6ff",
                        "on-tertiary-fixed-variant": "#703700",
                        "surface-container-lowest": "#0d0d15",
                        "surface-dim": "#13131b",
                        "tertiary-fixed-dim": "#ffb783",
                        "tertiary": "#ffb783",
                        "primary-container": "#8083ff",
                        "inverse-on-surface": "#303038"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1200px",
                        "xl": "32px",
                        "md": "16px",
                        "unit": "4px",
                        "xs": "4px",
                        "gutter": "24px",
                        "sm": "8px",
                        "lg": "24px",
                        "2xl": "48px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "display-lg": ["Inter"],
                        "code": ["JetBrains Mono"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        body { background-color: #13131b; color: #e4e1ed; font-family: 'Inter', sans-serif; }
        .glass-panel { background: rgba(31, 31, 39, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(70, 69, 84, 0.3); }
        .active-tab { border-bottom: 2px solid #c0c1ff; color: #c0c1ff; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #464554; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #908fa0; }
        .kanban-col { min-width: 300px; max-width: 300px; }
    </style>
</head>
<body class="flex overflow-hidden h-screen bg-background">
<!-- Left Sidebar Navigation -->
<aside class="w-[240px] h-screen fixed left-0 top-0 flex flex-col py-lg px-md border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 z-50">
<div class="mb-xl px-md">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-widest mt-1">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-primary font-bold border-r-2 border-primary bg-surface-container-high/50 transition-all duration-200" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">bar_chart</span>
<span class="font-body-md text-body-md">Reports</span>
</a>
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-4 pt-lg">
<div class="bg-primary-container p-md rounded-xl">
<p class="font-label-md text-label-md text-on-primary-container font-bold mb-2">Upgrade to Pro</p>
<p class="font-body-md text-[12px] text-on-primary-container/80 leading-tight mb-3">Unlock advanced analytics and team capacity planning.</p>
<button class="w-full bg-on-primary-container text-background font-label-md text-label-md py-2 rounded-lg font-bold hover:opacity-90 transition-opacity">Upgrade Now</button>
</div>
<a class="flex items-center gap-3 px-md py-sm rounded-xl hover:bg-surface-container-high/50 text-on-surface-variant transition-all duration-200" href="#">
<span class="material-symbols-outlined">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
<div class="flex items-center gap-3 px-md mt-4">
<div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
<img class="w-full h-full object-cover" data-alt="Close up portrait of a professional female project manager with dark hair and confident expression, set against a blurred high-tech corporate office background with cool blue and violet ambient lighting, echoing a premium technical SaaS aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCjxg8XoadeOOsmZLy8002QTzNoRjY_QFeb3pQObQfqDlPmYSeH7hXUsd5tE1tOQmBISb4yK4wfiOVN2icKPVEkimxOvy1XZ3l25UxbX7UgS0QpEVXMMcB8kGWBCaBlY4APnncrKiACiBzLLdZ_ShVYyf9CjWugmA4wgwu2ciVAdiiqxVaJAsZfx-bw_RtJaWWEk4pqSOWpROXBGVbB5c-Dv4pM0bdkpEwu7bUhIayEl48BcruQmzGomw"/>
</div>
<div class="flex-1 min-w-0">
<p class="font-label-md text-label-md font-bold truncate">Elena Vance</p>
<p class="font-label-md text-[10px] text-on-surface-variant truncate">Lead Admin</p>
</div>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="flex-1 ml-[240px] flex flex-col h-full relative overflow-hidden">
<!-- Top App Bar -->
<header class="h-[64px] flex items-center justify-between px-gutter border-b border-outline-variant/20 backdrop-blur-md bg-surface/80 z-40 sticky top-0">
<div class="flex items-center gap-md">
<div class="flex items-center text-on-surface-variant gap-2 font-body-md text-body-md">
<span>Projects</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface font-semibold">Cloud Nexus Alpha</span>
</div>
</div>
<div class="flex-1 max-w-md mx-xl">
<div class="relative group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl py-2 pl-10 pr-4 text-body-md focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="Search tasks, docs, or people..." type="text"/>
<div class="absolute right-3 top-1/2 -translate-y-1/2 flex gap-1">
<kbd class="px-1.5 py-0.5 rounded border border-outline-variant/50 text-[10px] text-on-surface-variant font-code">CMD</kbd>
<kbd class="px-1.5 py-0.5 rounded border border-outline-variant/50 text-[10px] text-on-surface-variant font-code">K</kbd>
</div>
</div>
</div>
<div class="flex items-center gap-md">
<button class="relative p-2 rounded-xl hover:bg-surface-container-highest/50 transition-colors">
<span class="material-symbols-outlined text-on-surface-variant">notifications</span>
<span class="absolute top-2.5 right-2.5 w-2 h-2 bg-error rounded-full"></span>
</button>
<button class="bg-primary text-on-primary font-label-md text-label-md px-4 py-2 rounded-xl font-bold flex items-center gap-2 active:scale-95 transition-transform">
<span class="material-symbols-outlined text-[18px]">add</span>
<span>Create Task</span>
</button>
</div>
</header>
<!-- Main Scrollable Canvas -->
<div class="flex-1 overflow-y-auto scroll-smooth">
<!-- Project Header Banner Section -->
<div class="relative h-48 w-full overflow-hidden">
<div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-700"></div>
<div class="absolute inset-0 opacity-30 mix-blend-overlay">

</div>
<div class="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent"></div>
</div>
<div class="px-gutter -mt-16 relative z-10">
<div class="flex flex-col md:flex-row gap-lg items-end justify-between">
<div class="flex gap-lg items-end">
<div class="w-24 h-24 rounded-2xl bg-surface-container border-4 border-background flex items-center justify-center shadow-xl">
<span class="material-symbols-outlined text-[48px] text-primary" style="font-variation-settings: 'FILL' 1;">rocket_launch</span>
</div>
<div class="pb-2">
<div class="flex items-center gap-3">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Cloud Nexus Alpha</h1>
<span class="bg-primary/20 text-primary px-3 py-0.5 rounded-full text-label-md font-bold">Active</span>
</div>
<p class="text-on-surface-variant font-body-md text-body-md mt-1">Next-gen distributed infrastructure layer for global orchestration.</p>
</div>
</div>
<div class="flex items-center gap-sm mb-2">
<button class="p-2.5 rounded-xl border border-outline-variant/30 hover:bg-surface-container-high transition-colors"><span class="material-symbols-outlined">settings</span></button>
<button class="p-2.5 rounded-xl border border-outline-variant/30 hover:bg-surface-container-high transition-colors"><span class="material-symbols-outlined">edit</span></button>
<button class="px-4 py-2.5 rounded-xl border border-outline-variant/30 hover:bg-surface-container-high font-label-md text-label-md transition-colors">Invite</button>
</div>
</div>
<!-- Stats Bar -->
<div class="mt-lg glass-panel rounded-2xl p-lg flex flex-wrap gap-xl divide-x divide-outline-variant/20">
<div class="flex flex-col gap-2 min-w-[200px]">
<div class="flex justify-between items-center">
<span class="text-on-surface-variant font-label-md text-label-md">Completion Progress</span>
<span class="text-primary font-bold font-label-md text-label-md">74%</span>
</div>
<div class="w-full bg-surface-container rounded-full h-1.5">
<div class="bg-gradient-to-r from-primary to-inverse-primary h-full rounded-full" style="width: 74%"></div>
</div>
</div>
<div class="pl-xl flex flex-col gap-1">
<span class="text-on-surface-variant font-label-md text-label-md">Due Date</span>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">calendar_today</span>
<span class="font-body-md text-body-md text-on-surface font-medium">Oct 24, 2024</span>
</div>
</div>
<div class="pl-xl flex flex-col gap-1">
<span class="text-on-surface-variant font-label-md text-label-md">Project Owner</span>
<div class="flex items-center gap-2">
<div class="w-6 h-6 rounded-full overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Professional avatar of a woman with glasses, light skin, and professional attire, focused and friendly, set against a dark architectural background with subtle indigo neon accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBbJac9Mr3j-TkBjjTArjooMr_hK2sxxvb7MsNy_zz3ew1cFyZEsIr2BFPbSfp3JVJb437ASVKInd8jpHfaTCgTtfs597_5UFDzu6yStMnMnNo393sC07DokDjgFiknPQp6QE6S9iZr2rtBruugeOBb3w2d9h_fqawr_W_oYPCww86IhTTwnMjrBUOqS9IHeo4yKHPmux6X1KHngUse5RlNsKbsVg_ZzOLjFZGawvbiFuAf0Axs38R6cQ"/>
</div>
<span class="font-body-md text-body-md text-on-surface font-medium">Elena Vance</span>
</div>
</div>
<div class="pl-xl flex flex-col gap-1">
<span class="text-on-surface-variant font-label-md text-label-md">Priority</span>
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="font-body-md text-body-md text-on-surface font-medium">Critical Path</span>
</div>
</div>
</div>
<!-- Main Tabs Navigation -->
<div class="mt-xl border-b border-outline-variant/20 flex gap-lg">
<button class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Overview</button>
<button class="pb-4 font-label-md text-label-md px-2 active-tab transition-colors">Tasks</button>
<button class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Members</button>
<button class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Activity</button>
<button class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Analytics</button>
<button class="pb-4 font-label-md text-label-md px-2 hover:text-on-surface text-on-surface-variant transition-colors">Settings</button>
</div>
<!-- Tab Content: Tasks (Kanban View) -->
<section class="mt-lg pb-xl">
<!-- Tasks Toolbar -->
<div class="flex items-center justify-between mb-lg">
<div class="flex items-center gap-md">
<div class="flex p-1 bg-surface-container rounded-lg border border-outline-variant/30">
<button class="p-1.5 rounded bg-surface-container-highest text-on-surface shadow-sm">
<span class="material-symbols-outlined text-[18px]">view_kanban</span>
</button>
<button class="p-1.5 rounded hover:bg-surface-container-highest text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">view_list</span>
</button>
<button class="p-1.5 rounded hover:bg-surface-container-highest text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">table_chart</span>
</button>
</div>
<div class="h-6 w-px bg-outline-variant/30"></div>
<button class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-outline-variant/30 text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
<span>Filter</span>
</button>
<button class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-outline-variant/30 text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">sort</span>
<span>Sort</span>
</button>
</div>
<div class="flex items-center gap-md">
<p class="text-on-surface-variant font-label-md text-label-md italic">42 active tasks</p>
</div>
</div>
<!-- Kanban Board -->
<div class="flex gap-lg overflow-x-auto pb-6 -mx-gutter px-gutter">
<!-- Column: To Do -->
<div class="kanban-col flex flex-col gap-md">
<div class="flex items-center justify-between px-2 mb-1">
<div class="flex items-center gap-2">
<span class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">To Do</span>
<span class="w-5 h-5 flex items-center justify-center rounded-full bg-surface-container-highest text-[10px] text-on-surface-variant font-bold">12</span>
</div>
<button class="text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[20px]">add</span></button>
</div>
<!-- Task Card 1 -->
<div class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
<div class="flex justify-between items-start mb-2">
<span class="px-2 py-0.5 rounded-full bg-error-container/20 text-error text-[10px] font-bold uppercase tracking-tighter">High Priority</span>
<button class="opacity-0 group-hover:opacity-100 transition-opacity"><span class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight mb-3">Refactor auth middleware for multi-region clustering</h3>
<div class="flex items-center justify-between mt-4">
<div class="flex -space-x-2">
<div class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden"><img class="w-full h-full object-cover" data-alt="Avatar of a male developer with short beard and glasses, high-key lighting, focused look, professional headshot in a dark modern UI theme." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjF6Kk8IZi054_fFQLhwZo9CWI9V3bgQuIIhOU5CYSLaCNFkO6p2QW0RVrnehD6jOQYluVETIw2l6JZuXfSyWgwOXHWI5WUYHylmKijU3FocnR-wuoCyWh_QK9HPqNRDfhzgORRDkiMZe6KV8mwGXUTq5BRVzQNeY9FuTVzu9UBdyNYVHyTwI9Qf1rLYJj94SeNxRxOdVIGfB5YyEmOxBEs5sTGsJJ_h7Mu56JxbeY__7ukNJFo4Rruw"/></div>
<div class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden"><img class="w-full h-full object-cover" data-alt="Avatar of a creative professional woman with curly hair, smiling, modern lighting, professional office context, dark background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSoTYx8lKazX7SShsbMsGlQbQvdi0SmFsv-ql1WUPhjpHX-GSuE_MPvw84UAdT1an1Y-Pxd_c4TzmBk06Iwr_bpaUYoHZ5KZyvg_e4J58SVqezRSFgGeCJ5VjvkmMQn7mPrtQfVLQEX_T-_omsjIzMEL2eRHbzgsDM3ub2iN7-IaslGdbkaV-UUqYfPE0jrOITzrqJeD6CDWhSh6eQSw8Dm2Jyju44ov3wXtrpDcUuGYw6L-x5-NGL_g"/></div>
</div>
<div class="flex items-center gap-3 text-on-surface-variant">
<div class="flex items-center gap-1 text-[11px] font-medium"><span class="material-symbols-outlined text-[14px]">chat_bubble_outline</span><span>3</span></div>
<div class="flex items-center gap-1 text-[11px] font-medium"><span class="material-symbols-outlined text-[14px]">check_box</span><span>2/5</span></div>
</div>
</div>
</div>
<!-- Task Card 2 -->
<div class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
<div class="flex justify-between items-start mb-2">
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant text-[10px] font-bold uppercase tracking-tighter">Medium Priority</span>
<button class="opacity-0 group-hover:opacity-100 transition-opacity"><span class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight mb-3">Update CI/CD pipeline documentation for new contributors</h3>
<div class="flex items-center justify-between mt-4">
<div class="flex -space-x-2">
<div class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden"><img class="w-full h-full object-cover" data-alt="Avatar portrait of a young male software engineer, smiling slightly, tech environment, cool tones, dark mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBW3KmEA_-3slUupzZp7Y1AY3oPzbkg1SBkA2tn0Z_7shBbqudow8Y9LUGoq-luxUITROgc2sK-vsRcLWGdNs_zYYngCqPRJw4KUeD3KoKWxvcJft3NAMjBv6W1opMaM0RkMOYuK09pgAwgOS4ZEWNNwHla5-FfNyAnwB5CQOe3OenleXvo1twj8KWlK6D2Be796P0zaJBJjYD0j3kH6ZOpM7OBsyE61XKFKoFegedYVdcVnfoxMcnQsg"/></div>
</div>
<div class="flex items-center gap-3 text-on-surface-variant">
<div class="flex items-center gap-1 text-[11px] font-medium text-error"><span class="material-symbols-outlined text-[14px]">event_busy</span><span>Oct 12</span></div>
</div>
</div>
</div>
</div>
<!-- Column: In Progress -->
<div class="kanban-col flex flex-col gap-md">
<div class="flex items-center justify-between px-2 mb-1">
<div class="flex items-center gap-2">
<span class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">In Progress</span>
<span class="w-5 h-5 flex items-center justify-center rounded-full bg-primary/20 text-[10px] text-primary font-bold">8</span>
</div>
<button class="text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[20px]">add</span></button>
</div>
<!-- Task Card 3 -->
<div class="glass-panel p-md rounded-xl hover:border-primary/50 border-l-2 border-l-primary cursor-grab active:cursor-grabbing group transition-all">
<div class="flex justify-between items-start mb-2">
<span class="px-2 py-0.5 rounded-full bg-error-container/20 text-error text-[10px] font-bold uppercase tracking-tighter">High Priority</span>
<button class="opacity-0 group-hover:opacity-100 transition-opacity"><span class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight mb-3">Implement real-time observability dashboards</h3>
<div class="w-full bg-surface-container rounded-full h-1 mt-2 mb-4">
<div class="bg-primary h-full rounded-full" style="width: 45%"></div>
</div>
<div class="flex items-center justify-between">
<div class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden"><img class="w-full h-full object-cover" data-alt="Close up of a professional female lead developer with dark glasses, thoughtful expression, background featuring matrix-like digital code blurred in deep blues and violets." src="https://lh3.googleusercontent.com/aida-public/AB6AXuACwfjIO4UmpmaSknZcANnrQi_QU1r3Dj-mlhr3Q5mLiTEd0Nd_CEEk6qtFl49FXWrmPRX3GDkzTPVWksKZaWay0kwc_FSjA4a91i_4HHD7ezDu0J0zET_TGWZ0g9AJRWVdssopW9MT_GH4d51NwM1n6oBvu4T5FHM38tnRuYiDxwUW5XYgIocuv0MAmdtvD8zZj5d7GOjTJ_UVpy3Cj0dWdfz5ZDZNocxFM8JwfFBAQiNZJAINYQ9qGQ"/></div>
<div class="flex items-center gap-3 text-on-surface-variant">
<div class="flex items-center gap-1 text-[11px] font-medium"><span class="material-symbols-outlined text-[14px]">chat_bubble_outline</span><span>12</span></div>
</div>
</div>
</div>
</div>
<!-- Column: Review -->
<div class="kanban-col flex flex-col gap-md">
<div class="flex items-center justify-between px-2 mb-1">
<div class="flex items-center gap-2">
<span class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">Review</span>
<span class="w-5 h-5 flex items-center justify-center rounded-full bg-tertiary-container/20 text-[10px] text-tertiary font-bold">5</span>
</div>
<button class="text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[20px]">add</span></button>
</div>
<!-- Task Card 4 -->
<div class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
<div class="flex justify-between items-start mb-2">
<span class="px-2 py-0.5 rounded-full bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase tracking-tighter">Review Needed</span>
<button class="opacity-0 group-hover:opacity-100 transition-opacity"><span class="material-symbols-outlined text-[18px] text-on-surface-variant">drag_indicator</span></button>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight mb-3">Schema migration for legacy analytics data</h3>
<div class="flex items-center justify-between mt-4">
<div class="w-6 h-6 rounded-full border-2 border-surface-container-high overflow-hidden"><img class="w-full h-full object-cover" data-alt="Avatar of a male data engineer, intense focus, tech-wear aesthetic, neon atmospheric lighting in a dark office room." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDFO4f7IJmkpU0b4uh-frtRSW13WbP0LTYwpLrkgfJAVBhw_Q17xPHw6krmBtcaUBsVqjYjnIp72CBcAZugc9gYYqxdt5qsPxSVUSHbL4IYhxu1Sf-lhw2Va160DhkWNT_I4PrpaQVqolXkIcECFHUyWITR4dC7Gs6DISLUHRH6sPl1O2AhH4TJGn-3YbXr6EBmiYDxAIrERS5bqeLxVxzJxPXVt1ys39_8Uaop4flATBX09Yl2sLevGQ"/></div>
<div class="flex items-center gap-1 text-on-surface-variant text-[11px] font-medium"><span class="material-symbols-outlined text-[14px] text-tertiary">warning</span><span>Blocking Task</span></div>
</div>
</div>
</div>
<!-- Column: Done -->
<div class="kanban-col flex flex-col gap-md opacity-60">
<div class="flex items-center justify-between px-2 mb-1">
<div class="flex items-center gap-2">
<span class="text-on-surface font-bold font-label-md text-label-md uppercase tracking-wider">Done</span>
<span class="w-5 h-5 flex items-center justify-center rounded-full bg-secondary-container/20 text-[10px] text-secondary font-bold">17</span>
</div>
<button class="text-on-surface-variant hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[20px]">history</span></button>
</div>
<!-- Task Card 5 -->
<div class="glass-panel p-md rounded-xl hover:border-primary/50 cursor-grab active:cursor-grabbing group transition-all">
<div class="flex justify-between items-start mb-2">
<span class="px-2 py-0.5 rounded-full bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase tracking-tighter">Completed</span>
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
</div>
<h3 class="font-headline-sm text-[15px] leading-tight mb-1 line-through">Establish multi-cloud peering links</h3>
<p class="text-on-surface-variant text-[12px] font-body-md">Completed by @vance yesterday</p>
</div>
</div>
</div>
</section>
</div>
</div>
<!-- FAB for New Task (Contextual) -->
<button class="fixed bottom-lg right-lg w-14 h-14 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-primary/20 flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
<span class="material-symbols-outlined text-white text-[32px]">add</span>
</button>
<!-- Right Side Task Preview (Collapsed by default, shown as an indicator) -->
<aside class="absolute right-0 top-[64px] bottom-0 w-0 md:w-16 border-l border-outline-variant/20 bg-surface-container-lowest/50 backdrop-blur-md flex flex-col items-center py-md gap-lg hover:w-320 transition-all group/sidebar cursor-pointer">
<div class="p-2 rounded-xl bg-surface-container-high text-primary">
<span class="material-symbols-outlined">chevron_left</span>
</div>
<div class="flex flex-col gap-md items-center group-hover/sidebar:items-start group-hover/sidebar:px-md group-hover/sidebar:w-full">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[20px]">assignment</span>
</div>
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[20px]">forum</span>
</div>
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[20px]">attachment</span>
</div>
</div>
<!-- Hidden detail labels that show on hover expansion could be here -->
</aside>
</main>
<script>
        // Micro-interactions and Tab Logic
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.innerText === 'Members' || this.innerText === 'Activity' || this.innerText === 'Overview' || this.innerText === 'Analytics' || this.innerText === 'Settings') {
                    // Logic for switching tab content could be added here
                    console.log('Switching to ' + this.innerText);
                    
                    // Simple highlight switch
                    document.querySelectorAll('.active-tab').forEach(el => {
                        el.classList.remove('active-tab');
                        el.classList.add('text-on-surface-variant');
                    });
                    this.classList.add('active-tab');
                    this.classList.remove('text-on-surface-variant');
                }
            });
        });

        // Command Palette Simulation
        window.addEventListener('keydown', function(e) {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                alert('Command Palette Triggered (Design Placeholder)');
            }
        });
    </script>
</body></html>