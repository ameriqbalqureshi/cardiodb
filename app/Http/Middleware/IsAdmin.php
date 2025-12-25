<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        // Require the Spatie role check to be present and the user to have
        // the `admin` role. If the `hasRole` method is not available the
        // middleware will deny access to avoid accidentally allowing access
        // when role support is absent.
        if (! method_exists($user, 'hasRole') || ! $user->hasRole('admin')) {
            abort(403);
        }

        return $next($request);
    }
}
