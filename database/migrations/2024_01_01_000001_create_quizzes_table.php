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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('topic');
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->onDelete('set null');
            $table->enum('grade_level', [
                'kindergarten',
                'grade_1',
                'grade_2',
                'grade_3',
                'grade_4',
                'grade_5',
                'grade_6',
                'grade_7',
                'grade_8',
                'grade_9',
                'grade_10',
                'grade_11',
                'grade_12'
            ])->nullable();
            $table->integer('difficulty')->default(1); // 1: Easy, 2: Medium, 3: Hard
            $table->integer('time_limit')->nullable(); // in minutes
            $table->integer('total_questions')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('topic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
