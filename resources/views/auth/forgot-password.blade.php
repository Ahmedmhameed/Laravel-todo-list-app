@extends('layouts.auth')

@section('title', 'Forgot Password | Apex Task')

@section('page')
    <!-- Ambient Background Elements -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/10 rounded-full blur-[120px] animate-pulse">
        </div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary-container/5 rounded-full blur-[120px]">
        </div>

    </div>
    <main class="relative z-10 mx-auto w-full min-h-screen max-w-md flex flex-col items-center justify-center px-gutter">
        <!-- Logo Branding -->
        <div class="flex flex-col items-center mb-xl">
            <div class="w-12 h-12 rounded-xl bg-primary flex items-center justify-center mb-md animate-float">
                <span class="material-symbols-outlined text-on-primary text-2xl"
                    style="font-variation-settings: 'FILL' 1;">add_task</span>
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
            <form class="flex flex-col gap-md" method="POST" action="{{ route('password.email') }}">
                @csrf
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
                <!-- Email Input -->
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant ml-xs" for="email">Email
                        Address</label>
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none text-outline group-focus-within:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">mail</span>
                        </div>
                        <input
                            class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-md pl-[44px] pr-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all duration-200 font-body-md @error('email') border-error focus:border-error focus:ring-error/40 @enderror"
                            id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                            placeholder="name@company.com" required="" type="email" />
                    </div>
                </div>
                <!-- Submit Button -->
                <button
                    class="gradient-button w-full h-[48px] rounded-lg font-label-md text-on-primary flex items-center justify-center gap-sm overflow-hidden"
                    type="submit">
                    <span id="btnText">Send Reset Link</span>
                    <span class="material-symbols-outlined animate-spin hidden" id="loadingIcon">progress_activity</span>
                </button>
            </form>
            <div class="flex flex-col items-center gap-md border-t border-outline-variant/20 pt-lg">
                <a class="flex items-center gap-xs font-body-md text-on-surface-variant hover:text-primary transition-colors duration-200"
                    href="{{ route('login') }}">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Back to Login</span>
                </a>
            </div>
        </div>
        <!-- Footer Text -->
        <div class="mt-xl text-center">
            <p class="font-body-md text-on-surface-variant/60 text-xs">
                © {{ now()->year }} Apex Task. All rights reserved.
            </p>
        </div>
    </main>
    <!-- Success Modal (Hidden by default) -->
    <div class="fixed inset-0 z-50 flex items-center justify-center px-gutter opacity-0 pointer-events-none transition-all duration-300"
        id="successModal">
        <div class="absolute inset-0 bg-background/60 backdrop-blur-sm"></div>
        <div class="glass-panel max-w-sm w-full p-xl rounded-xl relative z-10 text-center transform scale-95 transition-transform duration-300"
            id="modalContent">
            <div class="w-16 h-16 bg-primary/20 rounded-full flex items-center justify-center mx-auto mb-lg">
                <span class="material-symbols-outlined text-primary text-3xl"
                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-sm">Check your email</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-lg">
                We've sent a password reset link to your email address. Please follow the instructions to reset your
                password.
            </p>
            <button
                class="w-full h-[44px] bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md rounded-lg transition-colors"
                onclick="closeModal()">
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

        // Loading state while the request is submitted to Fortify.
        form?.addEventListener('submit', () => {
            btnText.classList.add('opacity-0');
            loadingIcon.classList.remove('hidden');
            form.querySelectorAll('input, button').forEach(el => el.disabled = true);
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

        // Auto-open the success modal when Fortify reports the link was sent.
        @if (session('status'))
            showSuccess();
        @endif

        // Mouse Move Effect for background lighting
        document.body.addEventListener('mousemove', (e) => {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            const light = document.querySelector('.bg-primary\\/10');
            light.style.transform = `translate(${x * 50}px, ${y * 50}px)`;
        });
    </script>
@endsection