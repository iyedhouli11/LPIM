<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                if ($user->role) {
                    switch ($user->role->slug) {
                        case 'admin':
                            return redirect()->route('admin.dashboard');
                        case 'professeur':
                            return redirect()->route('professeur.dashboard');
                        case 'eleve':
                            return redirect()->route('eleve.dashboard');
                        case 'parent':
                            return redirect()->route('parent.dashboard');
                        default:
                            return redirect(RouteServiceProvider::HOME);
                    }
                }
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
