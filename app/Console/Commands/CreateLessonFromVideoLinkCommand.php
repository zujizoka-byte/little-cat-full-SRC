<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Video;
use App\Support\LessonFilenameOrderParser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateLessonFromVideoLinkCommand extends Command
{
    protected $signature = 'lessons:create-from-video-link
                            {course_id : ULID của course}
                            {video_link : Link video hoặc storage key}
                            {--user-id= : Gán videos.user_id (tùy chọn)}
                            {--dry-run : Chỉ in kết quả, không ghi DB}';

    protected $description = 'Tạo videos và lessons từ một link video chỉ định cho course chỉ định.';

    public function handle(): int
    {
        $courseId = (string) $this->argument('course_id');
        $videoLink = (string) $this->argument('video_link');
        $dryRun = (bool) $this->option('dry-run');

        $course = Course::query()->find($courseId);
        if ($course === null) {
            $this->error("Không tìm thấy course: {$courseId}");

            return self::FAILURE;
        }

        $storageKey = $this->normalizeStorageKey($videoLink);
        if ($storageKey === '') {
            $this->error('Không đọc được storage key từ video_link.');

            return self::FAILURE;
        }
        if (str_ends_with($storageKey, '/')) {
            $this->error('video_link đang là thư mục. Vui lòng truyền link/key tới file video cụ thể.');

            return self::FAILURE;
        }

        $baseName = LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey($storageKey);
        if ($baseName === '') {
            $this->error('Không đọc được tên file video từ video_link.');

            return self::FAILURE;
        }

        $cleanName = $this->stripNumberFromVideoBasename($baseName);
        $userId = $this->parseNullableIntOption('user-id');

        $this->info("Course: {$course->name} ({$course->id})");
        $this->line('Storage key: '.$storageKey);
        $this->line('Tên gốc: '.$baseName);
        $this->line('Tên video/lesson sau khi bỏ số: '.$cleanName);
        $this->line('order_number: bỏ qua (lesson mới = 0, lesson cũ giữ nguyên).');

        if ($dryRun) {
            $this->warn('Dry run: không ghi database.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($course, $storageKey, $cleanName, $userId): void {
            $video = Video::firstOrCreateForLittlefoxImport($storageKey, $cleanName, $userId);
            $lesson = Lesson::query()->firstOrNew([
                'course_id' => $course->id,
                'video_id' => $video->id,
            ]);

            $isNewLesson = ! $lesson->exists;
            $lesson->name = $cleanName;
            if ($isNewLesson) {
                $lesson->order_number = 0;
            }
            $lesson->seo_tittle = null;
            $lesson->seo_description = null;
            $lesson->save();

            if (! $video->wasRecentlyCreated && $video->name !== $cleanName) {
                $video->update(['name' => $cleanName]);
            }

            if (! $lesson->wasRecentlyCreated && $lesson->name !== $cleanName) {
                $lesson->update(['name' => $cleanName]);
            }

            $this->info($video->wasRecentlyCreated ? 'Video: đã tạo mới.' : 'Video: đã tồn tại, tái sử dụng.');
            $this->info($isNewLesson ? 'Lesson: đã tạo mới (order_number = 0).' : 'Lesson: đã tồn tại, giữ nguyên order_number.');
            $this->line('Video ID: '.$video->id);
            $this->line('Lesson ID: '.$lesson->id);
        });

        return self::SUCCESS;
    }

    private function normalizeStorageKey(string $videoLink): string
    {
        $value = trim($videoLink);
        if ($value === '') {
            return '';
        }

        if (str_starts_with(strtolower($value), 's3://')) {
            $withoutScheme = trim(substr($value, 5), '/');
            if ($withoutScheme === '') {
                return '';
            }

            $parts = explode('/', rawurldecode($withoutScheme), 2);

            return trim((string) ($parts[1] ?? ''), '/');
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            $path = (string) (parse_url($value, PHP_URL_PATH) ?? '');
            $path = trim(rawurldecode($path), '/');
            if ($path === '') {
                return '';
            }

            $path = $this->stripKnownBucketPrefix($path);

            $storiesPos = stripos($path, 'Stories/');
            if ($storiesPos !== false) {
                $path = substr($path, $storiesPos);
            }

            return $path;
        }

        return trim(rawurldecode($value), '/');
    }

    private function stripKnownBucketPrefix(string $path): string
    {
        $bucket = trim((string) config('vietnix.bucket'));
        if ($bucket !== '' && str_starts_with($path, $bucket.'/')) {
            return substr($path, strlen($bucket) + 1);
        }

        return $path;
    }

    private function stripNumberFromVideoBasename(string $baseName): string
    {
        $name = trim($baseName);

        $name = preg_replace('/^lv\d+\s*-\s*\d+\s*[_\-\s]*/iu', '', $name) ?? $name;
        $name = preg_replace('/^\d+\s*[_\-\s]*/u', '', $name) ?? $name;
        $name = str_replace('_', ' ', $name);
        $name = preg_replace('/\s+/u', ' ', trim($name)) ?? trim($name);

        if ($name === '') {
            return trim(str_replace('_', ' ', $baseName));
        }

        return $name;
    }

    private function parseNullableIntOption(string $option): ?int
    {
        $raw = $this->option($option);
        if ($raw === null || $raw === '') {
            return null;
        }

        return (int) $raw;
    }

}
