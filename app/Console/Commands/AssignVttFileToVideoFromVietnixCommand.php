<?php

namespace App\Console\Commands;

use App\Models\Video;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Console\Command;

class AssignVttFileToVideoFromVietnixCommand extends Command
{
    private const DEFAULT_S3_PREFIX = 'Stories/littlefox';
    private const IGNORED_S3_PREFIX = 'Stories/littlefox/L1/L1 The Big Green Forest';

    protected $signature = 'vietnix:assign-vtt-to-videos
                            {--bucket= : Tên bucket (mặc định: VIETNIX_S3_BUCKET)}
                            {--prefix='.self::DEFAULT_S3_PREFIX.' : Prefix folder cần quét trên S3}
                            {--dry-run : Chỉ in kết quả match, không update DB}';

    protected $description = 'Quét file .vtt trên Vietnix S3 theo prefix, map tên file (bỏ .vtt) với videos.name và update videos.subtitle_vtt.';

    public function handle(): int
    {
        $accessKey = (string) config('vietnix.access_key');
        $secretKey = (string) config('vietnix.secret_key');
        $endpoint = (string) config('vietnix.endpoint');
        $region = (string) (config('vietnix.region') ?: 'auto');
        $bucket = (string) ($this->option('bucket') ?: config('vietnix.bucket'));

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            $this->error('Thiếu cấu hình Vietnix S3 (VIETNIX_S3_ACCESS_KEY, VIETNIX_S3_SECRET_KEY, VIETNIX_S3_ENDPOINT).');

            return self::FAILURE;
        }

        if ($bucket === '') {
            $this->error('Thiếu bucket. Đặt VIETNIX_S3_BUCKET hoặc truyền --bucket=.');

            return self::FAILURE;
        }

        $prefix = trim((string) $this->option('prefix'));
        $prefix = trim(str_replace('\\', '/', $prefix), '/');
        if ($prefix === '') {
            $this->error('Prefix không hợp lệ.');

            return self::FAILURE;
        }
        $prefixWithSlash = $prefix.'/';
        $ignoredPrefix = trim(str_replace('\\', '/', self::IGNORED_S3_PREFIX), '/').'/';

        $dryRun = (bool) $this->option('dry-run');

        try {
            $client = new S3Client([
                'version' => 'latest',
                'region' => $region,
                'endpoint' => $endpoint,
                'credentials' => [
                    'key' => $accessKey,
                    'secret' => $secretKey,
                ],
                'use_path_style_endpoint' => true,
                'bucket_endpoint' => false,
            ]);
        } catch (\Throwable $e) {
            $this->error('Không tạo được S3 client: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->line('Bucket: '.$bucket);
        $this->line('Prefix: '.$prefixWithSlash);
        $this->newLine();

        $vttKeys = [];

        try {
            $pages = $client->getPaginator('ListObjectsV2', [
                'Bucket' => $bucket,
                'Prefix' => $prefixWithSlash,
            ]);

            foreach ($pages as $page) {
                $contents = $page['Contents'] ?? [];

                foreach ($contents as $obj) {
                    $key = (string) ($obj['Key'] ?? '');
                    if ($key === '' || str_ends_with($key, '/')) {
                        continue;
                    }

                    if (str_starts_with($key, $ignoredPrefix)) {
                        continue;
                    }

                    if (str_ends_with(strtolower($key), '.vtt')) {
                        $vttKeys[] = $key;
                    }
                }
            }
        } catch (AwsException $e) {
            $this->error('Lỗi list file S3: '.$e->getAwsErrorMessage());

            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('Lỗi list file S3: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($vttKeys === []) {
            $this->warn('Không tìm thấy file .vtt nào dưới prefix đã cho.');

            return self::SUCCESS;
        }

        sort($vttKeys, SORT_NATURAL | SORT_FLAG_CASE);

        $total = count($vttKeys);
        $updatedRows = 0;
        $matchedFiles = 0;
        $notFoundFiles = 0;

        foreach ($vttKeys as $key) {
            $baseName = pathinfo($key, PATHINFO_FILENAME);

            if ($baseName === '') {
                $this->warn('Skip key không hợp lệ: '.$key);
                continue;
            }

            $q = Video::query()->where('name', $baseName);
            $count = (clone $q)->count();

            if ($count === 0) {
                $this->warn("Không match video.name cho file: {$baseName}.vtt");
                $notFoundFiles++;
                continue;
            }

            $matchedFiles++;

            if ($dryRun) {
                $this->line("[dry-run] {$baseName}.vtt -> videos.name='{$baseName}' ({$count} row) => subtitle_vtt='{$key}'");
                continue;
            }

            $affected = $q->update([
                'subtitle_vtt' => $key,
            ]);

            $updatedRows += $affected;
            $this->info("Updated {$affected} row: {$baseName}.vtt -> {$key}");
        }

        $this->newLine();
        $this->info('Done. VTT files: '.$total);
        $this->info('Matched files: '.$matchedFiles.' | Not found: '.$notFoundFiles);
        if ($dryRun) {
            $this->info('Dry-run mode: chưa cập nhật DB.');
        } else {
            $this->info('Updated rows in videos: '.$updatedRows);
        }

        return self::SUCCESS;
    }
}
