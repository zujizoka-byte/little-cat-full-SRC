<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cập nhật cấu trúc correct_answer cho các câu hỏi fill_blank
        // Đảm bảo chúng có cấu trúc {'value': 'correct_answer'} thay vì chỉ là string
        $fillBlankQuestions = DB::table('questions')
            ->where('question_type', 'fill_blank')
            ->get();

        foreach ($fillBlankQuestions as $question) {
            $currentAnswer = json_decode($question->correct_answer, true);

            // Nếu correct_answer chưa có cấu trúc {'value': '...'}
            if (!isset($currentAnswer['value'])) {
                $newAnswer = ['value' => $currentAnswer];
                DB::table('questions')
                    ->where('id', $question->id)
                    ->update(['correct_answer' => json_encode($newAnswer)]);
            }
        }
    }

    public function down(): void
    {
        // Rollback: chuyển về cấu trúc cũ nếu cần
        $fillBlankQuestions = DB::table('questions')
            ->where('question_type', 'fill_blank')
            ->get();

        foreach ($fillBlankQuestions as $question) {
            $currentAnswer = json_decode($question->correct_answer, true);

            // Nếu có cấu trúc {'value': '...'}, chuyển về string đơn giản
            if (isset($currentAnswer['value'])) {
                DB::table('questions')
                    ->where('id', $question->id)
                    ->update(['correct_answer' => json_encode($currentAnswer['value'])]);
            }
        }
    }
};
