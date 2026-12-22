<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\RateLimiter;

/**
 * The limit on wrong passwords (G32): after 5 in a minute, a 60-second wait in which even the
 * right password is refused. Counted per user and IP together, over every form that takes a
 * password, so another user or another address is not affected.
 */
class PasswordAttempts
{
    private const MAX = 5;

    private const SECONDS = 60;

    /**
     * Check a password unless its owner has to wait.
     *
     * @param  string  $who  `user:{id}`, or `email:{address}` for an address with no account
     * @param  Closure(): bool  $check
     * @return bool|int whether the password was right, or the seconds left to wait
     */
    public function attempt(string $who, Closure $check): bool|int
    {
        $key = 'password:'.$who.'|'.request()->ip();
        $wait = $key.':wait';

        if (RateLimiter::tooManyAttempts($wait, 1)) {
            return RateLimiter::availableIn($wait);
        }

        // Counted before the check, so parallel requests cannot all slip under the limit.
        $count = RateLimiter::hit($key, self::SECONDS);

        if ($count <= self::MAX && $check()) {
            RateLimiter::decrement($key, self::SECONDS);

            return true;
        }

        if ($count >= self::MAX) {
            RateLimiter::hit($wait, self::SECONDS);
            RateLimiter::clear($key);
        }

        return $count > self::MAX ? self::SECONDS : false;
    }

    public static function waitMessage(int $seconds): string
    {
        return "Too many wrong passwords. Try again in {$seconds} seconds.";
    }
}
