<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class ImageUploadService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Upload and process an image file.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $oldPath
     * @param array $sizes
     * @return string
     */
    public function upload(UploadedFile $file, string $directory, ?string $oldPath = null, array $sizes = []): string
    {
        // Delete old image and its variants if exists
        if ($oldPath) {
            $this->deleteImageVariants($oldPath);
        }

        // Generate unique filename
        $filename = $this->generateFilename($file);
        $path = $directory . '/' . $filename;

        // Process original image
        $image = $this->manager->read($file->getRealPath());

        // Save original with compression
        $fullPath = Storage::disk('public')->path($path);
        $this->ensureDirectoryExists($fullPath);
        $image->save($fullPath, quality: 85);

        // Generate size variants if specified
        if (!empty($sizes)) {
            $this->generateVariants($file, $directory, $filename, $sizes);
        }

        return $path;
    }

    /**
     * Generate image variants (thumbnails, medium, large).
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $filename
     * @param array $sizes
     * @return void
     */
    protected function generateVariants(UploadedFile $file, string $directory, string $filename, array $sizes): void
    {
        foreach ($sizes as $sizeName => $config) {
            $variantPath = $directory . '/' . $sizeName . '_' . $filename;
            $fullPath = Storage::disk('public')->path($variantPath);

            $this->ensureDirectoryExists($fullPath);

            $image = $this->manager->read($file->getRealPath());
            $resized = $image->scale(
                width: $config['width'],
                height: $config['height']
            );

            $resized->save($fullPath, quality: $config['quality']);
        }
    }

    /**
     * Generate unique filename.
     *
     * @param UploadedFile $file
     * @return string
     */
    protected function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        
        return $name . '_' . time() . '_' . Str::random(8) . '.' . $extension;
    }

    /**
     * Ensure directory exists.
     *
     * @param string $path
     * @return void
     */
    protected function ensureDirectoryExists(string $path): void
    {
        $directory = dirname($path);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }

    /**
     * Delete an image file and its variants.
     *
     * @param string|null $path
     * @return bool
     */
    public function delete(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $deleted = false;

        // Delete original
        if (Storage::disk('public')->exists($path)) {
            $deleted = Storage::disk('public')->delete($path);
        }

        // Delete variants
        $this->deleteImageVariants($path);

        return $deleted;
    }

    /**
     * Delete all variants of an image.
     *
     * @param string $path
     * @return void
     */
    protected function deleteImageVariants(string $path): void
    {
        $directory = dirname($path);
        $filename = basename($path);

        $sizes = ['thumbnail', 'medium', 'large'];
        
        foreach ($sizes as $size) {
            $variantPath = $directory . '/' . $size . '_' . $filename;
            if (Storage::disk('public')->exists($variantPath)) {
                Storage::disk('public')->delete($variantPath);
            }
        }
    }

    /**
     * Handle image upload from request.
     *
     * @param mixed $request
     * @param string $fieldName
     * @param string $directory
     * @param string|null $oldPath
     * @param array $sizes
     * @return string|null
     */
    public function handleUpload($request, string $fieldName, string $directory, ?string $oldPath = null, array $sizes = []): ?string
    {
        if ($request->hasFile($fieldName)) {
            return $this->upload($request->file($fieldName), $directory, $oldPath, $sizes);
        }

        return null;
    }

    /**
     * Upload banner image (large size).
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $oldPath
     * @return string
     */
    public function uploadBanner(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $sizes = config('image.sizes', []);
        return $this->upload($file, $directory, $oldPath, ['large' => $sizes['large'] ?? ['width' => 1200, 'height' => 600, 'quality' => 90]]);
    }

    /**
     * Upload regular image with all size variants.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $oldPath
     * @return string
     */
    public function uploadWithVariants(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        return $this->upload($file, $directory, $oldPath, config('image.sizes', []));
    }

    /**
     * Get image URL for a specific size variant.
     *
     * @param string|null $path
     * @param string|null $size
     * @return string|null
     */
    public function getImageUrl(?string $path, ?string $size = null): ?string
    {
        if (!$path) {
            return null;
        }

        if ($size) {
            $directory = dirname($path);
            $filename = basename($path);
            $variantPath = $directory . '/' . $size . '_' . $filename;
            
            if (Storage::disk('public')->exists($variantPath)) {
                return asset('storage/' . $variantPath);
            }
        }

        return asset('storage/' . $path);
    }
}
