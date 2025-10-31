<?php

namespace App\Filters;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class PharmacyFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): Builder
    {
        $cityIds = is_array($value) ? $value : explode(',', $value);
        
        return $query->whereHas('cities', function ($q) use ($cityIds) {
            $q->whereIn('cities.id', $cityIds);
        });
    }
}


