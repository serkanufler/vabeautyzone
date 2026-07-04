<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSiteLocale
{
    public const AVAILABLE = ['tr', 'ru', 'en', 'de'];

    public const DEFAULT = 'ru';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('site_locale');

        if (! in_array($locale, self::AVAILABLE, true)) {
            $locale = self::DEFAULT;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
