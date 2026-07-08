<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task | Delete Confirmation</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #09090b;
            color: #e4e1ed;
            margin: 0;
            overflow: hidden; /* Prevent background scroll when modal is open */
        }
        .glass {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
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
</head>
<body class="bg-background text-on-surface">
<!-- Mocked Dashboard Background (For Context) -->
<div class="fixed inset-0 flex overflow-hidden">
<!-- SideNavBar -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 dark:bg-surface/90 flex flex-col h-full py-lg px-md z-10">
<div class="mb-xl px-sm">
<span class="font-headline-md text-headline-md font-bold text-primary">Apex Task</span>
<p class="font-body-md text-body-md text-on-surface-variant opacity-70">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-unit">
<!-- Dashboard Active -->
<a class="flex items-center gap-md px-md py-sm rounded-lg transition-all duration-200 text-primary font-bold border-r-2 border-primary hover:bg-surface-container-high/50 hover:text-on-surface" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface" href="#">
<span class="material-symbols-outlined" data-icon="check_circle">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface" href="#">
<span class="material-symbols-outlined" data-icon="folder_special">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</a>
<a class="flex items-center gap-md px-md py-sm rounded-lg transition-all duration-200 text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface" href="#">
<span class="material-symbols-outlined" data-icon="groups">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</a>
</nav>
<div class="mt-auto space-y-md">
<button class="w-full bg-primary-container text-on-primary-container py-sm rounded-xl font-bold active:scale-[0.98] transition-transform">Upgrade to Pro</button>
<div class="pt-md border-t border-outline-variant/20">
<a class="flex items-center gap-md px-md py-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50" href="#">
<span class="material-symbols-outlined" data-icon="help">help</span>
<span class="font-body-md text-body-md">Help Center</span>
</a>
</div>
</div>
</aside>
<!-- Main Content (Mocked Task Grid) -->
<main class="ml-[240px] flex-1 min-h-screen bg-background">
<!-- TopAppBar -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 border-b border-outline-variant/20 backdrop-blur-md bg-surface/80 dark:bg-surface/80 flex items-center justify-between px-gutter">
<div class="flex items-center bg-surface-container-low px-md py-xs rounded-xl border border-outline-variant/10 w-full max-w-md">
<span class="material-symbols-outlined text-outline" data-icon="search">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-md w-full" placeholder="Search tasks..." type="text"/>
</div>
<div class="flex items-center gap-md">
<button class="p-sm text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="bg-primary text-on-primary px-lg py-sm rounded-xl font-bold active:opacity-80 transition-all">Create Task</button>
<div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant/30">
<img class="w-full h-full object-cover" data-alt="Close up professional portrait of a tech-focused product manager in a minimalist office setting. The person has a neutral but focused expression, wearing a high-quality dark linen shirt. The background is softly blurred with hints of high-end computer monitors and architectural details. The lighting is cold and precise, matching the dark technical minimalist aesthetic of the SaaS platform." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7Fxe5WDYb_JQ2Qm7o7b3Te8uz-QBy81mWoiMYicy7NoKV0dWzHcAGWUJr46fpYxd5okOEz-Gh-LfIJ4ZKUjvASCBdi05_XuOchM7lZvSTmyh_IfAuVSevth1ge4DiafkHSZ9Dm0qxkO1H7wutPD0XDZY6VC0KcsNzIHIrp6ppwKZmMfRy-HMSR4hag8ZqXtLA4Mc0GFZhciP9eob1zPrGbB_UFJb7Wg07miWMA8le56zfORoDy4LMIQ"/>
</div>
</div>
</header>
<!-- Dashboard Grid (Blurred Content) -->
<div class="pt-[64px] p-gutter">
<div class="grid grid-cols-12 gap-lg">
<!-- Bento Card 1 -->
<div class="col-span-8 h-64 bg-surface-container border border-outline-variant/20 rounded-xl p-lg relative overflow-hidden">
<div class="flex justify-between items-start">
<div>
<h2 class="font-headline-sm text-headline-sm mb-xs">In Progress</h2>
<p class="text-on-surface-variant text-body-md">You have 12 tasks ending soon.</p>
</div>
</div>
<div class="mt-lg space-y-md">
<div class="h-12 bg-surface-container-high rounded-lg w-full"></div>
<div class="h-12 bg-surface-container-high rounded-lg w-3/4"></div>
</div>
</div>
<!-- Bento Card 2 -->
<div class="col-span-4 h-64 bg-surface-container border border-outline-variant/20 rounded-xl p-lg">
<h2 class="font-headline-sm text-headline-sm mb-xs">Productivity</h2>
<div class="h-32 mt-md flex items-end gap-xs">
<div class="flex-1 bg-primary/20 rounded-t h-1/2"></div>
<div class="flex-1 bg-primary/40 rounded-t h-3/4"></div>
<div class="flex-1 bg-primary/60 rounded-t h-2/3"></div>
<div class="flex-1 bg-primary rounded-t h-full"></div>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-gutter bg-black/40 backdrop-blur-md transition-opacity duration-300" id="delete-modal-overlay">
<!-- Delete Confirmation Modal -->
<div class="glass w-full max-w-[400px] rounded-xl border border-outline-variant/40 shadow-[0_20px_40px_rgba(0,0,0,0.6)] overflow-hidden scale-100 transition-transform duration-300" id="modal-container">
<!-- Warning Header -->
<div class="p-lg flex flex-col items-center text-center">
<div class="w-16 h-16 rounded-full bg-error-container/20 flex items-center justify-center mb-lg border border-error/20">
<span class="material-symbols-outlined text-error text-[32px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-sm">Delete Task</h3>
<p class="font-body-md text-body-md text-on-surface-variant px-md leading-relaxed">
                    Are you sure you want to delete this task? This action cannot be undone and will permanently remove all associated data.
                </p>
</div>
<!-- Contextual Task Preview (Subtle) -->
<div class="mx-lg mb-lg p-md bg-surface-container-lowest/50 rounded-lg border border-outline-variant/10 flex items-center gap-md">
<div class="w-2 h-8 bg-error rounded-full"></div>
<div class="text-left">
<p class="font-label-md text-label-md text-error uppercase tracking-wider">High Priority</p>
<p class="font-body-md text-body-md text-on-surface font-medium">Refactor Authentication Logic</p>
</div>
</div>
<!-- Actions -->
<div class="flex items-center gap-md p-lg pt-0">
<button class="flex-1 px-lg py-sm rounded-xl border border-outline-variant/50 font-label-md text-label-md font-bold text-on-surface-variant hover:bg-surface-container-highest/50 hover:text-on-surface transition-all active:scale-95" id="cancel-btn">
                    Cancel
                </button>
<button class="flex-1 px-lg py-sm rounded-xl bg-error text-on-error font-label-md text-label-md font-bold hover:brightness-110 shadow-lg shadow-error/10 transition-all active:scale-95" id="delete-btn">
                    Delete
                </button>
</div>
</div>
</div>
<!-- Micro-interactions Script -->
<script>
        const modalOverlay = document.getElementById('delete-modal-overlay');
        const modalContainer = document.getElementById('modal-container');
        const cancelBtn = document.getElementById('cancel-btn');
        const deleteBtn = document.getElementById('delete-btn');

        const closeModal = () => {
            modalContainer.classList.add('scale-95', 'opacity-0');
            modalOverlay.classList.add('opacity-0');
            setTimeout(() => {
                // In a real app, you would remove this from DOM or hide it
                // modalOverlay.style.display = 'none';
                console.log('Modal closed');
            }, 300);
        };

        cancelBtn.addEventListener('click', closeModal);
        
        deleteBtn.addEventListener('click', () => {
            // Mechanical feedback
            deleteBtn.innerHTML = '<span class="material-symbols-outlined animate-spin" data-icon="progress_activity">progress_activity</span>';
            setTimeout(() => {
                closeModal();
            }, 800);
        });

        // Close on clicking overlay outside modal
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });
    </script>
</body></html>