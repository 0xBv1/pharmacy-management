<?php

namespace App\Repositories;

use App\Models\BlogCategory;

class BlogCategoryRepository extends BaseRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(BlogCategory $model)
    {
        parent::__construct($model);
    }
}



