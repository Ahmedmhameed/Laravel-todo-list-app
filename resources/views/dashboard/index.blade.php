<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task | Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "surface-container-lowest": "#0d0d15",
                    "primary": "#c0c1ff",
                    "surface": "#13131b",
                    "primary-fixed": "#e1e0ff",
                    "surface-container-low": "#1b1b23",
                    "on-tertiary-fixed": "#301400",
                    "on-background": "#e4e1ed",
                    "on-tertiary": "#4f2500",
                    "tertiary": "#ffb783",
                    "inverse-surface": "#e4e1ed",
                    "on-secondary-fixed-variant": "#004395",
                    "error": "#ffb4ab",
                    "on-primary": "#1000a9",
                    "on-secondary-fixed": "#001a42",
                    "background": "#13131b",
                    "primary-container": "#8083ff",
                    "inverse-on-surface": "#303038",
                    "surface-bright": "#393841",
                    "on-primary-fixed-variant": "#2f2ebe",
                    "surface-container": "#1f1f27",
                    "on-primary-container": "#0d0096",
                    "on-tertiary-container": "#452000",
                    "surface-container-highest": "#34343d",
                    "tertiary-fixed": "#ffdcc5",
                    "on-secondary-container": "#e6ecff",
                    "on-secondary": "#002e6a",
                    "inverse-primary": "#494bd6",
                    "on-error-container": "#ffdad6",
                    "primary-fixed-dim": "#c0c1ff",
                    "secondary": "#adc6ff",
                    "surface-container-high": "#292932",
                    "on-surface-variant": "#c7c4d7",
                    "surface-dim": "#13131b",
                    "outline": "#908fa0",
                    "on-tertiary-fixed-variant": "#703700",
                    "on-error": "#690005",
                    "tertiary-fixed-dim": "#ffb783",
                    "secondary-container": "#0566d9",
                    "surface-tint": "#c0c1ff",
                    "on-primary-fixed": "#07006c",
                    "tertiary-container": "#d97721",
                    "secondary-fixed-dim": "#adc6ff",
                    "surface-variant": "#34343d",
                    "secondary-fixed": "#d8e2ff",
                    "error-container": "#93000a",
                    "outline-variant": "#464554",
                    "on-surface": "#e4e1ed"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "container-max": "1200px",
                    "unit": "4px",
                    "gutter": "24px",
                    "2xl": "48px",
                    "xl": "32px",
                    "sm": "8px",
                    "lg": "24px",
                    "xs": "4px",
                    "md": "16px"
            },
            "fontFamily": {
                    "body-lg": ["Inter"],
                    "headline-lg": ["Inter"],
                    "body-md": ["Inter"],
                    "headline-md": ["Inter"],
                    "display-lg": ["Inter"],
                    "headline-sm": ["Inter"],
                    "label-md": ["Inter"],
                    "code": ["JetBrains Mono"]
            },
            "fontSize": {
                    "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                    "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}]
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }
        .sidebar-item-active {
            background-color: #0566d9; /* From secondary-container */
            color: #e6ecff; /* From on-secondary-container */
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
</head>
<body class="bg-background selection:bg-primary selection:text-on-primary overflow-hidden">
<!-- SideNavBar -->
<aside class="fixed h-screen w-60 left-0 top-0 bg-surface-container-low/90 border-r border-outline-variant/20 flex flex-col p-lg overflow-y-auto custom-scrollbar z-50">
<div class="mb-xl">
<h1 class="font-headline-md text-headline-md font-bold text-primary flex items-center gap-2">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">bolt</span>
                Apex Task
            </h1>
<p class="font-label-md text-on-surface-variant mt-1 tracking-wider">PREMIUM SAAS</p>
</div>
<nav class="flex-1 space-y-xs">
<!-- Navigation Items Mapping -->
<a class="flex items-center gap-md p-md rounded-lg bg-secondary-container text-on-secondary-container font-bold transition-all scale-95 origin-left" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">checklist</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">account_tree</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">group</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">calendar_today</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">bar_chart</span>
<span class="font-body-md text-body-md">Reports</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto pt-lg border-t border-outline-variant/10 space-y-xs">
<button class="w-full py-md px-lg bg-primary text-on-primary font-bold rounded-xl mb-lg hover:brightness-110 active:scale-95 transition-all">
                Upgrade Plan
            </button>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">help</span>
<span class="font-body-md">Support</span>
</a>
<a class="flex items-center gap-md p-md rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors duration-200" href="#">
<span class="material-symbols-outlined">logout</span>
<span class="font-body-md">Sign Out</span>
</a>
</div>
</aside>
<!-- TopNavBar -->
<header class="fixed top-0 right-0 w-[calc(100%-240px)] h-16 z-40 bg-surface/80 backdrop-blur-md border-b border-outline-variant/10 flex justify-between items-center px-lg ml-auto">
<div class="flex items-center w-full max-w-md">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm">search</span>
<input class="w-full bg-surface-container-lowest border-outline-variant/20 focus:border-primary focus:ring-1 focus:ring-primary rounded-lg pl-10 pr-4 py-2 font-body-md text-on-surface" placeholder="Search tasks, docs, projects..." type="text"/>
</div>
</div>
<div class="flex items-center gap-md">
<button class="p-2 hover:bg-surface-container-highest/50 rounded-full transition-all text-on-surface-variant">
<span class="material-symbols-outlined">notifications</span>
</button>
<div class="h-8 w-[1px] bg-outline-variant/20 mx-2"></div>
<button class="bg-primary text-on-primary px-lg py-2 rounded-lg font-bold font-body-md hover:brightness-110 active:scale-95 transition-all">
                Create Task
            </button>
<img class="h-8 w-8 rounded-full border border-primary/20 object-cover" data-alt="A professional headshot of a software engineer in their late 20s, with short dark hair and a modern minimalist aesthetic. The lighting is soft and directional, typical of a high-end tech studio. The background is a clean, slightly blurred dark workspace with subtle blue ambient lighting, maintaining a cohesive technical elegance theme." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBW01Zlq8xgLQtb8gvAAxB1DhKe2-OZb0MWzlJSoA5SHYyvP_JBtMqtZi-GoAYbZiMOU7ay93zRs7Q9fkdfuD6Bt1-YtwCNuZM6VnbPZL-WsFBjJYfniqmzxubPyxJE58bXn1n4aCbCZpXvxy8cQrHSrqIiu6ZJuIrkJeUSBj3OS_7AMa1R_pvT8jGlGelglHrqws2C8tJsRwBeAmPAZ3MDW8Ot_2jjJcWTzzCpk8RIctCrprKL0-EvlQ"/>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-60 mt-16 p-lg h-[calc(100vh-64px)] overflow-y-auto custom-scrollbar">
<div class="max-w-container-max mx-auto space-y-lg">
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-md">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Dashboard Overview</h2>
<p class="text-on-surface-variant font-body-md">Welcome back, Alex. Here's what's happening today.</p>
</div>
<div class="flex gap-sm">
<button class="flex items-center gap-xs px-md py-sm bg-surface-container-high rounded-lg text-on-surface hover:bg-surface-container-highest transition-colors border border-outline-variant/10">
<span class="material-symbols-outlined text-sm">filter_list</span>
<span class="font-label-md">Filter</span>
</button>
<button class="flex items-center gap-xs px-md py-sm bg-surface-container-high rounded-lg text-on-surface hover:bg-surface-container-highest transition-colors border border-outline-variant/10">
<span class="material-symbols-outlined text-sm">calendar_today</span>
<span class="font-label-md">Past 7 Days</span>
</button>
</div>
</div>
<!-- Stats Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-md">
<!-- Total Tasks -->
<div class="glass-card p-lg rounded-xl flex flex-col justify-between group hover:border-primary/40 transition-all">
<div class="flex justify-between items-start">
<span class="text-on-surface-variant font-label-md uppercase tracking-wider">Total Tasks</span>
<span class="material-symbols-outlined text-primary opacity-70">assignment</span>
</div>
<div class="mt-md">
<span class="text-display-lg font-display-lg text-on-surface">124</span>
<div class="text-primary font-body-md flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-sm">trending_up</span>
<span>+12%</span>
</div>
</div>
</div>
<!-- Completed -->
<div class="glass-card p-lg rounded-xl flex flex-col justify-between group hover:border-primary/40 transition-all">
<div class="flex justify-between items-start">
<span class="text-on-surface-variant font-label-md uppercase tracking-wider">Completed</span>
<span class="material-symbols-outlined text-secondary opacity-70">task_alt</span>
</div>
<div class="mt-md">
<span class="text-display-lg font-display-lg text-on-surface">86</span>
<div class="text-secondary font-body-md flex items-center gap-1 mt-1">
<span class="material-symbols-outlined text-sm">trending_up</span>
<span>+4%</span>
</div>
</div>
</div>
<!-- In Progress -->
<div class="glass-card p-lg rounded-xl flex flex-col justify-between group hover:border-primary/40 transition-all">
<div class="flex justify-between items-start">
<span class="text-on-surface-variant font-label-md uppercase tracking-wider">In Progress</span>
<span class="material-symbols-outlined text-primary opacity-70">sync</span>
</div>
<div class="mt-md">
<span class="text-display-lg font-display-lg text-on-surface">32</span>
<div class="text-on-surface-variant font-body-md mt-1 italic">-2% from avg</div>
</div>
</div>
<!-- Overdue -->
<div class="glass-card p-lg rounded-xl flex flex-col justify-between group hover:border-error/40 transition-all border-error/10">
<div class="flex justify-between items-start">
<span class="text-error font-label-md uppercase tracking-wider">Overdue</span>
<span class="material-symbols-outlined text-error opacity-70">priority_high</span>
</div>
<div class="mt-md">
<span class="text-display-lg font-display-lg text-error">06</span>
<div class="text-error font-body-md mt-1">Immediate action</div>
</div>
</div>
<!-- Productivity -->
<div class="glass-card p-lg rounded-xl flex flex-col justify-between group hover:border-tertiary/40 transition-all">
<div class="flex justify-between items-start">
<span class="text-on-surface-variant font-label-md uppercase tracking-wider">Productivity</span>
<span class="material-symbols-outlined text-tertiary opacity-70">speed</span>
</div>
<div class="mt-md">
<span class="text-display-lg font-display-lg text-on-surface">94%</span>
<div class="w-full bg-surface-container-highest rounded-full h-1.5 mt-2">
<div class="bg-tertiary h-1.5 rounded-full" style="width: 94%"></div>
</div>
</div>
</div>
</div>
<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
<!-- Bar Chart: Tasks Completed -->
<div class="glass-card p-lg rounded-xl flex flex-col gap-lg">
<div class="flex justify-between items-center">
<h3 class="font-headline-sm text-on-surface">Tasks completed this week</h3>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer">more_horiz</span>
</div>
<div class="flex items-end justify-between h-48 gap-4 pt-4">
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-t-lg transition-all duration-700 hover:bg-primary/60" style="height: 40%"></div>
<span class="font-label-md text-on-surface-variant">Mon</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-t-lg transition-all duration-700 hover:bg-primary/60" style="height: 65%"></div>
<span class="font-label-md text-on-surface-variant">Tue</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-primary/80 rounded-t-lg transition-all duration-700 hover:bg-primary" style="height: 90%"></div>
<span class="font-label-md text-on-surface-variant">Wed</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-t-lg transition-all duration-700 hover:bg-primary/60" style="height: 55%"></div>
<span class="font-label-md text-on-surface-variant">Thu</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-t-lg transition-all duration-700 hover:bg-primary/60" style="height: 75%"></div>
<span class="font-label-md text-on-surface-variant">Fri</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-t-lg transition-all duration-700 hover:bg-primary/60" style="height: 20%"></div>
<span class="font-label-md text-on-surface-variant">Sat</span>
</div>
<div class="flex-1 flex flex-col items-center gap-2">
<div class="w-full bg-surface-container-highest rounded-t-lg transition-all duration-700 hover:bg-primary/60" style="height: 15%"></div>
<span class="font-label-md text-on-surface-variant">Sun</span>
</div>
</div>
</div>
<!-- Line Chart: Monthly Productivity -->
<div class="glass-card p-lg rounded-xl flex flex-col gap-lg relative overflow-hidden">
<div class="flex justify-between items-center relative z-10">
<h3 class="font-headline-sm text-on-surface">Monthly productivity</h3>
<div class="flex gap-2">
<span class="flex items-center gap-1 text-primary text-[10px] font-bold">
<span class="w-2 h-2 rounded-full bg-primary"></span> CURRENT
                            </span>
<span class="flex items-center gap-1 text-on-surface-variant text-[10px] font-bold">
<span class="w-2 h-2 rounded-full bg-surface-container-highest"></span> PREVIOUS
                            </span>
</div>
</div>
<div class="h-48 relative pt-8 z-10">
<svg class="w-full h-full" viewbox="0 0 400 100">
<!-- Helper lines -->
<line stroke="rgba(144, 143, 160, 0.1)" stroke-dasharray="4" x1="0" x2="400" y1="20" y2="20"></line>
<line stroke="rgba(144, 143, 160, 0.1)" stroke-dasharray="4" x1="0" x2="400" y1="50" y2="50"></line>
<line stroke="rgba(144, 143, 160, 0.1)" stroke-dasharray="4" x1="0" x2="400" y1="80" y2="80"></line>
<!-- Area mask -->
<path d="M0,80 Q50,70 100,50 T200,60 T300,20 T400,30 V100 H0 Z" fill="url(#grad)" opacity="0.2"></path>
<defs>
<lineargradient id="grad" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" style="stop-color: #c0c1ff; stop-opacity:1"></stop>
<stop offset="100%" style="stop-color: #c0c1ff; stop-opacity:0"></stop>
</lineargradient>
</defs>
<!-- Line Path -->
<path d="M0,80 Q50,70 100,50 T200,60 T300,20 T400,30" fill="none" stroke="#c0c1ff" stroke-linecap="round" stroke-width="3"></path>
<!-- Data points -->
<circle cx="100" cy="50" fill="#c0c1ff" r="4"></circle>
<circle cx="300" cy="20" fill="#c0c1ff" r="4"></circle>
</svg>
</div>
<div class="flex justify-between px-2 font-label-md text-on-surface-variant relative z-10">
<span>JAN</span><span>MAR</span><span>MAY</span><span>JUL</span><span>SEP</span><span>NOV</span>
</div>
</div>
</div>
<!-- Bottom Sections -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
<!-- Recent Activity -->
<div class="lg:col-span-2 glass-card rounded-xl overflow-hidden flex flex-col">
<div class="p-lg border-b border-outline-variant/10 flex justify-between items-center">
<h3 class="font-headline-sm text-on-surface">Recent Activity</h3>
<button class="text-primary font-label-md hover:underline">View All</button>
</div>
<div class="p-lg space-y-md">
<!-- Activity 1 -->
<div class="flex gap-md items-start group">
<div class="h-10 w-10 rounded-full bg-primary-container/20 flex items-center justify-center shrink-0 border border-primary/20">
<span class="material-symbols-outlined text-primary text-sm">edit</span>
</div>
<div class="flex-1 border-b border-outline-variant/10 pb-md">
<div class="flex justify-between items-center">
<p class="font-body-md text-on-surface"><span class="font-bold">Sarah Chen</span> updated the <span class="text-primary">Q3 Roadmap</span> project.</p>
<span class="font-label-md text-on-surface-variant">2h ago</span>
</div>
<div class="mt-sm p-sm bg-surface-container-low rounded border border-outline-variant/10 text-on-surface-variant text-body-md">
                                    "Adjusted the timeline for the final deployment phase based on latest QA results."
                                </div>
</div>
</div>
<!-- Activity 2 -->
<div class="flex gap-md items-start group">
<div class="h-10 w-10 rounded-full bg-secondary-container/20 flex items-center justify-center shrink-0 border border-secondary/20">
<span class="material-symbols-outlined text-secondary text-sm">check_circle</span>
</div>
<div class="flex-1 border-b border-outline-variant/10 pb-md">
<div class="flex justify-between items-center">
<p class="font-body-md text-on-surface"><span class="font-bold">You</span> marked <span class="text-secondary">API Authentication Module</span> as complete.</p>
<span class="font-label-md text-on-surface-variant">5h ago</span>
</div>
</div>
</div>
<!-- Activity 3 -->
<div class="flex gap-md items-start group">
<div class="h-10 w-10 rounded-full bg-tertiary-container/20 flex items-center justify-center shrink-0 border border-tertiary/20">
<span class="material-symbols-outlined text-tertiary text-sm">person_add</span>
</div>
<div class="flex-1 pb-md">
<div class="flex justify-between items-center">
<p class="font-body-md text-on-surface"><span class="font-bold">Marcus Roe</span> joined the <span class="text-tertiary">Design Systems</span> team.</p>
<span class="font-label-md text-on-surface-variant">Yesterday</span>
</div>
</div>
</div>
</div>
</div>
<!-- Upcoming Deadlines -->
<div class="glass-card rounded-xl overflow-hidden flex flex-col">
<div class="p-lg border-b border-outline-variant/10">
<h3 class="font-headline-sm text-on-surface">Upcoming Deadlines</h3>
</div>
<div class="p-lg space-y-md flex-1">
<!-- Deadline 1 -->
<div class="p-md rounded-lg bg-error-container/10 border-l-4 border-error hover:bg-error-container/20 transition-all cursor-pointer">
<div class="flex justify-between items-center mb-1">
<span class="font-label-md text-error font-bold">CRITICAL</span>
<span class="font-label-md text-on-surface-variant">Today</span>
</div>
<p class="font-body-md text-on-surface font-bold">V1.2 Feature Freeze</p>
<p class="font-label-md text-on-surface-variant mt-1">Core Engine Repo</p>
</div>
<!-- Deadline 2 -->
<div class="p-md rounded-lg bg-surface-container-high border-l-4 border-primary hover:bg-surface-container-highest transition-all cursor-pointer">
<div class="flex justify-between items-center mb-1">
<span class="font-label-md text-primary font-bold">DEVELOPMENT</span>
<span class="font-label-md text-on-surface-variant">Tomorrow</span>
</div>
<p class="font-body-md text-on-surface font-bold">UI Kit Refactoring</p>
<p class="font-label-md text-on-surface-variant mt-1">Design Ops Project</p>
</div>
<!-- Deadline 3 -->
<div class="p-md rounded-lg bg-surface-container-high border-l-4 border-tertiary hover:bg-surface-container-highest transition-all cursor-pointer">
<div class="flex justify-between items-center mb-1">
<span class="font-label-md text-tertiary font-bold">MARKETING</span>
<span class="font-label-md text-on-surface-variant">Oct 12</span>
</div>
<p class="font-body-md text-on-surface font-bold">Product Hunt Assets</p>
<p class="font-label-md text-on-surface-variant mt-1">Launch Campaign</p>
</div>
</div>
<div class="p-lg mt-auto">
<button class="w-full py-md border border-outline-variant/20 rounded-lg text-on-surface font-label-md hover:bg-surface-container-highest transition-all">
                            View Calendar
                        </button>
</div>
</div>
</div>
</div>
</main>
<!-- Contextual FAB (Hidden as per mandate for detailed dashboard/internal screens, but kept here for structure if navigation was different) -->
<!-- Determined to suppress based on "Detailed Dashboard" content scope -->
<script>
        // Micro-interactions and mechanical feedback
        document.querySelectorAll('button, a').forEach(elem => {
            elem.addEventListener('mousedown', () => {
                elem.classList.add('scale-95');
            });
            elem.addEventListener('mouseup', () => {
                elem.classList.remove('scale-95');
            });
            elem.addEventListener('mouseleave', () => {
                elem.classList.remove('scale-95');
            });
        });

        // Simple Chart Hover Animation
        const bars = document.querySelectorAll('.rounded-t-lg');
        bars.forEach(bar => {
            bar.addEventListener('mouseenter', () => {
                bar.style.transform = 'scaleY(1.05)';
            });
            bar.addEventListener('mouseleave', () => {
                bar.style.transform = 'scaleY(1)';
            });
        });
    </script>
</body></html>