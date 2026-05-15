<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user?->isAdmin()) {
            if ($user && ! $user->isAdmin()) {
                return redirect()->route('admin.login')
                    ->with('error', __('messages.admin_required'));
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
