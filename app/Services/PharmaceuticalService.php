<?php

namespace App\Services;

use App\Repositories\PharmaceuticalRepository;
use App\Repositories\PharmaceuticalCategoryRepository;
use App\Services\ImageUploadService;

class PharmaceuticalService
{
    public function __construct(
        protected PharmaceuticalRepository $repository,
        protected PharmaceuticalCategoryRepository $categoryRepository,
        protected ImageUploadService $imageUploadService
    ) {
    }

    /**
     * Create a new pharmaceutical.
     *
     * @param array $data
     * @param mixed $request
     * @return \App\Models\Pharmaceutical
     */
    public function create(array $data, $request): \App\Models\Pharmaceutical
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.pharmaceuticals', 'images/pharmaceuticals')
            );
        }

        return $this->repository->create($data);
    }

    /**
     * Update a pharmaceutical.
     *
     * @param \App\Models\Pharmaceutical $pharmaceutical
     * @param array $data
     * @param mixed $request
     * @return \App\Models\Pharmaceutical
     */
    public function update(\App\Models\Pharmaceutical $pharmaceutical, array $data, $request): \App\Models\Pharmaceutical
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.pharmaceuticals', 'images/pharmaceuticals'),
                $pharmaceutical->image
            );
        }

        // Handle translatable fields merge
        if ($request && $request->has('name')) {
            $existingName = $pharmaceutical->name ?? [];
            $data['name'] = array_merge($existingName, $data['name']);
        }

        if ($request && $request->has('description')) {
            $existingDescription = $pharmaceutical->description ?? [];
            $data['description'] = array_merge($existingDescription, $data['description']);
        }

        return $this->repository->update($pharmaceutical, $data);
    }

    /**
     * Delete a pharmaceutical.
     *
     * @param \App\Models\Pharmaceutical $pharmaceutical
     * @return bool
     */
    public function delete(\App\Models\Pharmaceutical $pharmaceutical): bool
    {
        // Delete image if exists
        if ($pharmaceutical->image) {
            $this->imageUploadService->delete($pharmaceutical->image);
        }

        return $this->repository->delete($pharmaceutical);
    }
}


