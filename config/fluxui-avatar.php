<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Avatar Storage Driver
    |--------------------------------------------------------------------------
    |
    | Supported drivers: "spatie", "disk"
    |
    | The "spatie" driver uses spatie/laravel-medialibrary for storage.
    | The "disk" driver uses Laravel's built-in filesystem abstraction.
    |
    */
    'driver' => env('FLUXUI_AVATAR_DRIVER', 'disk'),

    /*
    |--------------------------------------------------------------------------
    | Spatie Media Library Settings
    |--------------------------------------------------------------------------
    |
    | These settings are only used when the driver is set to "spatie".
    |
    */
    'spatie_collection_name' => env('FLUXUI_AVATAR_SPATIE_COLLECTION', 'avatars'),

    /*
    |--------------------------------------------------------------------------
    | Disk Storage Settings
    |--------------------------------------------------------------------------
    |
    | These settings are only used when the driver is set to "disk".
    |
    */
    'disk' => env('FLUXUI_AVATAR_DISK', 'public'),

    'directory' => env('FLUXUI_AVATAR_DIRECTORY', 'avatars'),

    /*
    |--------------------------------------------------------------------------
    | Database Column
    |--------------------------------------------------------------------------
    |
    | When using the "disk" driver, the avatar path will be saved to this
    | column on the user model. Make sure this column exists in your
    | users table or the model you are using.
    |
    */
    'column' => env('FLUXUI_AVATAR_COLUMN', 'avatar_path'),

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    |
    | Configure the accepted mime types and maximum file size (in kilobytes).
    |
    */
    'accepted_types' => ['jpg', 'jpeg', 'png', 'webp'],

    'max_file_size' => env('FLUXUI_AVATAR_MAX_FILE_SIZE', 2048), // KB

    /*
    |--------------------------------------------------------------------------
    | Default Avatar
    |--------------------------------------------------------------------------
    |
    | The fallback avatar URL when no avatar has been uploaded and no initials
    | can be generated. Set to null to use the Flux UI default.
    |
    */
    'default_avatar' => env('FLUXUI_AVATAR_DEFAULT', null),
];
