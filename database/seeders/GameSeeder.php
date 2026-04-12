<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('games')->upsert([
            [
            'id' => (string) Str::ulid(),
            'slug' => 'toan-tach-gop',
            'name' => 'Toán tách gộp',
            'component_name' => 'AdditionAndSubtraction.vue',
            'seo_title' => 'Toán tách gộp lớp 1 - Trò chơi học cộng trừ cho bé',
            'seo_description' => 'Toán tách gộp là trò chơi toán lớp 1 giúp bé hiểu phép cộng trừ qua cách tách số, gộp số trực quan. Học nhanh, dễ nhớ, phù hợp cho trẻ em và phụ huynh luyện tập mỗi ngày.',
            'created_at' => $now,
            'updated_at' => $now,
            ],
        ], ['slug'], ['name', 'component_name', 'seo_title', 'seo_description', 'updated_at']);
    }
}
