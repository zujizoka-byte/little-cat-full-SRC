<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Console\Command;

class AssignAllCoursesToCategoryCommand extends Command
{
    protected $signature = 'course:assign-all-to-category
                            {category : Category id or slug}
                            {--sync : Remove existing course links of this category before assigning all courses}
                            {--dry-run : Show actions without writing to database}';

    protected $description = 'Assign all courses to a single category.';

    public function handle(): int
    {
        $categoryInput = (string) $this->argument('category');
        $dryRun = (bool) $this->option('dry-run');
        $shouldSync = (bool) $this->option('sync');

        $category = Category::query()
            ->where('id', $categoryInput)
            ->orWhere('slug', $categoryInput)
            ->first();

        if (! $category) {
            $this->error("Category not found: {$categoryInput}");
            $this->line('Tip: pass category id or slug.');

            return self::FAILURE;
        }

        $totalCourses = Course::query()->count();
        if ($totalCourses === 0) {
            $this->warn('No courses found.');

            return self::SUCCESS;
        }

        $this->info("Category: {$category->name} ({$category->id})");
        $this->line("Courses to process: {$totalCourses}");

        if ($dryRun) {
            $this->warn('Dry run enabled: no DB write will be performed.');
            if ($shouldSync) {
                $this->line('[DRY] Will detach all current courses from this category first.');
            }

            return self::SUCCESS;
        }

        if ($shouldSync) {
            $category->courses()->detach();
            $this->line('Detached existing courses from category.');
        }

        $attached = 0;

        Course::query()
            ->select('id')
            ->chunkById(500, function ($courses) use ($category, &$attached): void {
                $courseIds = $courses->pluck('id')->all();
                $category->courses()->syncWithoutDetaching($courseIds);
                $attached += count($courseIds);
            }, 'id');

        $this->info("Done. Assigned {$attached} courses to category {$category->name}.");

        return self::SUCCESS;
    }
}
