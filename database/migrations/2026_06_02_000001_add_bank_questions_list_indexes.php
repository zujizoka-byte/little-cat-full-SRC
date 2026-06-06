<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->index(['user_id', 'updated_at'], 'questions_user_id_updated_at_index');
            $table->index(['question_type', 'updated_at'], 'questions_type_updated_at_index');
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('questions_user_id_updated_at_index');
            $table->dropIndex('questions_type_updated_at_index');
        });
    }
};
