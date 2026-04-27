<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_user_lesson_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignUlid('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->unsignedSmallInteger('order_number');
            $table->timestamps();

            $table->unique(['user_id', 'course_id', 'lesson_id']);
            $table->index(['user_id', 'course_id', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_user_lesson_orders');
    }
};
