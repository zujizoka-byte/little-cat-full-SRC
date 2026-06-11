<?php

namespace Database\Seeders;

use App\Models\VideoStep;
use Illuminate\Database\Seeder;

class VideoStepSeeder extends Seeder
{
    public function run(): void
    {
        $videoSteps = [
            [
                'id' => 8649,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 1,
                'start_time' => '00:07.000',
                'end_time' => '00:09.000',
                'content' => 'Red car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8650,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 2,
                'start_time' => '00:09.210',
                'end_time' => '00:11.000',
                'content' => 'Pink car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8651,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 3,
                'start_time' => '00:13.610',
                'end_time' => '00:16.000',
                'content' => 'Orange car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8652,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 4,
                'start_time' => '00:18.510',
                'end_time' => '00:20.000',
                'content' => 'Yellow car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8653,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 5,
                'start_time' => '00:23.010',
                'end_time' => '00:25.000',
                'content' => 'Green car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8654,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 6,
                'start_time' => '00:27.010',
                'end_time' => '00:29.000',
                'content' => 'Blue car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8655,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 7,
                'start_time' => '00:30.010',
                'end_time' => '00:32.000',
                'content' => 'Brown car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8656,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 8,
                'start_time' => '00:34.210',
                'end_time' => '00:36.000',
                'content' => 'Purple car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
            [
                'id' => 8657,
                'video_id' => '01kn4gwfryqj8z3ky7az79m027',
                'step' => 9,
                'start_time' => '00:37.410',
                'end_time' => '00:40.000',
                'content' => 'Rainbow car',
                'deleted_at' => null,
                'created_at' => '2026-04-06 12:23:22',
                'updated_at' => '2026-04-21 03:21:13',
            ],
        ];

        foreach ($videoSteps as $step) {
            VideoStep::create($step);
        }
    }
}
