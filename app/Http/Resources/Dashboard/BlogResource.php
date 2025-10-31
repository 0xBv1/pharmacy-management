<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'blog_category_id' => $this->blog_category_id,
            'title' => $this->getTranslation('title', $locale),
            'title_translations' => $this->title,
            'description' => $this->getTranslation('description', $locale),
            'description_translations' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'banner' => $this->banner ? asset('storage/' . $this->banner) : null,
            'status' => $this->status,
            'category' => $this->whenLoaded('category', function () use ($locale) {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->getTranslation('name', $locale),
                ];
            }),
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
