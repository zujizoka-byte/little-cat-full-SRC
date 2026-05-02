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
            $table->string('translatable_type', 50);
            $table->char('translatable_id', 26);
            $table->string('word', 100);
            $table->char('source_lang', 5)->default('en');
            $table->char('target_lang', 5)->default('vi');
            $table->text('sentence');
            $table->char('sentence_hash', 32)->default('');
            $table->string('translation', 500);
            $table->json('images')->nullable();
            $table->timestamps();

            $table->unique(
                ['translatable_type', 'translatable_id', 'word', 'sentence_hash', 'source_lang', 'target_lang'],
                'uq_wt_context'
            );
            $table->index(['translatable_type', 'translatable_id'], 'idx_wt_morphable');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('word_translations');
    }
};
