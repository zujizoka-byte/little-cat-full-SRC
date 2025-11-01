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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('path'); // Đường dẫn tương đối trong storage, ví dụ: "questions/uuid.jpg"
            $table->string('filename'); // Tên file đã được generate
            $table->string('original_name'); // Tên file gốc
            $table->string('mime_type'); // Loại file
            $table->unsignedBigInteger('size'); // Kích thước file (bytes)
            $table->string('disk')->default('public'); // Disk storage
            $table->timestamps();

            $table->index('path');
            $table->index('disk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

