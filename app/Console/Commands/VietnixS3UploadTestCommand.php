<?php

namespace App\Console\Commands;

use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class VietnixS3UploadTestCommand extends Command
{
    /** Mặc định tiền tố key khi không dùng --key. */
    private const DEFAULT_S3_FOLDER = 'Stories/littlefox/L5/The Willow Creek Twins/';

    protected $signature = 'vietnix:test-upload
                            {path? : Đường dẫn file local cần upload (bắt buộc trừ khi chỉ --list-buckets)}
                            {--bucket= : Tên bucket (mặc định: VIETNIX_S3_BUCKET)}
                            {--key= : Key đầy đủ trên bucket; nếu bỏ trống: --folder + tên file}
                            {--folder= : Tiền tố thư mục trên bucket (mặc định: '.self::DEFAULT_S3_FOLDER.')}
                            {--list-buckets : Chỉ liệt kê bucket; hoặc liệt kê trước khi upload nếu có path}
                            {--public : Gửi ACL public-read (một số bucket có thể từ chối ACL)}';

    protected $description = 'Test Vietnix S3: list bucket hoặc upload một file (S3 API tương thích).';

    public function handle(): int
    {
        $accessKey = (string) config('vietnix.access_key');
        $secretKey = (string) config('vietnix.secret_key');
        $endpoint = (string) config('vietnix.endpoint');
        $region = (string) (config('vietnix.region') ?: 'auto');
        $bucket = (string) ($this->option('bucket') ?: config('vietnix.bucket'));

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            $this->error('Thiếu cấu hình Vietnix S3.');
            $this->line('Đặt trong .env:');
            $this->line('- VIETNIX_S3_ACCESS_KEY');
            $this->line('- VIETNIX_S3_SECRET_KEY');
            $this->line('- VIETNIX_S3_ENDPOINT (mặc định: https://s3.vn-hcm-1.vietnix.cloud)');
            $this->line('- VIETNIX_S3_BUCKET (hoặc dùng --bucket=)');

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

        $listBuckets = (bool) $this->option('list-buckets');
        $pathArg = $this->argument('path');

        if ($listBuckets && ($pathArg === null || $pathArg === '')) {
            return $this->runListBuckets($client);
        }

        if ($listBuckets) {
            $code = $this->runListBuckets($client);
            if ($code !== self::SUCCESS) {
                return $code;
            }
            $this->newLine();
        }

        if ($pathArg === null || $pathArg === '') {
            $this->error('Thiếu đường dẫn file. Ví dụ: php artisan vietnix:test-upload /path/to/file.mp4 --public');
            $this->line('Hoặc chỉ liệt kê bucket: php artisan vietnix:test-upload --list-buckets');

            return self::FAILURE;
        }

        $localPath = $pathArg;
        if (! File::isFile($localPath)) {
            $this->error("File không tồn tại: {$localPath}");

            return self::FAILURE;
        }

        if ($bucket === '') {
            $this->error('Thiếu bucket. Đặt VIETNIX_S3_BUCKET hoặc --bucket=');

            return self::FAILURE;
        }

        $key = (string) ($this->option('key') ?: '');
        if ($key === '') {
            $folder = (string) ($this->option('folder') ?: self::DEFAULT_S3_FOLDER);
            $folder = trim(str_replace('\\', '/', $folder), '/');
            $key = ($folder !== '' ? $folder.'/' : '').basename($localPath);
        }
        $key = ltrim($key, '/');

        $this->line("Endpoint: {$endpoint}");
        $this->line("Bucket: {$bucket}");
        $this->line("Key: {$key}");
        $this->newLine();

        $params = [
            'Bucket' => $bucket,
            'Key' => $key,
            'Body' => fopen($localPath, 'rb'),
            'ContentType' => File::mimeType($localPath) ?: 'application/octet-stream',
        ];

        if ($this->option('public')) {
            $params['ACL'] = 'public-read';
        }

        try {
            $result = $client->putObject($params);
            $this->info('Upload thành công.');

            $objectUrl = $result->get('ObjectURL');
            if ($objectUrl) {
                $this->line('ObjectURL: '.$objectUrl);
            } else {
                $this->comment('(Không có ObjectURL trong response; kiểm tra URL public trên Vietnix panel nếu cần.)');
            }

            $this->line("ETag: ".(string) ($result->get('ETag') ?? '—'));

            return self::SUCCESS;
        } catch (AwsException $e) {
            $this->error('Upload thất bại: '.$e->getAwsErrorMessage());
            if ($this->output->isVerbose()) {
                $this->line($e->getMessage());
            }

            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('Upload thất bại: '.$e->getMessage());

            return self::FAILURE;
        }
    }

    private function runListBuckets(S3Client $client): int
    {
        try {
            $result = $client->listBuckets();
            $this->info('Buckets:');
            foreach ($result['Buckets'] ?? [] as $bucket) {
                $name = (string) ($bucket['Name'] ?? '');
                $created = isset($bucket['CreationDate']) ? (string) $bucket['CreationDate'] : '';
                $this->line("- {$name}".($created !== '' ? " ({$created})" : ''));
            }

            return self::SUCCESS;
        } catch (AwsException $e) {
            $this->error('listBuckets lỗi: '.$e->getAwsErrorMessage());

            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error('listBuckets lỗi: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
