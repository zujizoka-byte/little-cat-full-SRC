<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class LessonStripNamesCommand extends Command
{
    protected $signature = 'lessons:strip-names
                            {course_id? : ID khóa học (ULID); bỏ qua khi dùng --all-courses)}
                            {--strip= : Chuỗi ký tự cần gỡ khỏi tên lesson (bắt buộc nếu không dùng mode khác)}
                            {--strip-digits : Gỡ dãy chữ số ở đầu (left) hoặc cuối (right) tên, theo --side}
                            {--strip-lv-prefix : Gỡ tiền tố lvXX-YYY_ và {số}_ (vd: 3_) ở đầu; bỏ _ cuối nếu còn}
                            {--course-pipeline : Toàn bộ lesson: strip-lv-prefix → gỡ tiền tố tên khóa (trái) → strip-lv-prefix lại}
                            {--all-courses : Lặp mọi khóa học; chỉ dùng với --course-pipeline}
                            {--side=right : Bên trái (left) = tiền tố, bên phải (right) = hậu tố}
                            {--dry-run : Chỉ in kết quả, không cập nhật DB}';

    protected $description = 'Cập nhật tên lesson: --strip, --strip-digits, --strip-lv-prefix, hoặc --course-pipeline (một khóa hoặc --all-courses).';

    public function handle(): int
    {
        $strip = (string) $this->option('strip');
        $stripDigits = (bool) $this->option('strip-digits');
        $stripLvPrefix = (bool) $this->option('strip-lv-prefix');
        $coursePipeline = (bool) $this->option('course-pipeline');
        $allCourses = (bool) $this->option('all-courses');
        $side = strtolower((string) $this->option('side'));
        $dryRun = (bool) $this->option('dry-run');

        $modeCount = ($strip !== '' ? 1 : 0) + ($stripDigits ? 1 : 0) + ($stripLvPrefix ? 1 : 0) + ($coursePipeline ? 1 : 0);
        if ($modeCount !== 1) {
            $this->error('Chỉ chọn đúng một: --strip=..., --strip-digits, --strip-lv-prefix, hoặc --course-pipeline.');

            return self::FAILURE;
        }

        if ($allCourses && ! $coursePipeline) {
            $this->error('--all-courses chỉ dùng kèm --course-pipeline.');

            return self::FAILURE;
        }

        if (! in_array($side, ['left', 'right'], true)) {
            $this->error('Giá trị --side phải là left hoặc right.');

            return self::FAILURE;
        }

        $courseId = (string) ($this->argument('course_id') ?? '');
        if ($allCourses) {
            if ($courseId !== '') {
                $this->warn('Đang bỏ qua course_id vì đã dùng --all-courses.');
            }
            $courses = Course::query()->orderBy('id')->get();
            if ($courses->isEmpty()) {
                $this->warn('Không có khóa học nào.');

                return self::SUCCESS;
            }
        } else {
            if ($courseId === '') {
                $this->error('Thiếu course_id hoặc dùng: --all-courses --course-pipeline');

                return self::FAILURE;
            }
            $course = Course::query()->find($courseId);
            if ($course === null) {
                $this->error("Không tìm thấy khóa học: {$courseId}");

                return self::FAILURE;
            }
            $courses = collect([$course]);
        }

        if ($dryRun) {
            $this->warn('Chế độ dry-run — không ghi DB.');
        }
        $this->newLine();

        $totalUpdated = 0;
        $totalSkipped = 0;

        foreach ($courses as $course) {
            if ($allCourses) {
                $this->line('════════════════════════════════════════════════════════════');
            }
            $this->info("Khóa: {$course->name} ({$course->id})");
            if ($coursePipeline) {
                $this->line('Pipeline (mọi lesson): (1) --strip-lv-prefix → (2) --strip=<tên khóa> --side=left → (3) --strip-lv-prefix lại.');
                $courseLabel = trim((string) $course->name);
                if ($courseLabel === '') {
                    $this->warn('Tên khóa học (name) rỗng — bước (2) sẽ bỏ qua.');
                } else {
                    $this->line("Tiền tố bước (2): [{$courseLabel}]");
                }
            } elseif ($stripLvPrefix) {
                $this->line('Gỡ tiền tố ^<số>_ (vd: 3_) và ^lv<số>-<số>_ (vd: lv01-002_) ở đầu; lặp cho tới khi hết; bỏ _ cuối nếu còn.');
            } elseif ($stripDigits) {
                $this->line('Gỡ chữ số liên tiếp phía '.($side === 'left' ? 'trái (đầu tên)' : 'phải (cuối tên)'));
            } else {
                $this->line("Gỡ [{$strip}] phía ".($side === 'left' ? 'trái (tiền tố)' : 'phải (hậu tố)'));
            }
            $this->newLine();

            $lessons = Lesson::query()
                ->where('course_id', $course->id)
                ->orderByRaw('(order_number = 0)')
                ->orderBy('order_number')
                ->orderBy('created_at')
                ->get();

            if ($lessons->isEmpty()) {
                $this->warn('  (Không có lesson.)');
                if ($allCourses) {
                    $this->newLine();
                }

                continue;
            }

            $updated = 0;
            $skipped = 0;

            foreach ($lessons as $lesson) {
                $old = (string) $lesson->name;
                if ($coursePipeline) {
                    $new = $this->applyCoursePipelineToName($old, (string) $course->name);
                } elseif ($stripLvPrefix) {
                    $new = $this->stripLvPrefixFromName($old);
                } elseif ($stripDigits) {
                    $new = $this->stripDigitsFromName($old, $side);
                } else {
                    $new = $this->stripFromName($old, $strip, $side);
                }

                if ($new === $old) {
                    $this->line("  [giữ] {$old}");
                    $skipped++;

                    continue;
                }

                if ($new === '') {
                    $this->warn("  [bỏ qua — tên rỗng sau khi gỡ] {$old}");
                    $skipped++;

                    continue;
                }

                $this->line("  {$old}");
                $this->info('    → '.$new);

                if (! $dryRun) {
                    $lesson->update(['name' => $new]);
                }
                $updated++;
            }

            $totalUpdated += $updated;
            $totalSkipped += $skipped;
            $this->newLine();
            $this->line("  Khóa này — cập nhật: {$updated}, giữ / bỏ qua: {$skipped}");
            $this->newLine();
        }

        if ($allCourses) {
            $this->info("Tổng (mọi khóa) — cập nhật: {$totalUpdated}, giữ / bỏ qua: {$totalSkipped}");
        } else {
            $this->info('Cập nhật: '.$totalUpdated.', giữ nguyên / bỏ qua: '.$totalSkipped);
        }

        return self::SUCCESS;
    }

    private function applyCoursePipelineToName(string $name, string $courseName): string
    {
        $name = $this->stripLvPrefixFromName($name);
        $courseName = trim($courseName);
        if ($courseName !== '') {
            $name = $this->stripFromName($name, $courseName, 'left');
        }
        $name = $this->stripLvPrefixFromName($name);

        return $name;
    }

    private function stripFromName(string $name, string $strip, string $side): string
    {
        if ($side === 'left') {
            if (! Str::startsWith($name, $strip)) {
                return $name;
            }

            return trim(mb_substr($name, mb_strlen($strip, 'UTF-8'), null, 'UTF-8'));
        }

        if (! Str::endsWith($name, $strip)) {
            return $name;
        }

        $lenName = mb_strlen($name, 'UTF-8');
        $lenStrip = mb_strlen($strip, 'UTF-8');

        return trim(mb_substr($name, 0, $lenName - $lenStrip, 'UTF-8'));
    }

    private function stripDigitsFromName(string $name, string $side): string
    {
        $pattern = $side === 'left' ? '/^\p{Nd}+/u' : '/\p{Nd}+$/u';
        $result = preg_replace($pattern, '', $name);

        return trim($result ?? $name);
    }

    private function stripLvPrefixFromName(string $name): string
    {
        $original = $name;
        $prefixRemoved = false;
        do {
            $prev = $name;
            $n = preg_replace('/^\p{Nd}+_/u', '', $name) ?? $name;
            if ($n !== $name) {
                $prefixRemoved = true;
            }
            $name = $n;
            $n = preg_replace('/^lv\p{Nd}+-\p{Nd}+_/iu', '', $name) ?? $name;
            if ($n !== $name) {
                $prefixRemoved = true;
            }
            $name = $n;
        } while ($name !== $prev);

        $name = trim($name);
        if ($prefixRemoved) {
            $name = preg_replace('/_$/u', '', $name) ?? $name;
            $name = trim($name);
        }

        if ($name === $original) {
            return $original;
        }

        return $name;
    }
}
