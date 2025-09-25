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
        Schema::table('quizzes', function (Blueprint $table) {
            // Add subject_id if not exists
            if (!Schema::hasColumn('quizzes', 'subject_id')) {
                $table->foreignId('subject_id')->nullable()->constrained('subjects')->onDelete('set null');
            }

            // Add grade_level if not exists
            if (!Schema::hasColumn('quizzes', 'grade_level')) {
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
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            // Drop subject_id foreign key
            if (Schema::hasColumn('quizzes', 'subject_id')) {
                $table->dropForeign(['subject_id']);
                $table->dropColumn('subject_id');
            }

            // Drop grade_level
            if (Schema::hasColumn('quizzes', 'grade_level')) {
                $table->dropColumn('grade_level');
            }
        });
    }
};
