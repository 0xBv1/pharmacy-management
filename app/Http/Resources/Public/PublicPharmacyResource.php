<?php

namespace App\Http\Resources\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicPharmacyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->get('locale') ?? app()->getLocale();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'rate' => number_format((float) $this->rate, 2, '.', ''),
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'banner' => $this->banner ? asset('storage/' . $this->banner) : null,
            'cities' => $this->whenLoaded('cities', function () use ($locale) {
                return $this->cities->map(function ($city) use ($locale) {
                    return [
                        'id' => $city->id,
                        'name' => $city->getTranslation('name', $locale),
                    ];
                });
            }),
            'approved_reviews_count' => $this->when(isset($this->approved_reviews_count), $this->approved_reviews_count),
        ];
    }
}
