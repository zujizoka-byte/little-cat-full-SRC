<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('week_number');
            $table->string('topic');
            $table->integer('difficulty')->default(1); // 1: Easy, 2: Medium, 3: Hard
            $table->integer('time_limit')->nullable(); // in minutes
            $table->integer('total_questions')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['week_number', 'is_active']);
            $table->index('topic');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
