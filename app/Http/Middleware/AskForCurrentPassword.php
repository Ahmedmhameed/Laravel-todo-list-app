<?php

namespace App\Http\Middleware;

use App\Rules\CurrentPassword;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

/**
 * G31, G33: these routes change how an account is protected, or are an owner's action that is
 * hard to undo, so each request carries the current password; a recent confirmation is not
 * enough. The routes keep their own controllers, which still authorize the action, and a correct
 * password also counts as the confirmation that Fortify's routes ask for.
 */
class AskForCurrentPassword
{
    /**
     * Route name to the error bag its page reads.
     */
    private const ROUTES = [
        'two-factor.enable' => 'security',
        'two-factor.disable' => 'security',
        'two-factor.regenerate-recovery-codes' => 'security',
        'passkey.store' => 'security',
        'passkey.destroy' => 'security',
        'teams.transfer' => 'default',
        'teams.destroy' => 'default',
        'projects.destroy' => 'default',
        'dashboard.settings.update' => 'default',
        'user-profile-information.update' => 'updateProfileInformation',
    ];

    /**
     * These save a profile; only a new email address needs the password.
     */
    private const ONLY_FOR_A_NEW_EMAIL = ['dashboard.settings.update', 'user-profile-information.update'];

    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();

        // Recovery codes are shown once, on the settings page, so they cannot be fetched later.
        abort_if($route === 'two-factor.recovery-codes', 404);

        if ($request->user() !== null && $this->needsPassword($request, $route)) {
            Validator::make($request->only('current_password'), [
                'current_password' => ['bail', 'required', 'string', new CurrentPassword],
            ])->validateWithBag(self::ROUTES[$route]);

            $request->session()->passwordConfirmed();
        }

        return $next($request);
    }

    private function needsPassword(Request $request, ?string $route): bool
    {
        if (! array_key_exists($route ?? '', self::ROUTES)) {
            return false;
        }

        return ! in_array($route, self::ONLY_FOR_A_NEW_EMAIL, true)
            || ($request->filled('email') && $request->input('email') !== $request->user()->email);
    }
}
