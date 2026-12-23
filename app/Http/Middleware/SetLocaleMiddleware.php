<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * Supported locales in the application.
     */
    protected array $supportedLocales = ['hi', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check for query parameter override (?lang=en or ?lang=hi)
        $requestedLocale = $request->query('lang');
        $cookieLocale = $request->cookie('app_locale');
        $localeChanged = false;

        if ($requestedLocale && in_array($requestedLocale, $this->supportedLocales, true)) {
            session([
                'app_locale' => $requestedLocale,
                'portal_lang' => $requestedLocale,
            ]);
            $locale = $requestedLocale;
            $localeChanged = true;
        } else {
            // 2. Read from session, cookie, or fall back to default config ('hi')
            $sessionLocale = session('app_locale', session('portal_lang'));
            $locale = $sessionLocale ?: ($cookieLocale ?: config('app.locale', 'hi'));
        }

        // 3. Fallback safety
        if (!in_array($locale, $this->supportedLocales, true)) {
            $locale = config('app.locale', 'hi');

            // Replace a saved locale that is not supported, since views read it from the session
            session([
                'app_locale' => $locale,
                'portal_lang' => $locale,
            ]);
        }

        // 4. Set application locale globally
        app()->setLocale($locale);

        // Share the active locale with all Blade views automatically
        view()->share('currentLocale', $locale);
        view()->share('currentLang', $locale);
        view()->share('language', $locale);

        $response = $next($request);

        // Persist in cookie if changed or if cookie is not set
        if ($localeChanged || ($cookieLocale !== $locale && !app()->runningUnitTests())) {
            $response->withCookie(cookie()->forever('app_locale', $locale));
        }

        return $response;
    }
}
