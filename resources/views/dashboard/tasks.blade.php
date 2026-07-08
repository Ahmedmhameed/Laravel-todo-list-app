<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>My Tasks - Apex Task</title>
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
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "lg": "24px",
                    "container-max": "1200px",
                    "xs": "4px",
                    "gutter": "24px",
                    "sm": "8px",
                    "2xl": "48px",
                    "unit": "4px",
                    "xl": "32px",
                    "md": "16px"
            },
            "fontFamily": {
                    "label-md": ["Inter"],
                    "headline-sm": ["Inter"],
                    "code": ["JetBrains Mono"],
                    "headline-md": ["Inter"],
                    "headline-lg": ["Inter"],
                    "body-lg": ["Inter"],
                    "display-lg": ["Inter"],
                    "body-md": ["Inter"]
            },
            "fontSize": {
                    "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        body {
            background-color: #09090b;
            color: #e4e1ed;
            font-family: 'Inter', sans-serif;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }
        .sidebar-blur {
            background: rgba(19, 19, 27, 0.9);
            backdrop-filter: blur(12px);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .view-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #3f3f46;
        }
    </style>
</head>
<body class="overflow-hidden">
<!-- Sidebar Navigation -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 sidebar-blur flex flex-col py-lg px-md z-50">
<div class="mb-xl px-sm flex items-center gap-3">
<div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary leading-none">Apex Task</h1>
<p class="text-[10px] text-on-surface-variant uppercase tracking-widest mt-1">Premium SaaS</p>
</div>
</div>
<nav class="flex-1 space-y-1">
<!-- Nav Item 1: Dashboard -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<!-- Nav Item 2: Tasks (ACTIVE) -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-primary font-bold border-r-2 border-primary bg-surface-container-high/50 transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="check_circle" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<!-- Nav Item 3: Projects -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="folder_special">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<!-- Nav Item 4: Teams -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="groups">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<!-- Nav Item 5: Calendar -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="calendar_month">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<!-- Nav Item 6: Reports -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="bar_chart">bar_chart</span>
<span class="font-body-md text-body-md">Reports</span>
</a>
<!-- Nav Item 7: Settings -->
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-4">
<div class="bg-surface-container p-md rounded-xl border border-outline-variant/20">
<p class="font-label-md text-label-md text-on-surface mb-2">Upgrade to Pro</p>
<p class="text-[11px] text-on-surface-variant mb-3">Get advanced analytics and unlimited projects.</p>
<button class="w-full py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg active:scale-95 transition-transform">Upgrade Now</button>
</div>
<a class="flex items-center gap-3 px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all" href="#">
<span class="material-symbols-outlined" data-icon="help">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
<div class="flex items-center gap-3 px-sm pt-md border-t border-outline-variant/10">
<img class="w-8 h-8 rounded-full bg-surface-container-highest object-cover" data-alt="A professional headshot of a software engineer in a high-tech dark-themed workspace. The lighting is moody with soft cyan and magenta highlights hitting the side of their face. They are looking directly at the camera with a neutral, professional expression, wearing a minimalist black turtleneck. High-end portrait photography style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA43FW8CTKfJN-h8zT8n4-aTfxGut4QHpedLLqa6vPXzcbovL_J-Qm6IaPrXjLbhMGfkjQ4k1H52Sb3E34sZxKewnL6rR4CrAg0rsMHCfUDr6u0Ud8MHRna6tiv17nA9mr1MqAdvhZ7jdCdyUFIsrYs3xcLI1YYIiloqoNWLZnZ63mkdwLZdvbM_srGP26o8ZwDcNVXq3oEi1JFKTGDT0eznencgIXR4IB0408Wzd92bqhHNt6PNARiWg"/>
<div class="flex-1 min-w-0">
<p class="font-label-md text-label-md text-on-surface truncate">Alex Rivera</p>
<p class="text-[10px] text-on-surface-variant truncate">Lead Developer</p>
</div>
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">logout</span>
</div>
</div>
</aside>
<!-- Top App Bar -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md flex items-center justify-between px-gutter">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-full max-w-md group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl py-2 pl-10 pr-4 text-body-md font-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all placeholder:text-on-surface-variant/50" placeholder="Search tasks, docs, or people..." type="text"/>
<div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1 opacity-50 group-focus-within:opacity-100 transition-opacity">
<kbd class="px-1.5 py-0.5 rounded border border-outline-variant text-[10px] font-code">⌘</kbd>
<kbd class="px-1.5 py-0.5 rounded border border-outline-variant text-[10px] font-code">K</kbd>
</div>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors relative active:opacity-80">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
</button>
<button class="bg-primary text-on-primary px-4 py-2 rounded-xl font-label-md text-label-md flex items-center gap-2 active:scale-95 transition-all">
<span class="material-symbols-outlined text-[18px]">add</span>
                Create Task
            </button>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-hidden flex flex-col">
<!-- Toolbar / Filters -->
<section class="px-gutter py-md border-b border-outline-variant/10 flex flex-wrap items-center justify-between gap-4">
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-headline-sm text-on-background mr-4">My Tasks</h2>
<div class="flex p-1 bg-surface-container-low rounded-xl border border-outline-variant/20">
<button class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-primary bg-surface-container-high transition-all" id="btn-list" onclick="switchView('list')">
<span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
<span class="font-label-md text-label-md">List</span>
</button>
<button class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface transition-all" id="btn-board" onclick="switchView('board')">
<span class="material-symbols-outlined text-[18px]">view_kanban</span>
<span class="font-label-md text-label-md">Board</span>
</button>
<button class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface transition-all" id="btn-table" onclick="switchView('table')">
<span class="material-symbols-outlined text-[18px]">table_chart</span>
<span class="font-label-md text-label-md">Table</span>
</button>
</div>
</div>
<div class="flex items-center gap-3">
<div class="flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors cursor-pointer group">
<span class="material-symbols-outlined text-outline group-hover:text-primary transition-colors text-[18px]">filter_list</span>
<span class="font-body-md text-body-md text-on-surface-variant">Filter</span>
<span class="bg-primary-container text-on-primary-container px-1.5 py-0.5 rounded text-[10px] font-bold">2</span>
</div>
<div class="flex items-center gap-2 px-3 py-2 bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors cursor-pointer">
<span class="material-symbols-outlined text-outline text-[18px]">sort</span>
<span class="font-body-md text-body-md text-on-surface-variant">Sort</span>
</div>
<div class="h-6 w-[1px] bg-outline-variant/30 mx-1"></div>
<button class="p-2 text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors">
<span class="material-symbols-outlined">more_horiz</span>
</button>
</div>
</section>
<!-- View Content Area -->
<div class="flex-1 overflow-auto p-gutter relative" id="view-container">
<!-- LIST VIEW (Default) -->
<div class="view-transition opacity-100 block space-y-3 max-w-5xl mx-auto" id="view-list">
<!-- Group: Today -->
<div class="mb-8">
<div class="flex items-center gap-2 mb-4">
<span class="material-symbols-outlined text-primary text-[20px]">keyboard_arrow_down</span>
<h3 class="font-label-md text-label-md text-on-background uppercase tracking-wider">Today</h3>
<span class="text-on-surface-variant font-code text-[11px] ml-2">4 Tasks</span>
</div>
<div class="space-y-2">
<!-- Task Card 1 -->
<div class="glass-panel p-4 rounded-xl flex items-center group hover:border-primary/50 transition-all cursor-pointer">
<button class="w-5 h-5 rounded border-2 border-outline-variant group-hover:border-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[14px] opacity-0 group-hover:opacity-100 text-primary transition-opacity">check</span>
</button>
<div class="flex-1 ml-4">
<p class="font-body-lg text-body-lg text-on-surface font-medium">Refactor Authentication Middleware</p>
<div class="flex items-center gap-4 mt-1">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="text-[11px] text-on-surface-variant uppercase font-bold tracking-tight">High Priority</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant">
<span class="material-symbols-outlined text-[14px]">calendar_today</span>
<span class="text-[11px]">Today</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant">
<span class="material-symbols-outlined text-[14px]">link</span>
<span class="text-[11px]">Frontend-API</span>
</div>
</div>
</div>
<div class="flex -space-x-2">
<img class="w-7 h-7 rounded-full border-2 border-surface bg-surface-container-high" data-alt="Avatar of a male developer with glasses and a beard, neutral studio lighting, cinematic dark blue background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfQ3muqyLQrBOW3FNrnTNvW4NsURDmWiUUN-P-YayDUYS-1Ot-qY3X-OSrt_cxeMnekJCdxUKfsyA7LMjx47yiKElgdXnQmpIvdH3V_iy5smr6APEiJ7oTlyq5E2TOTnbfUv-jqT9ffw5VKUXx6u-coJKk-mY_AN8gigBgexXVyyFaaTlyg7-0DngxtdCJpk2yKWHzuKOOMCA7ze1pgKbFIfe6tPZ3nnN0-eXgnHbKHPdcK750gTRWuw"/>
<div class="w-7 h-7 rounded-full border-2 border-surface bg-surface-container-high flex items-center justify-center text-[10px] font-bold text-on-surface-variant">+2</div>
</div>
</div>
<!-- Task Card 2 -->
<div class="glass-panel p-4 rounded-xl flex items-center group hover:border-primary/50 transition-all cursor-pointer">
<button class="w-5 h-5 rounded border-2 border-outline-variant group-hover:border-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[14px] opacity-0 group-hover:opacity-100 text-primary transition-opacity">check</span>
</button>
<div class="flex-1 ml-4">
<p class="font-body-lg text-body-lg text-on-surface font-medium">Update Documentation for v2.4 Release</p>
<div class="flex items-center gap-4 mt-1">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="text-[11px] text-on-surface-variant uppercase font-bold tracking-tight">Medium Priority</span>
</div>
<div class="flex items-center gap-1.5 text-error">
<span class="material-symbols-outlined text-[14px]">timer</span>
<span class="text-[11px]">Overdue (2h)</span>
</div>
</div>
</div>
<img class="w-7 h-7 rounded-full border-2 border-surface bg-surface-container-high" data-alt="Avatar of a creative female designer with short dyed pink hair, minimalist aesthetic, sharp focus, professional lighting on a dark grey background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgpdbxwq3wLjJw2dJYPorMUZKumaMs-WDrmdl7Fw-FrudYf__X0EdsbphuFjWi8EVaV38l2bbJ3sGPqf65Wl8vd2O1If41aIop10fUyz5Ju7RV7mPuWQuKdSfyMy6KNUyN2xBZeMBEsPGWzRT0-nvCROoYYqSvDPvS3oscIofpkZye-7qqygknfbqBjKHLJvIMEQCgOb5sEtRJLCI8wishYqdl-6wJqBONUInUhy2K5-oAxC5y_w4Rpg"/>
</div>
<!-- Task Card 3 -->
<div class="glass-panel p-4 rounded-xl flex items-center group hover:border-primary/50 transition-all cursor-pointer opacity-70">
<button class="w-5 h-5 rounded border-2 border-primary bg-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[14px] text-on-primary">check</span>
</button>
<div class="flex-1 ml-4">
<p class="font-body-lg text-body-lg text-on-surface font-medium line-through decoration-on-surface-variant">Design System Audit</p>
<div class="flex items-center gap-4 mt-1">
<span class="text-[11px] text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full uppercase font-bold">Completed</span>
</div>
</div>
<img class="w-7 h-7 rounded-full border-2 border-surface bg-surface-container-high" data-alt="Avatar of a senior male executive with grey hair, sophisticated studio lighting, dark charcoal background, high resolution profile picture." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjr7ZUrcqz5hDMH26b6M6tqWotz1_lZsuZk4Fb3Qu9xGMvkNPhNEVrSg8a5QqzdYJJwOmyWAUp84_vujsSmSPOUFUHZgcoXgx-uy535u2idJK5JFVMOwUoxvYfsyq8-LuJVAlMXT6mZk7ybHZbUK_JGiW4Lg1tzHXLhTbClTvt4paDpFC5wb_1n0fNqUkHhRzlSkMMd0mAJ0fvs3Zo5H1adFK3Chv5O3u7f53XOY0YDDNqSgaoGoiYsA"/>
</div>
</div>
</div>
<!-- Group: Upcoming -->
<div>
<div class="flex items-center gap-2 mb-4">
<span class="material-symbols-outlined text-outline text-[20px]">keyboard_arrow_right</span>
<h3 class="font-label-md text-label-md text-on-background/60 uppercase tracking-wider">Upcoming</h3>
<span class="text-on-surface-variant font-code text-[11px] ml-2">12 Tasks</span>
</div>
</div>
</div>
<!-- KANBAN BOARD VIEW (Hidden by default) -->
<div class="view-transition opacity-0 hidden h-full flex gap-lg overflow-x-auto pb-4" id="view-board">
<!-- Column: To Do -->
<div class="w-[320px] flex-shrink-0 flex flex-col h-full">
<div class="flex items-center justify-between mb-4 px-2">
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-outline"></span>
<h4 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wide">Backlog</h4>
<span class="bg-surface-container-high px-2 py-0.5 rounded text-[10px] text-on-surface-variant">8</span>
</div>
<button class="p-1 hover:bg-surface-container rounded transition-colors">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
<div class="flex-1 space-y-3 overflow-y-auto pr-1">
<div class="glass-panel p-4 rounded-xl border-l-4 border-l-outline-variant hover:translate-y-[-2px] transition-all cursor-grab active:cursor-grabbing">
<p class="font-body-md text-body-md font-semibold text-on-surface mb-3">Implement WebSocket for real-time notifications</p>
<div class="flex items-center justify-between">
<div class="flex -space-x-1">
<img class="w-6 h-6 rounded-full border border-surface" data-alt="Close up avatar of a young female developer with curly hair and studio lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCOVEieD7ActVuzS_SsPJQDlUV4Af1QMsNkOhcMZqny75_U3LWI8AsebUfYayr5Ha-Kf6wDMqqejUx3UKIyT5NaatEPZN18M9jhrF0XBupDDXaLTeorT-DhQ2eMoyPRgbfUO7ymAvq79NaagH1WqCOndp_4FqzrqqtIHsZizmGVdGprn7vEqao9T2CHAcKdek5Goa15io_QrJ4oQ34t80gkf-0FCZyu--HP6JMSWHDwDotPHg1lBZEy-A"/>
</div>
<span class="text-[10px] font-code text-on-surface-variant">TECH-402</span>
</div>
</div>
<div class="glass-panel p-4 rounded-xl border-l-4 border-l-outline-variant hover:translate-y-[-2px] transition-all cursor-grab">
<p class="font-body-md text-body-md font-semibold text-on-surface mb-3">Database migration to PostgreSQL cluster</p>
<span class="px-2 py-1 bg-error/10 text-error text-[10px] font-bold rounded-lg border border-error/20 uppercase">Critical</span>
</div>
</div>
</div>
<!-- Column: In Progress -->
<div class="w-[320px] flex-shrink-0 flex flex-col h-full">
<div class="flex items-center justify-between mb-4 px-2">
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<h4 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wide">In Progress</h4>
<span class="bg-surface-container-high px-2 py-0.5 rounded text-[10px] text-on-surface-variant">3</span>
</div>
<button class="p-1 hover:bg-surface-container rounded transition-colors">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
<div class="flex-1 space-y-3 overflow-y-auto pr-1">
<div class="glass-panel p-4 rounded-xl border-l-4 border-l-primary shadow-lg shadow-primary/5 hover:translate-y-[-2px] transition-all cursor-grab">
<div class="flex justify-between items-start mb-2">
<span class="text-[10px] bg-tertiary-container/20 text-tertiary px-2 py-0.5 rounded border border-tertiary/20 font-bold uppercase">Marketing</span>
</div>
<p class="font-body-md text-body-md font-semibold text-on-surface mb-3">Finalize Q4 Sales Deck &amp; Presentation</p>
<div class="flex items-center gap-2 mb-3">
<div class="flex-1 h-1 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary w-[65%]"></div>
</div>
<span class="text-[10px] text-on-surface-variant">65%</span>
</div>
<div class="flex items-center justify-between">
<img class="w-6 h-6 rounded-full" data-alt="Avatar of a smiling marketing professional, high-end corporate photography, warm sunset lighting, blurred office background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZaorlCmhrlPzBLeng4Dp5w0_dAZ2m0Dt1VzW2i4fCADQI3Oa1VBYNpjR-zZCV5gYjXySLoed9sU3GaZv-x5l0tpolntDRPzxOo1t1un3YPzs3wn7rTVWVeV2M0LTpCRlT3allhpLkIJ4jNTyr2Qc7VKd63qViGivxftuiZiVhBLgVfU9s5wu1DFP4m3lb7dgO9IU64ER9T-vHIm-qLC9uOnN0SfL4Y6x5JXDv7dsdwNeLg1C3-idVyA"/>
<div class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[14px]">chat_bubble</span>
<span class="text-[10px]">12</span>
</div>
</div>
</div>
</div>
</div>
<!-- Column: Review -->
<div class="w-[320px] flex-shrink-0 flex flex-col h-full opacity-60">
<div class="flex items-center justify-between mb-4 px-2">
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-tertiary"></span>
<h4 class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wide">Review</h4>
</div>
</div>
<div class="flex-1 border-2 border-dashed border-outline-variant/20 rounded-2xl flex items-center justify-center p-8 text-center">
<div>
<span class="material-symbols-outlined text-outline/30 text-[48px] mb-2">move_to_inbox</span>
<p class="text-on-surface-variant text-body-md">Drag tasks here for review</p>
</div>
</div>
</div>
</div>
<!-- TABLE VIEW (Hidden by default) -->
<div class="view-transition opacity-0 hidden" id="view-table">
<div class="glass-panel rounded-2xl overflow-hidden">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high/50 border-b border-outline-variant/30">
<th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Title</th>
<th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Status</th>
<th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Priority</th>
<th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Due Date</th>
<th class="p-4 font-label-md text-label-md text-on-surface-variant uppercase">Assignee</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<tr class="hover:bg-surface-container-highest/20 transition-colors">
<td class="p-4 font-body-md text-body-md text-on-surface font-medium">Core API Performance Benchmarking</td>
<td class="p-4">
<span class="px-2 py-1 bg-primary/10 text-primary rounded-lg text-[11px] font-bold uppercase border border-primary/20">In Progress</span>
</td>
<td class="p-4">
<span class="flex items-center gap-1.5 text-error text-[11px] font-bold uppercase">
<span class="material-symbols-outlined text-[14px]">arrow_upward</span> High
                                    </span>
</td>
<td class="p-4 font-code text-on-surface-variant text-[12px]">Oct 24, 2023</td>
<td class="p-4">
<div class="flex items-center gap-2">
<img class="w-6 h-6 rounded-full" data-alt="Profile of a software developer, clean studio light, tech aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAqTQIvaEoRSSxtng3PHLeNfFbUO-fFDTQGWU8nJ2AOXW8K7j-_ITVk5h6jDtz5gprfMEEnIVDO8OejJXYrX4IpmK7i2CZVpjYrn3Vd0VfBwyJ39KliwIDuZxBbc4IHNF6E0cegSAW2K5xLsK6FVJ-GWFKRc3gYauiLRwXqOLOolmTmUoPt-i4ch-jExENCkb-iK8VrquKVpso3KcEa7R7AcB5TcgFvaN9F9BpkzRD8y8hcefg8N_APfQ"/>
<span class="text-body-md">Sarah Jenkins</span>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-highest/20 transition-colors">
<td class="p-4 font-body-md text-body-md text-on-surface font-medium">Dark Mode CSS Variable Cleanup</td>
<td class="p-4">
<span class="px-2 py-1 bg-surface-container-highest text-on-surface-variant rounded-lg text-[11px] font-bold uppercase border border-outline-variant/20">Todo</span>
</td>
<td class="p-4">
<span class="flex items-center gap-1.5 text-on-surface-variant text-[11px] font-bold uppercase">
<span class="material-symbols-outlined text-[14px]">horizontal_rule</span> Low
                                    </span>
</td>
<td class="p-4 font-code text-on-surface-variant text-[12px]">Oct 28, 2023</td>
<td class="p-4">
<div class="flex items-center gap-2">
<img class="w-6 h-6 rounded-full" data-alt="Profile photo of a male engineer in a hoodie, modern office setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxr3oHVTzLi0fqK1h9Jk4vcqRu807LaoAgjMltLKXNZILxytPmrAaN3v7lNvcZcEVtaz_egyYyVgftPvmKUhBAHRsDund_CdyqLYUfYHobJ2g5NAWP01xUkTgxV2qBnqFwuQwjXworUXEYlR3_MczPvJVF5-dtAu9eN6doMtajqN6Unsn3q3vY_YXMdz4jHEYUC5vx17YxtvJ95P55eRPYLlHxj_4XhjCbQ_rDmzeFtDWzj7SUNgCbbA"/>
<span class="text-body-md">Mark Zhou</span>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</main>
<!-- Floating Action Button -->
<button class="fixed bottom-lg right-lg w-14 h-14 bg-primary text-on-primary rounded-full shadow-2xl flex items-center justify-center active:scale-90 transition-all z-50 hover:shadow-primary/20">
<span class="material-symbols-outlined text-[32px]">add</span>
</button>
<!-- Micro-interaction Scripts -->
<script>
        function switchView(view) {
            const list = document.getElementById('view-list');
            const board = document.getElementById('view-board');
            const table = document.getElementById('view-table');
            
            const btnList = document.getElementById('btn-list');
            const btnBoard = document.getElementById('btn-board');
            const btnTable = document.getElementById('btn-table');

            // Hide all
            [list, board, table].forEach(v => {
                v.classList.add('hidden', 'opacity-0');
                v.classList.remove('block', 'flex', 'opacity-100');
            });

            // Reset Buttons
            [btnList, btnBoard, btnTable].forEach(b => {
                b.classList.remove('text-primary', 'bg-surface-container-high');
                b.classList.add('text-on-surface-variant');
            });

            // Show target
            const activeView = document.getElementById('view-' + view);
            const activeBtn = document.getElementById('btn-' + view);

            if(view === 'board') activeView.classList.replace('hidden', 'flex');
            else activeView.classList.replace('hidden', 'block');
            
            setTimeout(() => activeView.classList.replace('opacity-0', 'opacity-100'), 50);
            
            activeBtn.classList.add('text-primary', 'bg-surface-container-high');
            activeBtn.classList.remove('text-on-surface-variant');
        }

        // Global key shortcut listener
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                alert('Command Palette Coming Soon!');
            }
        });
    </script>
</body></html>