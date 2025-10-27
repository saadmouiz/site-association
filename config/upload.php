<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration pour les uploads de fichiers dans l'application
    |
    */

    'max_file_size' => env('UPLOAD_MAX_FILE_SIZE', 2048), // en KB
    'max_gallery_images' => env('UPLOAD_MAX_GALLERY_IMAGES', 10),
    'allowed_image_types' => ['jpeg', 'jpg', 'png', 'gif', 'webp'],
    'allowed_video_types' => ['mp4', 'avi', 'mov', 'wmv', 'webm'],
    'max_video_size' => env('UPLOAD_MAX_VIDEO_SIZE', 10240), // en KB

    'paths' => [
        'news' => 'news',
        'gallery' => 'news/gallery',
        'videos' => 'news/videos',
        'carousel' => 'carousel',
    ],

    'validation' => [
        'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,webm|max:10240',
        'video_url' => 'nullable|url',
    ],
];
