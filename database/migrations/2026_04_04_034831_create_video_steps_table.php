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
        Schema::create('video_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('video_id')->constrained('videos')->cascadeOnDelete();
            $table->integer('step');
            $table->string('start_time', 12);
            $table->string('end_time', 12);
            $table->text('content');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_steps');
    }
};
