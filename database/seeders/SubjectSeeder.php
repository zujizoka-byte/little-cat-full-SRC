<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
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

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['slug' => $subject['slug']],
                $subject
            );
        }
    }
}
