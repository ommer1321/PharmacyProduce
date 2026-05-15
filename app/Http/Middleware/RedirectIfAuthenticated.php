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
            if (! Auth::guard($guard)->check()) {
                continue;
            }

            $user = Auth::guard($guard)->user();

            // Admin giriş sayfası: sadece admin ise panele yönlendir
            if ($request->routeIs('admin.login')) {
                if ($user->isAdmin()) {
                    return redirect(RouteServiceProvider::ADMIN_HOME);
                }

                return $next($request);
            }

            // Admin alanı: admin değilse giriş sayfasına (döngü yok)
            if ($request->is('admin', 'admin/*')) {
                if ($user->isAdmin()) {
                    return redirect(RouteServiceProvider::ADMIN_HOME);
                }

                return redirect()->route('admin.login')
                    ->with('error', __('messages.admin_required'));
            }

            return redirect(RouteServiceProvider::HOME);
        }

        return $next($request);
    }
}
