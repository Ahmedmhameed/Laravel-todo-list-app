{{--
Password, two-factor authentication and passkeys (P3-01, G31). Every change carries the current
password. Each form posts to Fortify or the passkey package.
--}}
@props(['user', 'passkeys'])

@php
    $field = 'w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md text-on-surface focus:border-primary';
    $label = 'block text-label-md text-on-surface-variant space-y-xs';
    $button = 'px-xl py-sm bg-primary text-on-primary rounded-xl font-bold';
    $danger = 'px-md py-sm rounded-xl border border-error/40 text-error font-bold';
    $pending = $user->two_factor_secret !== null && $user->two_factor_confirmed_at === null;
    $enabled = $user->two_factor_secret !== null && $user->two_factor_confirmed_at !== null;
    $justConfirmed = session('status') === \Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_CONFIRMED;
    $messages = collect(['updatePassword', 'security', 'confirmTwoFactorAuthentication'])->flatMap(fn (string $bag) => $errors->getBag($bag)->all());
    $done = match (session('status')) {
        'password-updated' => 'Password changed.',
        'two-factor-authentication-disabled' => 'Two-factor authentication is off.',
        'two-factor-authentication-confirmed' => 'Two-factor authentication is on.',
        'passkey-deleted' => 'Passkey removed.',
        default => null,
    };
@endphp

<div class="space-y-lg">
    {{-- G44: first on the tab, so the codes are in view without scrolling. Shown once: only on the
    page that follows the confirmation. Copy and Download read these codes; nothing creates new ones. --}}
    @if ($enabled && $justConfirmed)
        @php $codes = implode("\n", $user->recoveryCodes()); @endphp
        <section data-recovery-codes data-recovery-text="{{ $codes }}" x-data="{ note: '' }" class="rounded-2xl border border-primary/40 bg-primary/5 p-md space-y-sm">
            <p class="font-bold">Save these recovery codes now. They are not shown again.</p>
            <p class="text-body-md text-on-surface-variant">Each one signs you in once if you lose your authenticator.</p>
            <ul class="grid grid-cols-1 gap-x-lg font-code text-body-md sm:grid-cols-2">
                @foreach ($user->recoveryCodes() as $code)
                    <li class="break-all">{{ $code }}</li>
                @endforeach
            </ul>
            <div class="flex flex-wrap items-center gap-sm">
                <button type="button" class="{{ $button }}"
                    @click="(navigator.clipboard ? navigator.clipboard.writeText($root.dataset.recoveryText) : Promise.reject()).then(() => note = 'Copied.', () => note = 'Copying did not work here. Use Download.')">Copy</button>
                <a download="recovery-codes.txt" href="data:text/plain;charset=utf-8,{{ rawurlencode($codes."\n") }}"
                    class="px-xl py-sm rounded-xl border border-outline-variant/50 text-on-surface font-bold">Download</a>
                <span role="status" class="text-body-md text-primary" x-text="note"></span>
            </div>
        </section>
    @endif

    @if ($messages->isNotEmpty())
        <div role="alert" class="rounded-xl border border-error/30 bg-error/10 px-md py-sm text-body-md text-error">
            @foreach ($messages as $message)
                <p>{{ $message }}</p>
            @endforeach
        </div>
    @endif
    @if ($done)
        <div role="status" class="rounded-xl border border-primary/30 bg-primary/10 px-md py-sm text-body-md text-primary">{{ $done }}</div>
    @endif

    <section class="glass-card rounded-2xl p-xl space-y-md">
        <h3 class="font-headline-sm text-headline-sm">Change password</h3>
        <form method="POST" action="{{ route('user-password.update') }}" class="max-w-md space-y-md">
            @csrf
            @method('PUT')
            <label class="{{ $label }}">Current password
                <input type="password" name="current_password" required autocomplete="current-password" class="{{ $field }}" />
            </label>
            <label class="{{ $label }}">New password
                <input type="password" name="password" required autocomplete="new-password" class="{{ $field }}" />
            </label>
            <label class="{{ $label }}">Confirm new password
                <input type="password" name="password_confirmation" required autocomplete="new-password" class="{{ $field }}" />
            </label>
            <button type="submit" class="{{ $button }}">Change password</button>
        </form>
    </section>

    <section class="glass-card rounded-2xl p-xl space-y-md" data-two-factor="{{ $enabled ? 'on' : ($pending ? 'pending' : 'off') }}">
        <h3 class="font-headline-sm text-headline-sm">Two-factor authentication</h3>
        <p class="text-body-md text-on-surface-variant">A code from an authenticator app is asked for when you sign in.</p>

        @if ($pending)
            <p class="text-body-md">Scan the code with your authenticator app, or type the key, then enter the six digits it shows.</p>
            <div class="inline-block rounded-xl bg-white p-md">{!! $user->twoFactorQrCodeSvg() !!}</div>
            <p class="font-code text-body-md">{{ decrypt($user->two_factor_secret) }}</p>
            <form method="POST" action="{{ route('two-factor.confirm') }}" class="flex max-w-md items-end gap-md">
                @csrf
                <label class="{{ $label }} flex-1">Code
                    <input type="text" name="code" required inputmode="numeric" autocomplete="one-time-code" class="{{ $field }}" />
                </label>
                <button type="submit" class="{{ $button }}">Confirm</button>
            </form>
        @endif

        <form method="POST" action="{{ route($enabled || $pending ? 'two-factor.disable' : 'two-factor.enable') }}" class="flex max-w-md items-end gap-md">
            @csrf
            @if ($enabled || $pending)
                @method('DELETE')
            @endif
            <label class="{{ $label }} flex-1">Current password
                <input type="password" name="current_password" required autocomplete="current-password" class="{{ $field }}" />
            </label>
            <button type="submit" class="{{ $enabled || $pending ? $danger : $button }}">{{ $enabled ? 'Disable' : ($pending ? 'Cancel setup' : 'Enable') }}</button>
        </form>
    </section>

    <section class="glass-card rounded-2xl p-xl space-y-md">
        <h3 class="font-headline-sm text-headline-sm">Passkeys</h3>
        <p class="text-body-md text-on-surface-variant">A passkey signs you in from the sign-in page without your password; with two-factor on, you are still asked for a code. Add and remove them here.</p>

        <ul class="space-y-sm">
            @forelse ($passkeys as $passkey)
                <li data-passkey="{{ $passkey->id }}" class="flex flex-wrap items-end justify-between gap-md border-b border-outline-variant/20 pb-sm">
                    <span class="text-body-md">{{ $passkey->name }}
                        <span class="block text-on-surface-variant">Added {{ \App\Services\Display::date(\App\Services\Display::local($passkey->created_at)) }}</span>
                    </span>
                    <form method="POST" action="{{ route('passkey.destroy', $passkey) }}" class="flex items-end gap-sm">
                        @csrf
                        @method('DELETE')
                        <input type="password" name="current_password" required autocomplete="current-password" placeholder="Current password" aria-label="Current password to remove {{ $passkey->name }}" class="{{ $field }}" />
                        <button type="submit" class="{{ $danger }}">Remove</button>
                    </form>
                </li>
            @empty
                <li class="text-body-md text-on-surface-variant">No passkeys yet.</li>
            @endforelse
        </ul>

        <form class="max-w-md space-y-md" x-data="passkeyForm()" @submit.prevent="add($event.target)">
            <label class="{{ $label }}">Name
                <input type="text" name="name" required maxlength="255" placeholder="My laptop" class="{{ $field }}" />
            </label>
            <label class="{{ $label }}">Current password
                <input type="password" name="current_password" required autocomplete="current-password" class="{{ $field }}" />
            </label>
            <p role="alert" class="text-body-md text-error" x-show="error" x-text="error" style="display: none;"></p>
            <button type="submit" class="{{ $button }}" :disabled="busy">Add passkey</button>
        </form>
    </section>
</div>

<script>
    function passkeyForm() {
        return {
            busy: false,
            error: '',
            async send(url, body) {
                const response = await fetch(url, {
                    method: body ? 'POST' : 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: body ? JSON.stringify(body) : undefined,
                });
                const data = await response.json().catch(() => ({}));
                if (! response.ok) {
                    throw new Error(data.message || 'The request failed.');
                }
                return data;
            },
            async add(form) {
                this.error = '';
                if (! window.PublicKeyCredential?.parseCreationOptionsFromJSON) {
                    this.error = 'This browser does not support adding passkeys here.';
                    return;
                }
                this.busy = true;
                try {
                    const password = form.elements.current_password.value;
                    await this.send(@js(url('user/confirm-password')), { password });
                    const { options } = await this.send(@js(route('passkey.registration-options')));
                    const credential = await navigator.credentials.create({ publicKey: PublicKeyCredential.parseCreationOptionsFromJSON(options) });
                    await this.send(@js(route('passkey.store')), { name: form.elements.name.value, current_password: password, credential: credential.toJSON() });
                    window.location.reload();
                } catch (exception) {
                    this.error = exception.message;
                    this.busy = false;
                }
            },
        };
    }
</script>
