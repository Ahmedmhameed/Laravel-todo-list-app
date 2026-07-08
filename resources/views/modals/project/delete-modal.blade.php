<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task - Project Deletion</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;family=JetBrains+Mono:wght@400&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind Config Verbatim -->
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        /* Custom scrollbar for technical look */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0d0d15; }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #34343d; }
    </style>
</head>
<body class="bg-background selection:bg-primary/30">
<!-- Sidebar (As per JSON Anchor) -->
<aside class="fixed left-0 top-0 h-full w-[240px] z-50 bg-surface-container-low/90 backdrop-blur-xl border-r border-outline-variant/20 shadow-2xl flex flex-col h-full py-md px-sm">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary">Apex Task</h1>
<p class="font-label-md text-label-md text-on-surface-variant tracking-wider uppercase opacity-60">Technical Elegance</p>
</div>
<nav class="flex-1 space-y-1">
<!-- Dashboard -->
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</a>
<!-- My Tasks -->
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="checklist">checklist</span>
<span class="font-body-md text-body-md">My Tasks</span>
</a>
<!-- Projects (ACTIVE) -->
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-primary bg-primary-container/10 border-r-2 border-primary transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="folder_shared" style="font-variation-settings: 'FILL' 1;">folder_shared</span>
<span class="font-body-md text-body-md font-semibold">Projects</span>
</a>
<!-- Team -->
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-body-md text-body-md">Team</span>
</a>
<!-- Analytics -->
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="monitoring">monitoring</span>
<span class="font-body-md text-body-md">Analytics</span>
</a>
</nav>
<div class="mt-auto pt-lg space-y-1">
<button class="w-full mb-md py-sm px-md bg-primary text-on-primary font-label-md text-label-md font-bold rounded-lg hover:brightness-110 active:scale-95 transition-all">
                New Task
            </button>
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-body-md text-body-md">Settings</span>
</a>
<a class="flex items-center gap-sm px-md py-sm rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
<span class="font-body-md text-body-md">Help</span>
</a>
</div>
</aside>
<!-- Top Navigation (As per JSON Anchor) -->
<header class="fixed top-0 right-0 w-[calc(100%-240px)] z-40 h-16 bg-surface/80 backdrop-blur-md border-b border-outline-variant/20 flex justify-between items-center px-gutter">
<div class="flex items-center gap-md w-1/2">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-outline text-[20px]" data-icon="search">search</span>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-xs pl-xl pr-md font-body-md text-body-md focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="Search projects..." type="text"/>
</div>
</div>
<div class="flex items-center gap-lg">
<div class="flex items-center gap-md">
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors duration-200" data-icon="notifications">notifications</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors duration-200" data-icon="search">search</button>
</div>
<div class="flex items-center gap-sm pl-md border-l border-outline-variant/20">
<button class="bg-primary-container text-on-primary-container px-md py-sm rounded-lg font-label-md text-label-md font-bold hover:opacity-90 transition-opacity">Create</button>
<div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant/40">
<img class="w-full h-full object-cover" data-alt="A high-resolution, professional profile headshot of a software engineer in a dark, moody studio setting. The lighting is dramatic and cinematic, with a soft cool-toned key light highlighting the subject against a blurred technological background of dark server racks. The aesthetic is clean, modern, and perfectly aligned with a high-performance developer tools interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFWzJBMxED_yRW8LzM5GBsiKT83TEYtqOZ0a_tBQgIS86HtFgIn0YlY9WmnxB3WrnF8KWFDhm6Cj1jLMc904YoeCNcYrLo1gmVjPY9Pcj2PiZDUx-FMLUqK9VfRFMoxunDzztgaQp7L1UBi7UnZI2ZEWtUPazXA2gYmUudRb2binZwPIol_mB-WnIg3fqzcMWnhBuDbB_uevIGefFV22e936j8_elSJPFQI9LMc9y3-OglLcHS7AOyBg"/>
</div>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-[240px] pt-16 min-h-screen p-gutter bg-background">
<!-- Dashboard Header -->
<div class="flex justify-between items-end mb-xl">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Active Projects</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Manage and monitor your ongoing technical initiatives.</p>
</div>
<div class="flex gap-sm">
<button class="px-md py-sm border border-outline-variant/30 rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-colors">Grid View</button>
<button class="px-md py-sm border border-outline-variant/30 rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-colors">List View</button>
</div>
</div>
<!-- Projects Grid (Bento Style) -->
<div class="grid grid-cols-12 gap-lg">
<!-- Project Card 1: Cloud Nexus Alpha -->
<div class="col-span-12 md:col-span-8 lg:col-span-6 bg-surface-container border border-outline-variant/20 rounded-xl p-lg group hover:border-primary/40 transition-all">
<div class="flex justify-between items-start mb-md">
<div class="flex items-center gap-md">
<div class="w-12 h-12 rounded-lg bg-primary-container/20 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[32px]" data-icon="cloud">cloud</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Cloud Nexus Alpha</h3>
<p class="font-label-md text-label-md text-on-surface-variant">Last updated 2h ago</p>
</div>
</div>
<span class="px-sm py-xs bg-error-container/30 text-error text-[10px] font-bold uppercase rounded-full border border-error/20">Critical Path</span>
</div>
<div class="mb-lg">
<div class="flex justify-between mb-xs">
<span class="font-label-md text-label-md text-on-surface-variant">Progress</span>
<span class="font-label-md text-label-md text-primary">64%</span>
</div>
<div class="w-full h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-primary w-[64%]"></div>
</div>
</div>
<div class="flex justify-between items-center">
<div class="flex -space-x-2">
<div class="w-8 h-8 rounded-full border-2 border-surface-container bg-surface-bright overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Close-up portrait of a diverse female team lead in a tech office. Soft cinematic lighting with blue and purple highlights, matching the dark mode interface of the application." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlobQsi6qmfLRDDHANuW4DFdwQv34Wi7agth8WPgWcJycxEp2Osq0htYYfMM5OdvcMrfSVzkINTS4kRUCXkpik__2rZYWXM4qzWzoZz90KcVd7x8vINDr2yX8htETASgEzZDP_afaksFXLfCAfDJnr34NF4f7MFvpfqsu9olnxp-8gcQRKvrVDSq-aGfS6zKUJH-o7RkPgEgT4zhzm47JAXXZNpbgumuih1G7ZH6rBJr994IiazWpwjQ"/>
</div>
<div class="w-8 h-8 rounded-full border-2 border-surface-container bg-surface-bright overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Portrait of a young male developer wearing glasses and a dark hoodie, looking focused. High-end photography with a shallow depth of field and professional studio lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwi-To2IR7M24k-oZY5tOYOcWEFRjAlG6YLnBZdYn2BvUq9FzwYqPpHMQfsKWkGuEuyVFV9NbgDRyDO5vfPeYlKFfdCTbjBOHZ4HnIGuQH2nnuzSkNokMuWyA7zWFpd_dbuGyxR4h57jHuOBr7F_I15yuQcxpreud3N5Z7cJ7m-1t9pPRN9S4T07boRL9Daykz0O33C69wTGLIDjhSonofcrYsgoihpaov-tWSsZfwXmmD6n-EwJYFAw"/>
</div>
<div class="w-8 h-8 rounded-full border-2 border-surface-container bg-surface-bright flex items-center justify-center font-label-md text-[10px] text-on-surface-variant">+3</div>
</div>
<div class="flex gap-sm">
<button class="material-symbols-outlined p-sm hover:text-primary transition-colors" data-icon="edit">edit</button>
<button class="material-symbols-outlined p-sm text-error/60 hover:text-error transition-colors" data-icon="delete">delete</button>
</div>
</div>
</div>
<!-- Project Card 2: Quantum Ledger -->
<div class="col-span-12 md:col-span-4 lg:col-span-3 bg-surface-container border border-outline-variant/20 rounded-xl p-lg flex flex-col">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center text-secondary mb-md">
<span class="material-symbols-outlined" data-icon="database">database</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Quantum Ledger</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg flex-1">Decentralized asset tracking for the internal finance team.</p>
<div class="flex items-center justify-between mt-auto">
<span class="font-label-md text-label-md text-secondary">In Review</span>
<span class="material-symbols-outlined text-outline" data-icon="more_vert">more_vert</span>
</div>
</div>
<!-- Project Card 3: Neural Link UI -->
<div class="col-span-12 md:col-span-4 lg:col-span-3 bg-surface-container border border-outline-variant/20 rounded-xl p-lg flex flex-col">
<div class="w-10 h-10 rounded-lg bg-tertiary-container/20 flex items-center justify-center text-tertiary mb-md">
<span class="material-symbols-outlined" data-icon="psychology">psychology</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Neural Link UI</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg flex-1">Brain-computer interface design system and component library.</p>
<div class="flex items-center justify-between mt-auto">
<span class="font-label-md text-label-md text-tertiary">Drafting</span>
<span class="material-symbols-outlined text-outline" data-icon="more_vert">more_vert</span>
</div>
</div>
</div>
</main>
<!-- CONFIRMATION MODAL OVERLAY -->
<!-- The presence of this section fulfills the 'Delete Project' prompt requirement -->
<div class="fixed inset-0 z-[100] flex items-center justify-center px-gutter" id="delete-modal">
<!-- Backdrop Blur Layer -->
<div class="absolute inset-0 bg-surface-container-lowest/60 backdrop-blur-md transition-opacity"></div>
<!-- Modal Container (Glassmorphism & Tonal Layering) -->
<div class="relative w-full max-w-md bg-surface-container-high border border-outline-variant/30 rounded-xl shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in duration-300">
<!-- Alert Decoration (Top Accent) -->
<div class="h-1 bg-gradient-to-r from-error to-error-container"></div>
<div class="p-lg">
<!-- Icon & Title -->
<div class="flex items-center gap-md mb-md">
<div class="w-12 h-12 rounded-full bg-error-container/20 flex items-center justify-center text-error border border-error/10">
<span class="material-symbols-outlined text-[28px]" data-icon="warning" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface">Delete Project?</h2>
</div>
<!-- Warning Text -->
<div class="space-y-md mb-xl">
<p class="font-body-lg text-body-lg text-on-surface leading-relaxed">
                        Are you sure you want to delete <span class="font-bold text-primary">"Cloud Nexus Alpha"</span>?
                    </p>
<p class="font-body-md text-body-md text-on-surface-variant/80 border-l-2 border-outline-variant/40 pl-md">
                        This action will <span class="text-error font-medium">permanently remove</span> all associated tasks, files, and activity logs. This cannot be undone.
                    </p>
</div>
<!-- Footer Buttons -->
<div class="flex flex-col sm:flex-row gap-sm justify-end">
<button class="px-lg py-sm border border-outline-variant/30 rounded-lg font-label-md text-label-md font-bold text-on-surface-variant hover:bg-surface-container-highest hover:text-on-surface transition-all active:scale-95 duration-100 ease-in-out" onclick="toggleModal()">
                        Cancel
                    </button>
<button class="px-lg py-sm bg-error text-on-error font-label-md text-label-md font-bold rounded-lg shadow-lg shadow-error/10 hover:brightness-110 active:scale-95 transition-all duration-100 ease-in-out flex items-center justify-center gap-xs">
<span class="material-symbols-outlined text-[18px]" data-icon="delete_forever">delete_forever</span>
                        Delete Project
                    </button>
</div>
</div>
<!-- Technical Detail (Subtle background pattern) -->
<div class="absolute top-0 right-0 p-sm opacity-[0.03] pointer-events-none select-none">
<span class="font-code text-[80px]" data-icon="terminal">terminal</span>
</div>
</div>
</div>
<!-- Micro-interaction Script -->
<script>
        function toggleModal() {
            const modal = document.getElementById('delete-modal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('delete-modal');
                if (modal.classList.contains('flex')) toggleModal();
            }
        });
    </script>
</body></html>