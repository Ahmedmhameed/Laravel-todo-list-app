<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task - Invite Members</title>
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
<style>
        .glass-morphism {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .active-selection {
            box-shadow: 0 0 0 1px #c0c1ff;
        }
        @keyframes modal-enter {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal {
            animation: modal-enter 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="bg-surface-container-lowest font-body-md text-on-surface overflow-hidden">
<!-- Dashboard Background Preview (Simulated Context) -->
<div class="fixed inset-0 z-0 flex">
<!-- Sidebar Navigation -->
<aside class="w-[240px] h-screen bg-surface/90 border-r border-outline-variant/30 flex flex-col py-lg px-md">
<div class="font-headline-md text-headline-md font-bold text-primary mb-xl">Apex Task</div>
<nav class="flex-1 space-y-sm">
<div class="flex items-center gap-md px-md py-sm text-primary font-bold border-r-2 border-primary">
<span class="material-symbols-outlined">dashboard</span>
<span>Dashboard</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 rounded-lg">
<span class="material-symbols-outlined">check_circle</span>
<span>Tasks</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 rounded-lg">
<span class="material-symbols-outlined">folder_special</span>
<span>Projects</span>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant font-medium hover:bg-surface-container-high/50 hover:text-on-surface transition-all duration-200 rounded-lg">
<span class="material-symbols-outlined">groups</span>
<span>Teams</span>
</div>
</nav>
<div class="mt-auto pt-lg space-y-sm">
<div class="p-md bg-primary-container/20 rounded-xl border border-primary/20">
<p class="text-label-md font-label-md text-primary mb-xs">Upgrade to Pro</p>
<p class="text-[11px] text-on-surface-variant mb-sm">Get advanced team features</p>
<button class="w-full bg-primary text-on-primary py-xs rounded-lg text-label-md font-label-md active:scale-95 transition-transform">Learn More</button>
</div>
<div class="flex items-center gap-md px-md py-sm text-on-surface-variant font-medium hover:bg-surface-container-high/50 transition-all rounded-lg">
<span class="material-symbols-outlined">help</span>
<span>Help Center</span>
</div>
</div>
</aside>
<!-- Main Content Area (Blurred for Modal) -->
<main class="flex-1 relative">
<header class="h-[64px] border-b border-outline-variant/20 flex items-center justify-between px-gutter">
<div class="flex items-center gap-md">
<div class="w-8 h-8 bg-surface-container-highest rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-on-surface-variant">search</span>
</div>
<span class="text-on-surface-variant text-body-md">Search tasks...</span>
</div>
<div class="flex items-center gap-lg">
<span class="material-symbols-outlined text-on-surface-variant">notifications</span>
<div class="w-8 h-8 rounded-full overflow-hidden border border-outline">
<img class="w-full h-full object-cover" data-alt="A professional user profile portrait in a high-tech corporate office setting. The lighting is cold and precise with soft indigo rim highlights. The subject is a confident professional looking towards the camera with a subtle, friendly expression. The background features blurred glass partitions and technical dashboard displays in dark mode." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBiAT6VOq5hYo7NVm-Ccvtd44H2PpRosaeLnOqh74nqrqPaf0zsXjSBC0azep38vMhvCdIOw4KndfhIX_nHyIyFGtGjMwNvrb_AUPTfsX_ngNy02GKszyD5CzkmjuDiAq1gKSVS3ZDRRwrXWWF-A36jQQZ86kPnpRcAtFP9gQzNR1_BXGm3_kO0Mc_CPwN7Tfxy7I8o2EnA2tEAFjhMGA44XoZAZJvD0iuViWmQ-QsMtQr4LhIBmhjvMw"/>
</div>
</div>
</header>
<section class="p-gutter grid grid-cols-12 gap-lg opacity-40">
<div class="col-span-8 space-y-lg">
<div class="h-48 bg-surface-container rounded-xl border border-outline-variant/30"></div>
<div class="grid grid-cols-2 gap-lg">
<div class="h-64 bg-surface-container rounded-xl border border-outline-variant/30"></div>
<div class="h-64 bg-surface-container rounded-xl border border-outline-variant/30"></div>
</div>
</div>
<div class="col-span-4 h-[calc(100vh-120px)] bg-surface-container rounded-xl border border-outline-variant/30"></div>
</section>
</main>
</div>
<!-- Modal Backdrop -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-md bg-black/60 backdrop-blur-sm">
<!-- Invite Members Modal -->
<div class="glass-morphism w-full max-w-[480px] rounded-xl border border-outline-variant/30 shadow-2xl animate-modal overflow-hidden">
<!-- Modal Header -->
<div class="px-xl pt-xl pb-lg border-b border-outline-variant/10">
<div class="flex items-center justify-between mb-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Invite Members</h2>
<button class="w-8 h-8 flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors rounded-lg hover:bg-surface-container-highest/50">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<p class="text-body-md font-body-md text-on-surface-variant">Grow your team and collaborate faster on Apex Task.</p>
</div>
<!-- Modal Content -->
<form class="p-xl space-y-xl">
<!-- Email Input Group -->
<div class="space-y-sm">
<label class="font-label-md text-label-md text-on-surface-variant block">Email Address</label>
<div class="relative group">
<div class="absolute left-md top-1/2 -translate-y-1/2 text-outline">
<span class="material-symbols-outlined text-[20px]">mail</span>
</div>
<input class="w-full bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary/20 rounded-lg py-md pl-10 pr-md text-on-surface placeholder:text-outline/60 outline-none transition-all duration-200 font-body-md" placeholder="colleague@company.com" type="email"/>
</div>
</div>
<!-- Role Selection Group -->
<div class="space-y-sm">
<label class="font-label-md text-label-md text-on-surface-variant block">Assign Role</label>
<div class="grid grid-cols-1 gap-sm">
<!-- Admin Option -->
<label class="relative flex items-start gap-md p-md border border-outline-variant/30 rounded-xl hover:bg-surface-container-high/50 cursor-pointer transition-all duration-200 group">
<input class="sr-only peer" name="role" type="radio" value="admin"/>
<div class="mt-1 w-5 h-5 rounded-full border-2 border-outline peer-checked:border-primary peer-checked:bg-primary transition-all flex items-center justify-center">
<div class="w-1.5 h-1.5 bg-on-primary rounded-full opacity-0 peer-checked:opacity-100"></div>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<span class="font-body-lg text-body-lg text-on-surface font-semibold">Admin</span>
<span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
</div>
<p class="text-label-md text-on-surface-variant mt-0.5">Full access to settings and billing control.</p>
</div>
<div class="absolute inset-0 rounded-xl pointer-events-none peer-checked:border-primary peer-checked:ring-1 peer-checked:ring-primary/30"></div>
</label>
<!-- Editor Option (Active) -->
<label class="relative flex items-start gap-md p-md border border-outline-variant/30 rounded-xl hover:bg-surface-container-high/50 cursor-pointer transition-all duration-200 group">
<input checked="" class="sr-only peer" name="role" type="radio" value="editor"/>
<div class="mt-1 w-5 h-5 rounded-full border-2 border-outline peer-checked:border-primary peer-checked:bg-primary transition-all flex items-center justify-center">
<div class="w-1.5 h-1.5 bg-on-primary rounded-full opacity-0 peer-checked:opacity-100"></div>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<span class="font-body-lg text-body-lg text-on-surface font-semibold">Editor</span>
<span class="material-symbols-outlined text-outline text-[18px]">edit_square</span>
</div>
<p class="text-label-md text-on-surface-variant mt-0.5">Can create, edit and delete tasks and projects.</p>
</div>
<div class="absolute inset-0 rounded-xl pointer-events-none peer-checked:border-primary peer-checked:ring-1 peer-checked:ring-primary/30"></div>
</label>
<!-- Viewer Option -->
<label class="relative flex items-start gap-md p-md border border-outline-variant/30 rounded-xl hover:bg-surface-container-high/50 cursor-pointer transition-all duration-200 group">
<input class="sr-only peer" name="role" type="radio" value="viewer"/>
<div class="mt-1 w-5 h-5 rounded-full border-2 border-outline peer-checked:border-primary peer-checked:bg-primary transition-all flex items-center justify-center">
<div class="w-1.5 h-1.5 bg-on-primary rounded-full opacity-0 peer-checked:opacity-100"></div>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<span class="font-body-lg text-body-lg text-on-surface font-semibold">Viewer</span>
<span class="material-symbols-outlined text-outline text-[18px]">visibility</span>
</div>
<p class="text-label-md text-on-surface-variant mt-0.5">Read-only access to progress and reports.</p>
</div>
<div class="absolute inset-0 rounded-xl pointer-events-none peer-checked:border-primary peer-checked:ring-1 peer-checked:ring-primary/30"></div>
</label>
</div>
</div>
<!-- Footer Actions -->
<div class="flex items-center justify-end gap-md pt-lg">
<button class="px-lg py-md rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-highest transition-colors active:scale-95" type="button">
                        Cancel
                    </button>
<button class="bg-primary text-on-primary px-xl py-md rounded-lg font-label-md text-label-md shadow-lg shadow-primary/20 hover:opacity-90 active:scale-95 transition-all flex items-center gap-sm" type="submit">
<span>Send Invitation</span>
<span class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
<!-- Success Hint -->
<div class="px-xl pb-xl">
<div class="flex items-center gap-sm p-sm bg-surface-container-low rounded-lg border border-outline-variant/10">
<span class="material-symbols-outlined text-[16px] text-tertiary">info</span>
<p class="text-[11px] text-on-surface-variant leading-tight">
                        Invited members will receive an email with a secure onboarding link.
                    </p>
</div>
</div>
</div>
<!-- Decorative Mesh Background Element -->
<div class="absolute -z-10 w-[500px] h-[500px] bg-primary/10 blur-[120px] rounded-full top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
</div>
<script>
        // Simple micro-interaction for the Send button
        const form = document.querySelector('form');
        const submitBtn = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const originalContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <span class="animate-spin material-symbols-outlined text-[18px]">progress_activity</span>
                <span>Sending...</span>
            `;
            
            setTimeout(() => {
                submitBtn.innerHTML = `
                    <span class="material-symbols-outlined text-[18px]">check</span>
                    <span>Sent!</span>
                `;
                submitBtn.classList.replace('bg-primary', 'bg-tertiary-container');
                
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalContent;
                    submitBtn.classList.replace('bg-tertiary-container', 'bg-primary');
                }, 2000);
            }, 1200);
        });

        // Toggle focus state visual cues
        const emailInput = document.querySelector('input[type="email"]');
        const mailIcon = emailInput.previousElementSibling.querySelector('.material-symbols-outlined');
        
        emailInput.addEventListener('focus', () => {
            mailIcon.classList.add('text-primary');
        });
        
        emailInput.addEventListener('blur', () => {
            mailIcon.classList.remove('text-primary');
        });
    </script>
</body></html>