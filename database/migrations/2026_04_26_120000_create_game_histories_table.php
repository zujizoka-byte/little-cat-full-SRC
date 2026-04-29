<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One completed round (default 20 questions) for a user at a given game level.
     */
    public function up(): void
    {
        Schema::create('game_histories', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('game_id')->constrained('games')->cascadeOnDelete();
            $table->string('level', 20);
            $table->unsignedSmallInteger('question_count')->default(20)->comment('Expected questions per round');
            $table->unsignedInteger('total_points');
            $table->unsignedTinyInteger('total_correct');
            $table->unsignedTinyInteger('total_failed');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['game_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_histories');
    }
};
