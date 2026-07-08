<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #09090b;
        }
        .glass-overlay {
            background: rgba(9, 9, 11, 0.8);
            backdrop-filter: blur(20px);
        }
        .glass-card {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(39, 39, 42, 1);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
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
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-container": "#d97721",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "inverse-on-surface": "#303038",
                        "surface-dim": "#13131b",
                        "primary-fixed": "#e1e0ff",
                        "on-primary-fixed": "#07006c",
                        "on-tertiary-container": "#452000",
                        "on-primary": "#1000a9",
                        "outline-variant": "#464554",
                        "surface-variant": "#34343d",
                        "tertiary": "#ffb783",
                        "on-surface-variant": "#c7c4d7",
                        "on-secondary-fixed-variant": "#004395",
                        "primary-container": "#8083ff",
                        "surface-container-highest": "#34343d",
                        "surface-container": "#1f1f27",
                        "tertiary-fixed-dim": "#ffb783",
                        "secondary-fixed-dim": "#adc6ff",
                        "on-secondary-fixed": "#001a42",
                        "on-error-container": "#ffdad6",
                        "inverse-surface": "#e4e1ed",
                        "on-background": "#e4e1ed",
                        "tertiary-fixed": "#ffdcc5",
                        "error": "#ffb4ab",
                        "surface-container-high": "#292932",
                        "inverse-primary": "#494bd6",
                        "outline": "#908fa0",
                        "surface-container-low": "#1b1b23",
                        "secondary": "#adc6ff",
                        "on-tertiary-fixed": "#301400",
                        "on-tertiary": "#4f2500",
                        "on-secondary-container": "#e6ecff",
                        "background": "#13131b",
                        "primary": "#c0c1ff",
                        "on-surface": "#e4e1ed",
                        "error-container": "#93000a",
                        "surface-tint": "#c0c1ff",
                        "on-secondary": "#002e6a",
                        "surface-bright": "#393841",
                        "secondary-fixed": "#d8e2ff",
                        "surface-container-lowest": "#0d0d15",
                        "on-error": "#690005",
                        "secondary-container": "#0566d9",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-tertiary-fixed-variant": "#703700",
                        "surface": "#13131b",
                        "on-primary-container": "#0d0096"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "8px",
                        "2xl": "48px",
                        "xs": "4px",
                        "unit": "4px",
                        "gutter": "24px",
                        "container-max": "1200px",
                        "xl": "32px",
                        "md": "16px",
                        "lg": "24px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "code": ["JetBrains Mono"],
                        "body-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface min-h-screen flex items-center justify-center p-md overflow-hidden">
<!-- App Shell Backdrop Mockup -->
<div class="fixed inset-0 z-0 opacity-20 pointer-events-none">

</div>
<!-- Main Side Navigation (Suppressed on Modal, but implied background) -->
<aside class="fixed left-0 top-0 w-[240px] h-screen bg-surface/90 border-r border-outline-variant/30 backdrop-blur-xl flex flex-col py-lg px-md hidden md:flex">
<div class="font-headline-md text-headline-md font-bold text-primary mb-xl">Apex Task</div>
<nav class="space-y-sm flex-1">
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant font-medium rounded-xl hover:bg-surface-container-high/50 transition-all cursor-pointer">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-primary font-bold border-r-2 border-primary rounded-xl bg-surface-container-high/50 transition-all cursor-pointer">
<span class="material-symbols-outlined">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant font-medium rounded-xl hover:bg-surface-container-high/50 transition-all cursor-pointer">
<span class="material-symbols-outlined">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</div>
</nav>
</aside>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-gutter glass-overlay">
<!-- Create Team Modal -->
<div class="glass-card w-full max-w-[580px] rounded-2xl shadow-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in duration-300">
<!-- Modal Header -->
<div class="px-xl py-lg border-b border-outline-variant/20 flex items-center justify-between">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Create New Team</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Set up a new workspace for your squad.</p>
</div>
<button class="p-sm rounded-full hover:bg-surface-container-highest transition-colors active:scale-95">
<span class="material-symbols-outlined text-on-surface-variant">close</span>
</button>
</div>
<!-- Modal Body (Scrollable) -->
<div class="flex-1 overflow-y-auto px-xl py-lg custom-scrollbar space-y-lg">
<!-- Avatar & Basic Info -->
<div class="flex items-start gap-lg">
<div class="relative group">
<div class="w-24 h-24 rounded-2xl bg-surface-container-highest flex items-center justify-center border-2 border-dashed border-outline-variant group-hover:border-primary transition-colors cursor-pointer overflow-hidden">
<img class="w-full h-full object-cover hidden" data-alt="A professional minimalist 3D icon for a technology team avatar, centered on a deep indigo background with soft neon lighting. The style is sleek and technical, with metallic textures and a high-key focus on geometric forms." id="avatar-preview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3dZA8Vx7a9GNcohzieFNJwdJq-W2RYK5WM2P629dLiLQJKe0Jvc1Cx9N2GLt_3zWs8IJ3S09p1U9NGHWwbmXHdnRrSv9r6eX9Ir2fbybUbjzEKRgbiydu1ZY0MEmv4-yjCg3-J4vitMIrrnOdWhESOzeyg3Omg4g7FSDmSxZuNbGs7tT-RXpKBBRZZtk2-Sby75PEdrf0a4UE4IKbrz5V7itGpa2IPqnF_aZE6YBbJhamd6a_1nWjdw"/>
<span class="material-symbols-outlined text-primary text-3xl group-hover:scale-110 transition-transform">add_a_photo</span>
</div>
<input class="absolute inset-0 opacity-0 cursor-pointer" type="file"/>
<label class="block font-label-md text-label-md text-center mt-xs text-on-surface-variant">Team Avatar</label>
</div>
<div class="flex-1 space-y-md">
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Team Name</label>
<input class="w-full bg-background border border-outline-variant rounded-xl px-md py-sm font-body-md text-body-md focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline/50" placeholder="e.g. Design Operations" type="text"/>
</div>
</div>
</div>
<!-- Description -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Description</label>
<textarea class="w-full bg-background border border-outline-variant rounded-xl px-md py-sm font-body-md text-body-md focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all placeholder:text-outline/50 resize-none" placeholder="What does this team focus on?" rows="3"></textarea>
</div>
<!-- Team Owner -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Team Owner</label>
<div class="relative group">
<select class="w-full bg-background border border-outline-variant rounded-xl px-md py-sm font-body-md text-body-md focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all appearance-none cursor-pointer">
<option value="current">Current User (Alex Rivera)</option>
<option value="sarah">Sarah Jenkins</option>
<option value="mark">Mark Thompson</option>
</select>
<span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
</div>
</div>
<!-- Members Multi-select -->
<div class="space-y-xs">
<div class="flex justify-between items-center">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Invite Members</label>
<span class="font-label-md text-label-md text-primary">3 selected</span>
</div>
<div class="w-full bg-background border border-outline-variant rounded-xl p-xs space-y-xs">
<!-- Search Box -->
<div class="flex items-center px-sm gap-sm border-b border-outline-variant/10 pb-xs mb-xs">
<span class="material-symbols-outlined text-outline">search</span>
<input class="flex-1 bg-transparent border-none focus:ring-0 font-body-md text-body-md py-sm placeholder:text-outline/50" placeholder="Search by name or email..." type="text"/>
</div>
<!-- Selected Members Chips -->
<div class="flex flex-wrap gap-xs px-sm mb-sm">
<div class="flex items-center gap-xs bg-primary/10 text-primary px-sm py-1 rounded-full border border-primary/20">
<span class="font-label-md text-label-md">Sarah Jenkins</span>
<span class="material-symbols-outlined text-[14px] cursor-pointer hover:text-on-surface">close</span>
</div>
<div class="flex items-center gap-xs bg-primary/10 text-primary px-sm py-1 rounded-full border border-primary/20">
<span class="font-label-md text-label-md">Mark Thompson</span>
<span class="material-symbols-outlined text-[14px] cursor-pointer hover:text-on-surface">close</span>
</div>
<div class="flex items-center gap-xs bg-primary/10 text-primary px-sm py-1 rounded-full border border-primary/20">
<span class="font-label-md text-label-md">Leo Wu</span>
<span class="material-symbols-outlined text-[14px] cursor-pointer hover:text-on-surface">close</span>
</div>
</div>
<!-- Results List -->
<div class="max-h-[140px] overflow-y-auto custom-scrollbar">
<div class="flex items-center justify-between px-md py-sm hover:bg-surface-container-high/50 rounded-lg cursor-pointer group transition-colors">
<div class="flex items-center gap-md">
<div class="w-8 h-8 rounded-full bg-tertiary-container text-on-tertiary font-bold flex items-center justify-center text-xs">JD</div>
<div class="flex flex-col">
<span class="font-body-md text-body-md font-medium">Jane Doe</span>
<span class="font-label-md text-[10px] text-on-surface-variant">jane@apextask.io</span>
</div>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary transition-colors">add</span>
</div>
<div class="flex items-center justify-between px-md py-sm hover:bg-surface-container-high/50 rounded-lg cursor-pointer group transition-colors">
<div class="flex items-center gap-md">
<div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary font-bold flex items-center justify-center text-xs">MK</div>
<div class="flex flex-col">
<span class="font-body-md text-body-md font-medium">Michael Knight</span>
<span class="font-label-md text-[10px] text-on-surface-variant">m.knight@foundation.com</span>
</div>
</div>
<span class="material-symbols-outlined text-outline group-hover:text-primary transition-colors">add</span>
</div>
</div>
</div>
</div>
</div>
<!-- Modal Footer -->
<div class="px-xl py-lg border-t border-outline-variant/20 bg-surface-container/50 flex items-center justify-end gap-md">
<button class="px-xl py-md font-body-md text-body-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest rounded-xl transition-all active:scale-[0.98]">
                    Cancel
                </button>
<button class="px-2xl py-md font-body-md text-body-md font-bold bg-primary text-on-primary-container rounded-xl shadow-[0_0_20px_rgba(192,193,255,0.3)] hover:brightness-110 transition-all active:scale-[0.98]">
                    Create Team
                </button>
</div>
</div>
</div>
<!-- Background Interactions Script -->
<script>
        // Simple micro-interactions for inputs
        document.querySelectorAll('input, textarea, select').forEach(el => {
            el.addEventListener('focus', () => {
                el.parentElement.querySelector('label')?.classList.add('text-primary');
            });
            el.addEventListener('blur', () => {
                el.parentElement.querySelector('label')?.classList.remove('text-primary');
            });
        });

        // Close on escape
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                console.log('Modal dismissed');
                // Implementation for closing logic
            }
        });
    </script>
</body></html>