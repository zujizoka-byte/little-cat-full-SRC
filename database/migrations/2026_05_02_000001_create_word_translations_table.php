<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('word_translations', function (Blueprint $table) {
            $table->id();
            $table->string('word', 100);
            $table->char('source_lang', 5)->default('en');
            $table->char('target_lang', 5)->default('vi');
            $table->string('translation', 500);
            $table->json('images')->nullable();
            $table->timestamps();

            $table->unique(['word', 'source_lang', 'target_lang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('word_translations');
    }
};
