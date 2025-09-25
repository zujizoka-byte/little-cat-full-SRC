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
        Schema::create('provinces', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('province_code', 2);
            $table->string('name');
            $table->string('short_name');
            $table->string('code', 5);
            $table->string('place_type');
            $table->string('country', 10);
            $table->timestamps();

            $table->unique('province_code');
            $table->unique('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};
