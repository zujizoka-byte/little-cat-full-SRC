<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE book_pages MODIFY COLUMN `type` ENUM('multi_line', 'single_line', 'multi_line_one_image', 'multi_line_one_image_full') DEFAULT 'multi_line'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE book_pages MODIFY COLUMN `type` ENUM('multi_line', 'single_line', 'multi_line_one_image') DEFAULT 'multi_line'");
    }
};
