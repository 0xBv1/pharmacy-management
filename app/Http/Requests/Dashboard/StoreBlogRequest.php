<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create blogs') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $locale = $this->get('locale', app()->getLocale());
        
        return [
            'blog_category_id' => ['required', 'exists:blog_categories,id'],
            'title.ar' => [
                'required_if:locale,ar',
                'required_without:title.en',
                'string',
                'max:255'
            ],
            'title.en' => [
                'required_if:locale,en',
                'required_without:title.ar',
                'string',
                'max:255'
            ],
            'description.ar' => ['nullable', 'string', 'max:5000'],
            'description.en' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', new \App\Rules\ValidImage],
            'banner' => ['nullable', new \App\Rules\ValidImage],
            'status' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date', 'after_or_equal:now'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'blog_category_id.required' => 'The category is required.',
            'blog_category_id.exists' => 'The selected category is invalid.',
            'title.ar.required_if' => 'The Arabic title is required when locale is Arabic.',
            'title.ar.required_without' => 'The Arabic title is required when English title is not provided.',
            'title.ar.string' => 'The Arabic title must be a string.',
            'title.ar.max' => 'The Arabic title may not be greater than 255 characters.',
            'title.en.required_if' => 'The English title is required when locale is English.',
            'title.en.required_without' => 'The English title is required when Arabic title is not provided.',
            'title.en.string' => 'The English title must be a string.',
            'title.en.max' => 'The English title may not be greater than 255 characters.',
            'description.ar.string' => 'The Arabic description must be a string.',
            'description.ar.max' => 'The Arabic description may not be greater than 5000 characters.',
            'description.en.string' => 'The English description must be a string.',
            'description.en.max' => 'The English description may not be greater than 5000 characters.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
            'image.max' => 'The image size must not exceed 5MB.',
            'banner.image' => 'The banner file must be an image.',
            'banner.mimes' => 'The banner must be a file of type: jpeg, png, jpg, webp.',
            'banner.max' => 'The banner size must not exceed 5MB.',
            'status.boolean' => 'The status field must be true or false.',
            'published_at.date' => 'The published date must be a valid date.',
            'published_at.after_or_equal' => 'The published date must be today or in the future.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $this->merge([
                'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }
    }
}

