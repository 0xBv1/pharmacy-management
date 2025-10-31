<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicPharmaceuticalCategoryResource extends JsonResource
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
            'name' => $this->getTranslation('name', $locale),
            'name_all' => $this->name, // Include all translations
            'description' => $this->getTranslation('description', $locale),
            'description_all' => $this->description, // Include all translations
            'status' => $this->status,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
