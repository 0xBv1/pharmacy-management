<?php

namespace App\Repositories;

use App\Models\City;

class CityRepository extends BaseRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(City $model)
    {
        parent::__construct($model);
    }
}



