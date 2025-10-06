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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Tên key duy nhất (ví dụ: 'page_title', 'logo')
            $table->text('value')->nullable(); // Giá trị của setting
            $table->string('type')->default('string'); // Loại dữ liệu: string, text, image, boolean, json
            $table->string('group')->default('general'); // Nhóm setting: general, seo, appearance, etc.
            $table->text('description')->nullable(); // Mô tả cho setting
            $table->boolean('is_public')->default(false); // Có hiển thị ở frontend không
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
