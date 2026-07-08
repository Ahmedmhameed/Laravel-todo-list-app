<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task - Create Project</title>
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
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(70, 69, 84, 0.3);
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
    </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen">
<!-- Sidebar Anchor -->
<aside class="w-[240px] h-screen fixed left-0 top-0 flex flex-col py-lg px-md border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 z-50">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="text-on-surface-variant font-label-md text-label-md">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-xs">
<a class="flex items-center gap-md p-sm rounded-lg hover:bg-surface-container-high/50 text-on-surface-variant font-medium transition-all duration-200" href="#">
<span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center gap-md p-sm rounded-lg hover:bg-surface-container-high/50 text-on-surface-variant font-medium transition-all duration-200" href="#">
<span class="material-symbols-outlined">check_circle</span>
                Tasks
            </a>
<a class="flex items-center gap-md p-sm rounded-lg bg-surface-container-high/50 text-primary font-bold border-r-2 border-primary transition-all duration-200" href="#">
<span class="material-symbols-outlined">folder_special</span>
                Projects
            </a>
<a class="flex items-center gap-md p-sm rounded-lg hover:bg-surface-container-high/50 text-on-surface-variant font-medium transition-all duration-200" href="#">
<span class="material-symbols-outlined">groups</span>
                Teams
            </a>
<a class="flex items-center gap-md p-sm rounded-lg hover:bg-surface-container-high/50 text-on-surface-variant font-medium transition-all duration-200" href="#">
<span class="material-symbols-outlined">calendar_month</span>
                Calendar
            </a>
</nav>
<div class="mt-auto space-y-md">
<button class="w-full bg-primary-container text-on-primary-container py-sm rounded-xl font-bold active:scale-[0.98] transition-transform">
                Upgrade to Pro
            </button>
<div class="flex items-center gap-md p-sm">
<div class="w-8 h-8 rounded-full overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A professional close-up studio portrait of a tech-savvy software engineer with a friendly expression. The lighting is dramatic with cool blue and warm orange tones, reflecting a high-tech developer environment. The background is a blurred office interior with subtle light bokeh, maintaining a sleek and professional SaaS aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAO453QMBfE7Xg8GNvuewGyvmpQCXT9zVJLPBOtS_8BOR43GC-Qk3nxSMqeZiXQ8K2QcLUXoI5wZCrZxFMjv_PHxG0VHRgazRhkXmU4AOt_AkmPvvq9kcBYhDSzUuqyuYYCSJXQm8I0_7162GiVrobB_Umgw_ht9sOVfcWpG7jCbtSmQRWhyABbzQYGN2L2LD1shC3VCk4Bz8tluh0IJ8HXIoAEp200jlyX1J1nOM18ZQHfjqj39k8sKA"/>
</div>
<div class="flex-1 min-w-0">
<p class="text-body-md font-bold truncate">Alex Rivera</p>
</div>
<span class="material-symbols-outlined text-on-surface-variant">settings</span>
</div>
</div>
</aside>
<!-- Top Bar Anchor -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 flex items-center justify-between px-gutter border-b border-outline-variant/20 backdrop-blur-md bg-surface/80">
<div class="flex items-center flex-1 max-w-xl">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl py-sm pl-xl pr-md text-body-md focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none" placeholder="Search tasks, projects..." type="text"/>
</div>
</div>
<div class="flex items-center gap-md">
<button class="p-sm text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="bg-primary text-on-primary font-bold px-lg py-sm rounded-xl active:opacity-80 transition-all">
                Create Task
            </button>
</div>
</header>
<!-- Main Content Context (Under the modal) -->
<main class="pl-[240px] pt-[64px] min-h-screen">
<div class="p-gutter grid grid-cols-12 gap-lg opacity-50 pointer-events-none">
<div class="col-span-12">
<h2 class="text-headline-lg font-headline-lg mb-md">Project Overviews</h2>
</div>
<div class="col-span-4 h-48 bg-surface-container rounded-2xl border border-outline-variant/20"></div>
<div class="col-span-4 h-48 bg-surface-container rounded-2xl border border-outline-variant/20"></div>
<div class="col-span-4 h-48 bg-surface-container rounded-2xl border border-outline-variant/20"></div>
<div class="col-span-8 h-96 bg-surface-container rounded-2xl border border-outline-variant/20"></div>
<div class="col-span-4 h-96 bg-surface-container rounded-2xl border border-outline-variant/20"></div>
</div>
</main>
<!-- Create Project Modal Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 backdrop-blur-sm p-md" id="modal-overlay">
<!-- Modal Container -->
<div class="glass-panel w-full max-w-[640px] max-h-[90vh] rounded-3xl overflow-hidden flex flex-col shadow-[0_20px_40px_rgba(0,0,0,0.4)] animate-in fade-in zoom-in duration-300">
<!-- Header -->
<div class="p-xl border-b border-outline-variant/20 flex items-center justify-between">
<div>
<h2 class="text-headline-md font-headline-md text-on-surface">Create Project</h2>
<p class="text-on-surface-variant text-body-md">Define a new workspace for your team.</p>
</div>
<button class="p-sm hover:bg-surface-container-highest/50 rounded-full transition-colors">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Scrollable Content -->
<div class="flex-1 overflow-y-auto p-xl custom-scrollbar space-y-xl">
<!-- Project Name & Description -->
<div class="space-y-lg">
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Project Name</label>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-md px-md text-body-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none" placeholder="e.g., Q3 Marketing Campaign" type="text"/>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Description</label>
<textarea class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-md px-md text-body-md focus:ring-2 focus:ring-primary focus:border-transparent transition-all outline-none resize-none" placeholder="Briefly describe the project goals..." rows="3"></textarea>
</div>
</div>
<!-- Visuals: Color & Icon -->
<div class="grid grid-cols-2 gap-lg">
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Accent Color</label>
<div class="flex flex-wrap gap-sm pt-xs">
<button class="w-8 h-8 rounded-full bg-primary ring-2 ring-offset-2 ring-offset-surface ring-primary"></button>
<button class="w-8 h-8 rounded-full bg-secondary"></button>
<button class="w-8 h-8 rounded-full bg-tertiary"></button>
<button class="w-8 h-8 rounded-full bg-error"></button>
<button class="w-8 h-8 rounded-full bg-emerald-400"></button>
<button class="w-8 h-8 rounded-full bg-amber-400"></button>
</div>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Project Icon</label>
<div class="flex items-center gap-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center border border-outline-variant/30">
<span class="material-symbols-outlined text-primary text-[28px]">folder_special</span>
</div>
<button class="text-primary text-label-md font-bold hover:underline">Change Icon</button>
</div>
</div>
</div>
<!-- Timeline -->
<div class="grid grid-cols-2 gap-lg">
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Start Date</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant">calendar_today</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-md pl-[44px] pr-md text-body-md focus:ring-2 focus:ring-primary outline-none" type="date"/>
</div>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Deadline</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant">event_available</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-md pl-[44px] pr-md text-body-md focus:ring-2 focus:ring-primary outline-none" type="date"/>
</div>
</div>
</div>
<!-- Team & Members -->
<div class="space-y-lg">
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Select Team</label>
<select class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-xl py-md px-md text-body-md focus:ring-2 focus:ring-primary outline-none appearance-none">
<option>Design Department</option>
<option>Engineering</option>
<option>Marketing Operations</option>
<option>Growth &amp; Product</option>
</select>
</div>
<div class="space-y-xs">
<label class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Project Members</label>
<div class="flex items-center gap-sm pt-xs">
<div class="flex -space-x-sm">
<img class="w-10 h-10 rounded-full border-2 border-surface object-cover" data-alt="Close-up of a diverse professional woman in a minimalist white tech office, warm natural lighting, professional LinkedIn style photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUg-rpNecwmTbdZmwwzv_kpzgR7ymKumcy9cmo-0CZuQ76HYsbGaM4_JhbNz5vSZ5qgc85iy4fwFmlgrkxOkI-gkCa4YGVL8Boo30xTvifmD4UPmE47TAxDeAXdRIX37YEcrUjuPUzbTmxIYjXHB2j8eitYoAtga9534LIu1FH1i-xYA4pl76sKGOBei9-g3uo2F9lFIrfD4_JmigzbvLTneW4t_LcvWDTzfjDiMWRF0K38ZV6zv9cOA"/>
<img class="w-10 h-10 rounded-full border-2 border-surface object-cover" data-alt="Portrait of a young male designer with glasses in a creative studio, soft neon lighting, tech-noir professional aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCp_JMUwRHY_5FZ870Hm-C5B5esu1dib7coigL8pPGUYMf3yhGX7rwmN1LcymRDMHHTzj1Ql_wtUak_ad18FpNj6ENb6IRQ-XpireieAul_dPEZYpLvVRQcygFzzjyd5amU_4Cxs8SfY0DS7qSFoxiKs1GKohK198829Q6_9WBko1bKy3f54Abu9jJLPUQl5W51lbvvwbLp6UGrGWp0kJtFeYaD8oHn4UXRNW9TRcbkARDNT5eXwv9I4A"/>
<img class="w-10 h-10 rounded-full border-2 border-surface object-cover" data-alt="Close-up of an Asian developer in a high-density workstation environment, cool blue ambient light from monitors, sleek corporate portrait." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAleOp1aGQiW92aCDaftIhagbWFcJQkJmJtGMXcJEXZT0ylwQjKtq6Zldy_BVmK_zScppOxxYSgM94GDMaj-mmR8S7ZVMi3VHe2Oc84OPIPLNsBdpfckWpHzvbtLiLe5GCv3wov5Hed0d3oX6gYxdJV-CtTpQl2zVG9xwyotewhd-kHdo93QADfoJi6Ndixd5cTEUJUAN-DPdJeajx9B19zoqIOwYr6VeX4gMe3BPuwtgRsQsQeRL9TEA"/>
<div class="w-10 h-10 rounded-full border-2 border-surface bg-surface-container-highest flex items-center justify-center text-label-md font-bold text-on-surface">+12</div>
</div>
<button class="w-10 h-10 rounded-full border-2 border-dashed border-outline-variant/50 flex items-center justify-center text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
<span class="material-symbols-outlined">person_add</span>
</button>
</div>
</div>
</div>
<!-- Visibility Toggle -->
<div class="flex items-center justify-between p-lg bg-surface-container-lowest rounded-2xl border border-outline-variant/20">
<div class="flex items-center gap-md">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center">
<span class="material-symbols-outlined text-primary">public</span>
</div>
<div>
<p class="text-body-md font-bold">Public Project</p>
<p class="text-label-md text-on-surface-variant">Visible to everyone in the organization</p>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
</div>
<!-- Footer Actions -->
<div class="p-xl border-t border-outline-variant/20 flex items-center justify-end gap-md bg-surface-container-low/50">
<button class="px-xl py-md rounded-xl font-bold text-on-surface-variant hover:bg-surface-container-highest transition-colors">
                    Cancel
                </button>
<button class="px-xl py-md bg-primary text-on-primary rounded-xl font-bold active:scale-[0.98] transition-transform shadow-[0_4px_12px_rgba(192,193,255,0.2)]">
                    Create Project
                </button>
</div>
</div>
</div>
<script>
        // Simple micro-interaction for color swatches
        const swatches = document.querySelectorAll('.rounded-full[class*="bg-"]');
        swatches.forEach(swatch => {
            swatch.addEventListener('click', () => {
                swatches.forEach(s => s.classList.remove('ring-2', 'ring-offset-2', 'ring-offset-surface', 'ring-primary'));
                swatch.classList.add('ring-2', 'ring-offset-2', 'ring-offset-surface', 'ring-primary');
            });
        });

        // Close modal logic (visual only)
        const closeBtn = document.querySelector('button .material-symbols-outlined:contains("close")');
        const modal = document.getElementById('modal-overlay');
        
        // Interaction feel: Snappy and mechanical as per brand guidelines
        const buttons = document.querySelectorAll('button');
        buttons.forEach(btn => {
            btn.addEventListener('mousedown', () => btn.classList.add('scale-95'));
            btn.addEventListener('mouseup', () => btn.classList.remove('scale-95'));
            btn.addEventListener('mouseleave', () => btn.classList.remove('scale-95'));
        });
    </script>
</body></html>