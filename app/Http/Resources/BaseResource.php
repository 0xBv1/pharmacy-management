<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class BaseResource extends JsonResource
{
    /**
     * Get the locale from the request.
     *
     * @param Request $request
     * @return string
     */
    protected function getLocale(Request $request): string
    {
        return $request->get('locale') ?? app()->getLocale();
    }

    /**
     * Format date consistently.
     *
     * @param mixed $date
     * @param string $format
     * @return string|null
     */
    protected function formatDate($date, string $format = 'Y-m-d H:i:s'): ?string
    {
        return $date ? $date->format($format) : null;
    }

    /**
     * Get asset URL for storage files.
     *
     * @param string|null $path
     * @return string|null
     */
    protected function getAssetUrl(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }

    /**
     * Format price with 2 decimal places.
     *
     * @param float|string $price
     * @return string
     */
    protected function formatPrice($price): string
    {
        return number_format((float) $price, 2, '.', '');
    }
}

