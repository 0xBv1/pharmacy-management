<?php

namespace App\Models\Concerns;

use Spatie\Translatable\HasTranslations;

/**
 * Base concern for translatable models.
 * 
 * Usage in models:
 * ```php
 * use App\Models\Concerns\TranslatableModel;
 * 
 * class Category extends Model
 * {
 *     use TranslatableModel;
 *     
 *     public $translatable = ['name', 'description'];
 * }
 * ```
 */
trait TranslatableModel
{
    use HasTranslations;

    /**
     * Get the fallback locale being used.
     */
    public function getFallbackLocale(): ?string
    {
        return config('translatable.fallback_locale', config('app.fallback_locale', 'en'));
    }

    /**
     * Get the attribute value using the current locale.
     */
    public function getAttributeTranslated(string $key): mixed
    {
        return $this->getTranslation($key, app()->getLocale());
    }
}

