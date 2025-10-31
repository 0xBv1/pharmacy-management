<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'image_path' => $this->image,
            'banner' => $this->banner ? asset('storage/' . $this->banner) : null,
            'banner_path' => $this->banner,
            'address' => $this->address,
            'rate' => (float) $this->rate,
            'phone_number' => $this->phone_number,
            'status' => $this->status,
            'cities' => $this->whenLoaded('cities', function () {
                return CityResource::collection($this->cities);
            }),
            'city_ids' => $this->whenLoaded('cities', function () {
                return $this->cities->pluck('id')->toArray();
            }),
            'reviews_count' => $this->when(isset($this->reviews_count), $this->reviews_count),
            'approved_reviews_count' => $this->when(isset($this->approved_reviews_count), $this->approved_reviews_count),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
