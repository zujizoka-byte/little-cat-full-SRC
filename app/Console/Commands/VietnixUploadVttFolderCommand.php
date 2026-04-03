<?php

namespace App\Console\Commands;

use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class VietnixUploadVttFolderCommand extends Command
{
    private const DEFAULT_SOURCE_DIR = 'python';

    private const DEFAULT_S3_PREFIX = 'Stories/littlefox/L1/L1 The Big Green Forest';

    protected $signature = 'vietnix:upload-srt-folder
                            {--source='.self::DEFAULT_SOURCE_DIR.' : Thư mục local để scan file .srt}
                            {--prefix='.self::DEFAULT_S3_PREFIX.' : Prefix đích trên Vietnix S3}
                            {--bucket= : Tên bucket (mặc định: VIETNIX_S3_BUCKET)}
                            {--public : Upload với ACL public-read}
                            {--dry-run : Chỉ in danh sách key, không upload}';

    protected $description = 'Scan toàn bộ file .srt trong thư mục local và upload lên Vietnix S3 theo cùng một prefix.';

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

        $sourceOption = trim((string) $this->option('source'));
        $sourceDir = $sourceOption === '' ? base_path(self::DEFAULT_SOURCE_DIR) : base_path($sourceOption);
        if (! File::isDirectory($sourceDir)) {
            $this->error('Thư mục source không tồn tại: '.$sourceDir);

            return self::FAILURE;
        }

        $prefix = trim(str_replace('\\', '/', (string) $this->option('prefix')), '/');
        if ($prefix === '') {
            $this->error('Prefix S3 không hợp lệ.');

            return self::FAILURE;
        }

        $files = collect(File::allFiles($sourceDir))
            ->filter(fn ($f) => str_ends_with(strtolower($f->getFilename()), '.vtt'))
            ->values();

        if ($files->isEmpty()) {
            $this->warn('Không tìm thấy file .srt nào trong thư mục: '.$sourceDir);

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $isPublic = (bool) $this->option('public');

        $this->line('Source: '.$sourceDir);
        $this->line('Bucket: '.$bucket);
        $this->line('Prefix: '.$prefix);
        $this->line('SRT files: '.$files->count());
        $this->newLine();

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

        $ok = 0;
        $fail = 0;

        foreach ($files as $file) {
            $localPath = $file->getPathname();
            $name = $file->getFilename();
            $key = $prefix.'/'.$name;

            if ($dryRun) {
                $this->line('[dry-run] '.$localPath.' => '.$key);
                $ok++;

                continue;
            }

            $params = [
                'Bucket' => $bucket,
                'Key' => $key,
                'Body' => fopen($localPath, 'rb'),
                'ContentType' => 'application/x-subrip',
            ];

            if ($isPublic) {
                $params['ACL'] = 'public-read';
            }

            try {
                $client->putObject($params);
                $this->info('OK: '.$name.' => '.$key);
                $ok++;
            } catch (AwsException $e) {
                $this->error('S3 lỗi: '.$name.' - '.$e->getAwsErrorMessage());
                $fail++;
            } catch (\Throwable $e) {
                $this->error('Lỗi: '.$name.' - '.$e->getMessage());
                $fail++;
            }
        }

        $this->newLine();
        $this->info('Done. Success: '.$ok.'  Failed: '.$fail);

        return $fail > 0 ? self::FAILURE : self::SUCCESS;
    }
}
