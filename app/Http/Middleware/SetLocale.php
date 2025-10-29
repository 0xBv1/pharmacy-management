<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     * Detects locale from Accept-Language header or uses default.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = array_keys(config('app.available_locales', ['en' => 'English', 'ar' => 'Arabic']));
        $defaultLocale = config('app.locale', 'ar');
        
        // Priority: 1. Query parameter, 2. Session, 3. Accept-Language header, 4. Default
        $locale = $request->query('locale') 
            ?? $request->session()->get('locale')
            ?? $this->detectFromHeader($request, $supportedLocales)
            ?? $defaultLocale;

        // Validate locale
        if (!in_array($locale, $supportedLocales, true)) {
            $locale = $defaultLocale;
        }

        // Set application locale
        App::setLocale($locale);
        
        // Store in session for future requests
        $request->session()->put('locale', $locale);

        return $next($request);
    }

    /**
     * Detect locale from Accept-Language header.
     */
    private function detectFromHeader(Request $request, array $supportedLocales): ?string
    {
        if (!config('translatable.detect_locale', true)) {
            return null;
        }

        $acceptLanguage = $request->header('Accept-Language');
        
        if (!$acceptLanguage) {
            return null;
        }

        // Parse Accept-Language header (e.g., "en-US,en;q=0.9,ar;q=0.8")
        $languages = [];
        $parts = explode(',', $acceptLanguage);
        
        foreach ($parts as $part) {
            $part = trim($part);
            if (str_contains($part, ';')) {
                [$lang, $q] = explode(';', $part, 2);
                $lang = trim($lang);
                $q = (float) str_replace('q=', '', trim($q));
            } else {
                $lang = trim($part);
                $q = 1.0;
            }
            
            // Extract base locale (e.g., "en" from "en-US")
            $lang = strtolower(explode('-', $lang)[0]);
            $languages[$lang] = $q;
        }

        // Sort by quality
        arsort($languages);

        // Find first supported locale
        foreach (array_keys($languages) as $lang) {
            if (in_array($lang, $supportedLocales, true)) {
                return $lang;
            }
        }

        return null;
    }
}
