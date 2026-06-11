<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voice_acting_recordings', function (Blueprint $table) {
            $table->string('output_webm_key')->nullable()->after('output_url');
        });
    }

    public function down(): void
    {
        Schema::table('voice_acting_recordings', function (Blueprint $table) {
            $table->dropColumn('output_webm_key');
        });
    }
};
