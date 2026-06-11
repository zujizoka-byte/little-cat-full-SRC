<?php

namespace App\Services\Stories;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Video;
use App\Support\LessonFilenameOrderParser;
use App\Support\StoryPageCache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class StoryLessonImportService
{
    public function __construct(
        private readonly VietnixS3ObjectService $s3ObjectService,
    ) {}

    public function defaultRootPrefix(): string
    {
        return $this->normalizePrefix(
            (string) config('vietnix.crawler_upload_base_key', 'Stories/littlefox')
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function browse(?string $prefix = null): array
    {
        $prefix = $this->normalizePrefix($prefix ?? $this->defaultRootPrefix());
        $disk = Storage::disk('vietnix');

        $folders = collect($disk->directories($prefix))
            ->map(function (string $path) {
                return [
                    'name' => basename($path),
                    'path' => $path,
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();

        $mp4Keys = $this->listOriginalVideoKeys($prefix);

        return [
            'prefix' => $prefix,
            'parent_prefix' => $this->parentPrefix($prefix),
            'breadcrumbs' => $this->breadcrumbs($prefix),
            'folders' => $folders,
            'video_count' => count($mp4Keys),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function preview(Course $course, string $prefix, bool $includeVoiceActing): array
    {
        $prefix = $this->normalizePrefix($prefix);
        if ($prefix === '') {
            throw new RuntimeException('Vui lòng chọn thư mục trên S3.');
        }

        $scan = $this->scanFolder($prefix);
        $items = $this->buildPreviewItems($course, $scan, $includeVoiceActing);

        return [
            'prefix' => $prefix,
            'include_voice_acting' => $includeVoiceActing,
            'total' => count($items),
            'items' => $items,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function import(Course $course, string $prefix, bool $includeVoiceActing, ?int $userId = null): array
    {
        $prefix = $this->normalizePrefix($prefix);
        if ($prefix === '') {
            throw new RuntimeException('Vui lòng chọn thư mục trên S3.');
        }

        $scan = $this->scanFolder($prefix);
        $items = $this->buildPreviewItems($course, $scan, $includeVoiceActing);

        if ($items === []) {
            throw new RuntimeException('Không có video gốc (.mp4) nào trong thư mục đã chọn.');
        }

        $stats = $this->emptyImportStats();

        DB::transaction(function () use ($course, $items, $includeVoiceActing, $userId, &$stats): void {
            foreach ($items as $item) {
                $basename = LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey(
                    $item['video_file_path']
                );

                $video = Video::firstOrCreateForLittlefoxImport(
                    $item['video_file_path'],
                    $basename !== '' ? $basename : $item['name'],
                    $userId
                );

                if ($video->wasRecentlyCreated) {
                    $stats['videos_created']++;
                } else {
                    $stats['videos_updated']++;
                }

                if ($includeVoiceActing && ! empty($item['voice_acting_file_path'])) {
                    $video->voice_acting_file = $item['voice_acting_file_path'];
                    $video->save();
                }

                $lesson = Lesson::updateOrCreateForLittlefoxImport(
                    $course,
                    $video,
                    $item['name'],
                    (int) $item['order_number']
                );

                if ($lesson->wasRecentlyCreated) {
                    $stats['lessons_created']++;
                } else {
                    $stats['lessons_updated']++;
                }
            }
        });

        $this->publishItemsOnS3($items, $includeVoiceActing, $stats);
        StoryPageCache::forgetForCourse($course);

        return $stats;
    }

    /**
     * Sửa dữ liệu đã import trước khi fix file_path: ghép lesson/video theo tên file S3, cập nhật path đúng.
     *
     * @return array<string, int>
     */
    public function repair(Course $course, string $prefix, bool $includeVoiceActing, ?int $userId = null): array
    {
        $prefix = $this->normalizePrefix($prefix);
        if ($prefix === '') {
            throw new RuntimeException('Vui lòng chọn thư mục trên S3.');
        }

        $scan = $this->scanFolder($prefix);
        $items = $this->buildPreviewItems($course, $scan, $includeVoiceActing);

        if ($items === []) {
            throw new RuntimeException('Không có video gốc (.mp4) nào trong thư mục đã chọn.');
        }

        $courseVideos = Video::query()
            ->whereIn('id', $course->lessons()->pluck('video_id'))
            ->get();

        $stats = $this->emptyRepairStats();

        DB::transaction(function () use ($course, $items, $includeVoiceActing, $userId, $courseVideos, &$stats): void {
            foreach ($items as $item) {
                $canonicalPath = $item['video_file_path'];
                $basename = LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey($canonicalPath);
                $videoName = $basename !== '' ? $basename : $item['name'];

                $video = Video::query()->where('file_path', $canonicalPath)->first()
                    ?? $this->matchCourseVideoByBasename($courseVideos, $canonicalPath);

                if ($video === null) {
                    $video = Video::firstOrCreateForLittlefoxImport($canonicalPath, $videoName, $userId);
                    $stats['videos_created']++;
                    $courseVideos->push($video);
                } elseif ($video->file_path !== $canonicalPath) {
                    $video->file_path = $canonicalPath;
                    if ($userId !== null) {
                        $video->user_id = $userId;
                    }
                    $video->save();
                    $stats['videos_path_fixed']++;
                }

                if ($includeVoiceActing && ! empty($item['voice_acting_file_path'])) {
                    $video->voice_acting_file = $item['voice_acting_file_path'];
                    $video->save();
                }

                $existingLesson = Lesson::query()
                    ->where('course_id', $course->id)
                    ->where('video_id', $video->id)
                    ->first();

                if ($existingLesson !== null) {
                    $existingLesson->update([
                        'name' => $item['name'],
                        'order_number' => (int) $item['order_number'],
                    ]);
                    $stats['lessons_linked']++;

                    continue;
                }

                $duplicateByOrder = Lesson::query()
                    ->where('course_id', $course->id)
                    ->where('order_number', (int) $item['order_number'])
                    ->where('video_id', '!=', $video->id)
                    ->first();

                if ($duplicateByOrder !== null) {
                    $duplicateByOrder->update(['video_id' => $video->id, 'name' => $item['name']]);
                    $stats['lessons_linked']++;
                    $stats['lessons_duplicate_skipped']++;

                    continue;
                }

                Lesson::updateOrCreateForLittlefoxImport(
                    $course,
                    $video,
                    $item['name'],
                    (int) $item['order_number']
                );
                $stats['lessons_linked']++;
            }
        });

        $this->publishItemsOnS3($items, $includeVoiceActing, $stats);
        StoryPageCache::forgetForCourse($course);

        return $stats;
    }

    /**
     * @return array<string, int>
     */
    private function emptyImportStats(): array
    {
        return [
            'videos_created' => 0,
            'videos_updated' => 0,
            'lessons_created' => 0,
            'lessons_updated' => 0,
            's3_public_set' => 0,
            's3_public_failed' => 0,
            's3_public_missing' => 0,
        ];
    }

    /**
     * @return array<string, int>
     */
    private function emptyRepairStats(): array
    {
        return [
            'videos_path_fixed' => 0,
            'videos_created' => 0,
            'lessons_linked' => 0,
            'lessons_duplicate_skipped' => 0,
            's3_public_set' => 0,
            's3_public_failed' => 0,
            's3_public_missing' => 0,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @param  array<string, int>  $stats
     */
    private function publishItemsOnS3(array $items, bool $includeVoiceActing, array &$stats): void
    {
        $keys = [];

        foreach ($items as $item) {
            $videoPath = (string) ($item['video_file_path'] ?? '');
            if ($videoPath !== '') {
                $keys[] = $videoPath;
            }

            if ($includeVoiceActing) {
                $voicePath = (string) ($item['voice_acting_file_path'] ?? '');
                if ($voicePath !== '') {
                    $keys[] = $voicePath;
                }
            }
        }

        $aclStats = $this->s3ObjectService->makePublicMany($keys);
        $stats['s3_public_set'] = $aclStats['success'];
        $stats['s3_public_failed'] = $aclStats['failed'];
        $stats['s3_public_missing'] = $aclStats['missing'];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Video>  $courseVideos
     */
    private function matchCourseVideoByBasename($courseVideos, string $canonicalPath): ?Video
    {
        $targetFile = strtolower(basename($canonicalPath));
        $targetStem = strtolower(
            LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey($canonicalPath)
        );

        foreach ($courseVideos as $video) {
            $path = (string) ($video->file_path ?? '');
            if ($path === '') {
                continue;
            }

            if (strtolower(basename($path)) === $targetFile) {
                return $video;
            }

            $stem = strtolower(
                LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey($path)
            );
            if ($stem !== '' && $stem === $targetStem) {
                return $video;
            }
        }

        return null;
    }

    /**
     * @return array{original_keys: list<string>, vocals_by_original: array<string, string>}
     */
    private function scanFolder(string $prefix): array
    {
        $disk = Storage::disk('vietnix');
        $allMp4 = array_values(array_filter(
            $disk->files($prefix),
            static fn (string $key): bool => str_ends_with(strtolower($key), '.mp4')
        ));

        $allMp4 = array_map(fn (string $key): string => $this->canonicalObjectKey($key), $allMp4);
        $allMp4 = array_values(array_unique($allMp4));

        $vocalsByOriginal = [];
        foreach ($allMp4 as $key) {
            if (! $this->isVoiceActingMp4($key)) {
                continue;
            }
            $originalKey = $this->originalKeyForVoiceActingKey($key);
            if ($originalKey !== null) {
                $vocalsByOriginal[$originalKey] = $key;
            }
        }

        $originalKeys = array_values(array_filter(
            $allMp4,
            fn (string $key): bool => ! $this->isVoiceActingMp4($key)
        ));

        sort($originalKeys, SORT_NATURAL | SORT_FLAG_CASE);

        return [
            'original_keys' => $originalKeys,
            'vocals_by_original' => $vocalsByOriginal,
        ];
    }

    /**
     * @param  array{original_keys: list<string>, vocals_by_original: array<string, string>}  $scan
     * @return list<array<string, mixed>>
     */
    private function buildPreviewItems(Course $course, array $scan, bool $includeVoiceActing): array
    {
        $originalKeys = $scan['original_keys'];
        $vocalsByOriginal = $scan['vocals_by_original'];
        $orderByKey = LessonFilenameOrderParser::orderNumbersForKeys($originalKeys);

        $existingVideos = Video::query()
            ->whereIn('file_path', $originalKeys)
            ->get(['id', 'file_path'])
            ->keyBy('file_path');

        $existingLessonsByVideoId = Lesson::query()
            ->where('course_id', $course->id)
            ->whereIn('video_id', $existingVideos->pluck('id'))
            ->get(['id', 'video_id'])
            ->keyBy('video_id');

        $items = [];

        foreach ($originalKeys as $key) {
            $basename = LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey($key);
            $name = $this->lessonNameFromBasename($basename);
            $voicePath = $vocalsByOriginal[$key] ?? null;

            $video = $existingVideos->get($key);
            $lesson = $video ? $existingLessonsByVideoId->get($video->id) : null;

            $items[] = [
                'order_number' => $orderByKey[$key] ?? 0,
                'name' => $name,
                'video_file_path' => $key,
                'voice_acting_file_path' => $includeVoiceActing ? $voicePath : null,
                'has_voice_on_s3' => $voicePath !== null,
                'video_exists' => $video !== null,
                'lesson_exists' => $lesson !== null,
                'status' => $lesson !== null ? 'exists' : 'new',
            ];
        }

        return $items;
    }

    /**
     * @return list<string>
     */
    private function listOriginalVideoKeys(string $prefix): array
    {
        $scan = $this->scanFolder($prefix);

        return $scan['original_keys'];
    }

    /**
     * Video lồng tiếng trên S3 — thường là *_no_vocals.mp4 (Demucs), hoặc *_vocals.mp4 / *vocals.mp4.
     */
    private function isVoiceActingMp4(string $key): bool
    {
        return str_ends_with(strtolower($key), 'vocals.mp4');
    }

    private function originalKeyForVoiceActingKey(string $voiceActingKey): ?string
    {
        if (! $this->isVoiceActingMp4($voiceActingKey)) {
            return null;
        }

        $key = str_replace('\\', '/', $voiceActingKey);
        $dir = dirname($key);
        $base = basename($key);
        $lower = strtolower($base);

        // Phải kiểm tra _no_vocals trước vì đuôi cũng kết thúc bằng vocals.mp4.
        if (str_ends_with($lower, '_no_vocals.mp4')) {
            $stem = substr($base, 0, -strlen('_no_vocals.mp4'));
        } elseif (str_ends_with($lower, '_vocals.mp4')) {
            $stem = substr($base, 0, -strlen('_vocals.mp4'));
        } elseif (str_ends_with($lower, 'vocals.mp4')) {
            $stem = substr($base, 0, -strlen('vocals.mp4'));
            $stem = rtrim($stem, '_');
        } else {
            return null;
        }

        if ($stem === '') {
            return null;
        }

        $original = $dir === '.' || $dir === ''
            ? $stem.'.mp4'
            : $dir.'/'.$stem.'.mp4';

        return $this->canonicalObjectKey($original);
    }

    /**
     * Giữ nguyên object key S3 (chỉ bỏ slash đầu / tiền tố bucket) — dùng cho file_path trong DB.
     */
    private function canonicalObjectKey(string $key): string
    {
        $key = ltrim(str_replace('\\', '/', trim($key)), '/');
        $bucket = trim((string) config('vietnix.bucket'));

        if ($bucket !== '' && str_starts_with($key, $bucket.'/')) {
            $key = substr($key, strlen($bucket) + 1);
        }

        return $key;
    }

    private function lessonNameFromBasename(string $baseName): string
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

    /**
     * @return list<array{label: string, path: string}>
     */
    private function breadcrumbs(string $prefix): array
    {
        if ($prefix === '') {
            return [];
        }

        $parts = explode('/', $prefix);
        $crumbs = [];
        $accum = '';

        foreach ($parts as $part) {
            $accum = $accum === '' ? $part : $accum.'/'.$part;
            $crumbs[] = [
                'label' => $part,
                'path' => $accum,
            ];
        }

        return $crumbs;
    }

    private function parentPrefix(string $prefix): ?string
    {
        if ($prefix === '') {
            return null;
        }

        $parent = dirname($prefix);

        if ($parent === '.' || $parent === '') {
            return '';
        }

        return $this->normalizePrefix($parent);
    }

    private function normalizePrefix(string $prefix): string
    {
        $prefix = trim(str_replace('\\', '/', $prefix), '/');
        $bucket = trim((string) config('vietnix.bucket'));

        if ($bucket !== '' && str_starts_with($prefix, $bucket.'/')) {
            $prefix = substr($prefix, strlen($bucket) + 1);
        }

        $storiesPos = stripos($prefix, 'Stories/');
        if ($storiesPos > 0) {
            $prefix = substr($prefix, $storiesPos);
        }

        return trim($prefix, '/');
    }
}
