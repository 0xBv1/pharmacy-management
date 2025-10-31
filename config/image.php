<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Sizes Configuration
    |--------------------------------------------------------------------------
    |
    | Define different image sizes for various use cases.
    |
    */

    'sizes' => [
        'thumbnail' => [
            'width' => 150,
            'height' => 150,
            'quality' => 80,
        ],
        'medium' => [
            'width' => 500,
            'height' => 500,
            'quality' => 85,
        ],
        'large' => [
            'width' => 1200,
            'height' => 1200,
            'quality' => 90,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Paths
    |--------------------------------------------------------------------------
    |
    | Define storage paths for different image types.
    |
    */

    'paths' => [
        'pharmaceutical_categories' => 'images/pharmaceutical-categories',
        'pharmaceuticals' => 'images/pharmaceuticals',
        'pharmacies' => 'images/pharmacies',
        'blogs' => 'images/blogs',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Image Types
    |--------------------------------------------------------------------------
    |
    | MIME types allowed for image uploads.
    |
    */

    'allowed_types' => [
        'image/jpeg',
        'image/png',
        'image/webp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Maximum File Size (in KB)
    |--------------------------------------------------------------------------
    |
    | Maximum allowed file size for image uploads in kilobytes.
    |
    */

    'max_size' => 5120, // 5MB
];

