<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePharmacyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update pharmacies') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'address' => ['sometimes', 'string', 'max:500'],
            'phone_number' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'cities' => ['sometimes', 'array', 'min:1'],
            'cities.*' => ['required', 'exists:cities,id'],
            'image' => ['nullable', new \App\Rules\ValidImage],
            'banner' => ['nullable', new \App\Rules\ValidImage],
            'status' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if at least one field is being updated
            $hasFields = $this->hasAny(['name', 'address', 'phone_number', 'cities', 'image', 'banner', 'status']);
            
            if (!$hasFields) {
                $validator->errors()->add('fields', 'At least one field must be provided for update.');
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'address.string' => 'The address must be a string.',
            'address.max' => 'The address may not be greater than 500 characters.',
            'phone_number.string' => 'The phone number must be a string.',
            'phone_number.max' => 'The phone number may not be greater than 20 characters.',
            'phone_number.regex' => 'The phone number format is invalid. Only numbers, +, -, spaces, and parentheses are allowed.',
            'cities.array' => 'The cities must be an array.',
            'cities.min' => 'At least one city must be selected.',
            'cities.*.required' => 'Each city ID is required.',
            'cities.*.exists' => 'One or more selected cities are invalid.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
            'image.max' => 'The image size must not exceed 5MB.',
            'banner.image' => 'The banner file must be an image.',
            'banner.mimes' => 'The banner must be a file of type: jpeg, png, jpg, webp.',
            'banner.max' => 'The banner size must not exceed 5MB.',
            'status.boolean' => 'The status field must be true or false.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert 'city_ids' to 'cities' if provided (for backward compatibility)
        if ($this->has('city_ids') && !$this->has('cities')) {
            $this->merge(['cities' => $this->city_ids]);
        }

        if ($this->has('status')) {
            $this->merge([
                'status' => filter_var($this->status, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }
    }
}
