@extends('layouts.dashboard')

@section('title', 'Settings | Apex Task')

@php $active = 'settings'; @endphp

@section('page')
    <div x-data="settingsPage('{{ $tab }}')" class="contents">
        <!-- Main Content Area -->
        <main class="md:ml-[240px] mt-[64px] h-[calc(100vh-64px)] overflow-y-auto custom-scrollbar p-gutter bg-surface-container-lowest">
            <div class="max-w-[1000px] mx-auto">
                <!-- Page Title & Description -->
                <div class="mb-xl">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Settings</h2>
                    <p class="text-on-surface-variant text-body-lg mt-xs">Manage your account preferences, security settings,
                        and interface customization.</p>
                </div>

                <!-- Settings Navigation Tabs: on a narrow screen the row scrolls, not the page -->
                <div data-settings-tabs class="flex gap-lg overflow-x-auto border-b border-outline-variant/20 mb-xl">
                    <template x-for="tab in tabs" :key="tab.id">
                        <button @click="activeTab = tab.id"
                            :class="activeTab === tab.id ? 'border-b-2 border-primary text-primary font-bold' : 'border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-medium'"
                            class="shrink-0 whitespace-nowrap px-sm py-md text-body-md transition-colors" x-text="tab.label"></button>
                    </template>
                </div>

                <form method="POST" action="{{ route('dashboard.settings.update') }}" class="space-y-lg">
                    @csrf

                    @if ($errors->any())
                        <div role="alert" data-settings-errors
                            class="rounded-xl border border-error/30 bg-error/10 px-md py-sm text-body-md text-error">
                            <ul class="list-disc pl-md">
                                @foreach ($errors->all() as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('status') === 'settings-updated')
                        <div role="status" data-settings-status
                            class="rounded-xl border border-primary/30 bg-primary/10 px-md py-sm text-body-md text-primary">
                            Settings saved.
                        </div>
                    @endif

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
                                            <label for="settings-first-name" class="text-label-md text-on-surface-variant block">First Name</label>
                                            <input id="settings-first-name" name="first_name" value="{{ $firstName }}"
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all"
                                                type="text" required />
                                        </div>
                                        <div class="space-y-sm">
                                            <label for="settings-last-name" class="text-label-md text-on-surface-variant block">Last Name</label>
                                            <input id="settings-last-name" name="last_name" value="{{ $lastName }}"
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all"
                                                type="text" />
                                        </div>
                                        <div class="col-span-2 space-y-sm">
                                            <label for="settings-email" class="text-label-md text-on-surface-variant block">Email Address</label>
                                            <input id="settings-email" name="email" value="{{ $email }}"
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all"
                                                type="email" required />
                                        </div>
                                        <div class="col-span-2 space-y-sm">
                                            <label for="email-password" class="text-label-md text-on-surface-variant block">Current password, only to change the email</label>
                                            <input id="email-password" name="current_password" type="password" autocomplete="current-password" data-email-password
                                                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all" />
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
                                <!-- Avatar (G35). Its inputs belong to the forms after the settings form. -->
                                <section class="glass-card rounded-2xl p-xl flex flex-col items-center text-center gap-sm"
                                    data-avatar-card x-data="{ preview: null }">
                                    <img x-show="preview" :src="preview" alt="Preview of the new avatar" style="display: none"
                                        class="w-32 h-32 rounded-full border-2 border-primary/30 object-cover">
                                    <div x-show="!preview">
                                        <x-user-avatar :user="$user" size="xl" />
                                    </div>
                                    <label for="avatar" class="text-label-md text-on-surface-variant">JPG, PNG or WebP, up to 2 MB</label>
                                    <input id="avatar" type="file" name="avatar" form="avatar-form" required
                                        accept="image/jpeg,image/png,image/webp" class="w-full text-body-md"
                                        @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                                    @error('avatar', 'avatar')
                                        <p role="alert" class="text-body-md text-error">{{ $message }}</p>
                                    @enderror
                                    <div class="flex flex-wrap justify-center gap-sm">
                                        <button type="submit" form="avatar-form"
                                            class="px-lg py-sm rounded-xl bg-primary text-on-primary font-bold">Upload</button>
                                        @if ($user->avatar_path)
                                            <button type="submit" form="avatar-remove-form" formnovalidate
                                                class="px-lg py-sm rounded-xl border border-outline-variant/50 text-on-surface">Remove</button>
                                        @endif
                                    </div>
                                    <h4 class="mt-lg font-headline-sm text-headline-sm">{{ Auth::user()->name }}</h4>
                                    <p class="text-on-surface-variant text-body-md">Joined {{ \App\Services\Display::date(\App\Services\Display::local(Auth::user()->created_at)) }}</p>
                                </section>
                            </div>
                        </div>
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
                                        <label for="settings-email-notifications" class="block font-bold text-body-lg">Email Notifications</label>
                                        <p class="text-on-surface-variant text-body-md">Receive updates via email.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="hidden" name="email_notifications" value="0" />
                                        <input type="checkbox" name="email_notifications" value="1" id="settings-email-notifications"
                                            class="sr-only peer" {{ old('email_notifications', $settings->email_notifications ?? false) ? 'checked' : '' }} />
                                        <div
                                            class="w-11 h-6 bg-surface-variant rounded-full peer-focus:outline-none peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full">
                                        </div>
                                    </label>
                                </div>
                                <div
                                    class="flex items-center justify-between p-md rounded-xl hover:bg-surface-container transition-colors">
                                    <div>
                                        <label for="settings-push-notifications" class="block font-bold text-body-lg">Push Notifications</label>
                                        <p class="text-on-surface-variant text-body-md">Receive browser push alerts.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="hidden" name="push_notifications" value="0" />
                                        <input type="checkbox" name="push_notifications" value="1" id="settings-push-notifications"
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
                            <div class="mb-xl space-y-sm max-w-md">
                                <label for="timezone" class="text-label-md text-on-surface-variant block">Timezone</label>
                                <select id="timezone" name="timezone"
                                    class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md text-on-surface focus:border-primary">
                                    @foreach ($timezones as $zone)
                                        <option value="{{ $zone }}" @selected(old('timezone', $timezone) === $zone)>{{ $zone }}</option>
                                    @endforeach
                                </select>
                                <p class="text-body-md text-on-surface-variant">Dates and times are shown, and read when you type them, in this timezone.</p>
                            </div>
                            <p class="text-on-surface-variant text-body-md mb-lg">Choose your preferred theme.</p>
                            <div class="grid grid-cols-3 gap-md">
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="light" class="sr-only peer"
                                        {{ old('theme', $theme) === 'light' ? 'checked' : '' }} />
                                    <div
                                        class="p-md rounded-xl border border-outline-variant/30 peer-checked:border-primary peer-checked:ring-2 peer-checked:ring-primary/20 transition-all">
                                        <div class="w-full h-24 rounded-lg bg-white border border-outline-variant/20 mb-sm"></div>
                                        <p class="text-body-md font-bold text-center">Light</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="dark" class="sr-only peer"
                                        {{ old('theme', $theme) === 'dark' ? 'checked' : '' }} />
                                    <div
                                        class="p-md rounded-xl border border-outline-variant/30 peer-checked:border-primary peer-checked:ring-2 peer-checked:ring-primary/20 transition-all">
                                        <div class="w-full h-24 rounded-lg bg-zinc-900 border border-outline-variant/20 mb-sm"></div>
                                        <p class="text-body-md font-bold text-center">Dark</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="system" class="sr-only peer"
                                        {{ old('theme', $theme) === 'system' ? 'checked' : '' }} />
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

                <form id="avatar-form" method="POST" action="{{ route('dashboard.avatar.store') }}" enctype="multipart/form-data">
                    @csrf
                </form>
                <form id="avatar-remove-form" method="POST" action="{{ route('dashboard.avatar.destroy') }}">
                    @csrf
                    @method('DELETE')
                </form>

                <div x-show="activeTab === 'security'" style="display: none;">
                    <x-settings.security :user="$user" :passkeys="$passkeys" />
                </div>
                <div x-show="activeTab === 'account'" style="display: none;">
                    <x-settings.account :impact="$deletionImpact" />
                </div>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
    <script>
        function settingsPage(tab) {
            return {
                activeTab: tab,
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
