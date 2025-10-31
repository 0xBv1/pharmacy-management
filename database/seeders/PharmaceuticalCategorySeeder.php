<?php

namespace Database\Seeders;

use App\Models\PharmaceuticalCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PharmaceuticalCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Try multiple possible locations for the JSON file
        $possiblePaths = [
            base_path('../categories.json'), // Parent directory (project root)
            database_path('seeders/categories.json'), // Same directory as seeder
            base_path('categories.json'), // Pharmacy-management root
        ];

        $jsonPath = null;
        foreach ($possiblePaths as $path) {
            if (File::exists($path)) {
                $jsonPath = $path;
                break;
            }
        }

        if (!$jsonPath) {
            $this->command->error("categories.json file not found. Tried:");
            foreach ($possiblePaths as $path) {
                $this->command->error("  - " . $path);
            }
            return;
        }

        $this->command->info("Using JSON file: " . $jsonPath);

        $categories = json_decode(File::get($jsonPath), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command->error("Error parsing JSON: " . json_last_error_msg());
            return;
        }

        // Ensure the storage directory exists
        $storagePath = storage_path('app/public/pharmaceutical-categories');
        if (!File::isDirectory($storagePath)) {
            File::makeDirectory($storagePath, 0755, true);
        }

        // Remove duplicates from JSON array first (by Arabic name)
        $uniqueCategories = [];
        $seenNames = [];
        foreach ($categories as $categoryData) {
            $nameKey = $categoryData['name'];
            if (!isset($seenNames[$nameKey])) {
                $seenNames[$nameKey] = true;
                $uniqueCategories[] = $categoryData;
            } else {
                $this->command->warn("Skipping duplicate in JSON: " . $nameKey);
            }
        }
        $categories = $uniqueCategories;

        $this->command->info("Removed duplicates from JSON. Processing " . count($categories) . " unique categories...");

        // Remove duplicates from database
        $this->removeDatabaseDuplicates();

        // Load existing categories once to avoid multiple queries
        $existingCategories = PharmaceuticalCategory::all()->keyBy(function ($category) {
            return is_array($category->name) && isset($category->name['ar']) ? $category->name['ar'] : null;
        })->filter();

        foreach ($categories as $index => $categoryData) {
            try {
                $this->command->info("Processing category " . ($index + 1) . ": " . $categoryData['name']);

                // Download and save image
                $imagePath = null;
                if (!empty($categoryData['image'])) {
                    try {
                        $imagePath = $this->downloadImage($categoryData['image'], $categoryData['slug'] ?? null);
                        if ($imagePath) {
                            $this->command->info("  ✓ Image downloaded: " . $imagePath);
                        }
                    } catch (\Exception $e) {
                        $this->command->warn("  ✗ Failed to download image: " . $e->getMessage());
                    }
                }

                // Check if category already exists by Arabic name
                // Use cached collection to avoid MySQL JSON function compatibility issues
                $existingCategory = $existingCategories->get($categoryData['name']);

                // Prepare description from JSON or set to null
                $description = null;
                if (isset($categoryData['description']) && is_array($categoryData['description'])) {
                    $description = [
                        'ar' => $categoryData['description']['ar'] ?? null,
                        'en' => $categoryData['description']['en'] ?? null,
                    ];
                }

                if ($existingCategory) {
                    // Update existing category
                    $existingCategory->update([
                        'name' => [
                            'ar' => $categoryData['name'],
                            'en' => $this->translateNameToEnglish($categoryData['name'], $categoryData['slug'] ?? null),
                        ],
                        'description' => $description ?? $existingCategory->description,
                        'image' => $imagePath ?? $existingCategory->image,
                        'status' => true,
                    ]);
                    $this->command->info("  ✓ Category updated successfully");
                } else {
                    // Create new category
                    $newCategory = PharmaceuticalCategory::create([
                        'name' => [
                            'ar' => $categoryData['name'],
                            'en' => $this->translateNameToEnglish($categoryData['name'], $categoryData['slug'] ?? null),
                        ],
                        'description' => $description,
                        'status' => true,
                        'image' => $imagePath,
                    ]);
                    
                    // Add to existing categories collection to prevent duplicates in same run
                    $existingCategories->put($categoryData['name'], $newCategory);
                    $this->command->info("  ✓ Category created successfully");
                }
            } catch (\Exception $e) {
                $this->command->error("  ✗ Error processing category: " . $e->getMessage());
            }
        }

        $this->command->info("Pharmaceutical categories seeding completed!");
    }

    /**
     * Download image from URL and save to storage
     *
     * @param string $url
     * @param string|null $slug
     * @return string|null Relative path to the image
     */
    private function downloadImage(string $url, ?string $slug = null): ?string
    {
        try {
            // Disable SSL verification for image downloads (common in development/seeding)
            $response = Http::withoutVerifying()->timeout(30)->get($url);

            if (!$response->successful()) {
                throw new \Exception("HTTP error: " . $response->status());
            }

            // Get file extension from URL or content type
            $extension = $this->getImageExtension($url, $response->header('Content-Type'));

            // Generate filename
            if ($slug) {
                $filename = Str::slug($slug) . '.' . $extension;
            } else {
                $filename = Str::random(40) . '.' . $extension;
            }

            // Save to storage
            $path = 'pharmaceutical-categories/' . $filename;
            Storage::disk('public')->put($path, $response->body());

            return $path;
        } catch (\Exception $e) {
            throw new \Exception("Failed to download image from {$url}: " . $e->getMessage());
        }
    }

    /**
     * Get image extension from URL or content type
     *
     * @param string $url
     * @param string|null $contentType
     * @return string
     */
    private function getImageExtension(string $url, ?string $contentType = null): string
    {
        // Try to get extension from URL
        $urlPath = parse_url($url, PHP_URL_PATH);
        if ($urlPath) {
            $extension = pathinfo($urlPath, PATHINFO_EXTENSION);
            if ($extension && in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                return strtolower($extension);
            }
        }

        // Try to get extension from content type
        if ($contentType) {
            $contentType = strtolower($contentType);
            if (str_contains($contentType, 'image/jpeg') || str_contains($contentType, 'image/jpg')) {
                return 'jpg';
            }
            if (str_contains($contentType, 'image/png')) {
                return 'png';
            }
            if (str_contains($contentType, 'image/gif')) {
                return 'gif';
            }
            if (str_contains($contentType, 'image/webp')) {
                return 'webp';
            }
        }

        // Default to jpg
        return 'jpg';
    }

    /**
     * Remove duplicate categories from database
     * Keeps the first occurrence and deletes the rest
     */
    private function removeDatabaseDuplicates(): void
    {
        $this->command->info("Checking for duplicate categories in database...");

        // Get all categories
        $allCategories = PharmaceuticalCategory::all();
        $nameGroups = [];

        // Group categories by Arabic name
        foreach ($allCategories as $category) {
            $nameArray = $category->name;
            if (is_array($nameArray) && isset($nameArray['ar'])) {
                $arabicName = $nameArray['ar'];
                if (!isset($nameGroups[$arabicName])) {
                    $nameGroups[$arabicName] = [];
                }
                $nameGroups[$arabicName][] = $category;
            }
        }

        // Find and remove duplicates
        $duplicateCount = 0;
        foreach ($nameGroups as $arabicName => $group) {
            if (count($group) > 1) {
                $this->command->warn("Found " . count($group) . " duplicates for: " . $arabicName);
                
                // Keep the first one (or the one with most data)
                $keep = $group[0];
                foreach ($group as $category) {
                    // Prefer category with image or description
                    if ((!empty($category->image) && empty($keep->image)) ||
                        (!empty($category->description) && empty($keep->description)) ||
                        ($category->updated_at > $keep->updated_at)) {
                        $keep = $category;
                    }
                }

                // Delete the rest
                foreach ($group as $category) {
                    if ($category->id !== $keep->id) {
                        // Delete associated image file if different
                        if ($category->image && $category->image !== $keep->image) {
                            try {
                                Storage::disk('public')->delete($category->image);
                            } catch (\Exception $e) {
                                // Ignore deletion errors
                            }
                        }
                        $category->delete();
                        $duplicateCount++;
                    }
                }

                $this->command->info("  ✓ Kept category ID {$keep->id}, removed " . (count($group) - 1) . " duplicates");
            }
        }

        if ($duplicateCount > 0) {
            $this->command->info("Removed {$duplicateCount} duplicate category(ies) from database.");
        } else {
            $this->command->info("No duplicates found in database.");
        }
    }

    /**
     * Translate Arabic name to English (using slug as fallback or simple transliteration)
     *
     * @param string $arabicName
     * @param string|null $slug
     * @return string
     */
    private function translateNameToEnglish(string $arabicName, ?string $slug = null): string
    {
        // If slug exists, use it as a base for English name (capitalize words)
        if ($slug) {
            return ucwords(str_replace(['-', '_'], ' ', $slug));
        }

        // Otherwise, return a transliterated version or empty string
        // You can enhance this with a translation service if needed
        return Str::slug($arabicName);
    }
}

