<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use App\Services\PasswordAttempts;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Fortify\Fortify;
use Laravel\Passkeys\Contracts\PasskeyUser;
use Laravel\Passkeys\Passkeys;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot-password'));
        Fortify::resetPasswordView(fn ($request) => view('auth.reset-password', ['request' => $request]));
        Fortify::verifyEmailView(fn () => view('auth.verify-email'));
        Fortify::confirmPasswordView(fn () => view('auth.confirm-password'));
        Fortify::twoFactorChallengeView(fn () => view('auth.two-factor-challenge'));

        // G32: sign-in and password confirmation limit wrong passwords, not requests.
        Fortify::authenticateUsing($this->signIn(...));
        Fortify::confirmPasswordsUsing($this->confirmPassword(...));
        RateLimiter::for('login', fn () => Limit::none());
        RateLimiter::for('confirm-password', fn () => Limit::none());

        // G37: a passkey is not the second factor.
        Passkeys::authorizeLoginUsing($this->challengeAfterPasskey(...));

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });
    }

    /**
     * Runs once the passkey is verified and before anyone is signed in. With two-factor on, it
     * stops there and hands over to Fortify's challenge, as a password sign-in does.
     *
     * @throws HttpResponseException
     */
    private function challengeAfterPasskey(Request $request, PasskeyUser $user): bool
    {
        if (! $user instanceof User || ! $user->hasEnabledTwoFactorAuthentication()) {
            return true;
        }

        $request->session()->put(['login.id' => $user->getKey(), 'login.remember' => $request->boolean('remember')]);

        TwoFactorAuthenticationChallenged::dispatch($user);

        throw new HttpResponseException($request->wantsJson()
            ? response()->json(['redirect' => route('two-factor.login')])
            : redirect()->route('two-factor.login'));
    }

    /**
     * The user for these credentials, or null. Unknown addresses are limited like known ones,
     * so the limit does not tell which addresses have accounts.
     */
    private function signIn(Request $request): ?Authenticatable
    {
        $provider = Auth::guard('web')->getProvider();
        $email = (string) $request->input(Fortify::username());
        $credentials = [Fortify::username() => $email, 'password' => (string) $request->input('password')];
        $user = $provider->retrieveByCredentials($credentials);

        $result = app(PasswordAttempts::class)->attempt(
            $user === null ? 'email:'.Str::transliterate(Str::lower($email)) : 'user:'.$user->getAuthIdentifier(),
            fn (): bool => $user !== null && $provider->validateCredentials($user, $credentials),
        );

        if (is_int($result)) {
            throw ValidationException::withMessages([Fortify::username() => PasswordAttempts::waitMessage($result)]);
        }

        if (! $result) {
            return null;
        }

        $provider->rehashPasswordIfRequired($user, $credentials);

        return $user;
    }

    private function confirmPassword(User $user, ?string $password): bool
    {
        if (blank($password)) {
            return false;
        }

        $result = app(PasswordAttempts::class)->attempt('user:'.$user->id, fn (): bool => Hash::check($password, $user->password));

        if (is_int($result)) {
            throw ValidationException::withMessages(['password' => PasswordAttempts::waitMessage($result)]);
        }

        return $result;
    }
}
