<?php

namespace App\Http\Controllers;

use App\Models\UserSetting;
use App\Services\Display;
use App\Services\UserService;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $settings = $user->settings ?? UserSetting::create(['user_id' => $user->id]);

        $nameParts = explode(' ', $user->name, 2);

        return view('dashboard.settings', [
            'firstName' => $nameParts[0] ?? '',
            'lastName' => $nameParts[1] ?? '',
            'email' => $user->email,
            'settings' => $settings,
            'user' => $user,
            'passkeys' => $user->passkeys()->orderBy('name')->get(),
            'deletionImpact' => app(UserService::class)->deletionImpact($user),
            'tab' => $this->openTab(),
            'timezones' => DateTimeZone::listIdentifiers(),
            'timezone' => Display::timezone(),
            'theme' => Display::theme(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $this->normalizeToggles($request);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'timezone' => ['nullable', 'string', 'timezone:all'],
            'theme' => ['nullable', 'string', Rule::in(Display::THEMES)],
            'email_notifications' => ['nullable', 'boolean'],
            'push_notifications' => ['nullable', 'boolean'],
        ]);

        app(UserService::class)->updateProfile(
            $user,
            trim($validated['first_name'].' '.($validated['last_name'] ?? '')),
            $validated['email'],
        );

        $settings = $user->settings ?? new UserSetting(['user_id' => $user->id]);
        $settings->fill(array_filter([
            'timezone' => $validated['timezone'] ?? null,
            'theme' => $validated['theme'] ?? null,
            'email_notifications' => $validated['email_notifications'] ?? null,
            'push_notifications' => $validated['push_notifications'] ?? null,
        ], fn (mixed $value): bool => $value !== null))->save();

        return back()->with('status', 'settings-updated');
    }

    /**
     * The tab to come back to after a security or account form.
     */
    private function openTab(): string
    {
        $errors = session('errors');
        $has = fn (string $bag): bool => $errors?->getBag($bag)->any() ?? false;

        if ($has('deleteAccount')) {
            return 'account';
        }

        $fromSecurity = preg_match('/^(password-updated|two-factor|passkey|recovery-codes)/', (string) session('status')) === 1;

        return $fromSecurity || $has('security') || $has('updatePassword') || $has('confirmTwoFactorAuthentication') ? 'security' : 'profile';
    }

    /**
     * A checked checkbox sends "on" and a hidden field sends "0". Turn what the form sends
     * into booleans before validation, and leave out toggles the form did not send.
     */
    private function normalizeToggles(Request $request): void
    {
        foreach (['email_notifications', 'push_notifications'] as $field) {
            if (! $request->has($field)) {
                continue;
            }

            $request->merge([$field => filter_var($request->input($field), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)]);
        }
    }
}
