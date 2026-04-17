<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateOrderNumberCommand extends Command
{
    protected $signature = 'lessons:update-order-number
                            {--slug=single-stories-68-l1 : Slug của course cần cập nhật}
                            {--dry-run : Chỉ in ra thay đổi, không ghi DB}';

    protected $description = 'Cập nhật order_number cho danh sách lesson theo thứ tự đã chốt.';

    /**
     * @var array<int, string>
     */
    private const LESSON_TITLES_BY_ORDER = [
        1 => 'I See',
        2 => 'Happy Birthday',
        3 => 'Greedy Monkey',
        4 => 'Balloons',
        5 => 'Rainbow Car',
        6 => 'Dreams',
        7 => 'One Cloud, Many Clouds',
        8 => 'Me Too!',
        9 => "It's Snowy",
        10 => 'Christmas Is Coming',
        11 => "Teddy's Day",
        12 => 'My Day',
        13 => 'Snowball',
        14 => 'Cute!',
        15 => 'Where Is Kitty?',
        16 => 'Musical Chairs',
        17 => 'At School',
        18 => 'Splat!',
        19 => 'Pass the Pie Please',
        20 => 'Look Left, Look Right',
        21 => 'The Ant',
        22 => 'Sharing',
        23 => 'Big and Small',
        24 => 'Baseball!',
        25 => 'On the Hill',
        26 => 'Who Is Working?',
        27 => 'Float or Sink',
        28 => 'Things I See',
        29 => 'The Best',
        30 => 'New Home',
        31 => 'Go, Go, Go!',
        32 => 'I Like Ice Cream',
        33 => 'Yummy Soup',
        34 => 'I Can Walk',
        35 => 'At the Beach',
        36 => 'At the Zoo',
        37 => 'My Team',
        38 => 'Dressing Up',
        39 => 'Freddy, Fanny, and Felix',
        40 => 'We Smile',
        41 => 'Sad, Sadder, Saddest',
        42 => 'Mr. Shapey',
        43 => 'Dig a Little Hole',
        44 => 'Snowman',
        45 => 'Seasons Are Fun',
        46 => 'On a Rainy Day',
        47 => 'Pop the Popcorn!',
        48 => 'Lift and Look with Maxie',
        49 => 'What do you see?',
        50 => 'Dinosaurs',
        51 => "Grandpa's Farm",
        52 => 'Costume Party',
        53 => 'What Is Missing?',
        54 => 'On the Stage',
        55 => 'Sledding',
        56 => 'Surprise, Teacher!',
        57 => 'Dark Cloud',
        58 => 'Our Faces',
        59 => 'This Is My Body',
        60 => 'My Piggy Bank',
        61 => 'Ouch!',
        62 => 'Who Is It?',
        63 => 'Pick Up a Leaf',
        64 => 'Merry Christmas!',
    ];

    public function handle(): int
    {
        $slug = (string) $this->option('slug');
        $dryRun = (bool) $this->option('dry-run');

        $course = Course::query()->where('slug', $slug)->first();
        if ($course === null) {
            $this->error("Không tìm thấy course có slug: {$slug}");

            return self::FAILURE;
        }

        $lessons = Lesson::query()
            ->where('course_id', $course->id)
            ->get(['id', 'name', 'order_number', 'created_at']);

        if ($lessons->isEmpty()) {
            $this->warn("Course {$slug} chưa có lesson nào.");

            return self::SUCCESS;
        }

        $targetOrderByNormalizedName = [];
        foreach (self::LESSON_TITLES_BY_ORDER as $orderNumber => $lessonName) {
            $targetOrderByNormalizedName[$this->normalizeLessonName($lessonName)] = $orderNumber;
        }

        $updates = [];
        $mappedLessons = [];
        $unmappedLessons = [];

        foreach ($lessons as $lesson) {
            $normalized = $this->normalizeLessonName((string) $lesson->name);
            $targetOrder = $targetOrderByNormalizedName[$normalized] ?? null;
            if ($targetOrder === null) {
                $unmappedLessons[] = [
                    'id' => $lesson->id,
                    'name' => (string) $lesson->name,
                    'from' => (int) $lesson->order_number,
                    'created_at' => $lesson->created_at,
                ];

                continue;
            }

            $mappedLessons[] = [
                'id' => $lesson->id,
                'name' => (string) $lesson->name,
                'from' => (int) $lesson->order_number,
                'target_order' => $targetOrder,
                'created_at' => $lesson->created_at,
            ];
        }

        usort($mappedLessons, function (array $a, array $b): int {
            if ($a['target_order'] !== $b['target_order']) {
                return $a['target_order'] <=> $b['target_order'];
            }

            $aCreatedAt = $a['created_at']?->getTimestamp() ?? 0;
            $bCreatedAt = $b['created_at']?->getTimestamp() ?? 0;
            if ($aCreatedAt !== $bCreatedAt) {
                return $aCreatedAt <=> $bCreatedAt;
            }

            return strcmp((string) $a['name'], (string) $b['name']);
        });

        usort($unmappedLessons, function (array $a, array $b): int {
            if ($a['from'] !== $b['from']) {
                return $a['from'] <=> $b['from'];
            }

            $aCreatedAt = $a['created_at']?->getTimestamp() ?? 0;
            $bCreatedAt = $b['created_at']?->getTimestamp() ?? 0;
            if ($aCreatedAt !== $bCreatedAt) {
                return $aCreatedAt <=> $bCreatedAt;
            }

            return strcmp((string) $a['name'], (string) $b['name']);
        });

        $orderedLessons = array_merge($mappedLessons, $unmappedLessons);

        foreach ($orderedLessons as $index => $orderedLesson) {
            $newOrderNumber = $index + 1;
            if ((int) $orderedLesson['from'] === $newOrderNumber) {
                continue;
            }

            $updates[] = [
                'id' => $orderedLesson['id'],
                'name' => (string) $orderedLesson['name'],
                'from' => (int) $orderedLesson['from'],
                'to' => $newOrderNumber,
            ];
        }

        usort($updates, function (array $a, array $b): int {
            if ($a['to'] !== $b['to']) {
                return $a['to'] <=> $b['to'];
            }

            return strcmp((string) $a['name'], (string) $b['name']);
        });

        $unmappedLessonNames = array_map(
            static fn (array $item): string => (string) $item['name'],
            $unmappedLessons
        );

        $this->info("Course: {$course->name} ({$course->slug})");
        $this->line('Tổng lesson trong course: '.$lessons->count());
        $this->line('Số lesson không map theo ảnh: '.count($unmappedLessons));
        $this->line('Số lesson cần cập nhật: '.count($updates));

        if ($dryRun) {
            $this->warn('Đang chạy dry-run, chưa ghi DB.');
        }

        foreach ($updates as $item) {
            $this->line("- {$item['name']}: {$item['from']} -> {$item['to']}");
        }

        if (! $dryRun && count($updates) > 0) {
            DB::transaction(function () use ($updates): void {
                foreach ($updates as $item) {
                    Lesson::query()->where('id', $item['id'])->update([
                        'order_number' => $item['to'],
                    ]);
                }
            });

            $this->info('Đã cập nhật order_number thành công.');
        }

        if ($unmappedLessonNames !== []) {
            $this->warn('Các lesson không map được theo danh sách ảnh:');
            foreach ($unmappedLessonNames as $name) {
                $this->line('- '.$name);
            }
        }

        return self::SUCCESS;
    }

    private function normalizeLessonName(string $name): string
    {
        $name = mb_strtolower($name, 'UTF-8');
        $name = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $name) ?? $name;
        $name = preg_replace('/\s+/u', ' ', trim($name)) ?? trim($name);

        return $name;
    }
}
