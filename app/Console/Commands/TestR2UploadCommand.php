<?php

namespace App\Console\Commands;

use Aws\S3\S3Client;
use Illuminate\Console\Command;

class TestR2UploadCommand extends Command
{
    protected $signature = 'r2:list
                            {--bucket= : R2 bucket name (fallback: CloudflareR2.bucket / R2_BUCKET)}
                            {--prefix= : List objects under this prefix/folder (e.g. The-Big-Green-Forest/)}
                            {--max=0 : Max objects to output (0 = no limit)}';

    protected $description = 'List files in a Cloudflare R2 bucket (S3 compatible).';

    public function handle(): int
    {
        $accessKeyId = (string) config('CloudflareR2.access_key');
        $secretAccessKey = (string) config('CloudflareR2.secret_key');
        $endpoint = (string) config('CloudflareR2.endpoint');
        $bucket = (string) ($this->option('bucket') ?: config('CloudflareR2.bucket'));
        $region = (string) (config('CloudflareR2.region') ?: 'auto');

        if ($accessKeyId === '' || $secretAccessKey === '' || $endpoint === '' || $bucket === '') {
            $this->error('Missing R2 configuration.');
            $this->line('Required env vars:');
            $this->line('- CLOUDFLARE_R2_ACCESS_KEY');
            $this->line('- CLOUDFLARE_R2_SECRET_KEY');
            $this->line('- CLOUDFLARE_R2_ENDPOINT (e.g. https://<accountid>.r2.cloudflarestorage.com)');
            $this->line('- R2_BUCKET');
            return self::FAILURE;
        }

        try {
            $client = new S3Client([
                'version' => 'latest',
                'region' => $region,
                'endpoint' => $endpoint,
                'use_path_style_endpoint' => true,
                'credentials' => [
                    'key' => $accessKeyId,
                    'secret' => $secretAccessKey,
                ],
            ]);

            return $this->listObjects($client, $bucket);
        } catch (\Throwable $e) {
            $this->error('List failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function listObjects(S3Client $client, string $bucket): int
    {
        $this->line("Bucket: {$bucket}");
        $prefixRaw = (string) ($this->option('prefix') ?: '');
        $prefix = $this->normalizePrefix($bucket, $prefixRaw);
        if ($prefix !== '') {
            $this->line("Prefix: {$prefix}");
        }

        $max = (int) $this->option('max');
        if ($max < 0) $max = 0;

        $count = 0;
        $continuationToken = null;

        do {
            $params = [
                'Bucket' => $bucket,
                'MaxKeys' => 1000,
            ];
            if ($prefix !== '') {
                $params['Prefix'] = $prefix;
            }
            if ($continuationToken) {
                $params['ContinuationToken'] = $continuationToken;
            }

            $result = $client->listObjectsV2($params);
            $contents = $result['Contents'] ?? [];

            foreach ($contents as $obj) {
                $key = (string) ($obj['Key'] ?? '');
                if ($key === '' || str_ends_with($key, '/')) {
                    continue;
                }

                $size = (int) ($obj['Size'] ?? 0);
                $this->line("- {$key} ({$size} bytes)");

                $count++;
                if ($max > 0 && $count >= $max) {
                    $this->warn("Reached --max={$max}, stopping.");
                    $this->info("Done. Listed {$count} objects.");
                    return self::SUCCESS;
                }
            }

            $continuationToken = ($result['IsTruncated'] ?? false)
                ? (string) ($result['NextContinuationToken'] ?? '')
                : null;
        } while ($continuationToken);

        $this->info("Done. Listed {$count} objects.");
        return self::SUCCESS;
    }

    private function normalizePrefix(string $bucket, string $prefixRaw): string
    {
        $prefix = ltrim(trim($prefixRaw), '/');

        // Allow passing "bucket/prefix" (e.g. "littlecat/The-Big-Green-Forest/").
        $bucketPrefix = rtrim($bucket, '/') . '/';
        if (str_starts_with($prefix, $bucketPrefix)) {
            $prefix = substr($prefix, strlen($bucketPrefix));
        }

        if ($prefix !== '' && !str_ends_with($prefix, '/')) {
            $prefix .= '/';
        }

        return $prefix;
    }
}

