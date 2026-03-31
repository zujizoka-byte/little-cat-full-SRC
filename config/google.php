<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Drive (service account)
    |--------------------------------------------------------------------------
    |
    | Path to the JSON key file and optional default folder ID for drive:scan.
    | Share the Drive folder with the service account email (Viewer is enough
    | to list files with drive.readonly scope).
    |
    */

    'drive' => [
        'credentials_path' => env('GOOGLE_DRIVE_CREDENTIALS_PATH', storage_path('app/private/ardent-seeker-491515-c2-8146ff330b1f.json')),
        // Default: "VIDEO" folder containing L1 Video … L5 Video (override via GOOGLE_DRIVE_ROOT_FOLDER_ID).
        'root_folder_id' => env('GOOGLE_DRIVE_ROOT_FOLDER_ID', '1P-DAV9AE4zScwHOrbgglZqGVDpfWQSpH'),
        // Tên thư mục cha chứa L1–L5 Video (drive:scan dùng để gán đúng level L2–L5).
        'level_parent_folder_name' => env('GOOGLE_DRIVE_LEVEL_PARENT_FOLDER_NAME', 'VIDEO'),
        /*
         * uc | usercontent — dùng bởi GoogleDriveHelper::toHtmlVideoSrcUrl (drive:scan, v.v.).
         */
        'video_direct_url_style' => env('GOOGLE_DRIVE_VIDEO_DIRECT_URL_STYLE', 'uc'),
    ],

];
