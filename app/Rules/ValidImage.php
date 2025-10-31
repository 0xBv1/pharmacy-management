<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ValidImage implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value) {
            return;
        }

        // Check if it's a valid uploaded file
        if (!($value instanceof UploadedFile)) {
            $fail('The :attribute must be a valid uploaded file.');
            return;
        }

        // Check file type
        $allowedTypes = config('image.allowed_types', ['image/jpeg', 'image/png', 'image/webp']);
        $mimeType = $value->getMimeType();

        if (!in_array($mimeType, $allowedTypes)) {
            $fail('The :attribute must be a file of type: ' . implode(', ', $allowedTypes) . '.');
            return;
        }

        // Check file size
        $maxSize = config('image.max_size', 5120); // in KB
        $fileSizeKB = $value->getSize() / 1024;

        if ($fileSizeKB > $maxSize) {
            $fail('The :attribute may not be greater than ' . $maxSize . ' kilobytes.');
            return;
        }

        // Verify it's actually an image
        $imageInfo = @getimagesize($value->getRealPath());
        if ($imageInfo === false) {
            $fail('The :attribute must be a valid image file.');
        }
    }
}
