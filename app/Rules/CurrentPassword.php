<?php

namespace App\Rules;

use App\Services\PasswordAttempts;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * The signed-in user's password, under the wrong-password limit (G32).
 */
class CurrentPassword implements ValidationRule
{
    public function __construct(private readonly ?string $wrongMessage = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = Auth::guard('web')->user();

        $result = $user !== null && is_string($value)
            ? app(PasswordAttempts::class)->attempt('user:'.$user->getAuthIdentifier(), fn (): bool => Hash::check($value, $user->getAuthPassword()))
            : false;

        if (is_int($result)) {
            $fail(PasswordAttempts::waitMessage($result));
        } elseif ($result === false) {
            $fail($this->wrongMessage ?? __('validation.current_password'));
        }
    }
}
