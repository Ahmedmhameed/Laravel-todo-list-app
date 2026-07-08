<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Remove Member Confirmation | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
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
            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500" }],
            "headline-sm": ["18px", { "lineHeight": "28px", "fontWeight": "600" }],
            "code": ["13px", { "lineHeight": "20px", "fontWeight": "400" }],
            "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
            "display-lg": ["48px", { "lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
            "headline-lg": ["30px", { "lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600" }]
          }
        },
      },
    }
  </script>
<style>
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .glass-effect {
      background: rgba(24, 24, 27, 0.8);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }
    .modal-enter {
      animation: modalEnter 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes modalEnter {
      from { opacity: 0; transform: scale(0.95) translateY(10px); }
      to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .backdrop-blur-overlay {
      background: rgba(9, 9, 11, 0.4);
      backdrop-filter: blur(8px);
    }
  </style>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-primary/30">
<!-- Main Layout Shell -->
<div class="flex min-h-screen">
<!-- SideNavBar (Shared Component) -->
<aside class="w-[240px] h-screen fixed left-0 top-0 border-r border-outline-variant/30 backdrop-blur-xl bg-surface/90 dark:bg-surface/90 flex flex-col py-lg px-md z-50">
<div class="mb-xl px-sm">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Apex Task</h1>
<p class="text-on-surface-variant font-label-md text-label-md">Premium SaaS</p>
</div>
<nav class="flex-1 space-y-1">
<div class="flex items-center gap-md p-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 cursor-pointer">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Dashboard</span>
</div>
<div class="flex items-center gap-md p-sm rounded-lg text-primary font-bold border-r-2 border-primary bg-surface-container-high/50 transition-all duration-200 cursor-pointer">
<span class="material-symbols-outlined">groups</span>
<span class="font-body-md text-body-md">Teams</span>
</div>
<div class="flex items-center gap-md p-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 cursor-pointer">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-body-md text-body-md">Tasks</span>
</div>
<div class="flex items-center gap-md p-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 cursor-pointer">
<span class="material-symbols-outlined">folder_special</span>
<span class="font-body-md text-body-md">Projects</span>
</div>
<div class="flex items-center gap-md p-sm rounded-lg text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 cursor-pointer">
<span class="material-symbols-outlined">calendar_month</span>
<span class="font-body-md text-body-md">Calendar</span>
</div>
</nav>
<div class="mt-auto border-t border-outline-variant/20 pt-md">
<button class="w-full flex items-center justify-center gap-sm bg-primary text-on-primary font-bold py-md px-lg rounded-xl active:scale-[0.98] transition-transform">
          Upgrade to Pro
        </button>
</div>
</aside>
<!-- Content Canvas -->
<main class="flex-1 ml-[240px]">
<!-- TopAppBar (Shared Component) -->
<header class="h-[64px] fixed top-0 right-0 left-[240px] z-40 border-b border-outline-variant/20 backdrop-blur-md bg-surface/80 dark:bg-surface/80 flex items-center justify-between px-gutter">
<div class="flex items-center gap-lg w-1/2">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl py-sm pl-[44px] pr-md text-on-surface focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="Search tasks, teams, projects..." type="text"/>
</div>
</div>
<div class="flex items-center gap-md">
<button class="p-sm text-on-surface-variant hover:bg-surface-container-highest/50 rounded-xl transition-colors active:opacity-80">
<span class="material-symbols-outlined">notifications</span>
</button>
<div class="h-8 w-8 rounded-full overflow-hidden border border-outline-variant/30">
<img class="h-full w-full object-cover" data-alt="A professional high-resolution headshot of a diverse team lead with a friendly expression. The person is in a modern office with glass partitions and soft bokeh background. The lighting is crisp and cool-toned, aligning with the Apex Task brand aesthetic of technical elegance and productivity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC9wjp6JuWlHoZd3viUWWBga-FlvRbA-45011X4UOaJU5bOgc0Uo1pezKkQ07twnj7p1k529WyBjQm7tAEMg9piyGnsafoxACZWZRXRJwcJyZarnIZ3fWqiJRLBZ5J-UhEaLRF0SgcwmHi0L53r7wBYAoLTXzLu5Dg80RuU8v9Eoky26b7is9Tj1lwkjqprKisLeSIk-oa64Pj1pqcAXPLKFtee0cVRNXk24EsHR5it9chqL9ookPlCmg"/>
</div>
<button class="bg-primary-container text-on-primary-container px-lg py-sm rounded-xl font-bold font-body-md active:opacity-80 transition-colors">
            Create Task
          </button>
</div>
</header>
<!-- Page Content: Team Management View -->
<div class="pt-[88px] px-gutter pb-xl">
<div class="max-w-6xl mx-auto">
<div class="flex items-center justify-between mb-xl">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Design Engineering Team</h2>
<p class="text-on-surface-variant">Manage your team members and their access levels.</p>
</div>
<button class="flex items-center gap-sm bg-surface-container-high border border-outline-variant/30 px-lg py-sm rounded-xl hover:bg-surface-container-highest transition-colors">
<span class="material-symbols-outlined">person_add</span>
              Invite Member
            </button>
</div>
<!-- Members Grid (Bento Pattern) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
<!-- Member Card: Sarah Chen -->
<div class="bg-surface-container rounded-xl p-lg border border-outline-variant/20 hover:border-primary/50 transition-all duration-300 group">
<div class="flex items-start justify-between">
<div class="flex gap-md">
<div class="w-12 h-12 rounded-xl overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A close-up portrait of Sarah Chen, a professional software engineer with a focused expression. She is wearing modern dark-framed glasses and a minimalist charcoal sweater. The background is a blurred high-tech workspace with soft blue and indigo ambient lights reflecting off glass surfaces, creating a sophisticated technical atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDREFcHClctk6YKgmpoe_V4tDnMIrteA0a9H-5mgFDvY_SAUDlRIh5A7HrGWlpdNKUCSnUdp8nGUP7fH_Dd8pEvUeM0uTfqP_DlBN0wDeYXJ8RHf8Np1nNHa482chK4gSeMb8JnnQ0wlnh8Q6cnxTWqr4tz7D-Q9Bvvq1_YDjQb_9Mk6qzP43vYN6G0TqBmib2legIs2vMwkLbfT1cM9um0ju75XkbQbEpPQ0QN3Dz7YRae9yvtMlIzQg"/>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sarah Chen</h3>
<p class="text-on-surface-variant font-label-md text-label-md">Senior Frontend Architect</p>
</div>
</div>
<div class="bg-tertiary-container/20 text-tertiary px-sm py-[2px] rounded-full text-label-md font-label-md">Admin</div>
</div>
<div class="mt-xl flex items-center justify-between border-t border-outline-variant/10 pt-md">
<span class="text-on-surface-variant font-body-md text-body-md">Added Dec 2023</span>
<button class="text-error opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-xs font-label-md hover:underline" onclick="document.getElementById('remove-modal').classList.remove('hidden')">
<span class="material-symbols-outlined text-[18px]">person_remove</span>
                  Remove
                </button>
</div>
</div>
<!-- Member Card: Marcus Wright -->
<div class="bg-surface-container rounded-xl p-lg border border-outline-variant/20 hover:border-primary/50 transition-all duration-300 group">
<div class="flex items-start justify-between">
<div class="flex gap-md">
<div class="w-12 h-12 rounded-xl overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A portrait of Marcus Wright, a product manager with a creative and strategic look. He has a short beard and is wearing a dark navy utility jacket. The setting is a minimalist design studio with architectural blueprints and dark grey walls. Soft, focused lighting highlights his face, maintaining a moody, professional dark-mode aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuArz9EPB-h8zfDcdyJEBOVc3IAUHuakek0Ky_3O1jezpS2LufjC5rDoM9RwLXb-Fg4wL8lB6jk9muqcoQP8fYqnnE6dvIrs9z_kqdKl0Ve7OCCfeQzAHtfpV8mE5snfRY9EyoIZ52WB2a_lFxUFp4zPjnnVU2Yx2-_VdMcTlhwvVkpPzYfN6RezuRWYptlYuq5I4oreSELJ5VWo8izk_D5-uOEQdkQnOLCLYia9h4RgMpFu5KCqqmOAWg"/>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Marcus Wright</h3>
<p class="text-on-surface-variant font-label-md text-label-md">Lead Product Designer</p>
</div>
</div>
<div class="bg-secondary-container/20 text-secondary px-sm py-[2px] rounded-full text-label-md font-label-md">Member</div>
</div>
<div class="mt-xl flex items-center justify-between border-t border-outline-variant/10 pt-md">
<span class="text-on-surface-variant font-body-md text-body-md">Added Jan 2024</span>
<button class="text-error opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-xs font-label-md hover:underline">
<span class="material-symbols-outlined text-[18px]">person_remove</span>
                  Remove
                </button>
</div>
</div>
<!-- Member Card: Elena Rodriguez -->
<div class="bg-surface-container rounded-xl p-lg border border-outline-variant/20 hover:border-primary/50 transition-all duration-300 group">
<div class="flex items-start justify-between">
<div class="flex gap-md">
<div class="w-12 h-12 rounded-xl overflow-hidden">
<img class="w-full h-full object-cover" data-alt="A sharp, professional headshot of Elena Rodriguez, a backend engineer. She is looking confidently at the camera, styled with a modern dark blazer. The background features glowing vertical data stream light patterns in a deep indigo and dark violet palette, echoing a high-performance cloud infrastructure environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCC2bhpcNNCN8C8okxqi7ND7womev5srUo3P78k8E6genk7EKHaytsdnvSrFG8L5XpL_n1mdzPVsfBX-SK96BJdNwOt9NCkgJ16g2DFQ_snsBQxmY7VFM8KnfXR49Ay7QNX1-uTO26BodIW4oB58BDQIrexTIZhgigcLeWeEbkTPxIa1hX07KRbU3r64RVN10E8MjIEmuhZXNQV69hRljDXY-lAovReEAaPGuWooAcU_AAAitM9J4_9aQ"/>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Elena Rodriguez</h3>
<p class="text-on-surface-variant font-label-md text-label-md">Full Stack Developer</p>
</div>
</div>
<div class="bg-secondary-container/20 text-secondary px-sm py-[2px] rounded-full text-label-md font-label-md">Member</div>
</div>
<div class="mt-xl flex items-center justify-between border-t border-outline-variant/10 pt-md">
<span class="text-on-surface-variant font-body-md text-body-md">Added Mar 2024</span>
<button class="text-error opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-xs font-label-md hover:underline">
<span class="material-symbols-outlined text-[18px]">person_remove</span>
                  Remove
                </button>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Remove Member Confirmation Modal -->
<div class="fixed inset-0 z-[100] flex items-center justify-center p-md backdrop-blur-overlay" id="remove-modal">
<!-- Modal Backdrop Clickable to close (demo) -->
<div class="absolute inset-0 cursor-default" onclick="document.getElementById('remove-modal').classList.add('hidden')"></div>
<!-- Modal Container -->
<div class="glass-effect w-full max-w-md rounded-[24px] border border-outline-variant/40 shadow-[0_20px_40px_rgba(0,0,0,0.6)] modal-enter relative overflow-hidden">
<!-- Destructive Header Pattern -->
<div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-error/50 to-transparent"></div>
<div class="p-xl">
<div class="flex items-center justify-center mb-xl">
<div class="w-16 h-16 bg-error-container/20 text-error rounded-2xl flex items-center justify-center border border-error/20 ring-4 ring-error/5">
<span class="material-symbols-outlined text-[32px]">person_remove</span>
</div>
</div>
<div class="text-center space-y-md">
<h2 class="font-headline-md text-headline-md text-on-surface">Remove member from team?</h2>
<p class="text-on-surface-variant font-body-lg text-body-lg">
            Are you sure you want to remove <span class="text-on-surface font-semibold">Sarah Chen</span>? This action will immediately revoke their access to all projects, tasks, and team resources.
          </p>
</div>
<div class="mt-2xl flex flex-col sm:flex-row gap-md">
<button class="flex-1 order-2 sm:order-1 px-xl py-md rounded-xl border border-outline-variant/30 text-on-surface font-semibold hover:bg-surface-container-highest transition-colors active:scale-[0.98]" onclick="document.getElementById('remove-modal').classList.add('hidden')">
            Cancel
          </button>
<button class="flex-1 order-1 sm:order-2 px-xl py-md rounded-xl bg-error text-on-error font-bold hover:brightness-110 shadow-lg shadow-error/10 active:scale-[0.98] transition-all">
            Remove
          </button>
</div>
<p class="mt-lg text-center text-on-surface-variant font-label-md text-label-md opacity-60">
          This action cannot be undone by the user themselves.
        </p>
</div>
</div>
</div>
<script>
    // Simple state management for modal interactivity
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        document.getElementById('remove-modal').classList.add('hidden');
      }
    });

    // Add a micro-interaction to the remove button
    const removeBtn = document.querySelector('.bg-error');
    removeBtn.addEventListener('click', () => {
      removeBtn.innerHTML = '<span class="material-symbols-outlined animate-spin">refresh</span>';
      setTimeout(() => {
        document.getElementById('remove-modal').classList.add('hidden');
        removeBtn.innerHTML = 'Remove';
      }, 800);
    });
  </script>
</body></html>