<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('plan_expires_at')->nullable()->after('expires_at');
            $table->index(['user_id', 'status', 'plan_expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status', 'plan_expires_at']);
            $table->dropColumn('plan_expires_at');
        });
    }
};
