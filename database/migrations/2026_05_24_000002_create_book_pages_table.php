<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_pages', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('book_id')->constrained('books')->cascadeOnDelete();

            // Thứ tự trang trong sách
            $table->smallInteger('sort_order')->unsigned()->default(0);

            /**
             * Loại trang:
             *   multi_line  – nhiều dòng text, mỗi dòng có ảnh riêng
             *   single_line – 1 dòng text + 1 ảnh đại diện cả trang
             */
            $table->enum('type', ['multi_line', 'single_line'])->default('multi_line');

            // Chữ cái hiển thị trên badge (dành cho alphabet book, VD: "Aa", "Bb")
            $table->string('letter', 10)->nullable();

            // Màu hex của badge (VD: "#e53e3e")
            $table->string('color', 10)->nullable();

            $table->timestamps();

            $table->index(['book_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_pages');
    }
};
