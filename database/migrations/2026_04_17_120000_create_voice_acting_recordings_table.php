<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voice_acting_recordings', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->unsignedBigInteger('user_id')->index();
            $table->ulid('lesson_id')->index();

            $table->string('status')->index(); // queued|processing|done|error
            $table->text('error_message')->nullable();

            $table->string('tmp_webm_path')->nullable(); // storage disk "local"

            $table->string('output_disk')->nullable(); // public|vietnix
            $table->string('output_key')->nullable();  // object key
            $table->string('output_url')->nullable();  // resolved url
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voice_acting_recordings');
    }
};

