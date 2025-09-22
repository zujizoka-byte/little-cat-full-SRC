<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade');
            $table->text('question_text');
            $table->enum('question_type', [
                'multiple_choice',
                'fill_blank',
                'drag_drop',
                'image_selection',
                'clock_interactive',
                'ordering',
                'matching',
                'true_false',
                'calculation',
                'fill_sequence',
                'comparison',
                'sort_numbers',
                'word_problem',
                'select_number',
                'interactive_coloring'
            ]);
            $table->json('question_data')->nullable(); // Additional data for specific question types
            $table->json('correct_answer'); // Store correct answer in JSON format
            $table->integer('points')->default(1);
            $table->integer('order_index')->default(0);
            $table->timestamps();

            $table->index(['quiz_id', 'order_index']);
            $table->index('question_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
