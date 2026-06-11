<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * File mp4 (hoặc key trên disk) — video nhạc nền + sub, không lời thoại (học lồng tiếng).
     */
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->string('voice_acting_file')->nullable()->after('file_path');
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn('voice_acting_file');
        });
    }
};
