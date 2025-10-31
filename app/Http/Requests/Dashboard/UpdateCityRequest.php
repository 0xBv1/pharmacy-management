<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update cities') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name.ar' => [
                'sometimes',
                'required_without:name.en',
                'string',
                'max:255'
            ],
            'name.en' => [
                'sometimes',
                'required_without:name.ar',
                'string',
                'max:255'
            ],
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
            'name.ar.required_without' => 'At least one name field (Arabic or English) is required.',
            'name.ar.string' => 'The Arabic name must be a string.',
            'name.ar.max' => 'The Arabic name may not be greater than 255 characters.',
            'name.en.required_without' => 'At least one name field (Arabic or English) is required.',
            'name.en.string' => 'The English name must be a string.',
            'name.en.max' => 'The English name may not be greater than 255 characters.',
        ];
    }
}

