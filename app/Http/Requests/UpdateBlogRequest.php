<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update blogs') ?? false;
    }

    public function rules(): array
    {
        return [
            'blog_category_id' => 'sometimes|exists:blog_categories,id',
            'title' => 'sometimes|array',
            'title.ar' => 'sometimes|required_with:title|string|max:255',
            'title.en' => 'sometimes|required_with:title|string|max:255',
            'description' => 'sometimes|array',
            'description.ar' => 'sometimes|required_with:description|string',
            'description.en' => 'sometimes|required_with:description|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}
