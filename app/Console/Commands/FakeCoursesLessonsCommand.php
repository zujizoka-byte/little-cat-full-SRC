<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FakeCoursesLessonsCommand extends Command
{
    protected $signature = 'fake:courses-lessons
                            {--count=10 : Number of courses to create}
                            {--bucket-prefix=Stories/littlefox/ : Prefix file_path (Vietnix object key) for matching existing videos (optional)}
                            {--user-id= : Set courses.user_id (optional)}
                            {--dry-run : Print actions without inserting}';

    protected $description = 'Create fake courses + lessons linked to unique videos per course.';

    public function handle(): int
    {
        $count = max(1, (int) $this->option('count'));
        $prefix = (string) $this->option('bucket-prefix');
        $dryRun = (bool) $this->option('dry-run');

        $userIdOption = $this->option('user-id');
        $userId = $userIdOption !== null && $userIdOption !== '' ? (int) $userIdOption : null;

        $this->line("Courses: {$count}");
        if ($userId !== null) {
            $this->line("user_id: {$userId}");
        }
        if ($dryRun) {
            $this->warn('Dry run enabled: no DB inserts will be performed.');
        }

        // Prefer existing videos in DB; otherwise we will create videos on demand.
        $videoQuery = DB::table('videos')->select(['id', 'name', 'file_path']);
        if ($prefix !== '') {
            $videoQuery->where('file_path', 'like', $prefix . '%');
        }
        $videoPool = $videoQuery->get()->all();
        $videoCount = count($videoPool);

        if ($videoCount === 0) {
            $this->error('No videos found in table `videos` for the given prefix.');
            $this->line('Hint: run `php artisan vietnix:import-stories` first, or adjust --bucket-prefix.');
            return self::FAILURE;
        }

        $this->line("Lessons/course (from videos count): {$videoCount}");

        $createdCourses = 0;
        $createdLessons = 0;
        $createdVideos = 0; // Always 0 in this mode; kept for backwards compatibility in output.

        for ($i = 1; $i <= $count; $i++) {
            $courseId = (string) Str::ulid();
            $courseName = "Khóa học tiếng Anh #{$i}";
            $slug = Str::slug($courseName) . '-' . Str::lower(Str::random(6));

            $lessonsCount = $videoCount;

            if ($dryRun) {
                $this->line("[DRY] course: {$courseName} ({$courseId}) lessons={$lessonsCount}");
            } else {
                DB::table('courses')->insert([
                    'id' => $courseId,
                    'slug' => $slug,
                    'name' => $courseName,
                    'description' => 'Nội dung luyện nghe • đọc • quiz • game theo chủ đề, phù hợp cho trẻ em.',
                    'image' => 'courses/placeholder.png',
                    'seo_tittle' => null,
                    'seo_description' => null,
                    'price' => null,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]);
            }
            $createdCourses++;

            // Each course uses each existing video exactly once.
            foreach ($videoPool as $idx => $video) {
                $j = $idx + 1;
                $lessonId = (string) Str::ulid();
                $videoId = (string) $video->id;
                $videoName = (string) ($video->name ?? '');
                $videoFilePath = (string) ($video->file_path ?? '');
                $lessonName = $videoName !== '' ? "Bài học {$j}: {$videoName}" : "Bài học {$j}: " . basename($videoFilePath);

                if ($dryRun) {
                    $this->line("[DRY]   lesson: {$lessonName} (video_id={$videoId})");
                } else {
                    DB::table('lessons')->insert([
                        'id' => $lessonId,
                        'name' => $lessonName,
                        'course_id' => $courseId,
                        'video_id' => $videoId,
                        'order_number' => $j,
                        'seo_tittle' => null,
                        'seo_description' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                        'deleted_at' => null,
                    ]);
                }
                $createdLessons++;
            }
        }

        $this->info("Done. Courses: {$createdCourses}, Lessons: {$createdLessons}, Videos created: {$createdVideos}.");
        return self::SUCCESS;
    }
}

