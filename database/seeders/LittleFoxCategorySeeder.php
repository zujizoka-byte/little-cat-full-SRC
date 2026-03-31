<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Database\Seeder;

class LittleFoxCategorySeeder extends Seeder
{
    /**
     * Tạo category "Little fox" và gán mọi course hiện có vào category này.
     */
    public function run(): void
    {
        $category = Category::query()->firstOrCreate(
            [
                'name' => 'Little fox',
                'slug' => 'little-fox',
                'type' => 'story',
            ]
        );

        $ids = Course::query()->pluck('id')->all();
        $category->courses()->sync($ids);
    }
}
