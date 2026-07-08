<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Teams | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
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
            overflow-x: hidden;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }
        .active-nav-glow {
            box-shadow: 0 0 15px rgba(192, 193, 255, 0.15);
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
        .workload-bar {
            height: 4px;
            border-radius: 2px;
            background: #27272a;
            position: relative;
            overflow: hidden;
        }
        .workload-fill {
            height: 100%;
            border-radius: 2px;
        }
    </style>
</head>
<body class="font-body-md text-body-md selection:bg-primary/30 selection:text-primary">
<!-- Side Navigation Bar -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 dark:bg-surface/90 flex flex-col py-lg px-md z-50">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="text-on-surface-variant font-label-md text-label-md opacity-70">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-xs custom-scrollbar overflow-y-auto">
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span>Tasks</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">folder_special</span>
<span>Projects</span>
</a>
<!-- Active State: Teams -->
<a class="flex items-center gap-md p-sm rounded-xl text-primary font-bold border-r-2 border-primary bg-surface-container-high/50 transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">groups</span>
<span>Teams</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
<span>Calendar</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">bar_chart</span>
<span>Reports</span>
</a>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 active:scale-[0.98]" href="#">
<span class="material-symbols-outlined text-[20px]">settings</span>
<span>Settings</span>
</a>
</nav>
<div class="mt-auto space-y-md">
<div class="p-md rounded-xl bg-primary-container/10 border border-primary/20">
<p class="font-label-md text-label-md text-primary mb-xs">Upgrade to Pro</p>
<p class="text-on-surface-variant text-[11px] mb-md leading-relaxed">Unlock advanced collaboration features and unlimited storage.</p>
<button class="w-full bg-primary text-on-primary py-xs rounded-lg font-label-md text-label-md active:scale-95 transition-transform">Upgrade</button>
</div>
<a class="flex items-center gap-md p-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined text-[20px]">help</span>
<span>Help Center</span>
</a>
<div class="flex items-center gap-md px-sm py-xs">
<div class="w-8 h-8 rounded-full bg-surface-container-highest overflow-hidden border border-outline-variant/30">
<img class="w-full h-full object-cover" data-alt="A professional high-resolution headshot of a creative director in a modern tech office environment. Subtle low-key lighting emphasizes depth, with a blurred dark-themed productivity dashboard visible in the background. The aesthetic is clean, sophisticated, and aligns with a dark-mode premium software brand." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDsFvTLYeQIX7afmlc7ofj_LCWC-QeRaOwRju1LjNkmn1L3n-un7izqo1vTXAL26xOC57Nyja-sBuq-IhfgavR8oQDp0fvTxEDjPaX4o_vRi9oS8RrPSwI8pnTKiuBHZbOf_8yGlHeNGyaywjn1s1xdC1FP_BDSYE4f5SCd6iJQZ7_MYPeHycPbJGQVfbdLm-FnxBebeZtjbSQBCdil-dvWrTUqCBUtmLZuQ64doBiYxYoeljC9TAR8aA"/>
</div>
<div class="flex-1 min-w-0">
<p class="font-label-md text-label-md text-on-surface truncate">Alex Rivera</p>
<p class="text-[10px] text-on-surface-variant truncate">Admin</p>
</div>
</div>
</div>
</aside>
<!-- Top App Bar -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 bg-surface/80 dark:bg-surface/80 border-b border-outline-variant/20 backdrop-blur-md flex items-center justify-between px-gutter">
<div class="flex items-center gap-md flex-1">
<div class="relative w-full max-w-[400px]">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl pl-[44px] pr-md py-xs text-body-md focus:outline-none focus:ring-1 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Search members, roles, or skills..." type="text"/>
</div>
</div>
<div class="flex items-center gap-lg">
<div class="flex items-center gap-sm">
<button class="p-sm text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors active:opacity-80 relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-sm right-sm w-2 h-2 bg-primary rounded-full"></span>
</button>
</div>
<button class="flex items-center gap-sm bg-primary text-on-primary px-md py-sm rounded-xl font-label-md text-label-md hover:shadow-lg hover:shadow-primary/20 transition-all active:scale-95">
<span class="material-symbols-outlined text-[20px]">person_add</span>
<span>Invite Member</span>
</button>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-[240px] pt-[64px] min-h-screen bg-surface-container-lowest p-gutter relative">
<!-- Subtle Background Glow -->
<div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/5 blur-[120px] rounded-full pointer-events-none"></div>
<!-- Page Header -->
<div class="flex items-end justify-between mb-xl relative z-10">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Team Directory</h2>
<div class="flex items-center gap-md text-on-surface-variant text-body-md">
<span class="flex items-center gap-xs"><span class="w-2 h-2 rounded-full bg-green-400"></span> 12 Active Members</span>
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<span>4 Pending Invites</span>
</div>
</div>
<div class="flex items-center gap-sm p-[4px] bg-surface-container rounded-xl border border-outline-variant/30">
<button class="px-md py-xs rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md shadow-sm">Grid</button>
<button class="px-md py-xs rounded-lg text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors">List</button>
</div>
</div>
<!-- Team Grid (Asymmetric Bento Style Variation) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-lg relative z-10">
<!-- Member Card 1 (Active) -->
<div class="glass-panel rounded-2xl p-lg flex flex-col hover:border-primary/40 transition-all duration-300 group cursor-default">
<div class="flex justify-between items-start mb-lg">
<div class="relative">
<div class="w-14 h-14 rounded-2xl bg-surface-container-highest overflow-hidden border border-outline-variant/30 p-[2px]">
<img class="w-full h-full object-cover rounded-[14px]" data-alt="A detailed portrait of a senior software engineer with a modern, technical appearance. He is wearing high-end headphones and is softly backlit by several blue and indigo LED strips. The portrait is close-cropped with a shallow depth of field, highlighting sharp facial features and a professional yet approachable expression in a futuristic office setting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFNZBHMqtm_u87KNDkRV-nRq6KXT7u8ahiICZSYNP33cbVeehdkBN9H87ENKCV53InpN7DuLUnbo6-G0bLiumosfMdZn13IFcA9uaDasaq0kA6Lk3Re5qnD2oJtgVNPJ_T7OV1gd7bpJ_0LlCrplOOqwduwA3SCQdcHwmafCYMBpibVtRwxAgSJBq51OtBQNY8BYNIDXoJVdUu06EhIlsY15PbYVGpQQ8tmOv0b1-nsvL2X9g0HclOig"/>
</div>
<div class="absolute -bottom-1 -right-1 w-4 h-4 bg-surface-container-lowest rounded-full flex items-center justify-center p-[2px]">
<div class="w-full h-full bg-green-500 rounded-full"></div>
</div>
</div>
<button class="p-xs text-on-surface-variant hover:text-on-surface opacity-0 group-hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</div>
<div class="mb-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Jordan Smith</h3>
<p class="text-primary font-label-md text-label-md uppercase tracking-wider mb-sm">Senior Frontend Engineer</p>
<p class="text-on-surface-variant font-code text-code text-[12px] flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]">mail</span>
                        j.smith@apextask.io
                    </p>
</div>
<div class="mt-auto space-y-md">
<div>
<div class="flex justify-between text-[11px] font-label-md text-on-surface-variant mb-xs">
<span>Workload</span>
<span class="text-on-surface">85%</span>
</div>
<div class="workload-bar">
<div class="workload-fill bg-primary w-[85%]"></div>
</div>
</div>
<div class="flex items-center gap-sm">
<span class="px-sm py-[2px] rounded-md bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase">React</span>
<span class="px-sm py-[2px] rounded-md bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase">Design Systems</span>
</div>
</div>
</div>
<!-- Member Card 2 (Busy) -->
<div class="glass-panel rounded-2xl p-lg flex flex-col hover:border-primary/40 transition-all duration-300 group cursor-default">
<div class="flex justify-between items-start mb-lg">
<div class="relative">
<div class="w-14 h-14 rounded-2xl bg-surface-container-highest overflow-hidden border border-outline-variant/30 p-[2px]">
<img class="w-full h-full object-cover rounded-[14px]" data-alt="A portrait of a female product manager in a sleek, minimalist studio. She has an intelligent and confident gaze, styled with modern professional attire. The lighting is soft and directional, creating a premium feel with deep shadows and vibrant cool-toned highlights of violet and midnight blue, consistent with a high-end tech platform aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCIy46pkHHQjC6R6-KV8DNekrDv9zWLd2I-rLv6nrRiTZaPemn52FBE29QzvcYToTOkGeH8TWSJ3S6urazLblCs_J223escC7nK06-UD0uuoWBylKVutE-ePyja53qVAIoOPB9LHsqW9f7T6CBhyOz9st_gtTZ0xBUSNMZpjf7hd6TiuyYs9bFMt4BRqzVJ-cBewN4caj1GhPemw3mysuNLdlsGD9OTObkNK3rdiZkM5kVczbJitxhVMA"/>
</div>
<div class="absolute -bottom-1 -right-1 w-4 h-4 bg-surface-container-lowest rounded-full flex items-center justify-center p-[2px]">
<div class="w-full h-full bg-error rounded-full"></div>
</div>
</div>
<button class="p-xs text-on-surface-variant hover:text-on-surface opacity-0 group-hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</div>
<div class="mb-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Sarah Chen</h3>
<p class="text-primary font-label-md text-label-md uppercase tracking-wider mb-sm">Lead Product Manager</p>
<p class="text-on-surface-variant font-code text-code text-[12px] flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]">mail</span>
                        s.chen@apextask.io
                    </p>
</div>
<div class="mt-auto space-y-md">
<div>
<div class="flex justify-between text-[11px] font-label-md text-on-surface-variant mb-xs">
<span>Workload</span>
<span class="text-error font-bold">100%</span>
</div>
<div class="workload-bar">
<div class="workload-fill bg-error w-full"></div>
</div>
</div>
<div class="flex items-center gap-sm">
<span class="px-sm py-[2px] rounded-md bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase">Strategy</span>
<span class="px-sm py-[2px] rounded-md bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase">Metrics</span>
</div>
</div>
</div>
<!-- Member Card 3 (Idle) -->
<div class="glass-panel rounded-2xl p-lg flex flex-col hover:border-primary/40 transition-all duration-300 group cursor-default">
<div class="flex justify-between items-start mb-lg">
<div class="relative">
<div class="w-14 h-14 rounded-2xl bg-surface-container-highest overflow-hidden border border-outline-variant/30 p-[2px]">
<img class="w-full h-full object-cover rounded-[14px]" data-alt="A profile photo of a male UX researcher with a friendly, professional expression. He is set against a dark, sophisticated backdrop featuring blurred architectural lines and soft neon indigo glow. The overall visual style is high-contrast, moody, and technically elegant, using a color palette of deep blacks, greys, and primary indigo accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAv9n_o03azOGvmUAGT06OEtKPKJFwEfmo-jmC17dsyDeU_kVIiiMMHzujL73f82E9j0j5vvZknvwLAF2fsQRBazeF-VpNMWnKLx-YdZnHNCPrmOasuuYVMQxutapfiFCExlORimYM0uI-tPAMN-j1v7r-e2w4XKtatwOyE0gHQ2ArE-ljaY5tWusBJ9Y_p0T1DqIr40BQW_n-Tpg1WUu8hoH5L4dVuslpXq2qovK5DZMRWe_mJbBYCFg"/>
</div>
<div class="absolute -bottom-1 -right-1 w-4 h-4 bg-surface-container-lowest rounded-full flex items-center justify-center p-[2px]">
<div class="w-full h-full bg-outline rounded-full"></div>
</div>
</div>
<button class="p-xs text-on-surface-variant hover:text-on-surface opacity-0 group-hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</div>
<div class="mb-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Marcus Vane</h3>
<p class="text-primary font-label-md text-label-md uppercase tracking-wider mb-sm">UX Researcher</p>
<p class="text-on-surface-variant font-code text-code text-[12px] flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]">mail</span>
                        m.vane@apextask.io
                    </p>
</div>
<div class="mt-auto space-y-md">
<div>
<div class="flex justify-between text-[11px] font-label-md text-on-surface-variant mb-xs">
<span>Workload</span>
<span class="text-on-surface">32%</span>
</div>
<div class="workload-bar">
<div class="workload-fill bg-tertiary w-[32%]"></div>
</div>
</div>
<div class="flex items-center gap-sm">
<span class="px-sm py-[2px] rounded-md bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase">Interviewing</span>
<span class="px-sm py-[2px] rounded-md bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase">Analysis</span>
</div>
</div>
</div>
<!-- Member Card 4 (Active) -->
<div class="glass-panel rounded-2xl p-lg flex flex-col hover:border-primary/40 transition-all duration-300 group cursor-default">
<div class="flex justify-between items-start mb-lg">
<div class="relative">
<div class="w-14 h-14 rounded-2xl bg-surface-container-highest overflow-hidden border border-outline-variant/30 p-[2px]">
<img class="w-full h-full object-cover rounded-[14px]" data-alt="A portrait of a young female software engineer looking directly at the camera with a focused and creative expression. The setting is a dark, tech-oriented studio with geometric light patterns reflected in the background. The color palette is dominated by dark tones and vibrant electric indigo highlights, creating a sense of technical mastery and premium quality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAjYMBmTKbt03PrSBhDa156OurhWs8csxyxAyRbIGtKJfkel5bJ296KuoqjVEZzTuYEQYQhLR_dQUbP5jzPeZa3DRnVO4LOafRR92BNgIY6G139becnfv3xug5g-qaQLTnIXTAQ_4XWXsOT-XNO4-kGf4qWw3CKDedtzXbrm4d3EjJKpwlHjbQ7e5PpYJThnhTYegVDxjnxRoBC4pYyrPBw6aebLKImhJS7ZWvr7ksyF5h_9iBPIt410w"/>
</div>
<div class="absolute -bottom-1 -right-1 w-4 h-4 bg-surface-container-lowest rounded-full flex items-center justify-center p-[2px]">
<div class="w-full h-full bg-green-500 rounded-full"></div>
</div>
</div>
<button class="p-xs text-on-surface-variant hover:text-on-surface opacity-0 group-hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</div>
<div class="mb-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Elena Rodriguez</h3>
<p class="text-primary font-label-md text-label-md uppercase tracking-wider mb-sm">Fullstack Developer</p>
<p class="text-on-surface-variant font-code text-code text-[12px] flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]">mail</span>
                        e.rodriguez@apextask.io
                    </p>
</div>
<div class="mt-auto space-y-md">
<div>
<div class="flex justify-between text-[11px] font-label-md text-on-surface-variant mb-xs">
<span>Workload</span>
<span class="text-on-surface">64%</span>
</div>
<div class="workload-bar">
<div class="workload-fill bg-primary w-[64%]"></div>
</div>
</div>
<div class="flex items-center gap-sm">
<span class="px-sm py-[2px] rounded-md bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase">Node.js</span>
<span class="px-sm py-[2px] rounded-md bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase">GraphQL</span>
</div>
</div>
</div>
<!-- Empty / Add Member Card -->
<div class="border-2 border-dashed border-outline-variant/30 rounded-2xl p-lg flex flex-col items-center justify-center hover:bg-surface-container/30 transition-all group cursor-pointer">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center mb-md group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-primary text-[24px]">add</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Add New Member</h4>
<p class="text-on-surface-variant text-body-md text-center max-w-[160px]">Grow your team to achieve more together.</p>
</div>
<!-- Repeated Card 5 (Project Lead) -->
<div class="glass-panel rounded-2xl p-lg flex flex-col hover:border-primary/40 transition-all duration-300 group cursor-default">
<div class="flex justify-between items-start mb-lg">
<div class="relative">
<div class="w-14 h-14 rounded-2xl bg-surface-container-highest overflow-hidden border border-outline-variant/30 p-[2px]">
<img class="w-full h-full object-cover rounded-[14px]" data-alt="A portrait of a male data analyst in a sleek, dark tech environment. He has a sharp, analytical look and is surrounded by subtle holographic data visualizations in the background. The lighting is cold and precise, using whites and primary indigo to create a professional, data-driven aesthetic within the dark mode interface style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHRAIScmm2bQ0d2NOZQ7iI_E5AHBaa8eAZZs_aRnvkDAHGt-1fOv6pUdKVQg_1nkyu7U94lBtqc6mURhcm30QUG_94Fr7a4fnqJcbMv2o59ApQNnmJN04sZQymtX7eeYU0_jpSlVxqan7yidkywNWKwhqJoVO8VWHCm99TnNqC-vpCAqwZrZZGB5sEnT3J0tmfaOsFLIFBZGZ9KBDm9KVYj2lmqiSYHhYVvJa-yIxtQokHQcerlqEGVA"/>
</div>
<div class="absolute -bottom-1 -right-1 w-4 h-4 bg-surface-container-lowest rounded-full flex items-center justify-center p-[2px]">
<div class="w-full h-full bg-green-500 rounded-full"></div>
</div>
</div>
<button class="p-xs text-on-surface-variant hover:text-on-surface opacity-0 group-hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
</div>
<div class="mb-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Liam O'Connell</h3>
<p class="text-primary font-label-md text-label-md uppercase tracking-wider mb-sm">Project Lead</p>
<p class="text-on-surface-variant font-code text-code text-[12px] flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]">mail</span>
                        l.oconnell@apextask.io
                    </p>
</div>
<div class="mt-auto space-y-md">
<div>
<div class="flex justify-between text-[11px] font-label-md text-on-surface-variant mb-xs">
<span>Workload</span>
<span class="text-on-surface">45%</span>
</div>
<div class="workload-bar">
<div class="workload-fill bg-primary w-[45%]"></div>
</div>
</div>
<div class="flex items-center gap-sm">
<span class="px-sm py-[2px] rounded-md bg-secondary-container/20 text-secondary text-[10px] font-bold uppercase">Agile</span>
<span class="px-sm py-[2px] rounded-md bg-tertiary-container/20 text-tertiary text-[10px] font-bold uppercase">Analytics</span>
</div>
</div>
</div>
</div>
<!-- Team Insights Section (Asymmetric) -->
<section class="mt-2xl grid grid-cols-1 lg:grid-cols-3 gap-lg relative z-10">
<div class="lg:col-span-2 glass-panel rounded-2xl p-lg">
<div class="flex items-center justify-between mb-xl">
<h4 class="font-headline-md text-headline-md text-on-surface">Weekly Availability</h4>
<span class="text-on-surface-variant text-body-md">Team bandwidth: <strong class="text-primary">82%</strong></span>
</div>
<div class="flex items-end justify-between h-48 gap-md px-md">
<!-- Capacity Bars -->
<div class="flex-1 flex flex-col items-center gap-sm">
<div class="w-full bg-surface-container rounded-t-lg relative group">
<div class="absolute bottom-0 left-0 right-0 bg-primary/40 h-[60%] rounded-t-lg transition-all group-hover:bg-primary/60"></div>
</div>
<span class="text-[10px] font-label-md text-on-surface-variant uppercase">Mon</span>
</div>
<div class="flex-1 flex flex-col items-center gap-sm">
<div class="w-full bg-surface-container rounded-t-lg relative group">
<div class="absolute bottom-0 left-0 right-0 bg-primary/40 h-[80%] rounded-t-lg transition-all group-hover:bg-primary/60"></div>
</div>
<span class="text-[10px] font-label-md text-on-surface-variant uppercase">Tue</span>
</div>
<div class="flex-1 flex flex-col items-center gap-sm">
<div class="w-full bg-surface-container rounded-t-lg relative group">
<div class="absolute bottom-0 left-0 right-0 bg-primary/40 h-[95%] rounded-t-lg transition-all group-hover:bg-primary/60"></div>
</div>
<span class="text-[10px] font-label-md text-on-surface-variant uppercase">Wed</span>
</div>
<div class="flex-1 flex flex-col items-center gap-sm">
<div class="w-full bg-surface-container rounded-t-lg relative group">
<div class="absolute bottom-0 left-0 right-0 bg-error/40 h-[100%] rounded-t-lg transition-all group-hover:bg-error/60"></div>
</div>
<span class="text-[10px] font-label-md text-on-surface-variant uppercase">Thu</span>
</div>
<div class="flex-1 flex flex-col items-center gap-sm h-full">
<div class="w-full h-full bg-surface-container rounded-t-lg relative group">
<div class="absolute bottom-0 left-0 right-0 bg-primary/40 h-[40%] rounded-t-lg transition-all group-hover:bg-primary/60"></div>
</div>
<span class="text-[10px] font-label-md text-on-surface-variant uppercase">Fri</span>
</div>
</div>
</div>
<div class="glass-panel rounded-2xl p-lg flex flex-col justify-center overflow-hidden relative">
<div class="relative z-10">
<h4 class="font-headline-sm text-headline-sm text-on-surface mb-md">Skill Matrix</h4>
<div class="space-y-md">
<div class="flex items-center justify-between">
<span class="text-body-md text-on-surface-variant">Engineering</span>
<span class="font-code text-primary text-[14px]">72%</span>
</div>
<div class="flex items-center justify-between">
<span class="text-body-md text-on-surface-variant">Product Design</span>
<span class="font-code text-secondary text-[14px]">88%</span>
</div>
<div class="flex items-center justify-between">
<span class="text-body-md text-on-surface-variant">Management</span>
<span class="font-code text-tertiary text-[14px]">45%</span>
</div>
<div class="flex items-center justify-between">
<span class="text-body-md text-on-surface-variant">Operations</span>
<span class="font-code text-on-surface text-[14px]">59%</span>
</div>
</div>
</div>
<!-- Abstract Skill Radial Map background hint -->
<div class="absolute -right-12 -bottom-12 w-48 h-48 border border-primary/10 rounded-full"></div>
<div class="absolute -right-20 -bottom-20 w-64 h-64 border border-primary/5 rounded-full"></div>
</div>
</section>
</main>
<!-- Contextual FAB (Hidden on this screen per instructions, but placeholder for structure if needed elsewhere) -->
<script>
        // Micro-interactions and effects
        document.querySelectorAll('.glass-panel').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
                
                // Suble tilt effect logic can be added here if desired
            });
        });

        // Search Bar Focus Effect
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('scale-[1.02]');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('scale-[1.02]');
        });
    </script>
</body></html>