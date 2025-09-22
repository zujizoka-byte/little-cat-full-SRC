<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Toán',
                'slug' => 'toan',
                'is_draft' => false,
            ],
            [
                'name' => 'Tiếng Việt',
                'slug' => 'tieng-viet',
                'is_draft' => false,
            ],
            [
                'name' => 'Tiếng Anh',
                'slug' => 'tieng-anh',
                'is_draft' => false,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
