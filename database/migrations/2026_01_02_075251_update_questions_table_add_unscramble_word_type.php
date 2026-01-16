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
        Schema::table('questions', function (Blueprint $table) {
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
                'interactive_coloring',
                'matched_group',
                'unscramble_word'
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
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
                'interactive_coloring',
                'matched_group'
            ])->change();
        });
    }
};
