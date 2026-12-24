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
                <p class="font-body-lg text-body-lg text-on-surface-variant">The unified workspace for technical teams.</p>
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
                    <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Get started with your account.</p>
                </div>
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
                                type="button" onclick="toggleRegisterPassword()" aria-label="Show or hide password">
                                <span class="material-symbols-outlined text-[20px]" id="register-password-icon">visibility</span>
                            </button>
                        </div>
                        <!-- Strength Indicator -->
                        <div class="mt-xs px-xs space-y-xs">
                            <div class="flex gap-1">
                                <div class="strength-bar flex-1 bg-outline-variant/20"></div>
                                <div class="strength-bar flex-1 bg-outline-variant/20"></div>
                                <div class="strength-bar flex-1 bg-outline-variant/20"></div>
                                <div class="strength-bar flex-1 bg-outline-variant/20"></div>
                            </div>
                            <div class="flex justify-between items-center">
                                <p class="font-label-md text-[10px] text-on-surface-variant">Strong password required</p>
                                <p id="strength-text" class="font-label-md text-[10px] text-on-surface-variant">None</p>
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

        // Password strength: by length and by the mix of lowercase, uppercase, digits and symbols.
        // A common password is weak whatever else it has. This is advice only; the server decides.
        const commonPasswords = new Set([
            'password', 'password1', 'password12', 'password123', 'password1234', 'password!', 'password1!',
            'passw0rd', 'p@ssword', 'p@ssw0rd', '12345678', '123456789', '1234567890', '123123123',
            '11111111', '00000000', 'qwerty123', 'qwertyuiop', '1q2w3e4r', '1qaz2wsx', 'abc12345',
            'iloveyou', 'sunshine', 'princess', 'football', 'baseball', 'superman', 'trustno1',
            'letmein123', 'welcome1', 'welcome123', 'admin123', 'changeme',
        ]);
        const ratings = {
            weak: { label: 'Weak', bars: 1, bar: 'bg-error', text: 'text-error' },
            medium: { label: 'Medium', bars: 2, bar: 'bg-tertiary', text: 'text-tertiary' },
            strong: { label: 'Strong', bars: 4, bar: 'bg-primary', text: 'text-primary' },
        };

        function ratePassword(value) {
            const kinds = [/[a-z]/, /[A-Z]/, /[0-9]/, /[^A-Za-z0-9]/].filter((kind) => kind.test(value)).length;

            if (commonPasswords.has(value.toLowerCase()) || value.length < 8 || (kinds < 2 && value.length < 12)) {
                return ratings.weak;
            }

            return value.length >= 12 && kinds >= 3 ? ratings.strong : ratings.medium;
        }

        const pwd = document.getElementById('password');
        const bars = document.querySelectorAll('.strength-bar');
        const strengthText = document.getElementById('strength-text');

        pwd.addEventListener('input', (e) => {
            const rating = e.target.value.length === 0 ? null : ratePassword(e.target.value);

            bars.forEach((bar, index) => bar.className = 'strength-bar flex-1 ' + (rating && index < rating.bars ? rating.bar : 'bg-outline-variant/20'));
            strengthText.innerText = rating ? rating.label : 'None';
            strengthText.className = 'font-label-md text-[10px] ' + (rating ? rating.text : 'text-on-surface-variant');
        });
    </script>
@endsection