<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apex Task - Delete Team Confirmation</title>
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
                        "surface-variant": "#34343d",
                        "surface-container-highest": "#34343d",
                        "surface-container-lowest": "#0d0d15",
                        "surface": "#13131b",
                        "outline-variant": "#464554",
                        "on-tertiary-container": "#452000",
                        "secondary-fixed": "#d8e2ff",
                        "on-tertiary-fixed-variant": "#703700",
                        "outline": "#908fa0",
                        "on-background": "#e4e1ed",
                        "on-error": "#690005",
                        "surface-dim": "#13131b",
                        "on-tertiary": "#4f2500",
                        "surface-container-low": "#1b1b23",
                        "primary-container": "#8083ff",
                        "on-surface": "#e4e1ed",
                        "on-secondary-container": "#e6ecff",
                        "on-error-container": "#ffdad6",
                        "on-primary-container": "#0d0096",
                        "secondary-container": "#0566d9",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-surface-variant": "#c7c4d7",
                        "inverse-surface": "#e4e1ed",
                        "on-tertiary-fixed": "#301400",
                        "on-secondary": "#002e6a",
                        "surface-tint": "#c0c1ff",
                        "primary-fixed": "#e1e0ff",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "error": "#ffb4ab",
                        "on-secondary-fixed": "#001a42",
                        "secondary": "#adc6ff",
                        "inverse-primary": "#494bd6",
                        "inverse-on-surface": "#303038",
                        "background": "#13131b",
                        "on-primary": "#1000a9",
                        "surface-container": "#1f1f27",
                        "tertiary": "#ffb783",
                        "tertiary-fixed": "#ffdcc5",
                        "surface-container-high": "#292932",
                        "surface-bright": "#393841",
                        "secondary-fixed-dim": "#adc6ff",
                        "on-primary-fixed": "#07006c",
                        "tertiary-fixed-dim": "#ffb783",
                        "on-secondary-fixed-variant": "#004395",
                        "primary": "#c0c1ff",
                        "error-container": "#93000a",
                        "tertiary-container": "#d97721",
                        "destructive": "#ef4444"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "unit": "4px",
                        "2xl": "48px",
                        "sm": "8px",
                        "xs": "4px",
                        "md": "16px",
                        "gutter": "24px",
                        "lg": "24px",
                        "container-max": "1200px",
                        "xl": "32px"
                    },
                    "fontFamily": {
                        "display-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "code": ["JetBrains Mono"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .backdrop-blur-xl {
            backdrop-filter: blur(24px);
        }
        .glass-panel {
            background: rgba(27, 27, 35, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(70, 69, 84, 0.3);
        }
        body {
            background-color: #13131b;
            color: #e4e1ed;
        }
    </style>
</head>
<body class="font-body-md text-body-md overflow-hidden">
<!-- Blurred Background (Team Details Mockup) -->
<div class="fixed inset-0 w-full h-full filter blur-md grayscale-[0.2] pointer-events-none opacity-40">
<!-- Sidebar Placeholder -->
<div class="w-[240px] h-screen bg-surface border-r border-outline-variant/30 flex flex-col p-lg">
<div class="font-headline-md font-bold text-primary mb-xl">Apex Task</div>
<div class="space-y-md">
<div class="h-8 bg-surface-container rounded-lg w-full"></div>
<div class="h-8 bg-surface-container rounded-lg w-full"></div>
<div class="h-8 bg-surface-container rounded-lg w-full"></div>
<div class="h-8 bg-surface-container-high rounded-lg w-full"></div>
<div class="h-8 bg-surface-container rounded-lg w-full"></div>
</div>
</div>
<!-- Main Content Placeholder -->
<div class="absolute left-[240px] top-0 right-0 p-2xl">
<div class="flex justify-between items-center mb-xl">
<div class="h-10 bg-surface-container-highest rounded-lg w-64"></div>
<div class="h-10 bg-primary rounded-lg w-32"></div>
</div>
<div class="grid grid-cols-3 gap-lg">
<div class="h-64 bg-surface-container-low border border-outline-variant/20 rounded-xl"></div>
<div class="h-64 bg-surface-container-low border border-outline-variant/20 rounded-xl"></div>
<div class="h-64 bg-surface-container-low border border-outline-variant/20 rounded-xl"></div>
</div>
<div class="mt-lg h-96 bg-surface-container-low border border-outline-variant/20 rounded-xl"></div>
</div>
</div>
<!-- Modal Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-md bg-black/60 backdrop-blur-sm">
<!-- Confirmation Modal -->
<div class="w-full max-w-[440px] glass-panel rounded-xl shadow-2xl overflow-hidden transform transition-all animate-in fade-in zoom-in duration-300">
<div class="p-xl flex flex-col items-center text-center">
<!-- Warning Icon Container -->
<div class="w-16 h-16 rounded-full bg-error-container/30 flex items-center justify-center mb-lg ring-4 ring-error-container/10">
<span class="material-symbols-outlined text-destructive text-[40px]" data-icon="delete_forever" style="font-variation-settings: 'FILL' 1;">delete_forever</span>
</div>
<!-- Title -->
<h2 class="font-headline-md text-headline-md text-on-surface mb-md">Delete Team?</h2>
<!-- Body Text -->
<p class="font-body-lg text-body-lg text-on-surface-variant mb-lg leading-relaxed">
                    Are you sure you want to delete the <span class="text-on-surface font-semibold">'Engineering Core'</span> team? This action is permanent and will immediately remove all associated projects, tasks, and member access.
                </p>
<!-- Affected Entities Alert Box -->
<div class="w-full bg-error-container/10 border border-error-container/20 rounded-lg p-md mb-xl flex items-start gap-md text-left">
<span class="material-symbols-outlined text-error mt-0.5" data-icon="warning">warning</span>
<div>
<p class="text-on-surface font-medium text-body-md">Warning: Data Loss Imminent</p>
<p class="text-on-surface-variant text-label-md mt-1">
                            Deleting this team will remove <span class="text-error font-bold">12 members</span> and archiving <span class="text-error font-bold">4 active projects</span> permanently.
                        </p>
</div>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row gap-md w-full">
<button class="flex-1 px-lg py-md rounded-lg font-label-md border border-outline-variant hover:bg-surface-container-highest transition-colors text-on-surface-variant active:scale-[0.98]">
                        Cancel
                    </button>
<button class="flex-1 px-lg py-md rounded-lg font-label-md bg-destructive hover:bg-red-600 transition-colors text-white shadow-lg shadow-destructive/20 active:scale-[0.98]">
                        Delete Team
                    </button>
</div>
<!-- Undo Disclaimer -->
<p class="mt-lg text-label-md text-outline font-medium flex items-center gap-xs">
<span class="material-symbols-outlined text-[14px]" data-icon="info">info</span>
                    This action cannot be undone.
                </p>
</div>
<!-- Bottom Accent Line -->
<div class="h-1 w-full bg-destructive/30"></div>
</div>
</div>
<!-- Background Decorative Elements (Light Leaks) -->
<div class="fixed top-[-10%] right-[-10%] w-[40%] h-[40%] bg-primary/10 rounded-full blur-[120px] pointer-events-none"></div>
<div class="fixed bottom-[-10%] left-[-10%] w-[30%] h-[30%] bg-destructive/5 rounded-full blur-[100px] pointer-events-none"></div>
<script>
        // Simple Micro-interaction for buttons
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                // Potential for adding haptic feedback sounds or more complex animations
            });
        });

        // ESC key to "close" modal (simulation)
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                console.log('Modal dismissal intent triggered via ESC');
                // Implementation would go here to close modal
            }
        });
    </script>
</body></html>