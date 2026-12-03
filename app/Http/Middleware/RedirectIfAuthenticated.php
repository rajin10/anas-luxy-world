<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {

            $user = Auth::guard($guard)->user();

            if ($user !== null) {
                return $user instanceof User && $user->isAdmin() && $user->status && $user->is_approved
                    ? redirect()->route('admin.dashboard')
                    : redirect()->route('home');
            }
        }

        return $next($request);
    }
}
