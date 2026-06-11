<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Services\Stories\StoryLessonImportService;
use Illuminate\Console\Command;
use RuntimeException;

class RepairStoryLessonImportCommand extends Command
{
    protected $signature = 'stories:repair-lesson-import
                            {course : ULID hoặc slug của course}
                            {--prefix= : Thư mục S3 đã dùng khi import (bắt buộc)}
                            {--include-voice-acting : Cập nhật voice_acting_file (*_no_vocals.mp4)}
                            {--user-id= : Gán videos.user_id (tùy chọn)}';

    protected $description = 'Sửa file_path video và liên kết lesson sau khi đã import (trước khi fix path S3)';

    public function handle(StoryLessonImportService $importService): int
    {
        $courseKey = (string) $this->argument('course');
        $prefix = trim((string) $this->option('prefix'));

        if ($prefix === '') {
            $this->error('Thiếu --prefix= (thư mục S3 đã import).');

            return self::FAILURE;
        }

        $course = Course::query()
            ->where('id', $courseKey)
            ->orWhere('slug', $courseKey)
            ->first();

        if ($course === null) {
            $this->error("Không tìm thấy course: {$courseKey}");

            return self::FAILURE;
        }

        $userIdOption = $this->option('user-id');
        $userId = $userIdOption !== null && $userIdOption !== '' ? (int) $userIdOption : null;

        $this->info("Course: {$course->name} ({$course->id})");
        $this->line("S3 prefix: {$prefix}");

        try {
            $stats = $importService->repair(
                $course,
                $prefix,
                (bool) $this->option('include-voice-acting'),
                $userId
            );
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Hoàn tất.');
        $this->line('Video path đã sửa: '.($stats['videos_path_fixed'] ?? 0));
        $this->line('Video tạo mới: '.($stats['videos_created'] ?? 0));
        $this->line('Lesson đã liên kết/cập nhật: '.($stats['lessons_linked'] ?? 0));
        if (($stats['lessons_duplicate_skipped'] ?? 0) > 0) {
            $this->warn(
                'Lesson trùng order đã gán lại video: '.($stats['lessons_duplicate_skipped'] ?? 0)
                .' — kiểm tra và xóa lesson thừa trên admin nếu còn.'
            );
        }

        $this->line('S3 public-read: '.($stats['s3_public_set'] ?? 0).' file');
        if (($stats['s3_public_failed'] ?? 0) > 0) {
            $this->warn('S3 public-read thất bại: '.($stats['s3_public_failed'] ?? 0).' file');
        }
        if (($stats['s3_public_missing'] ?? 0) > 0) {
            $this->warn('Không thấy trên S3: '.($stats['s3_public_missing'] ?? 0).' file');
        }

        $this->line('Đã xóa cache trang story. Hãy refresh trình duyệt rồi thử phát video.');

        return self::SUCCESS;
    }
}
