<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('child_name')->nullable()->after('ward_id');
            $table->unsignedSmallInteger('child_birth_year')->nullable()->after('child_name');
            $table->json('child_learning_goals')->nullable()->after('child_birth_year');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['child_name', 'child_birth_year', 'child_learning_goals']);
        });
    }
};
