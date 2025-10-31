<?php

namespace App\Http\Resources;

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
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'banner' => $this->banner ? asset('storage/' . $this->banner) : null,
            'address' => $this->address,
            'rate' => (float) $this->rate,
            'phone_number' => $this->phone_number,
            'cities' => $this->whenLoaded('cities', function () use ($locale) {
                return $this->cities->map(function ($city) use ($locale) {
                    return [
                        'id' => $city->id,
                        'name' => $city->getTranslation('name', $locale),
                    ];
                });
            }),
            'reviews' => $this->whenLoaded('approvedReviews', function () {
                return $this->approvedReviews->map(function ($review) {
                    return [
                        'id' => $review->id,
                        'name' => $review->name,
                        'rate' => $review->rate,
                        'comment' => $review->comment,
                        'created_at' => $review->created_at?->toISOString(),
                    ];
                });
            }),
            'reviews_count' => $this->when(isset($this->approved_reviews_count), $this->approved_reviews_count),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
