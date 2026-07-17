<?php

namespace App\Http\Controllers;

use App\Models\UserSetting;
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
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'theme' => ['nullable', 'string', Rule::in(['light', 'dark', 'system'])],
            'email_notifications' => ['nullable', 'boolean'],
            'push_notifications' => ['nullable', 'boolean'],
        ]);

        $user->forceFill([
            'name' => trim($validated['first_name'].' '.($validated['last_name'] ?? '')),
            'email' => $validated['email'],
        ])->save();

        $settings = $user->settings ?? new UserSetting(['user_id' => $user->id]);
        $settings->fill([
            'theme' => $validated['theme'] ?? $settings->theme,
            'email_notifications' => $validated['email_notifications'] ?? $settings->email_notifications,
            'push_notifications' => $validated['push_notifications'] ?? $settings->push_notifications,
        ])->save();

        return back()->with('status', 'settings-updated');
    }
}
