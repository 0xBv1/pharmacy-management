<?php

namespace App\Http\Resources\Dashboard;

use App\Http\Resources\CityResource;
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
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'rate' => number_format((float) $this->rate, 2, '.', ''),
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'banner' => $this->banner ? asset('storage/' . $this->banner) : null,
            'status' => $this->status,
            'cities' => $this->whenLoaded('cities', function () {
                return CityResource::collection($this->cities);
            }),
            'reviews_count' => $this->when(isset($this->reviews_count), $this->reviews_count),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
