<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Ảnh bìa sách (lưu path tương đối hoặc key S3)
            $table->string('cover_image_path')->nullable();

            // Ngôn ngữ của sách (en, vi, …)
            $table->string('language', 10)->default('en');

            // Độ tuổi phù hợp
            $table->tinyInteger('target_age_min')->unsigned()->nullable();
            $table->tinyInteger('target_age_max')->unsigned()->nullable();

            // Trạng thái xuất bản
            $table->enum('status', ['draft', 'published'])->default('draft');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
