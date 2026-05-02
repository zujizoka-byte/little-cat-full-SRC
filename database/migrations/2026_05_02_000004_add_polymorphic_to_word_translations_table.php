<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // word_translations is a translation cache — safe to clear before restructuring
        DB::table('word_translations')->truncate();

        Schema::table('word_translations', function (Blueprint $table) {
            $table->string('translatable_type', 50)->after('id');
            $table->char('translatable_id', 26)->after('translatable_type');
            $table->text('sentence')->after('target_lang');

            $table->dropUnique('uq_word_translation_context');

            $table->unique(
                ['translatable_type', 'translatable_id', 'word', 'sentence_hash', 'source_lang', 'target_lang'],
                'uq_wt_context'
            );
            $table->index(['translatable_type', 'translatable_id'], 'idx_wt_morphable');
        });
    }

    public function down(): void
    {
        Schema::table('word_translations', function (Blueprint $table) {
            $table->dropIndex('idx_wt_morphable');
            $table->dropUnique('uq_wt_context');
            $table->dropColumn(['translatable_type', 'translatable_id', 'sentence']);

            $table->unique(
                ['word', 'source_lang', 'target_lang', 'sentence_hash'],
                'uq_word_translation_context'
            );
        });
    }
};
