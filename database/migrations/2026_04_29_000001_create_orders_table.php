<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Polymorphic target of this order (course, story, game, etc.)
            $table->nullableUlidMorphs('orderable');

            // Merchant-side identifier used to match payment callbacks (e.g. SePay `order_invoice_number`)
            $table->string('invoice_number')->unique();

            $table->string('status', 30)->default('PENDING');
            $table->string('currency', 10)->default('VND');
            $table->decimal('amount', 12, 2);

            $table->string('description')->nullable();
            $table->json('meta')->nullable();

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
