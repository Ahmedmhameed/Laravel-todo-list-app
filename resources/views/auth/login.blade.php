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
                        Manage your projects and tasks with your team in Apex Task.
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
                    <p class="text-label-md font-label-md text-outline">© {{ now()->year }} Apex Task. All rights reserved.</p>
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
                                onclick="togglePassword()" type="button" aria-label="Show or hide password">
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
                            for="remember">Remember me</label>
                    </div>
                    <button
                        class="w-full h-12 login-gradient text-white font-headline-sm rounded-lg shadow-lg shadow-primary/20 hover:shadow-primary/30 transition-all active:scale-[0.98] mt-md"
                        type="submit">
                        Login
                    </button>
                </form>
                <!-- Passkey sign-in (G34): no password, and outside the wrong-password limit. -->
                <div class="space-y-sm" x-data="passkeySignIn()" x-show="supported">
                    <button type="button" data-passkey-signin @click="start()" :disabled="busy"
                        class="w-full h-12 flex items-center justify-center gap-sm rounded-lg border border-outline-variant/50 text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors disabled:opacity-60">
                        <span class="material-symbols-outlined" aria-hidden="true">passkey</span>
                        Sign in with a passkey
                    </button>
                    <p role="alert" class="font-label-md text-label-md text-error text-center" x-show="error" x-text="error"></p>
                </div>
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
        function passkeySignIn() {
            return {
                busy: false,
                error: '',
                supported: !! window.PublicKeyCredential?.parseRequestOptionsFromJSON,
                async request(url, body) {
                    const response = await fetch(url, {
                        method: body ? 'POST' : 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: body ? JSON.stringify(body) : undefined,
                    });
                    if (! response.ok) {
                        throw new Error('The passkey request failed.');
                    }
                    return response.json();
                },
                async start() {
                    this.error = '';
                    this.busy = true;
                    try {
                        const { options } = await this.request(@js(route('passkey.login-options')));
                        const credential = await navigator.credentials.get({ publicKey: PublicKeyCredential.parseRequestOptionsFromJSON(options) });
                        const { redirect } = await this.request(@js(route('passkey.login')), {
                            credential: credential.toJSON(),
                            remember: document.getElementById('remember').checked,
                        });
                        window.location.href = redirect;
                    } catch {
                        // Cancelled, no passkey on this device, or one this app does not know (G34).
                        this.error = 'No passkey for this account';
                        this.busy = false;
                    }
                },
            };
        }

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