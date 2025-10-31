<?php

namespace App\Repositories;

use App\Models\Blog;

class BlogRepository extends BaseRepository
{
    /**
     * Create a new repository instance.
     */
    public function __construct(Blog $model)
    {
        parent::__construct($model);
    }
}



