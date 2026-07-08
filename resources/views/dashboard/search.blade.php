<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=JetBrains+Mono:wght@400&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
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
        .search-glow:focus-within {
            box-shadow: 0 0 0 2px #c0c1ff33;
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
<body class="bg-background text-on-background font-body-md overflow-hidden selection:bg-primary/30">
<!-- Side Navigation Shell -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl flex flex-col py-lg px-md z-50 bg-surface/90">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="text-on-surface-variant font-label-md text-label-md">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-xs">
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">check_circle</span>
<span>Tasks</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">folder_special</span>
<span>Projects</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">groups</span>
<span>Teams</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">calendar_month</span>
<span>Calendar</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">bar_chart</span>
<span>Reports</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined">settings</span>
<span>Settings</span>
</a>
</nav>
<div class="mt-auto space-y-md">
<div class="p-md bg-primary-container/10 border border-primary/20 rounded-xl">
<p class="font-label-md text-label-md text-primary font-bold mb-xs">Upgrade to Pro</p>
<p class="text-on-surface-variant text-[11px] mb-md leading-relaxed">Unlock advanced analytics and unlimited projects.</p>
<button class="w-full py-xs bg-primary text-on-primary font-label-md text-label-md rounded-md hover:opacity-90 transition-opacity">Upgrade</button>
</div>
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined">help</span>
<span>Help Center</span>
</a>
</div>
</aside>
<!-- Top App Bar Shell -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md flex items-center justify-between px-gutter">
<div class="flex items-center flex-1 max-w-2xl search-glow bg-surface-container-lowest border border-outline-variant/30 rounded-xl px-md py-xs ml-gutter transition-all duration-300">
<span class="material-symbols-outlined text-on-surface-variant mr-sm">search</span>
<input class="bg-transparent border-none focus:ring-0 text-on-surface w-full font-body-md" id="globalSearchInput" placeholder="Global Search..." type="text"/>
<div class="flex items-center gap-xs ml-sm">
<span class="px-xs py-[2px] bg-surface-container-highest text-on-surface-variant rounded border border-outline-variant/20 text-[10px] font-code">⌘</span>
<span class="px-xs py-[2px] bg-surface-container-highest text-on-surface-variant rounded border border-outline-variant/20 text-[10px] font-code">K</span>
</div>
</div>
<div class="flex items-center gap-md">
<button class="material-symbols-outlined p-sm text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors active:opacity-80">notifications</button>
<div class="h-8 w-8 rounded-full border border-outline-variant/50 overflow-hidden cursor-pointer active:opacity-80 transition-opacity">
<img class="w-full h-full object-cover" data-alt="A close-up portrait of a professional software engineer with a neutral expression, set against a blurred high-tech workspace with soft blue and indigo ambient lighting. The style is clean, modern, and high-fidelity, matching a professional SaaS profile aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwiCamACxGUN3NFhmRoV96Q42DJpBT08ecYLTtsjtZljwllsgbmjTDioUT1R3YztIZ_h4NYXOrMAntqMUxxA9j25cT0gNI4Vc3FindrA91tXAgg0nZd4DOd_F1QMB6sFVIED_Rg_Q3L4G0dR_iVRw4fDVLDU8eFe4OKb8XRydMuBpRShwXMuFDmvw6vibYWT7u4hfjf0kld-40oQ89w8yL0QKNiRNzBKnvVOeb3_hZJum63whPsXix2Q"/>
</div>
<button class="px-md py-xs bg-primary text-on-primary font-label-md text-label-md rounded-lg font-bold hover:opacity-90 transition-opacity active:scale-95">Create Task</button>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-hidden flex flex-col">
<!-- Filter Bar -->
<section class="px-gutter py-md border-b border-outline-variant/10 bg-surface-container-lowest/50 flex items-center justify-between">
<div class="flex items-center gap-md">
<div class="flex items-center bg-surface-container rounded-lg p-1 border border-outline-variant/20">
<button class="px-md py-1 text-label-md font-label-md rounded-md bg-primary text-on-primary shadow-sm transition-all">All</button>
<button class="px-md py-1 text-label-md font-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all">Tasks</button>
<button class="px-md py-1 text-label-md font-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all">Projects</button>
<button class="px-md py-1 text-label-md font-label-md rounded-md text-on-surface-variant hover:text-on-surface transition-all">Teams</button>
</div>
<div class="h-6 w-[1px] bg-outline-variant/20"></div>
<button class="flex items-center gap-xs px-md py-1.5 border border-outline-variant/30 rounded-lg text-label-md font-label-md hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
<span>Any date</span>
<span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span>
</button>
<button class="flex items-center gap-xs px-md py-1.5 border border-outline-variant/30 rounded-lg text-label-md font-label-md hover:bg-surface-container-high transition-colors">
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
                        <span class="px-sm py-0.5 bg-surface-container-high text-on-surface-variant rounded-full text-[10px] font-bold">12</span>
</h3>
<button class="text-primary text-label-md font-label-md hover:underline">View all tasks</button>
</div>
<div class="grid grid-cols-1 xl:grid-cols-2 gap-md">
<!-- Task Card -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors group cursor-pointer active:scale-[0.99] transition-transform">
<div class="flex items-start justify-between mb-sm">
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">radio_button_checked</span>
<h4 class="font-body-md font-bold text-on-surface">Optimize Database Queries</h4>
</div>
<span class="px-sm py-1 bg-error-container/20 text-error text-[10px] font-bold uppercase rounded border border-error/20">High</span>
</div>
<p class="text-body-md text-on-surface-variant line-clamp-1 mb-md">Refactor the main dashboard queries to reduce load time by 40% using specialized indexing...</p>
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
<div class="h-6 w-6 rounded-full border-2 border-surface bg-primary-container text-[10px] flex items-center justify-center font-bold">JD</div>
<div class="h-6 w-6 rounded-full border-2 border-surface bg-secondary-container text-[10px] flex items-center justify-center font-bold">AM</div>
</div>
</div>
</div>
<!-- Task Card 2 -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-colors group cursor-pointer active:scale-[0.99] transition-transform">
<div class="flex items-start justify-between mb-sm">
<div class="flex items-center gap-sm">
<span class="material-symbols-outlined text-on-surface-variant">radio_button_unchecked</span>
<h4 class="font-body-md font-bold text-on-surface">Update API Documentation</h4>
</div>
<span class="px-sm py-1 bg-surface-container-highest text-on-surface-variant text-[10px] font-bold uppercase rounded border border-outline-variant/30">Low</span>
</div>
<p class="text-body-md text-on-surface-variant line-clamp-1 mb-md">Document the new webhook endpoints and update the SDK integration guides for version 2.4.</p>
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
<div class="h-6 w-6 rounded-full border-2 border-surface bg-tertiary-container text-[10px] flex items-center justify-center font-bold">RS</div>
</div>
</div>
</div>
</div>
<!-- Category: Projects -->
<div class="space-y-md">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm flex items-center gap-sm">
                        Projects
                        <span class="px-sm py-0.5 bg-surface-container-high text-on-surface-variant rounded-full text-[10px] font-bold">3</span>
</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
<!-- Project Card -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:border-primary/40 transition-all cursor-pointer">
<div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center text-primary mb-md">
<span class="material-symbols-outlined">rocket_launch</span>
</div>
<h4 class="font-body-lg font-bold text-on-surface mb-xs">Marketing Rebrand 2024</h4>
<p class="text-label-md text-on-surface-variant mb-md">Full overhaul of brand assets and website.</p>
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
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:border-secondary/40 transition-all cursor-pointer">
<div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary mb-md">
<span class="material-symbols-outlined">shield</span>
</div>
<h4 class="font-body-lg font-bold text-on-surface mb-xs">Security Compliance</h4>
<p class="text-label-md text-on-surface-variant mb-md">SOC2 Type II certification and audit preparation.</p>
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
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:border-tertiary/40 transition-all cursor-pointer">
<div class="w-10 h-10 bg-tertiary/10 rounded-lg flex items-center justify-center text-tertiary mb-md">
<span class="material-symbols-outlined">auto_awesome</span>
</div>
<h4 class="font-body-lg font-bold text-on-surface mb-xs">AI Assistant Beta</h4>
<p class="text-label-md text-on-surface-variant mb-md">Integrating LLM features into core task workflow.</p>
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
                        <span class="px-sm py-0.5 bg-surface-container-high text-on-surface-variant rounded-full text-[10px] font-bold">5</span>
</h3>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
<!-- Member Card -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
<div class="relative">
<div class="h-12 w-12 rounded-full border border-outline-variant/30 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A professional headshot of a female software engineer, Sarah Jenkins, smiling warmly. She has dark hair and wears professional office attire. The lighting is soft and natural, against a modern, minimal interior office background with a color palette of soft greys and deep indigo accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuALljn9QQ2s3wLI8TgeYaDYgInfBgb6wd_vwfGt8gpjZlmYnKfldqJsFdedwy4gtUMpKumWNHFoF1N8dYZLphM3wO_1nwkn5J6hGKcLJE9hLMMPyRy9iFc0PCVUb5DGb28fiN5d8LwjRNwiF4SOJFR6Mfg3RV3Yo16M7h03ss7atT_IAboEpy6l3RzAr89dEQ1ipbswbVrK-yXqooJJsMu2ng_zdFB_m9Zth3n963JsJmzmKPuRR-mcmg"/>
</div>
<div class="absolute bottom-0 right-0 h-3.5 w-3.5 bg-green-500 border-2 border-surface rounded-full"></div>
</div>
<div>
<h4 class="font-body-md font-bold text-on-surface">Sarah Jenkins</h4>
<p class="text-[11px] text-on-surface-variant">Senior Lead Developer</p>
</div>
<button class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
</div>
<!-- Member Card 2 -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
<div class="relative">
<div class="h-12 w-12 rounded-full border border-outline-variant/30 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A portrait of Alex Chen, a product designer, looking creative and professional. He is wearing a dark charcoal sweater against a blurred architectural background. The mood is sophisticated and technical, utilizing the indigo and dark surface colors of the Apex Task design system." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDlGabR4t_P2OELdilNOHUlvvLD65ei_7QeT_VjQipHKLsKvEkSKnUKaSyn57lCjjtmzyE7vUjp5-Laka1uXGF_rLaDMLoFI3diJmNcYp-YNP-T6QN1oLdHJ_UIelETa4o76jp8lSax_yaEaot5DnbFkB92tuNjrEdLcpXjtu8IK_QY0K_OLp7Roy41blTR_lRJR8FutFyK_WttpKLa72-Nk2Q4b2pPiq9mqSk_EUCKhwyIRk5Jochg5g"/>
</div>
<div class="absolute bottom-0 right-0 h-3.5 w-3.5 bg-green-500 border-2 border-surface rounded-full"></div>
</div>
<div>
<h4 class="font-body-md font-bold text-on-surface">Alex Chen</h4>
<p class="text-[11px] text-on-surface-variant">Product Designer</p>
</div>
<button class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
</div>
<!-- Member Card 3 -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
<div class="h-12 w-12 rounded-full border border-outline-variant/30 bg-tertiary-container flex items-center justify-center text-on-tertiary-container font-bold text-headline-sm">
                            MK
                        </div>
<div>
<h4 class="font-body-md font-bold text-on-surface">Mila Kunis</h4>
<p class="text-[11px] text-on-surface-variant">QA Engineer</p>
</div>
<button class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
</div>
<!-- Member Card 4 -->
<div class="p-md bg-surface-container-low border border-outline-variant/20 rounded-xl hover:bg-surface-container transition-all flex items-center gap-md group cursor-pointer">
<div class="relative">
<div class="h-12 w-12 rounded-full border border-outline-variant/30 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A professional close-up of Marcus Thorne, a project manager, in a modern tech-focused environment. He has a focused, reliable expression. The lighting uses sharp highlights and deep shadows to create a high-contrast dark mode aesthetic, emphasizing professional technical excellence." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpRdh8aWhh736i6oAEQJZQHgnyAkG0ayUc59VYYMIjSTAAomjZ7bfZaGfQfT2efDj0hmCda6JViyuA4Wq5eeMZCgsqwBj77wmhHyH037PuPauHrQpPnhRj-_Jmty2MFe4PTJtCtESCqifD0bPalmKpCu5FbPgIe6LSlvfZUPKTxebZTdKvOcDkS5ExeNtxKTpmWkiwn9_A9ARvS6mLVbNbrusCHCYNuAWuyyALkLq2EzS3rph12oOtCg"/>
</div>
<div class="absolute bottom-0 right-0 h-3.5 w-3.5 bg-surface-container-highest border-2 border-surface rounded-full"></div>
</div>
<div>
<h4 class="font-body-md font-bold text-on-surface">Marcus Thorne</h4>
<p class="text-[11px] text-on-surface-variant">Project Manager</p>
</div>
<button class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity material-symbols-outlined text-primary">chat</button>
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
<p class="text-on-surface-variant text-center max-w-sm mb-xl">We couldn't find any tasks, projects, or members matching your search. Try adjusting your filters or searching for something else.</p>
<button class="px-xl py-md bg-surface-container-high border border-outline-variant/30 text-on-surface rounded-xl font-bold hover:bg-surface-container-highest transition-colors active:scale-95" onclick="resetSearch()">
                    Clear Search Query
                </button>
</div>
</section>
</main>
<script>
        const searchInput = document.getElementById('globalSearchInput');
        const resultsContainer = document.getElementById('resultsContainer');
        const emptyState = document.getElementById('emptyState');
        const resultSections = resultsContainer.querySelectorAll('.space-y-md');

        searchInput.addEventListener('input', (e) => {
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
                searchInput.focus();
            }
        });
    </script>
</body></html>