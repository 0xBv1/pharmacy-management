<?php

namespace App\Repositories;

use App\Models\PharmaceuticalCategory;

class PharmaceuticalCategoryRepository extends BaseRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(PharmaceuticalCategory $model)
    {
        parent::__construct($model);
    }
}



