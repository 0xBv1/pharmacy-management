<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmaceuticalCategoryResource extends JsonResource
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
            'name_translations' => $this->name,
            'description' => $this->getTranslation('description', $locale),
            'description_translations' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'status' => $this->status,
            'pharmaceuticals_count' => $this->when(isset($this->pharmaceuticals_count), $this->pharmaceuticals_count),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
