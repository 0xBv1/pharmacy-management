<?php

namespace App\Repositories;

use App\Models\Pharmaceutical;

class PharmaceuticalRepository extends BaseRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(Pharmaceutical $model)
    {
        parent::__construct($model);
    }
}



