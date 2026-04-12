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
        Schema::create('narrations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->text('text');
            $table->char('voice_id')->default('Danielle');
            $table->string('narration_path');
            $table->json('speech_marks');
            $table->foreignId('created_by_user_id')->nullable()->index();
            $table->foreignId('updated_by_user_id')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('narratables', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('narration_id')->constrained('narrations')->cascadeOnDelete();
            $table->morphs('narratable');
            $table->unique(['narration_id', 'narratable_id', 'narratable_type'], 'narratables_unique_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('narratables');
        Schema::dropIfExists('narrations');
    }
};
