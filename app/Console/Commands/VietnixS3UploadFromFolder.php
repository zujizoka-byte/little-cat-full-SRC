<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class VietnixS3UploadFromFolder extends Command
{
    protected $signature = 'vietnix:upload:folder
                            {upload_from : Đường dẫn folder local chứa file cần upload}
                            {upload_to : Folder (prefix) trên Vietnix S3 để upload lên}';

    protected $description = 'Upload toàn bộ file trong folder local lên Vietnix S3 theo prefix chỉ định (mặc định public). Luôn bỏ qua .vtt.';

    public function handle(): int
    {
        $uploadFrom = (string) $this->argument('upload_from');
        $uploadTo = (string) $this->argument('upload_to');

        if (! File::isDirectory($uploadFrom)) {
            $this->error('Folder không tồn tại: '.$uploadFrom);

            return self::FAILURE;
        }

        $prefix = trim(str_replace('\\', '/', $uploadTo), '/');
        if ($prefix === '') {
            $this->error('upload_to không hợp lệ (folder/prefix rỗng).');

            return self::FAILURE;
        }

        $files = File::allFiles($uploadFrom);
        if (count($files) === 0) {
            $this->warn('Không có file nào trong folder: '.$uploadFrom);

            return self::SUCCESS;
        }

        $uploaded = 0;
        $failed = 0;
        $skippedVtt = 0;

        foreach ($files as $file) {
            $absolutePath = $file->getPathname();
            if (strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION)) === 'vtt') {
                $skippedVtt++;

                continue;
            }

            $relativePath = ltrim(str_replace('\\', '/', $file->getRelativePathname()), '/');
            $key = $prefix.'/'.$relativePath;

            $mime = File::mimeType($absolutePath) ?: 'application/octet-stream';
            $stream = fopen($absolutePath, 'rb');
            if ($stream === false) {
                $failed++;
                $this->error('Không mở được file để đọc: '.$absolutePath);

                continue;
            }

            try {
                // Force upload: put() sẽ ghi đè nếu key đã tồn tại.
                Storage::disk('vietnix')->put($key, $stream, [
                    'visibility' => 'public',
                    'ContentType' => $mime,
                ]);

                $uploaded++;
                $this->line('Uploaded: '.$key);
            } catch (\Throwable $e) {
                $failed++;
                $this->error('Upload thất bại ('.$absolutePath.'): '.$e->getMessage());
            } finally {
                fclose($stream);
            }
        }

        if ($skippedVtt > 0) {
            $this->comment('Đã bỏ qua '.$skippedVtt.' file .vtt (không upload).');
        }

        if ($failed > 0) {
            $this->warn('Hoàn tất với lỗi. Uploaded: '.$uploaded.', Failed: '.$failed);

            return self::FAILURE;
        }

        $this->info('Upload thành công (public). Tổng file đã upload: '.$uploaded);

        return self::SUCCESS;
    }
}
