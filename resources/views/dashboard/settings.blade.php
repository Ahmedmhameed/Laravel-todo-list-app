<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Settings | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .glass-card {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }
        .sidebar-blur {
            background: rgba(9, 9, 11, 0.9);
            backdrop-filter: blur(12px);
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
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
</head>
<body class="bg-background text-on-background font-body-md selection:bg-primary/30 selection:text-primary overflow-hidden">
<!-- Sidebar Navigation Shell -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 flex flex-col py-lg px-md z-50">
<div class="flex items-center gap-sm mb-xl px-sm">
<div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary leading-none">Apex Task</h1>
<p class="text-[10px] text-on-surface-variant uppercase tracking-widest font-bold mt-1">Premium SaaS</p>
</div>
</div>
<nav class="flex-1 space-y-xs">
<!-- Navigation Items Mapping -->
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface group" href="#">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface group" href="#">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface group" href="#">
<span class="material-symbols-outlined text-[20px]">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface group" href="#">
<span class="material-symbols-outlined text-[20px]">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface group" href="#">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface group" href="#">
<span class="material-symbols-outlined text-[20px]">bar_chart</span>
<span class="font-body-md text-body-md">Reports</span>
</a>
<!-- Active State: Settings -->
<a class="flex items-center gap-md px-md py-sm rounded-xl transition-all duration-200 text-primary font-bold border-r-2 border-primary bg-surface-container-high/50 group" href="#">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
</nav>
<div class="mt-auto space-y-md pt-lg border-t border-outline-variant/20">
<a class="flex items-center gap-md px-md py-sm rounded-xl text-on-surface-variant font-medium hover:bg-surface-container-high/50 transition-all" href="#">
<span class="material-symbols-outlined text-[20px]">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
<div class="bg-primary-container/20 rounded-2xl p-md border border-primary/20">
<p class="text-primary font-bold text-label-md mb-xs">Pro Plan Active</p>
<p class="text-on-surface-variant text-[11px] mb-md leading-relaxed">Unlock advanced collaboration and unlimited storage.</p>
<button class="w-full py-sm bg-primary text-on-primary rounded-lg font-bold text-label-md active:scale-95 transition-transform">Upgrade to Pro</button>
</div>
</div>
</aside>
<!-- Top App Bar -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 flex items-center justify-between px-gutter border-b border-outline-variant/20 bg-surface/80 backdrop-blur-md">
<div class="flex items-center bg-surface-container rounded-xl px-md py-xs border border-outline-variant/30 w-[400px]">
<span class="material-symbols-outlined text-outline text-[20px]">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-md text-on-surface w-full ml-sm placeholder:text-outline" placeholder="Search settings..." type="text"/>
<span class="text-[10px] bg-surface-container-high text-outline px-sm py-[2px] rounded border border-outline-variant/50 font-code">⌘K</span>
</div>
<div class="flex items-center gap-md">
<button class="p-sm rounded-xl text-on-surface-variant hover:bg-surface-container-highest/50 transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<div class="w-8 h-8 rounded-full bg-surface-container-high border border-outline-variant/50 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A sophisticated headshot of a young professional in a dark studio setting. The lighting is dramatic and cinematic, with a soft cool blue rim light highlighting the silhouette. The style is sharp and corporate but with a modern, high-tech aesthetic, perfectly suited for a premium SaaS application user profile." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiAr36768-rPbMlZ29m_sytcYC1r6Bkllj-Ojelji85hb3urRt8592HKPJMzHT1MsIAeOQQOf6ZVmTtQoqMzMx0Z1BG7FT-XITAAXtBhdbyQnkavCyj22usNdD5usSyY2EOsYNK67R4GvSwtNodIY5-VjZ4zozsKYK1OWGhY6Cxnt-OOPyTDtNmh-kdWa76xkR7biSluCIGfbVreerfEjiBWPAHzO7iBVi9CQfJH4jOuWjjjQwgtQeZg"/>
</div>
<button class="px-md py-sm bg-primary text-on-primary rounded-xl font-bold text-label-md hover:bg-primary/90 transition-colors">
                Create Task
            </button>
</div>
</header>
<!-- Main Content Area -->
<main class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-y-auto custom-scrollbar p-gutter bg-surface-container-lowest">
<div class="max-w-[1000px] mx-auto">
<!-- Page Title & Description -->
<div class="mb-xl">
<h2 class="font-headline-lg text-headline-lg text-on-surface">Settings</h2>
<p class="text-on-surface-variant text-body-lg mt-xs">Manage your account preferences, security settings, and interface customization.</p>
</div>
<!-- Settings Navigation Tabs -->
<div class="flex gap-lg border-b border-outline-variant/20 mb-xl">
<button class="px-sm py-md border-b-2 border-primary text-primary font-bold text-body-md">Profile</button>
<button class="px-sm py-md border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Account</button>
<button class="px-sm py-md border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Security</button>
<button class="px-sm py-md border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Notifications</button>
<button class="px-sm py-md border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium text-body-md transition-colors">Appearance</button>
</div>
<!-- Bento Layout Settings Content -->
<div class="grid grid-cols-12 gap-lg">
<!-- Profile Card -->
<div class="col-span-12 lg:col-span-8 space-y-lg">
<section class="glass-card rounded-2xl p-xl">
<h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
<span class="material-symbols-outlined text-primary">person</span>
                            Personal Information
                        </h3>
<div class="grid grid-cols-2 gap-xl">
<div class="space-y-sm">
<label class="text-label-md text-on-surface-variant block">First Name</label>
<input class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all" type="text" value="Alexander"/>
</div>
<div class="space-y-sm">
<label class="text-label-md text-on-surface-variant block">Last Name</label>
<input class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all" type="text" value="Vance"/>
</div>
<div class="col-span-2 space-y-sm">
<label class="text-label-md text-on-surface-variant block">Email Address</label>
<input class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all" type="email" value="alexander.vance@apex.com"/>
</div>
<div class="col-span-2 space-y-sm">
<label class="text-label-md text-on-surface-variant block">Bio</label>
<textarea class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all resize-none" rows="3">Product Designer focusing on productivity tools and high-performance interfaces.</textarea>
</div>
</div>
<div class="mt-xl flex justify-end">
<button class="px-xl py-sm bg-primary text-on-primary rounded-xl font-bold hover:shadow-[0_0_20px_rgba(192,193,255,0.3)] transition-all">Save Changes</button>
</div>
</section>
<!-- Preferences Section -->
<section class="glass-card rounded-2xl p-xl">
<h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
<span class="material-symbols-outlined text-primary">tune</span>
                            App Preferences
                        </h3>
<div class="space-y-md">
<div class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
<div>
<p class="font-bold text-body-lg">Compact View</p>
<p class="text-on-surface-variant text-body-md">Display more tasks on the dashboard with reduced padding.</p>
</div>
<div class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-secondary-container transition-colors duration-200 focus:outline-none ring-2 ring-transparent ring-offset-2">
<span class="translate-x-5 pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
</div>
</div>
<div class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
<div>
<p class="font-bold text-body-lg">Automatic Dark Mode</p>
<p class="text-on-surface-variant text-body-md">Sync the theme with your system preferences.</p>
</div>
<div class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-outline-variant transition-colors duration-200 focus:outline-none">
<span class="translate-x-0 pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
</div>
</div>
<div class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
<div>
<p class="font-bold text-body-lg">Desktop Notifications</p>
<p class="text-on-surface-variant text-body-md">Get instant alerts when a task is assigned to you.</p>
</div>
<div class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-secondary-container transition-colors duration-200">
<span class="translate-x-5 pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
</div>
</div>
</div>
</section>
</div>
<!-- Profile Sidebar Content -->
<div class="col-span-12 lg:col-span-4 space-y-lg">
<!-- Avatar Upload -->
<section class="glass-card rounded-2xl p-xl flex flex-col items-center text-center">
<div class="relative group">
<div class="w-32 h-32 rounded-3xl overflow-hidden border-2 border-primary/30 group-hover:border-primary transition-all">
<img class="w-full h-full object-cover" data-alt="Close up portrait of a modern professional, centered in the frame. The background is a soft-focus minimalist office with subtle glowing geometric light panels. The lighting is sophisticated, casting soft shadows that emphasize high-end digital luxury. The style is hyper-realistic with a clean, dark mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZVnoFoL9ZyweN_JNEeNFZr7K5NEXz8On3TwfR-ODPysvjezrTBnRTRosNJnIGf9-ERR2hvw54hye6GV9SBwIFdg2IVrTyXUxROmSeqTP5iMl6OsCjHPJw-mmHn_dSlkfyEXu871pS0eA7x8okNjfzshPFIiMqIEQlScOu1LK-0WD3e2vTgf2AT5g_NFSKLVQijJVGO7HUsLEmC51Iz6uj2oNKGeqobDM0K_Xpcub1GlKX6UFDQ2-v8A"/>
</div>
<button class="absolute -bottom-2 -right-2 w-10 h-10 bg-primary text-on-primary rounded-xl flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[18px]">photo_camera</span>
</button>
</div>
<h4 class="mt-lg font-headline-sm text-headline-sm">Alexander Vance</h4>
<p class="text-on-surface-variant text-body-md">Joined January 2024</p>
<div class="mt-lg w-full flex gap-sm">
<button class="flex-1 py-sm bg-surface-container-high rounded-xl text-label-md font-bold hover:bg-surface-container-highest transition-all border border-outline-variant/30">Edit Image</button>
</div>
</section>
<!-- Security Overview -->
<section class="glass-card rounded-2xl p-xl">
<h3 class="font-headline-sm text-headline-sm mb-lg">Security Status</h3>
<div class="space-y-md">
<div class="flex items-center gap-md">
<div class="w-10 h-10 rounded-full bg-secondary-container/20 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">verified_user</span>
</div>
<div class="flex-1">
<p class="font-bold text-body-md">2FA Enabled</p>
<p class="text-on-surface-variant text-[12px]">Your account is protected</p>
</div>
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
</div>
<div class="flex items-center gap-md">
<div class="w-10 h-10 rounded-full bg-tertiary-container/20 flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-[20px]">history</span>
</div>
<div class="flex-1">
<p class="font-bold text-body-md">Last Login</p>
<p class="text-on-surface-variant text-[12px]">2 hours ago • San Francisco</p>
</div>
</div>
</div>
<button class="w-full mt-xl py-sm border border-outline-variant/30 rounded-xl text-label-md font-bold text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all">Manage Devices</button>
</section>
<!-- Danger Zone -->
<section class="p-xl rounded-2xl border border-error/20 bg-error-container/5">
<h3 class="text-error font-bold text-body-lg mb-sm">Danger Zone</h3>
<p class="text-on-surface-variant text-body-md mb-md">Permanently delete your account and all associated data.</p>
<button class="text-error font-bold text-label-md hover:underline">Delete Account</button>
</section>
</div>
</div>
</div>
</main>
<!-- Command Palette Backdrop (Hidden by default) -->
<div class="fixed inset-0 bg-black/60 backdrop-blur-md z-[100] hidden items-start justify-center pt-[15vh]" id="command-palette">
<div class="w-full max-w-[600px] glass-card rounded-2xl overflow-hidden shadow-2xl">
<div class="p-lg border-b border-outline-variant/30 flex items-center gap-md">
<span class="material-symbols-outlined text-primary">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-lg w-full text-on-surface placeholder:text-outline-variant" placeholder="Type a command or search..." type="text"/>
</div>
<div class="p-sm max-h-[400px] overflow-y-auto">
<div class="px-md py-sm text-[10px] uppercase tracking-widest text-outline-variant font-bold">Suggested</div>
<button class="w-full flex items-center justify-between px-md py-sm hover:bg-surface-container rounded-xl transition-all group">
<div class="flex items-center gap-md">
<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">person_add</span>
<span class="text-body-md">Invite team members</span>
</div>
<span class="text-[10px] text-outline font-code">⌘I</span>
</button>
<button class="w-full flex items-center justify-between px-md py-sm hover:bg-surface-container rounded-xl transition-all group">
<div class="flex items-center gap-md">
<span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">rocket_launch</span>
<span class="text-body-md">Open project explorer</span>
</div>
<span class="text-[10px] text-outline font-code">⌘P</span>
</button>
</div>
<div class="p-md bg-surface-container-low/50 flex justify-between items-center border-t border-outline-variant/30">
<div class="flex gap-md">
<div class="flex items-center gap-xs text-[11px] text-outline"><span class="bg-surface-container-high px-xs rounded">↵</span> to select</div>
<div class="flex items-center gap-xs text-[11px] text-outline"><span class="bg-surface-container-high px-xs rounded">↑↓</span> to navigate</div>
</div>
<div class="text-[11px] text-outline"><span class="bg-surface-container-high px-xs rounded">esc</span> to close</div>
</div>
</div>
</div>
<script>
        // Micro-interactions and Command Palette logic
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                const palette = document.getElementById('command-palette');
                palette.classList.toggle('hidden');
                palette.classList.toggle('flex');
            }
            if (e.key === 'Escape') {
                const palette = document.getElementById('command-palette');
                palette.classList.add('hidden');
                palette.classList.remove('flex');
            }
        });

        // Close palette on backdrop click
        document.getElementById('command-palette').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                e.currentTarget.classList.add('hidden');
                e.currentTarget.classList.remove('flex');
            }
        });

        // Toggle switches logic
        const toggles = document.querySelectorAll('.relative.inline-flex.h-6.w-11');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const dot = this.querySelector('span');
                const isOff = dot.classList.contains('translate-x-0');
                
                if(isOff) {
                    dot.classList.remove('translate-x-0');
                    dot.classList.add('translate-x-5');
                    this.classList.remove('bg-outline-variant');
                    this.classList.add('bg-secondary-container');
                } else {
                    dot.classList.add('translate-x-0');
                    dot.classList.remove('translate-x-5');
                    this.classList.add('bg-outline-variant');
                    this.classList.remove('bg-secondary-container');
                }
            });
        });
    </script>
</body>
</html>