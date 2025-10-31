<?php

namespace App\Services;

use App\Repositories\BlogCategoryRepository;

class BlogCategoryService
{
    public function __construct(
        protected BlogCategoryRepository $repository
    ) {
    }

    /**
     * Create a new blog category.
     *
     * @param array $data
     * @return \App\Models\BlogCategory
     */
    public function create(array $data): \App\Models\BlogCategory
    {
        return $this->repository->create($data);
    }

    /**
     * Update a blog category.
     *
     * @param \App\Models\BlogCategory $category
     * @param array $data
     * @param mixed $request
     * @return \App\Models\BlogCategory
     */
    public function update(\App\Models\BlogCategory $category, array $data, $request): \App\Models\BlogCategory
    {
        // Handle translatable fields merge
        if ($request && $request->has('name')) {
            $existingName = $category->name ?? [];
            $data['name'] = array_merge($existingName, $data['name']);
        }

        if ($request && $request->has('description')) {
            $existingDescription = $category->description ?? [];
            $data['description'] = array_merge($existingDescription, $data['description']);
        }

        return $this->repository->update($category, $data);
    }

    /**
     * Delete a blog category.
     *
     * @param \App\Models\BlogCategory $category
     * @return bool
     */
    public function delete(\App\Models\BlogCategory $category): bool
    {
        return $this->repository->delete($category);
    }
}

