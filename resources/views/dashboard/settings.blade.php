@extends('layouts.dashboard')

@section('title', 'Settings | Apex Task')

@php $active = 'settings'; @endphp

@section('page')
    <div x-data="settingsPage()" class="contents">
        <!-- Main Content Area -->
        <main class="ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-y-auto custom-scrollbar p-gutter bg-surface-container-lowest">
            <div class="max-w-[1000px] mx-auto">
                <!-- Page Title & Description -->
                <div class="mb-xl">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Settings</h2>
                    <p class="text-on-surface-variant text-body-lg mt-xs">Manage your account preferences, security settings,
                        and interface customization.</p>
                </div>

                <!-- Settings Navigation Tabs -->
                <div class="flex gap-lg border-b border-outline-variant/20 mb-xl">
                    <template x-for="tab in tabs" :key="tab.id">
                        <button @click="activeTab = tab.id"
                            :class="activeTab === tab.id ? 'border-b-2 border-primary text-primary font-bold' : 'border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium'"
                            class="px-sm py-md text-body-md transition-colors" x-text="tab.label"></button>
                    </template>
                </div>

                <form method="POST" action="{{ route('dashboard.settings.update') }}" class="space-y-lg">
                    @csrf
                    @method('PUT')

                    <!-- Profile Tab -->
                    <div x-show="activeTab === 'profile'" x-transition.opacity>
                        <div class="grid grid-cols-12 gap-lg">
                            <div class="col-span-12 lg:col-span-8 space-y-lg">
                                <section class="glass-card rounded-2xl p-xl">
                                    <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
                                        <span class="material-symbols-outlined text-primary">person</span>
                                        Personal Information
                                    </h3>
                                    <div class="grid grid-cols-2 gap-xl">
                                        <div class="space-y-sm">
                                            <label class="text-label-md text-on-surface-variant block">First Name</label>
                                            <input name="first_name" value="{{ $firstName }}"
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all"
                                                type="text" required />
                                        </div>
                                        <div class="space-y-sm">
                                            <label class="text-label-md text-on-surface-variant block">Last Name</label>
                                            <input name="last_name" value="{{ $lastName }}"
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all"
                                                type="text" />
                                        </div>
                                        <div class="col-span-2 space-y-sm">
                                            <label class="text-label-md text-on-surface-variant block">Email Address</label>
                                            <input name="email" value="{{ $email }}"
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all"
                                                type="email" required />
                                        </div>
                                    </div>
                                    <div class="mt-xl flex justify-end">
                                        <button type="submit"
                                            class="px-xl py-sm bg-primary text-on-primary rounded-xl font-bold hover:shadow-[0_0_20px_rgba(192,193,255,0.3)] transition-all">Save
                                            Changes</button>
                                    </div>
                                </section>
                            </div>
                            <div class="col-span-12 lg:col-span-4 space-y-lg">
                                <!-- Avatar Upload -->
                                <section class="glass-card rounded-2xl p-xl flex flex-col items-center text-center">
                                    <div class="relative group">
                                        <div
                                            class="w-32 h-32 rounded-3xl overflow-hidden border-2 border-primary/30 group-hover:border-primary transition-all">
                                            <img class="w-full h-full object-cover"
                                                src="{{ asset('user.png') }}" />
                                        </div>
                                        <button type="button"
                                            class="absolute -bottom-2 -right-2 w-10 h-10 bg-primary text-on-primary rounded-xl flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
                                            <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                                        </button>
                                    </div>
                                    <h4 class="mt-lg font-headline-sm text-headline-sm">{{ Auth::user()->name }}</h4>
                                    <p class="text-on-surface-variant text-body-md">Joined {{ Auth::user()->created_at?->format('F Y') }}</p>
                                </section>
                            </div>
                        </div>
                    </div>

                    <!-- Preferences Tab -->
                    <div x-show="activeTab === 'preferences'" x-transition.opacity>
                        <section class="glass-card rounded-2xl p-xl">
                            <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
                                <span class="material-symbols-outlined text-primary">tune</span>
                                App Preferences
                            </h3>
                            <div class="space-y-md">
                                <div
                                    class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
                                    <div>
                                        <p class="font-bold text-body-lg">Automatic Dark Mode</p>
                                        <p class="text-on-surface-variant text-body-md">Sync the theme with your system
                                            preferences.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="radio" name="theme" value="system"
                                            {{ ($settings->theme ?? 'system') === 'system' ? 'checked' : '' }}
                                            class="sr-only peer" />
                                        <span
                                            class="px-4 py-1.5 rounded-full text-sm border border-outline-variant/30 peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary transition-all">System</span>
                                    </label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="radio" name="theme" value="light"
                                            {{ ($settings->theme ?? '') === 'light' ? 'checked' : '' }}
                                            class="sr-only peer" />
                                        <span
                                            class="px-4 py-1.5 rounded-full text-sm border border-outline-variant/30 peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary transition-all">Light</span>
                                    </label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="radio" name="theme" value="dark"
                                            {{ ($settings->theme ?? '') === 'dark' ? 'checked' : '' }}
                                            class="sr-only peer" />
                                        <span
                                            class="px-4 py-1.5 rounded-full text-sm border border-outline-variant/30 peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary transition-all">Dark</span>
                                    </label>
                                </div>
                                <div
                                    class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
                                    <div>
                                        <p class="font-bold text-body-lg">Desktop Notifications</p>
                                        <p class="text-on-surface-variant text-body-md">Get instant alerts when a task is
                                            assigned to you.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="push_notifications"
                                            class="sr-only peer" {{ old('push_notifications', $settings->push_notifications ?? false) ? 'checked' : '' }} />
                                        <div
                                            class="w-11 h-6 bg-surface-variant rounded-full peer-focus:outline-none peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full">
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="mt-xl flex justify-end">
                                <button type="submit"
                                    class="px-xl py-sm bg-primary text-on-primary rounded-xl font-bold hover:shadow-[0_0_20px_rgba(192,193,255,0.3)] transition-all">Save
                                    Changes</button>
                            </div>
                        </section>
                    </div>

                    <!-- Notifications Tab -->
                    <div x-show="activeTab === 'notifications'" x-transition.opacity>
                        <section class="glass-card rounded-2xl p-xl">
                            <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
                                <span class="material-symbols-outlined text-primary">notifications</span>
                                Notification Settings
                            </h3>
                            <div class="space-y-md">
                                <div
                                    class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
                                    <div>
                                        <p class="font-bold text-body-lg">Email Notifications</p>
                                        <p class="text-on-surface-variant text-body-md">Receive updates via email.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="email_notifications"
                                            class="sr-only peer" {{ old('email_notifications', $settings->email_notifications ?? false) ? 'checked' : '' }} />
                                        <div
                                            class="w-11 h-6 bg-surface-variant rounded-full peer-focus:outline-none peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full">
                                        </div>
                                    </label>
                                </div>
                                <div
                                    class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
                                    <div>
                                        <p class="font-bold text-body-lg">Push Notifications</p>
                                        <p class="text-on-surface-variant text-body-md">Receive browser push alerts.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="push_notifications"
                                            class="sr-only peer" {{ old('push_notifications', $settings->push_notifications ?? false) ? 'checked' : '' }} />
                                        <div
                                            class="w-11 h-6 bg-surface-variant rounded-full peer-focus:outline-none peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full">
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="mt-xl flex justify-end">
                                <button type="submit"
                                    class="px-xl py-sm bg-primary text-on-primary rounded-xl font-bold hover:shadow-[0_0_20px_rgba(192,193,255,0.3)] transition-all">Save
                                    Changes</button>
                            </div>
                        </section>
                    </div>

                    <!-- Appearance Tab -->
                    <div x-show="activeTab === 'appearance'" x-transition.opacity>
                        <section class="glass-card rounded-2xl p-xl">
                            <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm">
                                <span class="material-symbols-outlined text-primary">palette</span>
                                Appearance
                            </h3>
                            <p class="text-on-surface-variant text-body-md mb-lg">Choose your preferred theme.</p>
                            <div class="grid grid-cols-3 gap-md">
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="light" class="sr-only peer"
                                        {{ ($settings->theme ?? 'system') === 'light' ? 'checked' : '' }} />
                                    <div
                                        class="p-md rounded-xl border border-outline-variant/30 peer-checked:border-primary peer-checked:ring-2 peer-checked:ring-primary/20 transition-all">
                                        <div class="w-full h-24 rounded-lg bg-white border border-outline-variant/20 mb-sm"></div>
                                        <p class="text-body-md font-bold text-center">Light</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="dark" class="sr-only peer"
                                        {{ ($settings->theme ?? 'system') === 'dark' ? 'checked' : '' }} />
                                    <div
                                        class="p-md rounded-xl border border-outline-variant/30 peer-checked:border-primary peer-checked:ring-2 peer-checked:ring-primary/20 transition-all">
                                        <div class="w-full h-24 rounded-lg bg-zinc-900 border border-outline-variant/20 mb-sm"></div>
                                        <p class="text-body-md font-bold text-center">Dark</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="system" class="sr-only peer"
                                        {{ ($settings->theme ?? 'system') === 'system' ? 'checked' : '' }} />
                                    <div
                                        class="p-md rounded-xl border border-outline-variant/30 peer-checked:border-primary peer-checked:ring-2 peer-checked:ring-primary/20 transition-all">
                                        <div class="w-full h-24 rounded-lg bg-gradient-to-r from-white to-zinc-900 border border-outline-variant/20 mb-sm"></div>
                                        <p class="text-body-md font-bold text-center">System</p>
                                    </div>
                                </label>
                            </div>
                            <div class="mt-xl flex justify-end">
                                <button type="submit"
                                    class="px-xl py-sm bg-primary text-on-primary rounded-xl font-bold hover:shadow-[0_0_20px_rgba(192,193,255,0.3)] transition-all">Save
                                    Changes</button>
                            </div>
                        </section>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
    <script>
        function settingsPage() {
            return {
                activeTab: 'profile',
                tabs: [
                    { id: 'profile', label: 'Profile' },
                    { id: 'account', label: 'Account' },
                    { id: 'security', label: 'Security' },
                    { id: 'notifications', label: 'Notifications' },
                    { id: 'appearance', label: 'Appearance' },
                ],
            };
        }
    </script>
@endpush
