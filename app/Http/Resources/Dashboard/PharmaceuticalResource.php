<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmaceuticalResource extends JsonResource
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
            'pharmaceutical_category_id' => $this->pharmaceutical_category_id,
            'name' => $this->getTranslation('name', $locale),
            'name_translations' => $this->name,
            'description' => $this->getTranslation('description', $locale),
            'description_translations' => $this->description,
            'price' => number_format((float) $this->price, 2, '.', ''),
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'status' => $this->status,
            'category' => $this->whenLoaded('category', function () use ($locale) {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->getTranslation('name', $locale),
                ];
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
