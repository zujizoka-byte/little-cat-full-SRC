<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // Make selected columns nullable
            $table->unsignedBigInteger('quiz_id')->nullable()->change();
            $table->text('question_text')->nullable()->change();
            $table->json('correct_answer')->nullable()->change();
            $table->integer('points')->nullable()->change();
            // instruction was already created as nullable in a prior migration
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // Revert nullability to original state
            $table->unsignedBigInteger('quiz_id')->nullable(false)->change();
            $table->text('question_text')->nullable(false)->change();
            $table->json('correct_answer')->nullable(false)->change();
            $table->integer('points')->default(1)->nullable(false)->change();
        });
    }
};


