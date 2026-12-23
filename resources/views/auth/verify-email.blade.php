@extends('layouts.auth')

@section('title', 'Verify Email | Apex Task')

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
                    style="font-variation-settings: 'FILL' 1;">mark_email_read</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">Apex Task</h1>
            <p class="font-label-md text-label-md text-primary tracking-widest uppercase mt-xs">Premium SaaS</p>
        </div>
        <!-- Verify Email Card -->
        <div class="glass-panel p-xl rounded-xl shadow-2xl flex flex-col gap-lg">
            <div class="text-center">
                <h2 class="font-headline-sm text-headline-sm text-on-surface mb-sm">Verify your email</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Thanks for signing up! Before getting started, please verify your email address by clicking the link
                    we just emailed to <span class="text-on-surface font-medium">{{ auth()->user()->email }}</span>.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div
                    class="rounded-lg border border-primary/40 bg-primary/10 px-md py-sm font-label-md text-label-md text-primary">
                    A fresh verification link has been sent to your email address.
                </div>
            @endif

            <div class="flex flex-col gap-md">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button
                        class="gradient-button w-full h-[48px] rounded-lg font-label-md text-on-primary flex items-center justify-center gap-sm"
                        type="submit">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="w-full h-[44px] bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md rounded-lg transition-colors flex items-center justify-center gap-sm"
                        type="submit">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
        <!-- Footer Text -->
        <div class="mt-xl text-center">
            <p class="font-body-md text-on-surface-variant/60 text-xs">
                © {{ now()->year }} Apex Task. All rights reserved.
            </p>
        </div>
    </main>
@endsection
