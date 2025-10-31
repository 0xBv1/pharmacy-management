<?php

namespace App\Http\Resources\Public;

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
            'description' => $this->getTranslation('description', $locale),
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'pharmaceuticals_count' => $this->when(isset($this->pharmaceuticals_count), $this->pharmaceuticals_count),
        ];
    }
}
