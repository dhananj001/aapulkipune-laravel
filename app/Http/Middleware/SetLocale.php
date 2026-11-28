<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'mr'): Response
    {
        if (in_array($locale, ['mr', 'en'], true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}

