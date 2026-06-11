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
        Schema::create('bug_reports', function (Blueprint $table) {
            $table->id();
            $table->text('content')->nullable()->comment('Mô tả lỗi');
            $table->ulid('lesson_id')->nullable()->comment('ID bài học');
            $table->ulid('course_id')->nullable()->comment('ID khóa học');
            $table->string('screen_url')->nullable()->comment('URL chụp lỗi');
            $table->unsignedBigInteger('user_id')->comment('ID người dùng');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bug_reports');
    }
};
