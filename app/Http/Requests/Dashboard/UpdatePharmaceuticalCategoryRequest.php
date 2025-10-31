<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePharmaceuticalCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update pharmaceutical-categories') ?? false;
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
            'name.ar' => [
                'sometimes',
                'required_if:locale,ar',
                'required_without:name.en',
                'string',
                'max:255'
            ],
            'name.en' => [
                'sometimes',
                'required_if:locale,en',
                'required_without:name.ar',
                'string',
                'max:255'
            ],
            'description.ar' => ['nullable', 'string', 'max:1000'],
            'description.en' => ['nullable', 'string', 'max:1000'],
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
            'name.ar.required_if' => 'The Arabic name is required when locale is Arabic.',
            'name.ar.required_without' => 'At least one name field (Arabic or English) is required.',
            'name.ar.string' => 'The Arabic name must be a string.',
            'name.ar.max' => 'The Arabic name may not be greater than 255 characters.',
            'name.en.required_if' => 'The English name is required when locale is English.',
            'name.en.required_without' => 'At least one name field (Arabic or English) is required.',
            'name.en.string' => 'The English name must be a string.',
            'name.en.max' => 'The English name may not be greater than 255 characters.',
            'description.ar.string' => 'The Arabic description must be a string.',
            'description.ar.max' => 'The Arabic description may not be greater than 1000 characters.',
            'description.en.string' => 'The English description must be a string.',
            'description.en.max' => 'The English description may not be greater than 1000 characters.',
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
