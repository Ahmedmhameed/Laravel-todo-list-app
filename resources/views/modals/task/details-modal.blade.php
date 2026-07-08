<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task - Task Details</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body {
            background-color: #09090b;
            color: #e4e1ed;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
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
        .fill-icon {
            font-variation-settings: 'FILL' 1;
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
<body class="bg-background text-on-surface h-screen flex items-center justify-center p-md">
<!-- Modal Backdrop -->
<div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-md">
<!-- Large Modal Shell -->
<div class="bg-surface border border-outline-variant/30 w-full max-w-[1100px] h-full max-h-[850px] rounded-xl shadow-2xl flex flex-col overflow-hidden animate-in fade-in zoom-in duration-300">
<!-- Modal Header -->
<header class="h-[64px] px-lg border-b border-outline-variant/20 flex items-center justify-between bg-surface-container-low shrink-0">
<div class="flex items-center gap-md">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">task_alt</span>
<div class="flex flex-col">
<h1 class="font-headline-sm text-headline-sm tracking-tight">ENG-429: Implement WebSocket Layer</h1>
<p class="font-label-md text-label-md text-on-surface-variant flex items-center gap-xs">
<span class="w-2 h-2 rounded-full bg-tertiary"></span> In Progress • Assigned to Sarah K.
                        </p>
</div>
</div>
<div class="flex items-center gap-sm">
<button class="flex items-center gap-xs px-sm py-1.5 rounded-lg hover:bg-surface-container-high transition-colors font-body-md text-body-md text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </button>
<button class="flex items-center gap-xs px-sm py-1.5 rounded-lg hover:bg-surface-container-high transition-colors font-body-md text-body-md text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">archive</span>
                        Archive
                    </button>
<button class="flex items-center gap-xs px-sm py-1.5 rounded-lg hover:bg-error/10 hover:text-error transition-colors font-body-md text-body-md text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">delete</span>
                        Delete
                    </button>
<div class="w-[1px] h-6 bg-outline-variant/30 mx-sm"></div>
<button class="p-2 rounded-lg hover:bg-surface-container-high transition-colors text-on-surface-variant">
<span class="material-symbols-outlined">close</span>
</button>
</div>
</header>
<!-- Modal Content Layout (Asymmetric) -->
<div class="flex flex-1 overflow-hidden">
<!-- Main Body (Scrollable) -->
<main class="flex-1 overflow-y-auto custom-scrollbar p-lg space-y-xl">
<!-- Description Section -->
<section>
<h3 class="font-label-md text-label-md text-outline uppercase tracking-widest mb-md">Description</h3>
<div class="font-body-lg text-body-lg text-on-surface leading-relaxed max-w-2xl">
                            We need to integrate a real-time WebSocket layer for the dashboard feed. This includes handling reconnect logic, state synchronization across tabs, and implementing a robust heart-beat mechanism. All messages must be validated against the existing Protobuf schema.
                        </div>
</section>
<!-- Checklist Section -->
<section>
<div class="flex items-center justify-between mb-md">
<h3 class="font-label-md text-label-md text-outline uppercase tracking-widest">Checklist</h3>
<span class="font-label-md text-label-md text-primary bg-primary/10 px-2 py-0.5 rounded">60% Complete</span>
</div>
<div class="space-y-sm">
<div class="flex items-center gap-md group p-2 hover:bg-surface-container-low rounded-lg transition-colors">
<input checked="" class="w-4 h-4 rounded border-outline-variant bg-surface-container-highest text-primary focus:ring-primary focus:ring-offset-background" type="checkbox"/>
<span class="font-body-md text-body-md text-on-surface-variant line-through">Establish socket connection handshake</span>
</div>
<div class="flex items-center gap-md group p-2 hover:bg-surface-container-low rounded-lg transition-colors">
<input checked="" class="w-4 h-4 rounded border-outline-variant bg-surface-container-highest text-primary focus:ring-primary focus:ring-offset-background" type="checkbox"/>
<span class="font-body-md text-body-md text-on-surface-variant line-through">Define message event emitters</span>
</div>
<div class="flex items-center gap-md group p-2 hover:bg-surface-container-low rounded-lg transition-colors">
<input class="w-4 h-4 rounded border-outline-variant bg-surface-container-highest text-primary focus:ring-primary focus:ring-offset-background" type="checkbox"/>
<span class="font-body-md text-body-md text-on-surface">Implement exponential backoff reconnect logic</span>
</div>
<button class="flex items-center gap-sm text-primary font-body-md text-body-md mt-md px-2 py-1 rounded hover:bg-primary/5 transition-colors">
<span class="material-symbols-outlined text-[18px]">add</span> Add Item
                            </button>
</div>
</section>
<!-- File Attachments Gallery (Bento-ish) -->
<section>
<h3 class="font-label-md text-label-md text-outline uppercase tracking-widest mb-md">Attachments</h3>
<div class="grid grid-cols-3 gap-md">
<div class="group relative aspect-video rounded-xl overflow-hidden border border-outline-variant/30 bg-surface-container-highest">
<img class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity" data-alt="A high-resolution screenshot of a complex code architecture diagram showing multiple nodes and data flow arrows, rendered in a dark developer-centric theme with syntax-highlighted accents in purple and blue. The background is a clean dark gray matte finish with professional technical clarity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCeF5SVCDx8yNcgE3gpliEAsvNohZCwlLSrR30oSudb25pvOdMIIsKMkCwYF07JrkF0DynJMsa75UTBSjH5MAy3NQG9SZkoDqT3jQKbvDskyYgf3MZ1-OUlA9EmPtHXCzY3M4p8AdoT9-e8JpWybhxxB4YLeMRPNajjaXO1ywKGaakeKJBnau_qiTYjNnhJq4H3OxPTUcjXBAO_EDnmkz8AiFvQwJppiREQuAdY6DTW7JpZyENFp7DhqQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-sm">
<span class="font-label-md text-label-md text-white truncate">Architecture_V2.png</span>
</div>
</div>
<div class="group relative aspect-video rounded-xl overflow-hidden border border-outline-variant/30 bg-surface-container-highest">
<div class="w-full h-full flex flex-col items-center justify-center gap-sm text-outline group-hover:text-primary transition-colors">
<span class="material-symbols-outlined text-4xl">description</span>
<span class="font-label-md text-label-md">API_Specs.pdf</span>
</div>
</div>
<button class="aspect-video rounded-xl border-2 border-dashed border-outline-variant/30 flex flex-col items-center justify-center gap-sm hover:border-primary/50 hover:bg-primary/5 transition-all group">
<span class="material-symbols-outlined text-outline group-hover:text-primary">upload_file</span>
<span class="font-label-md text-label-md text-outline group-hover:text-primary">Add File</span>
</button>
</div>
</section>
<!-- Comments Thread -->
<section>
<h3 class="font-label-md text-label-md text-outline uppercase tracking-widest mb-md">Activity &amp; Comments</h3>
<div class="space-y-lg">
<!-- Comment -->
<div class="flex gap-md">
<div class="w-8 h-8 rounded-full overflow-hidden bg-primary/20 shrink-0 border border-primary/30">
<img class="w-full h-full object-cover" data-alt="Close up professional portrait of a software engineer with glasses, looking thoughtful, minimalist studio lighting, dark professional background, technical elegance aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBfYK-r_YtDlW5dasN3UWfwKXoJJPsIdVk2oHr4Zxz8p1tnaWJKJbOpSfPzFG82erK7yIwotOBR64sHbM6UwVFVj_VDuyKOOEadiMBQlc6r3Z11YcoROLkIPsx8Xf5jtme20YIuXthTkP0zb1AqDzJUcox4-4IqavO4DbY5igOXGOXbyKYXEYNJW7dKJ7EDiumG1D_MYf_L8l9E0VPnwuLTs8aW0Eyh9OtdcPIqYG_qSDO6ylgrhdAE6A"/>
</div>
<div class="space-y-sm flex-1">
<div class="flex items-center gap-sm">
<span class="font-body-md text-body-md font-bold">Marcus Thorne</span>
<span class="font-label-md text-label-md text-outline">2 hours ago</span>
</div>
<div class="bg-surface-container p-md rounded-xl border border-outline-variant/20 font-body-md text-body-md">
                                        I've reviewed the socket.io client implementation. We might need to adjust the pingInterval to 15s to match the load balancer's timeout.
                                    </div>
<div class="flex items-center gap-md">
<button class="font-label-md text-label-md text-outline hover:text-primary transition-colors">Reply</button>
<button class="font-label-md text-label-md text-outline hover:text-primary transition-colors">Like (3)</button>
</div>
</div>
</div>
<!-- Comment Input -->
<div class="flex gap-md pt-md">
<div class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-outline shrink-0">
<span class="material-symbols-outlined text-[18px]">account_circle</span>
</div>
<div class="flex-1 relative">
<textarea class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-md py-sm font-body-md text-body-md focus:ring-1 focus:ring-primary focus:border-primary min-h-[80px] resize-none outline-none" placeholder="Write a comment..."></textarea>
<div class="absolute bottom-3 right-3 flex items-center gap-sm">
<button class="p-1.5 hover:bg-surface-container-high rounded-lg text-outline">
<span class="material-symbols-outlined text-[20px]">alternate_email</span>
</button>
<button class="p-1.5 hover:bg-surface-container-high rounded-lg text-outline">
<span class="material-symbols-outlined text-[20px]">attach_file</span>
</button>
<button class="bg-primary text-on-primary px-4 py-1.5 rounded-lg font-label-md text-label-md hover:opacity-90 transition-opacity">
                                            Send
                                        </button>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Sidebar (Inspector) -->
<aside class="w-[320px] bg-surface-container-lowest border-l border-outline-variant/20 p-lg space-y-xl overflow-y-auto custom-scrollbar">
<!-- Stats Card -->
<div class="bg-surface-container p-md rounded-xl border border-outline-variant/20">
<h4 class="font-label-md text-label-md text-outline uppercase tracking-wider mb-md">Time Tracking</h4>
<div class="space-y-md">
<div class="flex items-center justify-between">
<span class="font-body-md text-body-md text-on-surface-variant">Logged</span>
<span class="font-code text-code text-primary">12h 45m</span>
</div>
<div class="flex items-center justify-between">
<span class="font-body-md text-body-md text-on-surface-variant">Estimate</span>
<span class="font-code text-code">24h 00m</span>
</div>
<div class="w-full h-1.5 bg-outline-variant/20 rounded-full overflow-hidden">
<div class="h-full bg-primary w-[53%] rounded-full shadow-[0_0_8px_rgba(192,193,255,0.5)]"></div>
</div>
<button class="w-full py-2 bg-surface-container-high rounded-lg border border-outline-variant/30 font-label-md text-label-md flex items-center justify-center gap-sm hover:bg-surface-container-highest transition-colors active:scale-[0.98]">
<span class="material-symbols-outlined text-[18px]">play_arrow</span>
                                Start Timer
                            </button>
</div>
</div>
<!-- Metadata Grid -->
<div class="space-y-lg">
<div class="space-y-sm">
<label class="font-label-md text-label-md text-outline uppercase tracking-widest">Priority</label>
<div class="flex items-center gap-sm px-3 py-2 bg-error/10 border border-error/20 rounded-lg text-error">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">priority_high</span>
<span class="font-body-md text-body-md font-bold">High Priority</span>
</div>
</div>
<div class="space-y-sm">
<label class="font-label-md text-label-md text-outline uppercase tracking-widest">Assignee</label>
<div class="flex items-center gap-md group cursor-pointer">
<div class="w-8 h-8 rounded-full border border-primary/30 overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Portrait of a professional creative woman with short hair, warm direct gaze, soft cinematic lighting with indigo and violet color accents, modern tech-focused studio environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5P3pxMbyEYZESkkCtgGqnkbh77s2ZN9-0hWm483dBswfIardHowKUck9vfgeuKZcCAo66U9LrwmTVoBQvR5o-kIkn3y1q8eguEoERQ_ZTIa9z-iTUlQ2nEorBxXk_JcTtXHU85uROB3HAZYZJskvwVsQZtHzm0iO4rWymTcSMjxuLghtunCJwDkyBRDtgAjpy-PtuXDGMQWH1slvDqlL8QYm6VDiHV_lImz58Vd7bA8rjUZSK8-mJPA"/>
</div>
<div class="flex flex-col">
<span class="font-body-md text-body-md">Sarah Jenkins</span>
<span class="font-label-md text-label-md text-outline">Lead Engineer</span>
</div>
</div>
</div>
<div class="space-y-sm">
<label class="font-label-md text-label-md text-outline uppercase tracking-widest">Project</label>
<div class="flex items-center gap-sm font-body-md text-body-md text-on-surface">
<span class="material-symbols-outlined text-secondary">rocket_launch</span>
                                Core Platform v4
                            </div>
</div>
<div class="space-y-sm">
<label class="font-label-md text-label-md text-outline uppercase tracking-widest">Tags</label>
<div class="flex flex-wrap gap-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-md text-label-md border border-outline-variant/30">Backend</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-md text-label-md border border-outline-variant/30">Infra</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-md text-label-md border border-outline-variant/30">Real-time</span>
<button class="px-2 py-0.5 rounded border border-dashed border-outline-variant/50 text-outline hover:text-primary hover:border-primary transition-colors">
<span class="material-symbols-outlined text-[16px] align-middle">add</span>
</button>
</div>
</div>
</div>
<!-- Small Activity Timeline -->
<div class="pt-lg border-t border-outline-variant/20">
<h4 class="font-label-md text-label-md text-outline uppercase tracking-widest mb-lg">Recent Updates</h4>
<div class="space-y-lg relative">
<!-- Line -->
<div class="absolute left-[11px] top-2 bottom-2 w-[1px] bg-outline-variant/30"></div>
<div class="relative flex gap-md pl-sm">
<div class="w-[7px] h-[7px] rounded-full bg-primary mt-1.5 relative z-10 shadow-[0_0_5px_rgba(192,193,255,1)]"></div>
<div class="space-y-0.5">
<p class="font-body-md text-body-md text-on-surface">Moved to <span class="text-tertiary">In Progress</span></p>
<p class="font-label-md text-label-md text-outline">Sarah Jenkins • 1h ago</p>
</div>
</div>
<div class="relative flex gap-md pl-sm">
<div class="w-[7px] h-[7px] rounded-full bg-outline-variant mt-1.5 relative z-10"></div>
<div class="space-y-0.5">
<p class="font-body-md text-body-md text-on-surface">Added 2 attachments</p>
<p class="font-label-md text-label-md text-outline">System • 4h ago</p>
</div>
</div>
<div class="relative flex gap-md pl-sm">
<div class="w-[7px] h-[7px] rounded-full bg-outline-variant mt-1.5 relative z-10"></div>
<div class="space-y-0.5">
<p class="font-body-md text-body-md text-on-surface">Task created</p>
<p class="font-label-md text-label-md text-outline">Marcus Thorne • 1d ago</p>
</div>
</div>
</div>
</div>
</aside>
</div>
<!-- Modal Footer (Status Bar) -->
<footer class="h-[48px] px-lg border-t border-outline-variant/20 flex items-center justify-between bg-surface-container-lowest shrink-0">
<div class="flex items-center gap-xl">
<div class="flex items-center gap-sm font-label-md text-label-md text-outline">
<span class="material-symbols-outlined text-[18px]">history</span>
                        Last updated 42m ago
                    </div>
<div class="flex items-center gap-sm font-label-md text-label-md text-outline">
<span class="material-symbols-outlined text-[18px]">visibility</span>
                        3 people watching
                    </div>
</div>
<div class="flex items-center gap-md">
<span class="font-label-md text-label-md text-on-surface-variant flex items-center gap-xs">
<kbd class="bg-surface-container-high px-1.5 py-0.5 rounded border border-outline-variant/40 font-code">CMD</kbd>
<kbd class="bg-surface-container-high px-1.5 py-0.5 rounded border border-outline-variant/40 font-code">S</kbd>
                        to save
                    </span>
</div>
</footer>
</div>
</div>
<!-- Atmospheric Effect: Subtle Background Mesh -->
<div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden">
<div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-primary/5 blur-[120px] rounded-full"></div>
<div class="absolute top-[60%] -right-[10%] w-[35%] h-[35%] bg-secondary/5 blur-[100px] rounded-full"></div>
</div>
<script>
        // Micro-interactions
        document.querySelectorAll('button, [role="button"]').forEach(btn => {
            btn.addEventListener('mousedown', () => btn.classList.add('scale-[0.98]'));
            btn.addEventListener('mouseup', () => btn.classList.remove('scale-[0.98]'));
            btn.addEventListener('mouseleave', () => btn.classList.remove('scale-[0.98]'));
        });

        // Simple Checkbox Animation Logic
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => {
            cb.addEventListener('change', (e) => {
                const text = e.target.nextElementSibling;
                if (e.target.checked) {
                    text.classList.add('line-through', 'text-on-surface-variant');
                    text.classList.remove('text-on-surface');
                } else {
                    text.classList.remove('line-through', 'text-on-surface-variant');
                    text.classList.add('text-on-surface');
                }
            });
        });
    </script>
</body></html>