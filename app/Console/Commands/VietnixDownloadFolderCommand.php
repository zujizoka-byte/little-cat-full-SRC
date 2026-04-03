<?php

namespace App\Console\Commands;

use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class VietnixDownloadFolderCommand extends Command
{
    // Cài đặt cứng mặc định đúng thư mục đích và source của bạn
    protected $signature = 'vietnix:download-folder
                            {--prefix=Stories/littlefox/L1/L1 The Big Green Forest : Thư mục trên S3 cần tải}
                            {--dest=python : Thư mục local lưu file}';

    protected $description = 'Download tất cả file trong 1 folder từ Vietnix S3 về máy cục bộ (trong folder python)';

    public function handle(): int
    {
        $accessKey = (string) config('vietnix.access_key');
        $secretKey = (string) config('vietnix.secret_key');
        $endpoint = (string) config('vietnix.endpoint');
        $region = (string) (config('vietnix.region') ?: 'auto');
        $bucket = (string) config('vietnix.bucket');

        if ($accessKey === '' || $secretKey === '' || $endpoint === '' || $bucket === '') {
            $this->error('Thiếu cấu hình Vietnix S3 trong .env');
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
            $this->error('Không tạo được S3 client: ' . $e->getMessage());
            return self::FAILURE;
        }

        $prefix = $this->option('prefix');
        // Đảm bảo prefix kết thúc bằng / để S3 list đúng các file NẰM TRONG thư mục đó
        if (!str_ends_with($prefix, '/')) {
            $prefix .= '/';
        }

        // Tạo đường dẫn về folder python nội bộ của hệ thống thư mục Laravel
        $destDir = base_path($this->option('dest'));
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        $this->info("Đang list quét các file tại bucket: [{$bucket}], prefix: [{$prefix}]");

        try {
            // Sử dụng Paginator để quét nếu số list > 1000 file 
            $objects = $client->getPaginator('ListObjectsV2', [
                'Bucket' => $bucket,
                'Prefix' => $prefix,
            ]);

            $count = 0;
            foreach ($objects as $result) {
                // $result là một khối chứa danh sách nội dung file
                $contents = $result->search('Contents') ?: [];
                
                foreach ($contents as $object) {
                    $key = $object['Key'];
                    // S3 cấu trúc phẳng, nên đôi khi nó trả về chính cái cấu trúc rỗng đứng tên thư mục
                    // Cần skip các key có đuôi /
                    if (str_ends_with($key, '/')) {
                        continue;
                    }

                    $filename = basename($key);
                    $destPath = $destDir . '/' . $filename;

                    $this->line("⬇️ Đang tải: {$filename} ...");

                    $client->getObject([
                        'Bucket' => $bucket,
                        'Key'    => $key,
                        'SaveAs' => $destPath,
                    ]);

                    $count++;
                }
            }

            $this->info("✨ Thành công! Đã tải xong tập hợp {$count} file vào thư mục /{$this->option('dest')}.");
            return self::SUCCESS;

        } catch (AwsException $e) {
            $this->error("Lỗi S3: " . $e->getAwsErrorMessage());
            return self::FAILURE;
        } catch (\Throwable $e) {
            $this->error("Lỗi hệ thống: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
