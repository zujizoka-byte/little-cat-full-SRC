<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Alter enum để thêm multi_line_one_image
        DB::statement("ALTER TABLE book_pages MODIFY COLUMN `type` ENUM('multi_line', 'single_line', 'multi_line_one_image') DEFAULT 'multi_line'");
        // Thêm column page_image_path
        Schema::table('book_pages', function (Blueprint $table) {
            $table->string('page_image_path')->nullable()->after('color');
        });
    }

    public function down(): void {
        Schema::table('book_pages', function (Blueprint $table) {
            $table->dropColumn('page_image_path');
        });
        DB::statement("ALTER TABLE book_pages MODIFY COLUMN `type` ENUM('multi_line', 'single_line') DEFAULT 'multi_line'");
    }
};
