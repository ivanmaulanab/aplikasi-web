<?php

$configuredFilesystemDisk = env('FILESYSTEM_DISK');
$production = env('APP_ENV') === 'production';
$externalDisks = ['r2', 's3', 'supabase_public', 'supabase_private'];

if ($production && ! in_array($configuredFilesystemDisk, $externalDisks, true)) {
    $configuredFilesystemDisk = env('SUPABASE_S3_ENDPOINT') ? 'supabase_private' : 'r2';
} else {
    $configuredFilesystemDisk ??= 'local';
}

$externalFilesystemDisk = in_array($configuredFilesystemDisk, $externalDisks, true)
    ? $configuredFilesystemDisk
    : null;

$defaultPublicExternalDisk = in_array($externalFilesystemDisk, ['supabase_public', 'supabase_private'], true)
    ? 'supabase_public'
    : $externalFilesystemDisk;

$defaultPrivateExternalDisk = in_array($externalFilesystemDisk, ['supabase_public', 'supabase_private'], true)
    ? 'supabase_private'
    : $externalFilesystemDisk;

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
        'public_disk' => env('UPLOAD_PUBLIC_DISK', $defaultPublicExternalDisk ?? 'public'),
        'private_disk' => env('UPLOAD_PRIVATE_DISK', $defaultPrivateExternalDisk ?? 'local'),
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

        'supabase_public' => [
            'driver' => 's3',
            'key' => env('SUPABASE_S3_ACCESS_KEY_ID', env('AWS_ACCESS_KEY_ID')),
            'secret' => env('SUPABASE_S3_SECRET_ACCESS_KEY', env('AWS_SECRET_ACCESS_KEY')),
            'region' => env('SUPABASE_S3_REGION', env('AWS_DEFAULT_REGION', 'ap-southeast-1')),
            'bucket' => env('SUPABASE_PUBLIC_BUCKET', env('SUPABASE_S3_BUCKET', env('AWS_BUCKET'))),
            'url' => env('SUPABASE_PUBLIC_URL', env('AWS_URL')),
            'endpoint' => env('SUPABASE_S3_ENDPOINT', env('AWS_ENDPOINT')),
            'use_path_style_endpoint' => true,
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        'supabase_private' => [
            'driver' => 's3',
            'key' => env('SUPABASE_S3_ACCESS_KEY_ID', env('AWS_ACCESS_KEY_ID')),
            'secret' => env('SUPABASE_S3_SECRET_ACCESS_KEY', env('AWS_SECRET_ACCESS_KEY')),
            'region' => env('SUPABASE_S3_REGION', env('AWS_DEFAULT_REGION', 'ap-southeast-1')),
            'bucket' => env('SUPABASE_PRIVATE_BUCKET', env('SUPABASE_S3_BUCKET', env('AWS_BUCKET'))),
            'url' => env('SUPABASE_PRIVATE_URL', env('AWS_URL')),
            'endpoint' => env('SUPABASE_S3_ENDPOINT', env('AWS_ENDPOINT')),
            'use_path_style_endpoint' => true,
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
