<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crawler_data_jobs', function (Blueprint $table) {
            $table->id();

            $table->text('file_url');
            $table->string('level', 255);
            $table->string('folder_name', 255);

            $table->unsignedTinyInteger('status')->default(1);

            $table->json('request')->nullable();
            $table->json('response')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crawler_data_jobs');
    }
};
