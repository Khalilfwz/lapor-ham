<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Default locale applied when query parameter is absent or invalid.
     */
    private const DEFAULT_LOCALE = 'id';

    /**
     * Allowlisted locales for stateless query-based switching.
     *
     * @var array<int, string>
     */
    private const ALLOWED_LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $raw = $request->query('lang');
        $locale = self::DEFAULT_LOCALE;

        if (is_string($raw)) {
            $lang = strtolower(trim($raw));

            if (in_array($lang, self::ALLOWED_LOCALES, true)) {
                $locale = $lang;
            }
        }

        App::setLocale($locale);

        return $next($request);
    }
}