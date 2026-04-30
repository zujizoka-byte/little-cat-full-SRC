<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MathKidSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('games')->upsert([
            [
                'id' => (string) Str::ulid(),
                'slug' => 'math-kids-9-levels',
                'name' => 'Math Kids 9 Levels',
                'component_name' => 'MathLittleCat9LevelKinerGrade2.vue',
                'price' => 129000,
                'seo_title' => 'Math Kids 9 Levels – Chương trình luyện toán vui cho bé 3–8 tuổi | Little Cat',
                'seo_description' => 'Math Kids 9 Levels trên Little Cat giúp bé luyện cộng trừ và tư duy toán học qua 6 dạng bài, 9 cấp độ từ dễ đến khó. Có gợi ý trực quan, chấm điểm tự động và lịch sử làm bài rõ ràng – phù hợp bé 3–8 tuổi (mẫu giáo đến lớp 2).',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['slug'], ['name', 'component_name', 'price', 'seo_title', 'seo_description', 'updated_at']);
    }
}

