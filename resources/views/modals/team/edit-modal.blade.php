<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Edit Team | Apex Task</title>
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
            border: 1px solid rgba(39, 39, 42, 1);
        }
        .indigo-glow:focus-within {
            border-color: #c0c1ff;
            box-shadow: 0 0 0 2px rgba(192, 193, 255, 0.2);
        }
        body {
            background-color: #09090b;
            color: #e4e1ed;
        }
        /* Custom scrollbar for members list */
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
              "spacing": {
                "sm": "8px",
                "md": "16px",
                "lg": "24px",
                "xl": "32px"
              },
              "fontFamily": {
                "body-md": ["Inter"],
                "headline-md": ["Inter"],
                "label-md": ["Inter"]
              }
            }
          }
        }
    </script>
</head>
<body class="font-body-md text-body-md overflow-hidden h-screen w-screen flex items-center justify-center p-md">
<!-- Mock Background for Context -->
<div class="fixed inset-0 z-0">

<div class="p-lg flex h-full">
<!-- Sidebar Shell -->
<div class="w-[240px] h-full flex flex-col py-lg px-md bg-surface/90 border-r border-outline-variant/30 backdrop-blur-xl">
<div class="font-headline-md text-headline-md font-bold text-primary mb-xl">Apex Task</div>
<div class="space-y-sm">
<div class="flex items-center gap-md p-md text-on-surface-variant font-medium">
<span class="material-symbols-outlined">dashboard</span> Dashboard
                    </div>
<div class="flex items-center gap-md p-md text-primary font-bold border-r-2 border-primary">
<span class="material-symbols-outlined">groups</span> Teams
                    </div>
</div>
</div>
<!-- Main Content Area -->
<div class="flex-1 p-xl">
<div class="h-8 w-64 bg-surface-container-high rounded-lg mb-xl"></div>
<div class="grid grid-cols-3 gap-lg">
<div class="h-48 bg-surface-container rounded-xl border border-outline-variant/20"></div>
<div class="h-48 bg-surface-container rounded-xl border border-outline-variant/20"></div>
<div class="h-48 bg-surface-container rounded-xl border border-outline-variant/20"></div>
</div>
</div>
</div>
</div>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center bg-background/60 backdrop-blur-sm px-md">
<div class="glass-panel w-full max-w-[560px] rounded-xl overflow-hidden shadow-[0_20px_40px_rgba(0,0,0,0.4)] animate-in fade-in zoom-in duration-300">
<!-- Modal Header -->
<div class="px-xl py-lg border-b border-outline-variant/20 flex items-center justify-between">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Edit Team</h2>
<p class="font-label-md text-label-md text-on-surface-variant mt-xs">Modify settings for your core group</p>
</div>
<button class="p-sm hover:bg-surface-container-highest/50 rounded-lg transition-colors text-on-surface-variant">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Modal Content -->
<div class="p-xl space-y-xl max-h-[70vh] overflow-y-auto custom-scrollbar">
<!-- Avatar & Identity -->
<div class="flex items-center gap-lg">
<div class="relative group">
<div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-outline-variant bg-surface-container-high flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="A professional team avatar icon for an engineering group, featuring minimalist blue and purple circuit lines on a dark obsidian background, sharp focus, 3D rendered style with metallic finish to match the tech-centric dashboard aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBY9zqnzz69eNIjg6fiblQK0hsye4iIptHM1Bk34PsN89u6f7XKgs7EVTcJroaPz57n8giByu3LecjlTXm8DLQovvwwqA3D2ygODmvt5TFoCRIbZ6g_Pw6iOuGUXeQn3dOQIZ16hkkOWUQahB7Y652tYpZgyV4Jjqu-I9GDq0agv9PmpGZlfnvOoayZB60bBfQIHFz7ZflwSJOlQG424uPkvLiaj0dxQ4jS0KCs-CMbTRDse5C5TnXhSQ"/>
<div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
<span class="material-symbols-outlined text-white">photo_camera</span>
</div>
</div>
</div>
<div class="flex-1 space-y-md">
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Team Name</label>
<input class="w-full bg-background border border-outline-variant rounded-lg px-md py-sm focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-on-surface indigo-glow" type="text" value="Engineering Core"/>
</div>
</div>
</div>
<!-- Description -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Description</label>
<textarea class="w-full bg-background border border-outline-variant rounded-lg px-md py-sm focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all text-on-surface indigo-glow resize-none" rows="3">The primary development team responsible for the core infrastructure, scalability, and technical architecture of Apex Task.</textarea>
</div>
<!-- Owner Selector -->
<div class="space-y-xs">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Team Owner</label>
<div class="relative">
<div class="flex items-center gap-md w-full bg-background border border-outline-variant rounded-lg px-md py-sm cursor-pointer hover:bg-surface-container-low transition-colors">
<img class="w-8 h-8 rounded-full border border-outline-variant" data-alt="Close-up headshot of a professional software architect with short dark hair, wearing a dark gray tech-wear hoodie, looking confident, soft warm rim lighting against a blurred dark office background, professional high-fidelity photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBeBQ4w7cBZWMvpT8zaML0PA826V1kyyu2VVpAQkohuSHrKARSP5BdarBlFjrhIzHqDAerL0T0XagEaQ1MJOLJeKZ4gmNr7_ujfkcYhWazKwW8zBh16xrHIEbdDSQ9Is9iknx_WidKhvV84ZCu-6ZeIUtYfdEQ6u6FIe7bWgLZduwKsd3vNFCYreIiXOWJRFYwMEJELXysPGnpRKYkOoXizckgneiMTc4mgW0_K0-fLJin8glbvbPmFkw"/>
<span class="flex-1 text-on-surface">Alex Rivers</span>
<span class="material-symbols-outlined text-on-surface-variant">expand_more</span>
</div>
</div>
</div>
<!-- Members List -->
<div class="space-y-md">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Members (12)</label>
<button class="text-primary font-label-md text-label-md flex items-center gap-xs hover:underline">
<span class="material-symbols-outlined text-[16px]">add</span> Add Member
                        </button>
</div>
<div class="space-y-sm">
<!-- Member Item 1 -->
<div class="flex items-center gap-md p-sm bg-surface-container-low/50 border border-outline-variant/10 rounded-lg group">
<img class="w-10 h-10 rounded-lg" data-alt="Portrait of a female UI designer with glasses, vibrant modern lighting, minimalist aesthetic, professional portrait photography for a tech startup profile." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrhEtvzpf-_DGGmbD98AK4GzACqYyaWLLKbzCQO5qbTqHYH7Ez5XSuY8_lOf8awE6yaJhHEYDxrwzxj3TswyCxWlVEDLhHeODkitmPn3crKL1VWQLa6PdQOVpFAjAtN0b88bis4S85f9DW8BYjFles9FqBnyavnwE-ReoGGlHP_nzSQDkv_rVVfZTSvvpvnO_4Zw5ifSOSlJtaCTd1HehHhqm7TzSFJ1Tp-bMqiDnLe1arKDtNeZq9AQ"/>
<div class="flex-1">
<div class="font-medium text-on-surface">Sarah Chen</div>
<div class="text-xs text-on-surface-variant">Senior Product Designer</div>
</div>
<div class="hidden group-hover:flex items-center gap-sm">
<button class="p-xs text-on-surface-variant hover:text-error transition-colors">
<span class="material-symbols-outlined text-[20px]">person_remove</span>
</button>
</div>
</div>
<!-- Member Item 2 -->
<div class="flex items-center gap-md p-sm bg-surface-container-low/50 border border-outline-variant/10 rounded-lg group">
<img class="w-10 h-10 rounded-lg" data-alt="Portrait of a male backend engineer with a beard, studio lighting, deep blue background, tech professional persona, crisp high resolution." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWQC69x7aGka1CbVoDjom5zhdnY-Gt_PlpjMKX2QEU5DYLYSGx6vvvW6hfWJuwHLmPAXUmoRtYMtT5KsiN1LTXx2PQF8rAWZ8vRGlTcAM6BAlKSrg8paTPNVf8VwXKeNs_J_h-2cvmVTPUGd6I3JgucYxMrD3KmnIbByxrVBtXmy0Jzun3MddV3P1OEef49XGj69uFvB9MgF08yEr20pJtYKiYneQkJzjAynRlIek3CkLLMsHPSTZS3g"/>
<div class="flex-1">
<div class="font-medium text-on-surface">Marcus Thorne</div>
<div class="text-xs text-on-surface-variant">Lead Engineer</div>
</div>
<div class="hidden group-hover:flex items-center gap-sm">
<button class="p-xs text-on-surface-variant hover:text-error transition-colors">
<span class="material-symbols-outlined text-[20px]">person_remove</span>
</button>
</div>
</div>
<!-- Member Item 3 -->
<div class="flex items-center gap-md p-sm bg-surface-container-low/50 border border-outline-variant/10 rounded-lg group">
<img class="w-10 h-10 rounded-lg" data-alt="Portrait of a young software developer, neutral expression, clean aesthetic, dark tech-wear clothing, modern portraiture style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZxqk-djmbhyUu6cWZHagTu4b__lgtDvp3B5Zlnqb8PIQXjWlEHv7HCDhHaiWcdzVznepn-5lwtGXLyakBf1KisngpVtR2cTqCmgHwWU8KaCTYdPgr0Mv4rdMIz_SOcgoj3btQKmKZ4U6F5xjmW-XNbCEa6rQ4gIgT11GEzbwXVRNVOQ1BjmybCgdumZZ93EMl0iGyF_Dwu36PUUFNNm_FpiL6weYqDQZ-zR-OajUpgzQfFfo0nEXJIA"/>
<div class="flex-1">
<div class="font-medium text-on-surface">Lena Volkov</div>
<div class="text-xs text-on-surface-variant">DevOps Specialist</div>
</div>
<div class="hidden group-hover:flex items-center gap-sm">
<button class="p-xs text-on-surface-variant hover:text-error transition-colors">
<span class="material-symbols-outlined text-[20px]">person_remove</span>
</button>
</div>
</div>
</div>
</div>
</div>
<!-- Modal Footer -->
<div class="px-xl py-lg border-t border-outline-variant/20 bg-surface-container-lowest/40 flex items-center justify-end gap-md">
<button class="px-lg py-sm font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-highest/50 rounded-lg transition-all active:scale-95">
                    Cancel
                </button>
<button class="px-lg py-sm font-label-md text-label-md bg-primary-container text-on-primary-container font-semibold rounded-lg shadow-lg hover:shadow-primary-container/20 hover:brightness-110 transition-all active:scale-[0.98]">
                    Save Changes
                </button>
</div>
</div>
</div>
<!-- Script for subtle interaction -->
<script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.querySelector('.animate-in');
            // Adding a small hover effect to member items
            const members = document.querySelectorAll('.group');
            members.forEach(member => {
                member.addEventListener('mouseenter', () => {
                    member.classList.add('border-primary/20');
                });
                member.addEventListener('mouseleave', () => {
                    member.classList.remove('border-primary/20');
                });
            });
        });
    </script>
</body></html>