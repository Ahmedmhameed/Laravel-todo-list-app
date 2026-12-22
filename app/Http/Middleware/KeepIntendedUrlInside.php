<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * G33: the page to return to after sign-in must be inside this app. For a signed-out form post
 * the framework remembers the referer, which another site controls.
 */
class KeepIntendedUrlInside
{
    public function handle(Request $request, Closure $next): Response
    {
        $intended = $request->session()->get('url.intended');

        if ($intended !== null && ! $this->isInside($intended)) {
            $request->session()->forget('url.intended');
        }

        return $next($request);
    }

    private function isInside(mixed $url): bool
    {
        $root = url('/');

        return is_string($url) && ($url === $root || str_starts_with($url, $root.'/') || str_starts_with($url, $root.'?'));
    }
}
