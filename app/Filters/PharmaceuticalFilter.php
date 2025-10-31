<?php

namespace App\Filters;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class PharmaceuticalFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property): Builder
    {
        return $query->where(function ($q) use ($value) {
            $q->where('name', 'LIKE', "%{$value}%")
              ->orWhere('description', 'LIKE', "%{$value}%");
        });
    }
}



