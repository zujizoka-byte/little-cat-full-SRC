<?php

namespace App\Console\Commands;

use App\Support\VietnixLittlefoxStories;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Console\Command;

class VietnixScanStoriesCommand extends Command
{
    protected $signature = 'vietnix:scan-stories
                            {--prefix= : Prefix trên bucket (mặc định: config vietnix.crawler_upload_base_key)}
                            {--bucket= : Ghi đè VIETNIX_S3_BUCKET}
                            {--all-files : Đếm mọi file, không chỉ video}
                            {--list-files : In từng object key (có thể rất dài)}';

    protected $description = 'Quét S3 Vietnix (Stories/littlefox/Lx/<khóa học>/...) và in tổng quan theo level và khóa học.';

    public function handle(): int
    {
        $accessKey = (string) config('vietnix.access_key');
        $secretKey = (string) config('vietnix.secret_key');
        $endpoint = (string) config('vietnix.endpoint');
        $region = (string) (config('vietnix.region') ?: 'auto');
        $bucket = (string) ($this->option('bucket') ?: config('vietnix.bucket'));
        $basePrefix = VietnixLittlefoxStories::normalizeBasePrefix(
            (string) ($this->option('prefix') ?: config('vietnix.crawler_upload_base_key', 'Stories/littlefox'))
        );

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            $this->error('Thiếu cấu hình Vietnix S3 (VIETNIX_S3_ACCESS_KEY, VIETNIX_S3_SECRET_KEY, VIETNIX_S3_ENDPOINT).');

            return self::FAILURE;
        }

        if ($bucket === '') {
            $this->error('Thiếu VIETNIX_S3_BUCKET hoặc --bucket=');

            return self::FAILURE;
        }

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

        $listPrefix = $basePrefix === '' ? '' : $basePrefix.'/';
        $onlyVideo = ! (bool) $this->option('all-files');
        $listFiles = (bool) $this->option('list-files');

        $this->info('Vietnix S3 — cấu trúc Stories / littlefox');
        $this->line("Bucket: {$bucket}");
        $this->line('Prefix: '.($listPrefix === '' ? '(root)' : $listPrefix));
        $this->line($onlyVideo ? 'Lọc: file video (mp4, webm, mov, …)' : 'Lọc: mọi file (không phải “thư mục” kết thúc /)');
        $this->newLine();

        /** @var array<string, array{files: int, bytes: int}> */
        $byLevel = array_fill_keys(VietnixLittlefoxStories::LEVELS, ['files' => 0, 'bytes' => 0]);
        /** @var array<string, array<string, array{files: int, bytes: int}>> */
        $byCourse = [];
        foreach (VietnixLittlefoxStories::LEVELS as $lv) {
            $byCourse[$lv] = [];
        }

        $orphanFiles = 0;
        $orphanBytes = 0;
        $skippedNonVideo = 0;
        $totalObjects = 0;

        $continuationToken = null;

        do {
            $params = [
                'Bucket' => $bucket,
                'Prefix' => $listPrefix,
                'MaxKeys' => 1000,
            ];
            if ($continuationToken !== null) {
                $params['ContinuationToken'] = $continuationToken;
            }

            try {
                $result = $client->listObjectsV2($params);
            } catch (AwsException $e) {
                $this->error('listObjectsV2: '.$e->getAwsErrorMessage());

                return self::FAILURE;
            }

            foreach ($result['Contents'] ?? [] as $obj) {
                $key = (string) ($obj['Key'] ?? '');
                if ($key === '' || str_ends_with($key, '/')) {
                    continue;
                }

                $size = (int) ($obj['Size'] ?? 0);
                $totalObjects++;

                if ($onlyVideo && ! VietnixLittlefoxStories::isVideoObjectKey($key)) {
                    $skippedNonVideo++;

                    continue;
                }

                $parsed = VietnixLittlefoxStories::parseStoriesKey($key, $basePrefix);
                if ($parsed === null) {
                    $orphanFiles++;
                    $orphanBytes += $size;
                    if ($listFiles) {
                        $this->line("[không khớp L1–L5/course] {$key}");
                    }

                    continue;
                }

                [$level, $course] = $parsed;

                if (! isset($byLevel[$level])) {
                    $byLevel[$level] = ['files' => 0, 'bytes' => 0];
                }
                $byLevel[$level]['files']++;
                $byLevel[$level]['bytes'] += $size;

                if (! isset($byCourse[$level][$course])) {
                    $byCourse[$level][$course] = ['files' => 0, 'bytes' => 0];
                }
                $byCourse[$level][$course]['files']++;
                $byCourse[$level][$course]['bytes'] += $size;

                if ($listFiles) {
                    $this->line("[{$level} / {$course}] {$key} ({$size} B)");
                }
            }

            $continuationToken = ($result['IsTruncated'] ?? false)
                ? (string) ($result['NextContinuationToken'] ?? '')
                : null;
        } while ($continuationToken !== null);

        $this->renderSummary($byLevel, $byCourse, $totalObjects, $orphanFiles, $orphanBytes, $skippedNonVideo, $onlyVideo);

        return self::SUCCESS;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];
        $v = (float) $bytes;
        $i = 0;
        while ($v >= 1024 && $i < count($units) - 1) {
            $v /= 1024;
            $i++;
        }

        return sprintf($i === 0 ? '%d %s' : '%.2f %s', $i === 0 ? $bytes : $v, $units[$i]);
    }

    /**
     * @param  array<string, array{files: int, bytes: int}>  $byLevel
     * @param  array<string, array<string, array{files: int, bytes: int}>>  $byCourse
     */
    private function renderSummary(
        array $byLevel,
        array $byCourse,
        int $totalObjects,
        int $orphanFiles,
        int $orphanBytes,
        int $skippedNonVideo,
        bool $onlyVideo
    ): void {
        $totalFiles = 0;
        $totalBytes = 0;
        foreach ($byLevel as $row) {
            $totalFiles += $row['files'];
            $totalBytes += $row['bytes'];
        }
        $totalFiles += $orphanFiles;
        $totalBytes += $orphanBytes;

        $this->line('────────────────────────────────────────');
        $this->info('Tổng quan');
        $this->line('Object trong prefix (không phải key kết thúc /): '.$totalObjects);
        $this->line('Object (sau lọc thống kê): '.$totalFiles.' file  |  '.$this->formatBytes($totalBytes));
        if ($onlyVideo && $skippedNonVideo > 0) {
            $this->comment('Bỏ qua (không phải đuôi video): '.$skippedNonVideo.' object');
        }
        if ($orphanFiles > 0) {
            $this->warn('Không parse được (thiếu L1–L5/course hoặc sai cấu trúc): '.$orphanFiles.' file, '.$this->formatBytes($orphanBytes));
        }
        $this->newLine();

        $this->info('Theo level (L1 … L5)');
        foreach (VietnixLittlefoxStories::LEVELS as $lv) {
            $r = $byLevel[$lv] ?? ['files' => 0, 'bytes' => 0];
            if ($r['files'] === 0) {
                $this->line(sprintf('  %s: (trống)', $lv));

                continue;
            }
            $this->line(sprintf(
                '  %s: %d file  —  %s',
                $lv,
                $r['files'],
                $this->formatBytes($r['bytes'])
            ));
        }

        $this->newLine();
        $this->info('Theo khóa học (trong từng level)');

        foreach (VietnixLittlefoxStories::LEVELS as $lv) {
            $courses = $byCourse[$lv] ?? [];
            if ($courses === []) {
                continue;
            }
            ksort($courses, SORT_NATURAL | SORT_FLAG_CASE);
            $this->line('');
            $this->line("<fg=cyan>[{$lv}]</>");

            foreach ($courses as $name => $row) {
                $this->line(sprintf(
                    '  • %s — %d file, %s',
                    $name,
                    $row['files'],
                    $this->formatBytes($row['bytes'])
                ));
            }
        }

        $this->newLine();
        $this->comment('Cấu trúc mong đợi: {prefix}/L[1-5]/{tên khóa học}/…/file.mp4');
    }
}
