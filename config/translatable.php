<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Locale
    |--------------------------------------------------------------------------
    |
    | This is the default locale that will be used by the translation
    | services.
    |
    */
    'default_locale' => env('APP_LOCALE', 'ar'),

    /*
    |--------------------------------------------------------------------------
    | Fallback Locale
    |--------------------------------------------------------------------------
    |
    | This is the fallback locale that will be used if the locale is not
    | available.
    |
    */
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'ar'),

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | These are the locales that your application supports.
    |
    */
    'supported_locales' => [
        'en' => 'English',
        'ar' => 'Arabic',
    ],

    /*
    |--------------------------------------------------------------------------
    | Locale Detection
    |--------------------------------------------------------------------------
    |
    | Enable locale detection from Accept-Language header
    |
    */
    'detect_locale' => env('TRANSLATABLE_DETECT_LOCALE', true),

    /*
    |--------------------------------------------------------------------------
    | Use Fallback Locale
    |--------------------------------------------------------------------------
    |
    | Determines if fallback locale should be used when a translation is missing.
    |
    */
    'use_fallback_locale' => env('TRANSLATABLE_USE_FALLBACK_LOCALE', true),
];

