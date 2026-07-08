<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Edit Project | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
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
        body {
            background-color: #09090b;
            color: #e4e1ed;
            font-family: 'Inter', sans-serif;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 1);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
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
<body class="bg-background overflow-hidden h-screen flex items-center justify-center">
<!-- Backdrop Simulation -->
<div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">

<!-- Mock Background Content (Blurred Dashboard) -->
<div class="p-lg grid grid-cols-12 gap-md opacity-20 filter blur-sm">
<div class="col-span-3 h-screen bg-surface-container-low border-r border-outline-variant/20 p-md"></div>
<div class="col-span-9 flex flex-col gap-lg p-lg">
<div class="h-16 w-full bg-surface-variant rounded-lg"></div>
<div class="grid grid-cols-3 gap-md">
<div class="h-64 bg-surface-container rounded-xl"></div>
<div class="h-64 bg-surface-container rounded-xl"></div>
<div class="h-64 bg-surface-container rounded-xl"></div>
</div>
</div>
</div>
</div>
<!-- Modal Container -->
<div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-md">
<!-- The Modal: Edit Project -->
<div class="glass-panel w-full max-w-[640px] rounded-xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden animate-in fade-in zoom-in duration-300">
<!-- Modal Header -->
<div class="flex items-center justify-between px-lg py-md border-b border-outline-variant/20">
<div class="flex flex-col">
<h2 class="font-headline-md text-headline-md text-on-surface">Edit Project</h2>
<span class="font-label-md text-label-md text-on-surface-variant tracking-wider uppercase">Project ID: AX-4029</span>
</div>
<button class="p-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-variant rounded-lg transition-colors">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Modal Content (Scrollable) -->
<div class="flex-1 overflow-y-auto p-lg custom-scrollbar">
<form class="space-y-xl" id="editProjectForm">
<!-- Basic Information Section -->
<div class="space-y-md">
<label class="block">
<span class="font-label-md text-label-md text-primary mb-xs block">PROJECT NAME</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-md py-sm font-body-lg text-body-lg text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all" type="text" value="Cloud Nexus Alpha"/>
</label>
<label class="block">
<span class="font-label-md text-label-md text-primary mb-xs block">DESCRIPTION</span>
<textarea class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-md py-sm font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-none" rows="3">Developing a high-performance distributed cloud orchestration layer with ultra-low latency requirements and seamless API integration for enterprise scale.</textarea>
</label>
</div>
<!-- Configuration Grid -->
<div class="grid grid-cols-2 gap-lg">
<!-- Accent Color Picker -->
<div class="space-y-sm">
<span class="font-label-md text-label-md text-primary block">ACCENT COLOR</span>
<div class="flex gap-sm">
<button class="w-8 h-8 rounded-full bg-primary ring-2 ring-primary ring-offset-2 ring-offset-surface cursor-pointer transform active:scale-95 transition-transform" type="button"></button>
<button class="w-8 h-8 rounded-full bg-[#f87171] hover:ring-2 hover:ring-[#f87171] hover:ring-offset-2 hover:ring-offset-surface cursor-pointer transition-all" type="button"></button>
<button class="w-8 h-8 rounded-full bg-[#4ade80] hover:ring-2 hover:ring-[#4ade80] hover:ring-offset-2 hover:ring-offset-surface cursor-pointer transition-all" type="button"></button>
<button class="w-8 h-8 rounded-full bg-[#fbbf24] hover:ring-2 hover:ring-[#fbbf24] hover:ring-offset-2 hover:ring-offset-surface cursor-pointer transition-all" type="button"></button>
<button class="w-8 h-8 rounded-full bg-[#38bdf8] hover:ring-2 hover:ring-[#38bdf8] hover:ring-offset-2 hover:ring-offset-surface cursor-pointer transition-all" type="button"></button>
</div>
</div>
<!-- Deadline Selection -->
<div class="space-y-sm">
<span class="font-label-md text-label-md text-primary block">DEADLINE</span>
<div class="relative">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">calendar_today</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg pl-[44px] pr-md py-sm font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary transition-all" type="date" value="2024-12-15"/>
</div>
</div>
</div>
<!-- Members Section -->
<div class="space-y-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary">TEAM MEMBERS</span>
<button class="flex items-center gap-xs font-label-md text-label-md text-secondary hover:text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">person_add</span>
                                ADD NEW
                            </button>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-sm">
<!-- Member 1 -->
<div class="flex items-center gap-md p-sm rounded-lg bg-surface-container-high/50 border border-outline-variant/10 group">
<div class="w-8 h-8 rounded-full bg-primary-container/20 flex items-center justify-center overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A professional headshot of a software engineer with a minimalist background, styled with cool blue and purple lighting to match a technical, high-end dark mode interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgOR5BApPdxOW-EUvpzG2sgOlPv5l-_UI-e1rbWs1cUuXtK1YCZ_Q-oJONK4qCKudUbpfztGy_C-5o5T4cs8ihVOP1XlbMGMwZfepM8jmn8uqHOE8e8s7JRpv_OWITJLuBrPsmB0RqUjJkpsFPtRPuBbYgcPvdn8AUbzstpExEd03pU0BBl7a3XSa4I77G-JxZHrikX-3LmR_tepDKY2Mp6Y6Jh2r4Gv30W6y763qiRHhHydx3L9rz4A"/>
</div>
<div class="flex-1 min-w-0">
<p class="font-body-md text-body-md text-on-surface truncate">Alex Rivera</p>
<p class="font-label-md text-label-md text-on-surface-variant">Lead Developer</p>
</div>
<button class="opacity-0 group-hover:opacity-100 p-xs text-error hover:bg-error-container/20 rounded transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">remove_circle</span>
</button>
</div>
<!-- Member 2 -->
<div class="flex items-center gap-md p-sm rounded-lg bg-surface-container-high/50 border border-outline-variant/10 group">
<div class="w-8 h-8 rounded-full bg-secondary-container/20 flex items-center justify-center overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Close-up portrait of a UI/UX designer in a modern studio environment, soft cinematic lighting with indigo and deep charcoal tones, ultra-detailed professional aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDeaJFtq971_xgsF_sqjY7cjQE0PR2v-uXi1PBFdqSKQOBri6LEzz-SjW1Bhe4oR_kCls7wOQAcGtMHLCwJ3zPckNDNAVnvdGsiqlmgLMNi6GlRxKF1LduGuDqigLGRhVLtBEuVb08PA7Rt1b-nGbtU3iKG1EODa5tefW_h1nXSJTLGlwBo9-jrPQKKnBQovdJDOQakDbi4rGxUxqh8NCL0kRyrc9_kyWsOihyqRBoRl0pv4IGk5iYN0Q"/>
</div>
<div class="flex-1 min-w-0">
<p class="font-body-md text-body-md text-on-surface truncate">Sarah Chen</p>
<p class="font-label-md text-label-md text-on-surface-variant">Product Designer</p>
</div>
<button class="opacity-0 group-hover:opacity-100 p-xs text-error hover:bg-error-container/20 rounded transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">remove_circle</span>
</button>
</div>
<!-- Member 3 -->
<div class="flex items-center gap-md p-sm rounded-lg bg-surface-container-high/50 border border-outline-variant/10 group">
<div class="w-8 h-8 rounded-full bg-tertiary-container/20 flex items-center justify-center overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Headshot of a senior project manager, focused and professional expression, lighting consists of vibrant purple and blue neon highlights on a dark grey background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTQWnDcpQhCUni8ZDgZVCMUMQNzUfwsPporpDsD3vdCF6SFpgHFoTl65BlcD_V5_DU2fOpv8AjOA_o_Toe8Lh9G905HUCINwieIQz2VeiSpIsTO-RtTfipiKhHTH_swWPQULQXiNBpsgDm5lZuKSvFBmBk0RgDkzQqr4-yDBmOx7-HR8L7rLo15dXDLh3AWMDS2D3r_XC1v4vnV8A6txVy4im-_MzhstKtSjenOrb9FiW-Az3gXjTNWQ"/>
</div>
<div class="flex-1 min-w-0">
<p class="font-body-md text-body-md text-on-surface truncate">Jordan Smith</p>
<p class="font-label-md text-label-md text-on-surface-variant">QA Lead</p>
</div>
<button class="opacity-0 group-hover:opacity-100 p-xs text-error hover:bg-error-container/20 rounded transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">remove_circle</span>
</button>
</div>
<!-- Empty Slot Placeholder -->
<div class="flex items-center justify-center gap-md p-sm rounded-lg border-2 border-dashed border-outline-variant/30 hover:border-outline-variant/60 cursor-pointer transition-all">
<span class="font-label-md text-label-md text-on-surface-variant">Click to assign more...</span>
</div>
</div>
</div>
</form>
</div>
<!-- Modal Footer -->
<div class="px-lg py-md border-t border-outline-variant/20 flex items-center justify-end gap-md bg-surface-container-low/40">
<button class="px-lg py-sm rounded-lg font-body-md text-body-md text-on-surface-variant hover:text-on-surface hover:bg-surface-variant transition-all" type="button">
                    Cancel
                </button>
<button class="px-lg py-sm rounded-lg font-body-md text-body-md font-semibold bg-primary text-on-primary hover:bg-primary-container shadow-[0_0_20px_rgba(192,193,255,0.3)] active:scale-95 transition-all" form="editProjectForm" type="submit">
                    Save Changes
                </button>
</div>
</div>
</div>
<!-- Micro-interaction Scripts -->
<script>
        // Subtle click effect for color bubbles
        const colorBubbles = document.querySelectorAll('.flex.gap-sm button');
        colorBubbles.forEach(btn => {
            btn.addEventListener('click', () => {
                colorBubbles.forEach(b => b.classList.remove('ring-2', 'ring-offset-2', 'ring-offset-surface'));
                btn.classList.add('ring-2', 'ring-offset-2', 'ring-offset-surface');
                
                // If it's a specific color, we could update the "primary" token in the future
                // For now, it's a visual selection indicator
                if(btn.style.backgroundColor) {
                    btn.classList.add(`ring-[${btn.style.backgroundColor}]`);
                }
            });
        });

        // Form submission prevention for demo
        document.getElementById('editProjectForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const saveBtn = e.target.closest('.glass-panel').querySelector('button[type="submit"]');
            const originalText = saveBtn.innerText;
            saveBtn.innerText = 'Updating...';
            saveBtn.classList.add('opacity-80');
            
            setTimeout(() => {
                saveBtn.innerText = 'Success!';
                saveBtn.classList.remove('bg-primary');
                saveBtn.classList.add('bg-green-500');
                
                setTimeout(() => {
                    saveBtn.innerText = originalText;
                    saveBtn.classList.add('bg-primary');
                    saveBtn.classList.remove('bg-green-500', 'opacity-80');
                }, 1500);
            }, 800);
        });

        // Simple closing interaction
        document.querySelector('.material-symbols-outlined').parentElement.addEventListener('click', () => {
            document.querySelector('.fixed.inset-0.bg-black\\/60').classList.add('opacity-0', 'pointer-events-none');
            document.querySelector('.glass-panel').classList.add('scale-95', 'opacity-0');
        });
    </script>
</body></html>