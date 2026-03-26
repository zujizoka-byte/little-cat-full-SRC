<?php

namespace App\Helpers;

use Aws\S3\Exception\S3Exception;
use Aws\S3\S3Client;
use Illuminate\Support\Facades\File;

class R2StorageHelper
{
    private static ?S3Client $client = null;

    private static function client(): S3Client
    {
        if (self::$client) {
            return self::$client;
        }

        $accessKey = (string) config('CloudflareR2.access_key');
        $secretKey = (string) config('CloudflareR2.secret_key');
        $endpoint = (string) config('CloudflareR2.endpoint');
        $region = (string) (config('CloudflareR2.region') ?: 'auto');

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            throw new \RuntimeException('Missing Cloudflare R2 configuration (CloudflareR2.*).');
        }

        self::$client = new S3Client([
            'version' => 'latest',
            'region' => $region,
            'endpoint' => $endpoint,
            'use_path_style_endpoint' => true,
            'credentials' => [
                'key' => $accessKey,
                'secret' => $secretKey,
            ],
        ]);

        return self::$client;
    }

    private static function bucket(?string $bucket = null): string
    {
        $b = (string) ($bucket ?: config('CloudflareR2.bucket'));
        if ($b === '') {
            throw new \RuntimeException('Missing R2 bucket (CloudflareR2.bucket).');
        }
        return $b;
    }

    private static function normalizeKey(string $key): string
    {
        $key = ltrim(trim($key), '/');
        if ($key === '') {
            throw new \InvalidArgumentException('Object key cannot be empty.');
        }
        return $key;
    }

    private static function normalizePrefix(string $prefix): string
    {
        $prefix = ltrim(trim($prefix), '/');
        if ($prefix !== '' && !str_ends_with($prefix, '/')) {
            $prefix .= '/';
        }
        return $prefix;
    }

    /**
     * Upload a local file to R2.
     *
     * @return array{bucket:string,key:string,etag?:string,version_id?:string}
     */
    public static function upload(string $localPath, string $key, ?string $bucket = null, ?string $contentType = null): array
    {
        $bucket = self::bucket($bucket);
        $key = self::normalizeKey($key);

        if (!File::exists($localPath)) {
            throw new \RuntimeException("Local file not found: {$localPath}");
        }

        $ct = $contentType ?: (File::mimeType($localPath) ?: 'application/octet-stream');

        $result = self::client()->putObject([
            'Bucket' => $bucket,
            'Key' => $key,
            'Body' => fopen($localPath, 'rb'),
            'ContentType' => $ct,
        ]);

        return [
            'bucket' => $bucket,
            'key' => $key,
            'etag' => isset($result['ETag']) ? (string) $result['ETag'] : null,
            'version_id' => isset($result['VersionId']) ? (string) $result['VersionId'] : null,
        ];
    }

    /**
     * Update an object by overwriting it with a new local file.
     * (R2/S3 semantics: putObject with same key overwrites)
     *
     * @return array{bucket:string,key:string,etag?:string,version_id?:string}
     */
    public static function update(string $localPath, string $key, ?string $bucket = null, ?string $contentType = null): array
    {
        return self::upload($localPath, $key, $bucket, $contentType);
    }

    /**
     * Remove an object.
     */
    public static function remove(string $key, ?string $bucket = null): bool
    {
        $bucket = self::bucket($bucket);
        $key = self::normalizeKey($key);

        self::client()->deleteObject([
            'Bucket' => $bucket,
            'Key' => $key,
        ]);

        return true;
    }

    /**
     * Check if an object exists.
     */
    public static function exists(string $key, ?string $bucket = null): bool
    {
        $bucket = self::bucket($bucket);
        $key = self::normalizeKey($key);

        try {
            self::client()->headObject([
                'Bucket' => $bucket,
                'Key' => $key,
            ]);
            return true;
        } catch (S3Exception $e) {
            $status = (int) ($e->getStatusCode() ?: 0);
            if ($status === 404) {
                return false;
            }
            throw $e;
        }
    }

    /**
     * List objects under a "folder" (prefix).
     *
     * @return array<int, array{key:string,size:int,last_modified?:string,etag?:string}>
     */
    public static function listFromFolder(string $prefix, ?string $bucket = null, int $max = 0): array
    {
        $bucket = self::bucket($bucket);
        $prefix = self::normalizePrefix($prefix);

        $items = [];
        $continuationToken = null;

        do {
            $params = [
                'Bucket' => $bucket,
                'Prefix' => $prefix,
                'MaxKeys' => 1000,
            ];
            if ($continuationToken) {
                $params['ContinuationToken'] = $continuationToken;
            }

            $result = self::client()->listObjectsV2($params);
            $contents = $result['Contents'] ?? [];

            foreach ($contents as $obj) {
                $key = (string) ($obj['Key'] ?? '');
                if ($key === '' || str_ends_with($key, '/')) {
                    continue;
                }

                $items[] = [
                    'key' => $key,
                    'size' => (int) ($obj['Size'] ?? 0),
                    'last_modified' => isset($obj['LastModified']) ? (string) $obj['LastModified'] : null,
                    'etag' => isset($obj['ETag']) ? (string) $obj['ETag'] : null,
                ];

                if ($max > 0 && count($items) >= $max) {
                    return $items;
                }
            }

            $continuationToken = ($result['IsTruncated'] ?? false)
                ? (string) ($result['NextContinuationToken'] ?? '')
                : null;
        } while ($continuationToken);

        return $items;
    }

    /**
     * Build a public URL for an object key (requires public bucket or public domain/CDN).
     *
     * If CLOUDFLARE_R2_PUBLIC_URL is set (recommended), it will be used as base.
     * Example base: https://cdn.example.com (or https://<accountid>.r2.cloudflarestorage.com/<bucket>)
     */
    public static function publicUrl(string $key, ?string $bucket = null, ?string $baseUrl = null): string
    {
        $bucket = self::bucket($bucket);
        $key = self::normalizeKey($key);

        $appEnv = (string) env('APP_ENV', 'production');
        $useDevUrl = in_array($appEnv, ['local', 'development'], true);

        $envBase = $useDevUrl
            ? (env('CLOUDFLARE_R2_PUBLIC_DEV_URL') ?: env('CLOUDFLARE_R2_PUBLIC_URL'))
            : env('CLOUDFLARE_R2_PUBLIC_URL');

        $base = (string) ($baseUrl ?: $envBase ?: config('filesystems.disks.r2.url'));
        if ($base === '') {
            // Fallback to endpoint + bucket (may still require auth if not public).
            $endpoint = (string) config('CloudflareR2.endpoint');
            if ($endpoint === '') {
                throw new \RuntimeException('Missing CLOUDFLARE_R2_PUBLIC_URL (and CloudflareR2.endpoint fallback).');
            }
            $base = rtrim($endpoint, '/') . '/' . rawurlencode($bucket);
        }

        $encodedKey = implode('/', array_map('rawurlencode', explode('/', $key)));
        return rtrim($base, '/') . '/' . $encodedKey;
    }

}

