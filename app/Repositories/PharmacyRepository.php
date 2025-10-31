<?php

namespace App\Repositories;

use App\Models\Pharmacy;

class PharmacyRepository extends BaseRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(Pharmacy $model)
    {
        parent::__construct($model);
    }
}



