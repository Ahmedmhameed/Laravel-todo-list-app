<?php

namespace App\Http\Middleware;

use App\Rules\CurrentPassword;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

/**
 * G31: these Fortify and passkey routes change how an account is protected, so each request
 * carries the current password; a recent confirmation is not enough. The routes keep their own
 * controllers, and a correct password also counts as the confirmation they ask for.
 */
class AskForCurrentPassword
{
    private const ROUTES = [
        'two-factor.enable',
        'two-factor.disable',
        'two-factor.regenerate-recovery-codes',
        'passkey.store',
        'passkey.destroy',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();

        // Recovery codes are shown once, on the settings page, so they cannot be fetched later.
        abort_if($route === 'two-factor.recovery-codes', 404);

        if (in_array($route, self::ROUTES, true) && $request->user() !== null) {
            Validator::make($request->only('current_password'), [
                'current_password' => ['bail', 'required', 'string', new CurrentPassword],
            ])->validateWithBag('security');

            $request->session()->passwordConfirmed();
        }

        return $next($request);
    }
}
