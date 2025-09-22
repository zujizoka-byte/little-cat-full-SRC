<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MathGrade1Seeder extends Seeder
{
    /**
     * Run the database seeds.
     * Tạo tất cả câu hỏi toán học lớp 1
     */
    public function run(): void
    {
        $this->command->info('🚀 Bắt đầu tạo câu hỏi toán học lớp 1...');

        // Gọi tất cả các seeder toán học lớp 1
        $this->call([
            // So sánh số
            ComparisonTestSeeder::class,

            // Điền số vào chỗ trống
            FillBlankTestSeeder::class,

            // Điền số theo thứ tự
            FillSequenceTestSeeder::class,

            // Chọn số
            SelectNumberTestSeeder::class,

            // Sắp xếp số
            SortNumbersTestSeeder::class,

            // Ghép nối
            MatchingTestSeeder::class,

            // Trắc nghiệm
            MultipleChoiceTestSeeder::class,
        ]);

        $this->command->info('✅ Hoàn thành tạo câu hỏi toán học lớp 1!');
    }
}
