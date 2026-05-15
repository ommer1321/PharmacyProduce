<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $available = config('app.available_locales', ['tr', 'en']);
        $locale = session('locale', config('app.locale', 'tr'));

        if ($request->has('lang') && in_array($request->query('lang'), $available, true)) {
            $locale = $request->query('lang');
            session(['locale' => $locale]);
        }

        App::setLocale($locale);

        return $next($request);
    }
}
