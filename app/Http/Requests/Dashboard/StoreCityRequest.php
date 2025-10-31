<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class StoreCityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create cities') ?? false;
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
            'name.ar.required_without' => 'The Arabic name is required when English name is not provided.',
            'name.ar.string' => 'The Arabic name must be a string.',
            'name.ar.max' => 'The Arabic name may not be greater than 255 characters.',
            'name.en.required_if' => 'The English name is required when locale is English.',
            'name.en.required_without' => 'The English name is required when Arabic name is not provided.',
            'name.en.string' => 'The English name must be a string.',
            'name.en.max' => 'The English name may not be greater than 255 characters.',
        ];
    }
}



