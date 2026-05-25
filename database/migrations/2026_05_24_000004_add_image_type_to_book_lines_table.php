<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('book_lines', function (Blueprint $table) {
            // 'emoji'  — image_path chứa ký tự emoji (VD: 🍎)
            // 'upload' — image_path chứa đường dẫn file/S3 key hoặc URL
            $table->enum('image_type', ['emoji', 'upload'])->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('book_lines', function (Blueprint $table) {
            $table->dropColumn('image_type');
        });
    }
};
