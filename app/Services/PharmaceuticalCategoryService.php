<?php

namespace App\Services;

use App\Repositories\PharmaceuticalCategoryRepository;
use App\Services\ImageUploadService;

class PharmaceuticalCategoryService
{
    public function __construct(
        protected PharmaceuticalCategoryRepository $repository,
        protected ImageUploadService $imageUploadService
    ) {
    }

    /**
     * Create a new pharmaceutical category.
     *
     * @param array $data
     * @param mixed $request
     * @return \App\Models\PharmaceuticalCategory
     */
    public function create(array $data, $request): \App\Models\PharmaceuticalCategory
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.pharmaceutical_categories', 'images/pharmaceutical-categories')
            );
        }

        return $this->repository->create($data);
    }

    /**
     * Update a pharmaceutical category.
     *
     * @param \App\Models\PharmaceuticalCategory $category
     * @param array $data
     * @param mixed $request
     * @return \App\Models\PharmaceuticalCategory
     */
    public function update(\App\Models\PharmaceuticalCategory $category, array $data, $request): \App\Models\PharmaceuticalCategory
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.pharmaceutical_categories', 'images/pharmaceutical-categories'),
                $category->image
            );
        }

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
     * Delete a pharmaceutical category.
     *
     * @param \App\Models\PharmaceuticalCategory $category
     * @return bool
     */
    public function delete(\App\Models\PharmaceuticalCategory $category): bool
    {
        // Delete image if exists
        if ($category->image) {
            $this->imageUploadService->delete($category->image);
        }

        return $this->repository->delete($category);
    }
}


