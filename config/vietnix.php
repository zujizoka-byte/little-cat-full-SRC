<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Vietnix Cloud S3 (S3-compatible API)
    |--------------------------------------------------------------------------
    |
    | See: https://docs.vietnix.cloud/docs/storage/s3-storage/s3-compatible-tools/s3-tools-sdk
    | use_path_style_endpoint must be true for Vietnix.
    |
    */

    'access_key' => env('VIETNIX_S3_ACCESS_KEY'),
    'secret_key' => env('VIETNIX_S3_SECRET_KEY'),
    'endpoint' => env('VIETNIX_S3_ENDPOINT', 'https://s3.vn-hcm-1.vietnix.cloud'),
    'region' => env('VIETNIX_S3_REGION', 'auto'),
    'bucket' => env('VIETNIX_S3_BUCKET'),

    /*
    | Prefix object key cho crawler_data_jobs → S3 (không có slash đầu/cuối).
    */
    'crawler_upload_base_key' => env('VIETNIX_S3_CRAWLER_BASE_KEY', 'Stories/littlefox'),

];
