<?php

namespace App\Services;

use App\Repositories\CityRepository;

class CityService
{
    public function __construct(
        protected CityRepository $repository
    ) {
    }

    /**
     * Create a new city.
     *
     * @param array $data
     * @return \App\Models\City
     */
    public function create(array $data): \App\Models\City
    {
        return $this->repository->create($data);
    }

    /**
     * Update a city.
     *
     * @param \App\Models\City $city
     * @param array $data
     * @param mixed $request
     * @return \App\Models\City
     */
    public function update(\App\Models\City $city, array $data, $request): \App\Models\City
    {
        // Handle translatable fields merge
        if ($request && $request->has('name')) {
            $existingName = $city->name ?? [];
            $data['name'] = array_merge($existingName, $data['name']);
        }

        return $this->repository->update($city, $data);
    }

    /**
     * Delete a city.
     *
     * @param \App\Models\City $city
     * @return bool
     */
    public function delete(\App\Models\City $city): bool
    {
        return $this->repository->delete($city);
    }
}

