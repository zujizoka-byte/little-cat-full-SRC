<?php

namespace App\Services\Stories;

use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class VietnixS3ObjectService
{
    private const DISK = 'vietnix';

    /**
     * Đặt ACL public-read cho object đã có trên bucket Vietnix.
     */
    public function makePublic(string $objectKey): bool
    {
        $key = $this->normalizeObjectKey($objectKey);
        if ($key === '') {
            return false;
        }

        $disk = Storage::disk(self::DISK);
        if (! $disk instanceof Filesystem) {
            return false;
        }

        if (! $disk->exists($key)) {
            return false;
        }

        try {
            $disk->setVisibility($key, 'public');

            return true;
        } catch (\Throwable $e) {
            Log::debug('vietnix setVisibility failed, trying putObjectAcl', [
                'key' => $key,
                'message' => $e->getMessage(),
            ]);
        }

        return $this->putObjectAclPublicRead($key);
    }

    /**
     * @param  list<string>  $objectKeys
     * @return array{success: int, failed: int, missing: int}
     */
    public function makePublicMany(array $objectKeys): array
    {
        $stats = ['success' => 0, 'failed' => 0, 'missing' => 0];

        foreach (array_unique(array_filter($objectKeys)) as $rawKey) {
            $key = $this->normalizeObjectKey($rawKey);
            if ($key === '') {
                $stats['failed']++;

                continue;
            }

            if (! Storage::disk(self::DISK)->exists($key)) {
                $stats['missing']++;

                continue;
            }

            if ($this->makePublic($key)) {
                $stats['success']++;
            } else {
                $stats['failed']++;
            }
        }

        return $stats;
    }

    private function putObjectAclPublicRead(string $key): bool
    {
        $client = $this->s3Client();
        if ($client === null) {
            return false;
        }

        $bucket = trim((string) config('vietnix.bucket'));
        if ($bucket === '') {
            return false;
        }

        try {
            $client->putObjectAcl([
                'Bucket' => $bucket,
                'Key' => $key,
                'ACL' => 'public-read',
            ]);

            return true;
        } catch (AwsException $e) {
            Log::warning('vietnix putObjectAcl public-read failed', [
                'key' => $key,
                'message' => $e->getAwsErrorMessage() ?: $e->getMessage(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('vietnix putObjectAcl public-read failed', [
                'key' => $key,
                'message' => $e->getMessage(),
            ]);
        }

        return false;
    }

    private function s3Client(): ?S3Client
    {
        $accessKey = (string) config('vietnix.access_key');
        $secretKey = (string) config('vietnix.secret_key');
        $endpoint = (string) config('vietnix.endpoint');

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            return null;
        }

        try {
            return new S3Client([
                'version' => 'latest',
                'region' => (string) (config('vietnix.region') ?: 'auto'),
                'endpoint' => $endpoint,
                'credentials' => [
                    'key' => $accessKey,
                    'secret' => $secretKey,
                ],
                'use_path_style_endpoint' => true,
                'bucket_endpoint' => false,
            ]);
        } catch (\Throwable) {
            return null;
        }
    }

    private function normalizeObjectKey(string $key): string
    {
        $key = ltrim(str_replace('\\', '/', trim($key)), '/');
        $bucket = trim((string) config('vietnix.bucket'));

        if ($bucket !== '' && str_starts_with($key, $bucket.'/')) {
            $key = substr($key, strlen($bucket) + 1);
        }

        return $key;
    }
}
