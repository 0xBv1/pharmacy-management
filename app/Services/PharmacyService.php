<?php

namespace App\Services;

use App\Repositories\PharmacyRepository;
use App\Repositories\CityRepository;
use App\Services\ImageUploadService;

class PharmacyService
{
    public function __construct(
        protected PharmacyRepository $repository,
        protected CityRepository $cityRepository,
        protected ImageUploadService $imageUploadService
    ) {
    }

    /**
     * Create a new pharmacy.
     *
     * @param array $data
     * @param mixed $request
     * @return \App\Models\Pharmacy
     */
    public function create(array $data, $request): \App\Models\Pharmacy
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.pharmacies', 'images/pharmacies')
            );
        }

        // Handle banner upload (large size)
        if ($request && $request->hasFile('banner')) {
            $data['banner'] = $this->imageUploadService->uploadBanner(
                $request->file('banner'),
                config('image.paths.pharmacies', 'images/pharmacies') . '/banners'
            );
        }

        // Extract and handle city_ids
        $cityIds = $data['city_ids'] ?? [];
        unset($data['city_ids']);

        // Set default status if not provided
        $data['status'] = $data['status'] ?? true;

        $pharmacy = $this->repository->create($data);

        // Attach cities
        if (!empty($cityIds)) {
            $pharmacy->cities()->attach($cityIds);
        }

        return $pharmacy->load('cities');
    }

    /**
     * Update a pharmacy.
     *
     * @param \App\Models\Pharmacy $pharmacy
     * @param array $data
     * @param mixed $request
     * @return \App\Models\Pharmacy
     */
    public function update(\App\Models\Pharmacy $pharmacy, array $data, $request): \App\Models\Pharmacy
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.pharmacies', 'images/pharmacies'),
                $pharmacy->image
            );
        }

        // Handle banner upload (large size)
        if ($request && $request->hasFile('banner')) {
            $data['banner'] = $this->imageUploadService->uploadBanner(
                $request->file('banner'),
                config('image.paths.pharmacies', 'images/pharmacies') . '/banners',
                $pharmacy->banner
            );
        }

        // Handle city_ids update
        $cityIds = $data['city_ids'] ?? null;
        if ($cityIds !== null) {
            unset($data['city_ids']);
            $pharmacy->cities()->sync($cityIds);
        }

        $pharmacy = $this->repository->update($pharmacy, $data);

        return $pharmacy->load('cities');
    }

    /**
     * Delete a pharmacy.
     *
     * @param \App\Models\Pharmacy $pharmacy
     * @return bool
     */
    public function delete(\App\Models\Pharmacy $pharmacy): bool
    {
        // Delete images if exist
        if ($pharmacy->image) {
            $this->imageUploadService->delete($pharmacy->image);
        }
        if ($pharmacy->banner) {
            $this->imageUploadService->delete($pharmacy->banner);
        }

        return $this->repository->delete($pharmacy);
    }

    /**
     * Calculate and update pharmacy rating.
     *
     * @param \App\Models\Pharmacy $pharmacy
     * @return void
     */
    public function calculateRating(\App\Models\Pharmacy $pharmacy): void
    {
        $pharmacy->calculateAverageRating();
    }
}

