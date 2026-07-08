<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Forgot Password | Apex Task</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 1);
        }
        .gradient-button {
            background: linear-gradient(135deg, #8083ff 0%, #494bd6 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .gradient-button:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -5px rgba(73, 75, 214, 0.4);
        }
        .gradient-button:active {
            transform: scale(0.98);
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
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
<body class="bg-background text-on-background min-h-screen flex items-center justify-center font-body-md relative overflow-hidden">
<!-- Ambient Background Elements -->
<div class="absolute inset-0 pointer-events-none">
<div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/10 rounded-full blur-[120px] animate-pulse"></div>
<div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary-container/5 rounded-full blur-[120px]"></div>

</div>
<main class="w-full max-w-md px-gutter relative z-10">
<!-- Logo Branding -->
<div class="flex flex-col items-center mb-xl">
<div class="w-12 h-12 rounded-xl bg-primary flex items-center justify-center mb-md animate-float">
<span class="material-symbols-outlined text-on-primary text-2xl" style="font-variation-settings: 'FILL' 1;">add_task</span>
</div>
<h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">Apex Task</h1>
<p class="font-label-md text-label-md text-primary tracking-widest uppercase mt-xs">Premium SaaS</p>
</div>
<!-- Forgot Password Card -->
<div class="glass-panel p-xl rounded-xl shadow-2xl flex flex-col gap-lg">
<div class="text-center">
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-sm">Forgot Password</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
                    Enter your email address and we will send you a link to reset your password.
                </p>
</div>
<form class="flex flex-col gap-md" id="forgotPasswordForm">
<!-- Email Input -->
<div class="flex flex-col gap-xs">
<label class="font-label-md text-label-md text-on-surface-variant ml-xs" for="email">Email Address</label>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none text-outline group-focus-within:text-primary transition-colors">
<span class="material-symbols-outlined text-[20px]">mail</span>
</div>
<input class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-md pl-[44px] pr-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all duration-200 font-body-md" id="email" placeholder="name@company.com" required="" type="email"/>
</div>
</div>
<!-- Submit Button -->
<button class="gradient-button w-full h-[48px] rounded-lg font-label-md text-on-primary flex items-center justify-center gap-sm overflow-hidden" type="submit">
<span id="btnText">Send Reset Link</span>
<span class="material-symbols-outlined animate-spin hidden" id="loadingIcon">progress_activity</span>
</button>
</form>
<div class="flex flex-col items-center gap-md border-t border-outline-variant/20 pt-lg">
<a class="flex items-center gap-xs font-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="/login">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Back to Login</span>
</a>
</div>
</div>
<!-- Footer Text -->
<div class="mt-xl text-center">
<p class="font-body-md text-on-surface-variant/60 text-xs">
                © 2024 Apex Task. All rights reserved.
            </p>
</div>
</main>
<!-- Success Modal (Hidden by default) -->
<div class="fixed inset-0 z-50 flex items-center justify-center px-gutter opacity-0 pointer-events-none transition-all duration-300" id="successModal">
<div class="absolute inset-0 bg-background/60 backdrop-blur-sm"></div>
<div class="glass-panel max-w-sm w-full p-xl rounded-xl relative z-10 text-center transform scale-95 transition-transform duration-300" id="modalContent">
<div class="w-16 h-16 bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-lg">
<span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-sm">Check your email</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-lg">
                We've sent a password reset link to your email address. Please follow the instructions to reset your password.
            </p>
<button class="w-full h-[44px] bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md rounded-lg transition-colors" onclick="closeModal()">
                Got it
            </button>
</div>
</div>
<script>
        const form = document.getElementById('forgotPasswordForm');
        const btnText = document.getElementById('btnText');
        const loadingIcon = document.getElementById('loadingIcon');
        const successModal = document.getElementById('successModal');
        const modalContent = document.getElementById('modalContent');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Interaction: Show loading state
            btnText.classList.add('opacity-0');
            loadingIcon.classList.remove('hidden');
            form.querySelectorAll('input, button').forEach(el => el.disabled = true);

            // Simulate API call
            setTimeout(() => {
                showSuccess();
            }, 1800);
        });

        function showSuccess() {
            successModal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        }

        function closeModal() {
            successModal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            
            // Reset form state after modal closes
            setTimeout(() => {
                btnText.classList.remove('opacity-0');
                loadingIcon.classList.add('hidden');
                form.reset();
                form.querySelectorAll('input, button').forEach(el => el.disabled = false);
            }, 300);
        }

        // Mouse Move Effect for background lighting
        document.body.addEventListener('mousemove', (e) => {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            const light = document.querySelector('.bg-primary\\/10');
            light.style.transform = `translate(${x * 50}px, ${y * 50}px)`;
        });
    </script>
</body></html>