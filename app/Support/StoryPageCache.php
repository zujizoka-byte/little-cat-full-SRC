<?php

namespace App\Support;

use App\Models\Course;
use Illuminate\Support\Facades\Cache;

class StoryPageCache
{
    public static function forgetForCourse(Course $course): void
    {
        Cache::forget(sprintf('stories:show:v1:course:%s', $course->getKey()));

        self::forgetIndexCaches();
    }

    public static function forgetIndexCaches(): void
    {
        $categoryCombos = [[]];
        $levelCombos = [[]];

        for ($level = 1; $level <= 5; $level++) {
            $levelCombos[] = [$level];
        }

        foreach ($categoryCombos as $categories) {
            foreach ($levelCombos as $levels) {
                sort($categories);
                sort($levels);

                Cache::forget(sprintf(
                    'stories:index:v1:categories:%s:levels:%s',
                    implode(',', $categories),
                    implode(',', $levels)
                ));
            }
        }
    }
}
