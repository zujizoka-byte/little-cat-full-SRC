<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('order_id')->constrained('orders')->cascadeOnDelete();

            $table->string('provider', 50)->default('sepay');
            $table->string('provider_payment_id')->nullable();
            $table->string('provider_event', 80)->nullable();

            $table->string('status', 30)->default('INIT');
            $table->string('currency', 10)->default('VND');
            $table->decimal('amount', 12, 2);

            $table->json('raw_payload')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->unique(['provider', 'provider_payment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
