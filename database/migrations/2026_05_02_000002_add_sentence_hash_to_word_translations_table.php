<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('word_translations', function (Blueprint $table) {
            $table->char('sentence_hash', 32)->default('')->after('target_lang');

            $table->dropUnique(['word', 'source_lang', 'target_lang']);
            $table->unique(['word', 'source_lang', 'target_lang', 'sentence_hash'], 'uq_word_translation_context');
        });
    }

    public function down(): void
    {
        Schema::table('word_translations', function (Blueprint $table) {
            $table->dropUnique('uq_word_translation_context');
            $table->unique(['word', 'source_lang', 'target_lang']);
            $table->dropColumn('sentence_hash');
        });
    }
};
