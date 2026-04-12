<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SubjectSeeder::class,
            MathGrade1Seeder::class,
            ProvinceSeeder::class,
            WardSeeder::class,
            MatchedGroupTestSeeder::class,
            LittleFoxCategorySeeder::class,
            GameSeeder::class,
        ]);
    }
}
