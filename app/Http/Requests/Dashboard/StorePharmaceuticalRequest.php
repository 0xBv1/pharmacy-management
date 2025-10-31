<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class StorePharmaceuticalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create pharmaceuticals') ?? false;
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
            'pharmaceutical_category_id' => ['required', 'exists:pharmaceutical_categories,id'],
            'name.ar' => [
                'required_if:locale,ar',
                'required_without:name.en',
                'string',
                'max:255'
            ],
            'name.en' => [
                'required_if:locale,en',
                'required_without:name.ar',
                'string',
                'max:255'
            ],
            'description.ar' => ['nullable', 'string', 'max:1000'],
            'description.en' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'image' => ['nullable', new \App\Rules\ValidImage],
            'status' => ['nullable', 'boolean'],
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
            'pharmaceutical_category_id.required' => 'The category is required.',
            'pharmaceutical_category_id.exists' => 'The selected category is invalid.',
            'name.ar.required_if' => 'The Arabic name is required when locale is Arabic.',
            'name.ar.required_without' => 'The Arabic name is required when English name is not provided.',
            'name.ar.string' => 'The Arabic name must be a string.',
            'name.ar.max' => 'The Arabic name may not be greater than 255 characters.',
            'name.en.required_if' => 'The English name is required when locale is English.',
            'name.en.required_without' => 'The English name is required when Arabic name is not provided.',
            'name.en.string' => 'The English name must be a string.',
            'name.en.max' => 'The English name may not be greater than 255 characters.',
            'description.ar.string' => 'The Arabic description must be a string.',
            'description.ar.max' => 'The Arabic description may not be greater than 1000 characters.',
            'description.en.string' => 'The English description must be a string.',
            'description.en.max' => 'The English description may not be greater than 1000 characters.',
            'price.required' => 'The price is required.',
            'price.numeric' => 'The price must be a number.',
            'price.min' => 'The price must be at least 0.',
            'price.max' => 'The price may not be greater than 999999.99.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
            'image.max' => 'The image size must not exceed 5MB.',
            'status.boolean' => 'The status field must be true or false.',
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


