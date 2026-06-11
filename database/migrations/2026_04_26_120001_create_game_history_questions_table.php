<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Per-question rows for analytics / replay snapshots.
     */
    public function up(): void
    {
        Schema::create('game_history_questions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('game_history_id')->constrained('game_histories')->cascadeOnDelete();
            $table->unsignedTinyInteger('question_index');
            $table->json('question_snapshot');
            $table->string('user_answer', 64)->nullable();
            $table->boolean('is_correct');
            $table->timestamps();

            $table->unique(['game_history_id', 'question_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_history_questions');
    }
};
