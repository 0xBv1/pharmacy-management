<?php

namespace App\DTOs;

class CreatePharmacyDTO
{
    public function __construct(
        public string $name,
        public string $address,
        public ?string $phoneNumber = null,
        public ?string $image = null,
        public ?string $banner = null,
        public bool $status = true,
        public array $cityIds = [],
    ) {
    }

    /**
     * Create from validated request data.
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            address: $data['address'],
            phoneNumber: $data['phone_number'] ?? null,
            image: $data['image'] ?? null,
            banner: $data['banner'] ?? null,
            status: $data['status'] ?? true,
            cityIds: $data['city_ids'] ?? [],
        );
    }

    /**
     * Convert to array for model creation.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'address' => $this->address,
            'phone_number' => $this->phoneNumber,
            'image' => $this->image,
            'banner' => $this->banner,
            'status' => $this->status,
        ];
    }
}



