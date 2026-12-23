@extends('layouts.auth')

@section('title', 'Reset Password | Apex Task')

@section('page')
    <!-- Background Atmospheric Elements -->
    <div data-decoration class="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-secondary-container/5 rounded-full blur-[120px]">
        </div>
    </div>
    <!-- Main Content Shell -->
    <main class="relative z-10 mx-auto w-full min-h-screen max-w-[440px] flex flex-col items-center justify-center px-gutter">
        <!-- Brand Header -->
        <div class="flex flex-col items-center mb-xl">
            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center shadow-lg shadow-primary/20 mb-md">
                <span class="material-symbols-outlined text-on-primary text-[28px]"
                    style="font-variation-settings: 'FILL' 1;">terminal</span>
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
            <form class="space-y-lg" id="reset-form" method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="hidden" name="email" value="{{ old('email', $request->email) }}">
                @if (session('status'))
                    <div
                        class="rounded-lg border border-primary/40 bg-primary/10 px-md py-sm font-label-md text-label-md text-primary">
                        {{ session('status') }}
                    </div>
                @endif
                @error('email')
                    <div
                        class="rounded-lg border border-error/40 bg-error/10 px-md py-sm font-label-md text-label-md text-error">
                        {{ $message }}
                    </div>
                @enderror
                @error('password')
                    <div
                        class="rounded-lg border border-error/40 bg-error/10 px-md py-sm font-label-md text-label-md text-error">
                        {{ $message }}
                    </div>
                @enderror
                @error('token')
                    <div
                        class="rounded-lg border border-error/40 bg-error/10 px-md py-sm font-label-md text-label-md text-error">
                        {{ $message }}
                    </div>
                @enderror
                <!-- New Password Field -->
                <div class="space-y-sm">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="new-password">New
                        Password</label>
                    <div
                        class="relative password-gradient-border border border-outline-variant rounded-lg bg-surface-container-lowest transition-all group @error('password') border-error @enderror">
                        <input
                            class="w-full bg-transparent border-none focus:ring-0 text-on-surface py-md pl-md pr-12 font-body-lg text-body-lg placeholder:text-outline-variant"
                            id="new-password" name="password" value="{{ old('password') }}" autocomplete="new-password"
                            oninput="updateStrength(this.value)" placeholder="••••••••" type="password" />
                        <button
                            class="absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center"
                            onclick="toggleVisibility('new-password', this)" type="button" aria-label="Show or hide password">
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
                        <p class="font-label-md text-label-md text-on-surface-variant" id="strength-text">Password strength:
                            <span class="text-outline">Enter a password</span></p>
                    </div>
                </div>
                <!-- Confirm Password Field -->
                <div class="space-y-sm">
                    <label class="font-label-md text-label-md text-on-surface-variant block" for="confirm-password">Confirm
                        New Password</label>
                    <div
                        class="relative password-gradient-border border border-outline-variant rounded-lg bg-surface-container-lowest transition-all group @error('password_confirmation') border-error @enderror">
                        <input
                            class="w-full bg-transparent border-none focus:ring-0 text-on-surface py-md pl-md pr-12 font-body-lg text-body-lg placeholder:text-outline-variant"
                            id="confirm-password" name="password_confirmation" autocomplete="new-password"
                            placeholder="••••••••" type="password" />
                        <button
                            class="absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center"
                            onclick="toggleVisibility('confirm-password', this)" type="button" aria-label="Show or hide password">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Guidance Subtext -->
                <div
                    class="flex items-start gap-sm bg-surface-container-low p-md rounded-lg border border-outline-variant/20">
                    <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">info</span>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-tight">
                        Ensure your password is at least 8 characters long and includes a mix of letters, numbers, and
                        symbols.
                    </p>
                </div>
                <!-- Action Button -->
                <button
                    class="w-full bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md py-md rounded-lg transition-all duration-200 transform active:scale-[0.98] shadow-lg shadow-primary/20 flex items-center justify-center gap-sm group"
                    type="submit">
                    <span>Reset Password</span>
                    <span
                        class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </button>
            </form>
            <footer class="mt-xl text-center">
                <a class="font-label-md text-label-md text-primary hover:text-primary-container transition-colors flex items-center justify-center gap-xs"
                    href="{{ route('login') }}">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Back to Sign In
                </a>
            </footer>
        </div>
        <!-- System Status Tag -->
        <div class="mt-lg flex justify-center">
            <div
                class="inline-flex items-center gap-xs bg-surface-container-high/50 border border-outline-variant/30 px-sm py-xs rounded-full">
                <div class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></div>
                <span class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-tighter">System
                    Secured</span>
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
                bars[i].className = `strength-bar flex-1 rounded-full ${colors[score - 1]}`;
            }

            text.innerHTML = `Password strength: <span class="${colors[score - 1].replace('bg-', 'text-')} font-bold">${labels[score - 1]}</span>`;
        }

        // Form submission loading state (does not block real submission to Fortify).
        const form = document.getElementById('reset-form');
        form?.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> Updating...';
        });
    </script>
@endsection