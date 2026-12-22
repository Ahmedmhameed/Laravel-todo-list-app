@extends('layouts.auth')

@section('title', 'Login | Apex Task')

@section('page')
    <!-- Main Container -->
    <main class="flex min-h-screen w-full">
        <!-- Left Side: Branding & Visual -->
        <section class="hidden lg:flex flex-col w-1/2 bg-surface-container-lowest p-2xl relative overflow-hidden">
            <!-- Decorative Light Blur -->
            <div class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] bg-primary/10 rounded-full blur-[120px]"></div>
            <div class="relative z-10 flex flex-col h-full">
                <!-- Logo Cluster (Identity from JSON) -->
                <div class="flex items-center gap-md">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary text-headline-sm"
                            style="font-variation-settings: 'FILL' 1;">dashboard</span>
                    </div>
                    <div>
                        <h1 class="font-headline-md text-headline-md text-primary font-bold">Apex Task</h1>
                        <p class="font-label-md text-label-md text-on-surface-variant tracking-widest uppercase">Premium
                            SaaS</p>
                    </div>
                </div>
                <!-- Main Content -->
                <div class="mt-auto mb-auto max-w-lg">
                    <h2 class="font-display-lg text-display-lg text-on-surface leading-tight">
                        Streamline your <span class="text-primary">workflow</span> with precision.
                    </h2>
                    <p class="mt-lg text-body-lg font-body-lg text-on-surface-variant leading-relaxed">
                        Join thousands of high-performance teams using Apex Task to manage projects, track time, and
                        automate productivity.
                    </p>
                </div>
                <!-- 3D Abstract Illustration (Using Placeholder with detailed prompt) -->
                <div
                    class="absolute bottom-[-10%] right-[-10%] w-[120%] h-[120%] z-0 opacity-40 mix-blend-screen animate-float pointer-events-none">
                    <img class="w-full h-full object-contain"
                        data-alt="A high-end 3D abstract visualization of productivity and connectivity. Floating translucent glass spheres, dark purple chrome ribbons, and glowing nodes are interconnected by thin laser-like lines. The background is deep black and indigo. Lighting is focused, cinematic, and emphasizes sharp edges and glossy reflections, creating a premium technical SaaS aesthetic that aligns with a dark mode interface."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBi9Uu9xDsJ2AVRApxW3xX2HsNc0Me2i4ROXlPBxA_ZeSEo8oQhvYP-mRgmp7IHThS7ErO8BpOkm3pD4rmfredqA-gVj3f43bCfhQAAU5EnJWsiCnisqekLDOJ7aDRO_ro1BXetqvFHSxlXlji3LLrq1JzPE4eic3ybyglrMUOBhdcO7t2smTcpeVdoIqoh-Gd9L85NVzCOQtOR-ZpI_CfFJjfBUR4InO7rvbDE4Re7y4rBEtAWHNff6g" />
                </div>
                <!-- Footer Copyright -->
                <div class="mt-auto">
                    <p class="text-label-md font-label-md text-outline">© 2024 Apex Task. All rights reserved.</p>
                </div>
            </div>
        </section>
        <!-- Right Side: Login Card -->
        <section class="w-full lg:w-1/2 bg-background flex items-center justify-center p-md lg:p-2xl relative">
            <div class="w-full max-w-md space-y-xl">
                <!-- Mobile Logo (Visible only on mobile) -->
                <div class="flex lg:hidden items-center justify-center gap-sm mb-2xl">
                    <div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary text-headline-sm">dashboard</span>
                    </div>
                    <span class="font-headline-sm text-headline-sm font-bold text-primary">Apex Task</span>
                </div>
                <!-- Header -->
                <div class="text-center lg:text-left">
                    <h3 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Welcome back</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant">Log in to your account to continue.</p>
                </div>
                <!-- Social Logins -->
                <div class="grid grid-cols-2 gap-md">
                    <button
                        class="flex items-center justify-center gap-sm h-12 bg-surface-container-low border border-outline-variant/30 rounded-lg hover:bg-surface-container transition-all active:scale-[0.98]">
                        <svg class="w-5 h-5" viewbox="0 0 24 24">
                            <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                fill="currentColor"></path>
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="currentColor"></path>
                            <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"
                                fill="currentColor"></path>
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 12-4.53z"
                                fill="currentColor"></path>
                        </svg>
                        <span class="font-label-md text-label-md">Google</span>
                    </button>
                    <button
                        class="flex items-center justify-center gap-sm h-12 bg-surface-container-low border border-outline-variant/30 rounded-lg hover:bg-surface-container transition-all active:scale-[0.98]">
                        <svg class="w-5 h-5" viewbox="0 0 24 24">
                            <path
                                d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.43.372.823 1.102.823 2.222 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"
                                fill="currentColor"></path>
                        </svg>
                        <span class="font-label-md text-label-md">GitHub</span>
                    </button>
                </div>
                <!-- Separator -->
                <div class="flex items-center gap-md">
                    <div class="h-px flex-1 bg-outline-variant/30"></div>
                    <span class="text-label-md font-label-md text-outline tracking-wider">OR CONTINUE WITH EMAIL</span>
                    <div class="h-px flex-1 bg-outline-variant/30"></div>
                </div>
                <!-- Form -->
                @if (session('status'))
                    <p role="status" class="rounded-lg border border-primary/30 bg-primary/10 px-md py-sm font-label-md text-label-md text-primary">{{ session('status') }}</p>
                @endif
                <form class="space-y-lg" id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf
                    @if ($errors->any())
                        <div
                            class="rounded-lg border border-error/40 bg-error/10 px-md py-sm font-label-md text-label-md text-error">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div class="space-y-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant" for="email">Email Address</label>
                        <div class="relative group">
                            <input
                                class="w-full h-12 bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-md font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all @error('email') border-error focus:border-error focus:ring-error/40 @enderror"
                                id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                                placeholder="name@company.com" required="" type="email" />
                        </div>
                        @error('email')
                            <p class="font-label-md text-label-md text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-sm">
                        <div class="flex justify-between items-center">
                            <label class="font-label-md text-label-md text-on-surface-variant"
                                for="password">Password</label>
                            <a class="text-label-md font-label-md text-primary hover:underline decoration-primary/50"
                                href="{{ route('password.request') }}">Forgot password?</a>
                        </div>
                        <div class="relative group">
                            <input
                                class="w-full h-12 bg-surface-container-lowest border border-outline-variant/30 rounded-lg px-md pr-12 font-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all @error('password') border-error focus:border-error focus:ring-error/40 @enderror"
                                id="password" name="password" autocomplete="current-password" placeholder="••••••••"
                                required="" type="password" />
                            <button
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant hover:text-on-surface transition-colors"
                                onclick="togglePassword()" type="button">
                                <span class="material-symbols-outlined" id="visibility-icon">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="font-label-md text-label-md text-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center">
                        <input
                            class="w-4 h-4 rounded border-outline-variant bg-surface-container-lowest text-primary focus:ring-primary focus:ring-offset-background"
                            id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} />
                        <label class="ml-sm font-label-md text-label-md text-on-surface-variant cursor-pointer select-none"
                            for="remember">Remember me for 30 days</label>
                    </div>
                    <button
                        class="w-full h-12 login-gradient text-white font-headline-sm rounded-lg shadow-lg shadow-primary/20 hover:shadow-primary/30 transition-all active:scale-[0.98] mt-md"
                        type="submit">
                        Login
                    </button>
                </form>
                <!-- Footer Sign Up -->
                <p class="text-center text-body-md font-body-md text-on-surface-variant">
                    Don't have an account?
                    <a class="text-primary font-bold hover:underline decoration-primary/50 ml-xs"
                        href="{{ route('register') }}">Sign Up</a>
                </p>
                <!-- Legal Footer -->
                <footer
                    class="pt-2xl border-t border-outline-variant/10 flex flex-wrap justify-center lg:justify-start gap-lg">
                    <a class="text-label-md font-label-md text-outline hover:text-on-surface transition-colors"
                        href="{{ route('privacy') }}">Privacy Policy</a>
                    <a class="text-label-md font-label-md text-outline hover:text-on-surface transition-colors"
                        href="{{ route('terms') }}">Terms of Service</a>
                </footer>
            </div>
            <!-- Absolute decorative glow for mobile/small screens -->
            <div
                class="lg:hidden absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-primary/5 to-transparent pointer-events-none -z-10">
            </div>
        </section>
    </main>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('visibility-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.innerText = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                icon.innerText = 'visibility';
            }
        }

        // Loading state while the form is being submitted to Fortify.
        document.getElementById('loginForm')?.addEventListener('submit', (e) => {
            const btn = e.target.querySelector('button[type="submit"]');
            if (!btn) {
                return;
            }
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-headline-sm">progress_activity</span>';
            btn.classList.add('opacity-80', 'pointer-events-none');
        });

        // Atmospheric mouse glow effect on login side
        document.addEventListener('mousemove', (e) => {
            const loginSection = document.querySelector('section:nth-child(2)');
            const rect = loginSection.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            if (x > 0 && x < rect.width && y > 0 && y < rect.height) {
                loginSection.style.setProperty('--mouse-x', `${x}px`);
                loginSection.style.setProperty('--mouse-y', `${y}px`);
            }
        });
    </script>
    <style>
        /* Modern subtle spotlight effect for interactivity */
        section:nth-child(2)::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(600px circle at var(--mouse-x, 0) var(--mouse-y, 0), rgba(192, 193, 255, 0.03), transparent 40%);
            pointer-events: none;
            z-index: 0;
        }
    </style>
@endsection