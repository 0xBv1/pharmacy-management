<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;

class StorePharmacyReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Rate limiting check
        $pharmacyId = $this->route('pharmacy')?->id ?? $this->route('pharmacy');
        $key = 'submit-review-for-pharmacy-' . $pharmacyId . '-' . $this->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return false; // Will be handled in failedAuthorization
        }
        
        return true; // Public endpoint
    }

    /**
     * Handle a failed authorization attempt.
     */
    protected function failedAuthorization()
    {
        $pharmacyId = $this->route('pharmacy')?->id ?? $this->route('pharmacy');
        $key = 'submit-review-for-pharmacy-' . $pharmacyId . '-' . $this->ip();
        $seconds = RateLimiter::availableIn($key);
        
        abort(429, "Too many review submissions. Please try again in {$seconds} seconds.");
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'rate' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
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
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'rate.required' => 'The rating is required.',
            'rate.integer' => 'The rating must be an integer.',
            'rate.min' => 'The rating must be at least 1.',
            'rate.max' => 'The rating must not exceed 5.',
            'comment.string' => 'The comment must be a string.',
            'comment.max' => 'The comment may not be greater than 1000 characters.',
        ];
    }
}
