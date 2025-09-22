<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tạo bảng quiz_attempt_answers để lưu từng câu trả lời riêng biệt
        Schema::create('quiz_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_attempt_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_option_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('answer_text')->nullable(); // Cho câu trả lời tự do (fill_blank, calculation)
            $table->json('answer_data')->nullable(); // Cho câu trả lời phức tạp (drag_drop, ordering)
            $table->boolean('is_correct')->default(false);
            $table->integer('points_earned')->default(0);
            $table->timestamp('answered_at')->useCurrent();
            $table->timestamps();

            // Indexes để tối ưu query
            $table->index(['quiz_attempt_id', 'question_id']);
            $table->index(['user_id', 'quiz_id']);
            $table->index(['question_id', 'is_correct']);
        });

        // Xóa cột answers cũ trong quiz_attempts
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropColumn('answers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Thêm lại cột answers
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->json('answers')->nullable();
        });

        // Xóa bảng quiz_attempt_answers
        Schema::dropIfExists('quiz_attempt_answers');
    }
};
