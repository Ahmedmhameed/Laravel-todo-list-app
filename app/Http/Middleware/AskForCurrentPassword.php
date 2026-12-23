<?php

namespace App\Http\Middleware;

use App\Rules\CurrentPassword;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

/**
 * G31, G33: these routes change how an account is protected, or are an owner's action that is
 * hard to undo, so each request carries the current password (after the permission check, G47); a recent confirmation is not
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
     * Owner actions: the ability and the route parameter it is asked about. It is checked before
     * the password, so someone without the right is refused whatever the request carries (G47).
     * The route binding has already answered 404 to non-members.
     */
    private const OWNER_ACTIONS = [
        'teams.transfer' => ['transferOwnership', 'team'],
        'teams.destroy' => ['delete', 'team'],
        'projects.destroy' => ['delete', 'project'],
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
            if ([$ability, $parameter] = self::OWNER_ACTIONS[$route] ?? null) {
                Gate::authorize($ability, $request->route($parameter));
            }

            // Passkeys have no policy: the package refuses someone else's with 403, only later.
            if ($route === 'passkey.destroy') {
                abort_unless($request->route('passkey')->user_id === $request->user()->getKey(), 403);
            }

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
