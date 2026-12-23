@extends('layouts.auth')

@section('title', 'Confirm Password | Apex Task')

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
                    style="font-variation-settings: 'FILL' 1;">lock</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">Apex Task</h1>
            <p class="font-label-md text-label-md text-primary tracking-widest uppercase mt-xs">Premium SaaS</p>
        </div>
        <!-- Confirm Password Card -->
        <div class="glass-panel p-xl rounded-xl shadow-2xl flex flex-col gap-lg">
            <div class="text-center">
                <h2 class="font-headline-sm text-headline-sm text-on-surface mb-sm">Confirm your password</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    This is a secure area of the application. Please confirm your password before continuing.
                </p>
            </div>

            <form class="flex flex-col gap-md" method="POST" action="{{ route('password.confirm') }}">
                @csrf
                @if ($errors->any())
                    <div
                        class="rounded-lg border border-error/40 bg-error/10 px-md py-sm font-label-md text-label-md text-error">
                        {{ $errors->first() }}
                    </div>
                @endif
                <!-- Password Input -->
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface-variant ml-xs" for="password">Password</label>
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-md flex items-center pointer-events-none text-outline group-focus-within:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">lock</span>
                        </div>
                        <input
                            class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-md pl-[44px] pr-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary transition-all duration-200 font-body-md @error('password') border-error focus:border-error focus:ring-error/40 @enderror"
                            id="password" name="password" autocomplete="current-password" placeholder="••••••••"
                            required="" type="password" />
                    </div>
                    @error('password')
                        <p class="font-label-md text-label-md text-error px-xs">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Submit Button -->
                <button
                    class="gradient-button w-full h-[48px] rounded-lg font-label-md text-on-primary flex items-center justify-center gap-sm"
                    type="submit">
                    <span class="material-symbols-outlined text-[18px]">check</span>
                    Confirm Password
                </button>
            </form>
        </div>
        <!-- Footer Text -->
        <div class="mt-xl text-center">
            <p class="font-body-md text-on-surface-variant/60 text-xs">
                © {{ now()->year }} Apex Task. All rights reserved.
            </p>
        </div>
    </main>
@endsection
