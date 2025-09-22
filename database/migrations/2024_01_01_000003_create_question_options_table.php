<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->enum('option_type', ['text', 'image', 'number', 'shape', 'color']);
            $table->string('content'); // Text content or image URL
            $table->json('option_data')->nullable(); // Additional data for the option
            $table->boolean('is_correct')->default(false);
            $table->integer('order_index')->default(0);
            $table->timestamps();

            $table->index(['question_id', 'order_index']);
            $table->index('is_correct');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
