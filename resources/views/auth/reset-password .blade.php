<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Reset Password | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;family=JetBrains+Mono&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 1);
        }
        .strength-bar {
            height: 4px;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
        .password-gradient-border:focus-within {
            border-color: #c0c1ff;
            box-shadow: 0 0 0 2px rgba(192, 193, 255, 0.2);
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .floating-orb {
            filter: blur(80px);
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-dim": "#13131b",
                        "on-surface-variant": "#c7c4d7",
                        "on-tertiary-container": "#452000",
                        "surface-variant": "#34343d",
                        "surface-container": "#1f1f27",
                        "error-container": "#93000a",
                        "surface-container-lowest": "#0d0d15",
                        "surface-container-high": "#292932",
                        "on-surface": "#e4e1ed",
                        "secondary-fixed-dim": "#adc6ff",
                        "on-primary": "#1000a9",
                        "on-background": "#e4e1ed",
                        "surface-bright": "#393841",
                        "on-error-container": "#ffdad6",
                        "primary-fixed-dim": "#c0c1ff",
                        "on-secondary-fixed": "#001a42",
                        "secondary-container": "#0566d9",
                        "secondary": "#adc6ff",
                        "primary": "#c0c1ff",
                        "on-error": "#690005",
                        "tertiary": "#ffb783",
                        "surface-container-low": "#1b1b23",
                        "inverse-on-surface": "#303038",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "surface": "#13131b",
                        "surface-container-highest": "#34343d",
                        "background": "#13131b",
                        "outline": "#908fa0",
                        "on-tertiary-fixed-variant": "#703700",
                        "on-tertiary-fixed": "#301400",
                        "inverse-surface": "#e4e1ed",
                        "tertiary-fixed-dim": "#ffb783",
                        "surface-tint": "#c0c1ff",
                        "outline-variant": "#464554",
                        "primary-container": "#8083ff",
                        "on-tertiary": "#4f2500",
                        "on-primary-fixed": "#07006c",
                        "on-primary-container": "#0d0096",
                        "inverse-primary": "#494bd6",
                        "tertiary-fixed": "#ffdcc5",
                        "on-secondary-fixed-variant": "#004395",
                        "primary-fixed": "#e1e0ff",
                        "on-secondary": "#002e6a",
                        "secondary-fixed": "#d8e2ff",
                        "error": "#ffb4ab",
                        "on-secondary-container": "#e6ecff",
                        "tertiary-container": "#d97721"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1200px",
                        "xs": "4px",
                        "xl": "32px",
                        "sm": "8px",
                        "md": "16px",
                        "2xl": "48px",
                        "unit": "4px",
                        "lg": "24px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "code": ["JetBrains Mono"],
                        "headline-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "display-lg": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "code": ["13px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-sm": ["18px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "headline-lg": ["30px", {"lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col items-center justify-center p-md overflow-hidden">
<!-- Background Atmospheric Elements -->
<div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
<div class="floating-orb absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-primary rounded-full"></div>
<div class="floating-orb absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-secondary-container rounded-full" style="animation-delay: -4s;"></div>

</div>
<!-- Main Content Shell -->
<main class="relative z-10 w-full max-w-[440px]">
<!-- Brand Header -->
<div class="flex flex-col items-center mb-xl">
<div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center shadow-lg shadow-primary/20 mb-md">
<span class="material-symbols-outlined text-on-primary text-[28px]" style="font-variation-settings: 'FILL' 1;">terminal</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface tracking-tight">Apex Task</h2>
<p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mt-xs">Premium SaaS</p>
</div>
<!-- Reset Card -->
<div class="glass-panel p-xl rounded-xl shadow-2xl">
<header class="mb-xl">
<h1 class="font-headline-lg text-headline-lg text-on-surface mb-sm">Reset your password</h1>
<p class="font-body-md text-body-md text-on-surface-variant">
                    Please choose a strong password that you haven't used before for this account.
                </p>
</header>
<form class="space-y-lg" id="reset-form" onsubmit="return false;">
<!-- New Password Field -->
<div class="space-y-sm">
<label class="font-label-md text-label-md text-on-surface-variant block" for="new-password">New Password</label>
<div class="relative password-gradient-border border border-outline-variant rounded-lg bg-surface-container-lowest transition-all group">
<input class="w-full bg-transparent border-none focus:ring-0 text-on-surface py-md pl-md pr-12 font-body-lg text-body-lg placeholder:text-outline-variant" id="new-password" oninput="updateStrength(this.value)" placeholder="••••••••" type="password"/>
<button class="absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center" onclick="toggleVisibility('new-password', this)" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<!-- Strength Indicator -->
<div class="space-y-xs pt-xs">
<div class="flex gap-1">
<div class="strength-bar flex-1 rounded-full bg-surface-variant" id="strength-1"></div>
<div class="strength-bar flex-1 rounded-full bg-surface-variant" id="strength-2"></div>
<div class="strength-bar flex-1 rounded-full bg-surface-variant" id="strength-3"></div>
<div class="strength-bar flex-1 rounded-full bg-surface-variant" id="strength-4"></div>
</div>
<p class="font-label-md text-label-md text-on-surface-variant" id="strength-text">Password strength: <span class="text-outline">Enter a password</span></p>
</div>
</div>
<!-- Confirm Password Field -->
<div class="space-y-sm">
<label class="font-label-md text-label-md text-on-surface-variant block" for="confirm-password">Confirm New Password</label>
<div class="relative password-gradient-border border border-outline-variant rounded-lg bg-surface-container-lowest transition-all group">
<input class="w-full bg-transparent border-none focus:ring-0 text-on-surface py-md pl-md pr-12 font-body-lg text-body-lg placeholder:text-outline-variant" id="confirm-password" placeholder="••••••••" type="password"/>
<button class="absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center" onclick="toggleVisibility('confirm-password', this)" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<!-- Guidance Subtext -->
<div class="flex items-start gap-sm bg-surface-container-low p-md rounded-lg border border-outline-variant/20">
<span class="material-symbols-outlined text-primary text-[18px] mt-0.5">info</span>
<p class="font-body-md text-body-md text-on-surface-variant leading-tight">
                        Ensure your password is at least 8 characters long and includes a mix of letters, numbers, and symbols.
                    </p>
</div>
<!-- Action Button -->
<button class="w-full bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-md rounded-lg transition-all duration-200 transform active:scale-[0.98] shadow-lg shadow-primary/20 flex items-center justify-center gap-sm group" type="submit">
<span>Reset Password</span>
<span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</form>
<footer class="mt-xl text-center">
<a class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors flex items-center justify-center gap-xs" href="/login">
<span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Back to Sign In
                </a>
</footer>
</div>
<!-- System Status Tag -->
<div class="mt-lg flex justify-center">
<div class="inline-flex items-center gap-xs bg-surface-container-high/50 border border-outline-variant/30 px-sm py-xs rounded-full">
<div class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></div>
<span class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-tighter">System Secured</span>
</div>
</div>
</main>
<!-- Interactive Script -->
<script>
        function toggleVisibility(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('.material-symbols-outlined');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        function updateStrength(val) {
            const bars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];
            const text = document.getElementById('strength-text');
            
            let score = 0;
            if (val.length > 7) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            // Reset bars
            bars.forEach(bar => bar.className = 'strength-bar flex-1 rounded-full bg-surface-variant');

            const colors = [
                'bg-error-container', // Weak
                'bg-tertiary-container', // Fair
                'bg-primary-container', // Good
                'bg-secondary-container' // Strong
            ];

            const labels = [
                'Weak',
                'Fair',
                'Good',
                'Strong'
            ];

            if (val.length === 0) {
                text.innerHTML = 'Password strength: <span class="text-outline">Enter a password</span>';
                return;
            }

            for (let i = 0; i < score; i++) {
                bars[i].className = `strength-bar flex-1 rounded-full ${colors[score-1]}`;
            }

            text.innerHTML = `Password strength: <span class="${colors[score-1].replace('bg-', 'text-')} font-bold">${labels[score-1]}</span>`;
        }

        // Form submission animation
        const form = document.getElementById('reset-form');
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"]');
            const originalContent = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> Updating...';
            
            setTimeout(() => {
                btn.classList.replace('bg-primary', 'bg-secondary-container');
                btn.innerHTML = '<span class="material-symbols-outlined">check_circle</span> Password Updated';
                setTimeout(() => {
                    // simulate redirect
                }, 1000);
            }, 1500);
        });
    </script>
</body></html>