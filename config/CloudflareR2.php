<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudflare R2 (S3 compatible) configuration
    |--------------------------------------------------------------------------
    |
    | Keep secrets in .env and NEVER commit them.
    |
    */
    'access_key' => env('CLOUDFLARE_R2_ACCESS_KEY', null),
    'secret_key' => env('CLOUDFLARE_R2_SECRET_KEY', null),
    'endpoint' => env('CLOUDFLARE_R2_ENDPOINT', null),
    'bucket' => env('R2_BUCKET', null),
    'region' => env('R2_REGION', 'auto'),
];

