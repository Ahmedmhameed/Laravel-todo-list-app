@extends('layouts.auth')

@section('title', 'Sign Up | Apex Task')

@section('page')
    <main class="flex min-h-screen w-full">
        <!-- Left Column: Illustration & Branding -->
        <section class="hidden lg:flex flex-col justify-between w-1/2 p-2xl relative overflow-hidden bg-surface">
            <!-- Background Decorative Shader -->
            <div class="absolute inset-0 opacity-20 pointer-events-none">

            </div>
            <!-- Header Identity (Derived from JSON SideNavBar) -->
            <div class="relative z-10 flex items-center gap-md">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary font-bold">bolt</span>
                </div>
                <div>
                    <h1 class="font-headline-sm text-headline-sm font-bold text-primary tracking-tight">Apex Task</h1>
                    <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest">Premium SaaS
                    </p>
                </div>
            </div>
            <!-- Center Illustration -->
            <div class="relative z-10 flex flex-col items-center justify-center text-center max-w-md mx-auto">
                <div
                    class="w-full aspect-square mb-xl rounded-2xl overflow-hidden glass-panel flex items-center justify-center border border-outline-variant/20">
                    <img class="w-4/5 h-4/5 object-contain opacity-80"
                        data-alt="A highly detailed 3D technical illustration of a sleek, dark-themed productivity dashboard. Floating translucent cards with glowing cyan and indigo accents represent project tasks and data nodes. The lighting is moody and cinematic, focusing on the mechanical precision of the interface. The background features deep charcoal tones with subtle metallic textures, conveying a sense of high-performance software."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCOy0_13isb3-QVEL0nRnSDG5W5FCEkDZTIbkgaREHAxuVHv0FtjOdLvvdQ8GA8Mqxm24sr9Pws5bma8CamqwxiJDxHY1w8hSAtk0GDCbHhwmkTPjZ0N9xw89A5DyuZ9NuDwTShlEnqmIQ-n-Cl7BaI767H6Ly7bZfcphcK5AUBh9Fnefq-P86XU_1lkEQbCXZWNpUWUTaFLaEvHlbklt_WYi-TkZywZSmd_XtmChDBE1FdO0Va03E1pA" />
                </div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface mb-md">Master your workflow with precision.
                </h2>
                <p class="font-body-lg text-body-lg text-on-surface-variant">The unified workspace for technical teams. Join
                    over 10,000 developers building the future.</p>
            </div>
            <!-- Footer Stats -->
            <div class="relative z-10 grid grid-cols-3 gap-lg pt-xl border-t border-outline-variant/10">
                <div>
                    <p class="font-headline-sm text-headline-sm text-primary font-bold">99.9%</p>
                    <p class="font-label-md text-label-md text-on-surface-variant">Uptime</p>
                </div>
                <div>
                    <p class="font-headline-sm text-headline-sm text-primary font-bold">256-bit</p>
                    <p class="font-label-md text-label-md text-on-surface-variant">Security</p>
                </div>
                <div>
                    <p class="font-headline-sm text-headline-sm text-primary font-bold">24/7</p>
                    <p class="font-label-md text-label-md text-on-surface-variant">Support</p>
                </div>
            </div>
        </section>
        <!-- Right Column: Sign Up Form -->
        <section
            class="flex flex-col items-center justify-center w-full lg:w-1/2 p-lg lg:p-2xl bg-surface-container-lowest">
            <div class="w-full max-w-md space-y-xl">
                <!-- Mobile Branding -->
                <div class="lg:hidden flex items-center gap-sm mb-xl justify-center">
                    <div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary text-[18px]">bolt</span>
                    </div>
                    <h1 class="font-headline-sm text-headline-sm font-bold text-primary">Apex Task</h1>
                </div>
                <div class="text-center lg:text-left">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Create an account</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Get started with your 14-day free
                        trial today.</p>
                </div>
                <!-- Social Signups -->
                <div class="grid grid-cols-2 gap-md">
                    <button
                        class="flex items-center justify-center gap-sm py-sm px-md rounded-lg border border-outline-variant/30 hover:bg-surface-container-high transition-all active:scale-[0.98]">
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
                        class="flex items-center justify-center gap-sm py-sm px-md rounded-lg border border-outline-variant/30 hover:bg-surface-container-high transition-all active:scale-[0.98]">
                        <svg class="w-5 h-5" viewbox="0 0 24 24">
                            <path
                                d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"
                                fill="currentColor"></path>
                        </svg>
                        <span class="font-label-md text-label-md">GitHub</span>
                    </button>
                </div>
                <!-- Divider -->
                <div class="flex items-center gap-md">
                    <div class="h-px w-full bg-outline-variant/20"></div>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase whitespace-nowrap">Or sign up
                        with email</span>
                    <div class="h-px w-full bg-outline-variant/20"></div>
                </div>
                <!-- Form -->
                <form class="space-y-lg" method="POST" action="{{ route('register') }}">
                    @csrf
                    @if ($errors->any())
                        <div
                            class="rounded-lg border border-error/40 bg-error/10 px-md py-sm font-label-md text-label-md text-error">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div class="space-y-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant ml-xs" for="name">Full
                            Name</label>
                        <div
                            class="relative group focus-glow rounded-lg border border-outline-variant/30 transition-all bg-surface-container-low @error('name') border-error @enderror">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">person</span>
                            <input
                                class="w-full bg-transparent border-none py-3 pl-10 pr-4 text-on-surface placeholder:text-outline/50 focus:ring-0 font-body-md"
                                id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="John Doe"
                                type="text" />
                        </div>
                        @error('name')
                            <p class="font-label-md text-[10px] text-error px-xs">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant ml-xs" for="email">Work
                            Email</label>
                        <div
                            class="relative group focus-glow rounded-lg border border-outline-variant/30 transition-all bg-surface-container-low @error('email') border-error @enderror">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">alternate_email</span>
                            <input
                                class="w-full bg-transparent border-none py-3 pl-10 pr-4 text-on-surface placeholder:text-outline/50 focus:ring-0 font-body-md"
                                id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                                placeholder="name@company.com" type="email" />
                        </div>
                        @error('email')
                            <p class="font-label-md text-[10px] text-error px-xs">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant ml-xs"
                            for="password">Password</label>
                        <div
                            class="relative group focus-glow rounded-lg border border-outline-variant/30 transition-all bg-surface-container-low @error('password') border-error @enderror">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock</span>
                            <input
                                class="w-full bg-transparent border-none py-3 pl-10 pr-12 text-on-surface placeholder:text-outline/50 focus:ring-0 font-body-md"
                                id="password" name="password" autocomplete="new-password" placeholder="••••••••"
                                type="password" />
                            <button
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface transition-colors"
                                type="button" onclick="toggleRegisterPassword()">
                                <span class="material-symbols-outlined text-[20px]" id="register-password-icon">visibility</span>
                            </button>
                        </div>
                        <!-- Strength Indicator -->
                        <div class="mt-xs px-xs space-y-xs">
                            <div class="flex gap-1">
                                <div class="strength-bar flex-1 bg-primary"></div>
                                <div class="strength-bar flex-1 bg-primary"></div>
                                <div class="strength-bar flex-1 bg-outline-variant/20"></div>
                                <div class="strength-bar flex-1 bg-outline-variant/20"></div>
                            </div>
                            <div class="flex justify-between items-center">
                                <p class="font-label-md text-[10px] text-on-surface-variant">Strong password required</p>
                                <p class="font-label-md text-[10px] text-primary">Medium</p>
                            </div>
                        </div>
                        @error('password')
                            <p class="font-label-md text-[10px] text-error px-xs">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-sm">
                        <label class="font-label-md text-label-md text-on-surface-variant ml-xs"
                            for="confirm-password">Confirm Password</label>
                        <div
                            class="relative group focus-glow rounded-lg border border-outline-variant/30 transition-all bg-surface-container-low @error('password_confirmation') border-error @enderror">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">verified_user</span>
                            <input
                                class="w-full bg-transparent border-none py-3 pl-10 pr-4 text-on-surface placeholder:text-outline/50 focus:ring-0 font-body-md"
                                id="confirm-password" name="password_confirmation" autocomplete="new-password"
                                placeholder="••••••••" type="password" />
                        </div>
                        @error('password_confirmation')
                            <p class="font-label-md text-[10px] text-error px-xs">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="pt-sm space-y-md">
                        <button
                            class="w-full bg-primary text-on-primary font-headline-sm py-md rounded-lg shadow-lg hover:shadow-primary/20 hover:brightness-110 active:scale-[0.98] transition-all flex items-center justify-center gap-sm"
                            type="submit">
                            Create Account
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                        <p class="text-center font-label-md text-label-md text-on-surface-variant px-md leading-relaxed">
                            By creating an account, you agree to our
                            <a class="text-primary hover:underline" href="{{ route('terms') }}">Terms of Service</a> and
                            <a class="text-primary hover:underline" href="{{ route('privacy') }}">Privacy Policy</a>.
                        </p>
                    </div>
                </form>
                <div class="pt-xl text-center">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Already have an account?
                        <a class="text-primary font-bold hover:underline ml-xs" href="{{ route('login') }}">Sign In</a>
                    </p>
                </div>
            </div>
        </section>
    </main>
    <!-- Global Hover/Active Effect Overlay Script -->
    <script>
        function toggleRegisterPassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('register-password-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => {
                el.classList.add('scale-95');
                setTimeout(() => el.classList.remove('scale-95'), 150);
            });
        });

        // Simple password strength visualization logic
        const pwd = document.getElementById('password');
        const bars = document.querySelectorAll('.strength-bar');
        const strengthText = document.querySelector('.text-primary.font-label-md');

        pwd.addEventListener('input', (e) => {
            const val = e.target.value;
            if (val.length === 0) {
                bars.forEach(b => b.className = 'strength-bar flex-1 bg-outline-variant/20');
                strengthText.innerText = 'None';
            } else if (val.length < 5) {
                bars[0].className = 'strength-bar flex-1 bg-error';
                bars[1].className = 'strength-bar flex-1 bg-outline-variant/20';
                bars[2].className = 'strength-bar flex-1 bg-outline-variant/20';
                bars[3].className = 'strength-bar flex-1 bg-outline-variant/20';
                strengthText.innerText = 'Weak';
                strengthText.className = 'font-label-md text-[10px] text-error';
            } else if (val.length < 8) {
                bars[0].className = 'strength-bar flex-1 bg-tertiary';
                bars[1].className = 'strength-bar flex-1 bg-tertiary';
                bars[2].className = 'strength-bar flex-1 bg-outline-variant/20';
                bars[3].className = 'strength-bar flex-1 bg-outline-variant/20';
                strengthText.innerText = 'Medium';
                strengthText.className = 'font-label-md text-[10px] text-tertiary';
            } else {
                bars[0].className = 'strength-bar flex-1 bg-primary';
                bars[1].className = 'strength-bar flex-1 bg-primary';
                bars[2].className = 'strength-bar flex-1 bg-primary';
                bars[3].className = 'strength-bar flex-1 bg-primary';
                strengthText.innerText = 'Strong';
                strengthText.className = 'font-label-md text-[10px] text-primary';
            }
        });
    </script>
@endsection