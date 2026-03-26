<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description');
            $table->string('image');
            $table->enum('level', ['easy', 'medium', 'hard'])->default('easy');
            // Keep the column name as requested.
            $table->string('seo_tittle')->nullable();
            $table->text('seo_description')->nullable();

            $table->decimal('price', 12, 2)->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};

