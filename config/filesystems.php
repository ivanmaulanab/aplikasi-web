<?php

$configuredFilesystemDisk = env('FILESYSTEM_DISK');
$production = env('APP_ENV') === 'production';

if ($production && ! in_array($configuredFilesystemDisk, ['r2', 's3'], true)) {
    $configuredFilesystemDisk = 'r2';
} else {
    $configuredFilesystemDisk ??= 'local';
}

$externalFilesystemDisk = in_array($configuredFilesystemDisk, ['r2', 's3'], true)
    ? $configuredFilesystemDisk
    : null;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    */

    'default' => $configuredFilesystemDisk,

    /*
    |--------------------------------------------------------------------------
    | Upload Storage Separation (Local vs Cloud Object Storage)
    |--------------------------------------------------------------------------
    |
    | On local development, public assets (avatars, room photos) use "public"
    | and private documents (supporting letters) use "local".
    | On cloud/Vercel production, set UPLOAD_PUBLIC_DISK=r2 (or s3) and
    | UPLOAD_PRIVATE_DISK=r2 (or s3) so files never rely on ephemeral disk.
    |
    */

    'uploads' => [
        'public_disk' => env('UPLOAD_PUBLIC_DISK', $externalFilesystemDisk ?? 'public'),
        'private_disk' => env('UPLOAD_PRIVATE_DISK', $externalFilesystemDisk ?? 'local'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'auto'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

        'r2' => [
            'driver' => 's3',
            'key' => env('R2_ACCESS_KEY_ID', env('AWS_ACCESS_KEY_ID')),
            'secret' => env('R2_SECRET_ACCESS_KEY', env('AWS_SECRET_ACCESS_KEY')),
            'region' => env('R2_REGION', 'auto'),
            'bucket' => env('R2_BUCKET', env('AWS_BUCKET')),
            'url' => env('R2_PUBLIC_URL', env('AWS_URL')),
            'endpoint' => env('R2_ENDPOINT', env('AWS_ENDPOINT')),
            'use_path_style_endpoint' => env('R2_USE_PATH_STYLE_ENDPOINT', true),
            'visibility' => 'private',
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
