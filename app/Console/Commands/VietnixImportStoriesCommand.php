<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Tag;
use App\Models\Video;
use App\Support\LessonFilenameOrderParser;
use App\Support\VietnixLittlefoxStories;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class VietnixImportStoriesCommand extends Command
{
    protected $signature = 'vietnix:import-stories
                            {--prefix= : Prefix trên bucket (mặc định: config vietnix.crawler_upload_base_key)}
                            {--bucket= : Ghi đè VIETNIX_S3_BUCKET}
                            {--dry-run : Chỉ in kết quả, không ghi DB}
                            {--user-id= : Gán videos.user_id (tùy chọn)}';

    protected $description = 'Đọc cấu trúc Stories/littlefox trên Vietnix S3: tạo tags Level 1–5, courses, videos (mp4), lessons.';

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

        $dryRun = (bool) $this->option('dry-run');
        $userIdOption = $this->option('user-id');
        $userId = $userIdOption !== null && $userIdOption !== '' ? (int) $userIdOption : null;

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            $this->error('Thiếu cấu hình Vietnix S3 (VIETNIX_S3_ACCESS_KEY, VIETNIX_S3_SECRET_KEY, VIETNIX_S3_ENDPOINT).');

            return self::FAILURE;
        }

        if ($bucket === '') {
            $this->error('Thiếu VIETNIX_S3_BUCKET hoặc --bucket=');

            return self::FAILURE;
        }

        if (! filled((string) config('filesystems.disks.vietnix.url'))) {
            $this->warn('VIETNIX_S3_PUBLIC_URL / filesystems.disks.vietnix.url chưa cấu hình — Video::public_url có thể sai. Nên set base URL public/CDN.');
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

        $this->info('Quét object .mp4 dưới prefix: '.($listPrefix === '' ? '(root)' : $listPrefix));
        if ($dryRun) {
            $this->warn('Dry run: không ghi database.');
        }

        /** @var array<string, array<string, list<string>>> $grouped level => courseName => list of keys */
        $grouped = [];
        foreach (VietnixLittlefoxStories::LEVELS as $lv) {
            $grouped[$lv] = [];
        }

        $orphan = 0;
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

                if (! VietnixLittlefoxStories::isMp4ObjectKey($key)) {
                    continue;
                }

                $parsed = VietnixLittlefoxStories::parseStoriesKey($key, $basePrefix);
                if ($parsed === null) {
                    $orphan++;

                    continue;
                }

                [$level, $courseName] = $parsed;
                if (! isset($grouped[$level][$courseName])) {
                    $grouped[$level][$courseName] = [];
                }
                $grouped[$level][$courseName][] = $key;
            }

            $continuationToken = ($result['IsTruncated'] ?? false)
                ? (string) ($result['NextContinuationToken'] ?? '')
                : null;
        } while ($continuationToken !== null);

        foreach (VietnixLittlefoxStories::LEVELS as $lv) {
            foreach ($grouped[$lv] as $courseName => $keys) {
                sort($keys, SORT_NATURAL | SORT_FLAG_CASE);
                $grouped[$lv][$courseName] = $keys;
            }
            ksort($grouped[$lv], SORT_NATURAL | SORT_FLAG_CASE);
        }

        $totalMp4 = 0;
        foreach ($grouped as $courses) {
            foreach ($courses as $keys) {
                $totalMp4 += count($keys);
            }
        }

        $this->line("Tìm thấy {$totalMp4} file .mp4 (bỏ qua key không khớp L1–L5/khóa học: {$orphan}).");

        if ($totalMp4 === 0) {
            $this->warn('Không có file .mp4 nào để import.');

            return self::SUCCESS;
        }

        if ($dryRun) {
            foreach (VietnixLittlefoxStories::LEVELS as $lv) {
                foreach ($grouped[$lv] as $courseName => $keys) {
                    $slug = Course::slugForLittlefoxFolder($courseName, $lv);
                    $this->line("[DRY] {$lv} / {$courseName} → slug {$slug}, ".count($keys).' video');
                }
            }

            return self::SUCCESS;
        }

        $stats = [
            'tags' => 0,
            'courses' => 0,
            'videos' => 0,
            'lessons' => 0,
            'videos_existing' => 0,
            'lessons_existing' => 0,
        ];

        DB::transaction(function () use ($grouped, $userId, &$stats): void {
            $tagResult = Tag::ensureLevelOneToFiveForLittlefoxImport();
            $stats['tags'] = $tagResult['created'];
            $tagIdsByLevel = $tagResult['map'];

            foreach (VietnixLittlefoxStories::LEVELS as $levelFolder) {
                $levelNum = VietnixLittlefoxStories::levelFolderToNumber($levelFolder);
                if ($levelNum === null) {
                    continue;
                }
                $tagId = $tagIdsByLevel[$levelNum] ?? null;
                if ($tagId === null) {
                    continue;
                }

                foreach ($grouped[$levelFolder] as $courseName => $keys) {
                    $course = Course::firstOrCreateForLittlefoxImport($courseName, $levelFolder);

                    if ($course->wasRecentlyCreated) {
                        $stats['courses']++;
                    }

                    $course->attachLittlefoxLevelTag($tagId);

                    $orderByKey = LessonFilenameOrderParser::orderNumbersForKeys($keys);

                    foreach ($keys as $key) {
                        $videoName = LessonFilenameOrderParser::basenameWithoutExtensionFromStorageKey($key);
                        $orderNumber = $orderByKey[$key] ?? 0;

                        $video = Video::firstOrCreateForLittlefoxImport($key, $videoName, $userId);

                        if ($video->wasRecentlyCreated) {
                            $stats['videos']++;
                        } else {
                            $stats['videos_existing']++;
                        }

                        $lesson = Lesson::updateOrCreateForLittlefoxImport($course, $video, $videoName, $orderNumber);

                        if ($lesson->wasRecentlyCreated) {
                            $stats['lessons']++;
                        } else {
                            $stats['lessons_existing']++;
                        }
                    }
                }
            }
        });

        $this->info('Hoàn tất.');
        $this->line('Courses (mới): '.$stats['courses']);
        $this->line('Videos (mới): '.$stats['videos'].'  |  đã có sẵn (tái sử dụng): '.$stats['videos_existing']);
        $this->line('Lessons (mới): '.$stats['lessons'].'  |  đã có sẵn: '.$stats['lessons_existing']);

        return self::SUCCESS;
    }
}
