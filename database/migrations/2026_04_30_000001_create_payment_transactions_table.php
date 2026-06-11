<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SePay docs speak of bank/PG "transactions" (payload id, transferAmount, transaction.*);
 * this table is our append-only record per processed notification (optional audit / reconciliation).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignUlid('payment_id')->nullable()->constrained('payments')->nullOnDelete();

            /** bank_hub (QR webhook) | pg_ipn (Payment Gateway ORDER_PAID, …) */
            $table->string('channel', 32);

            /**
             * Stable idempotency key: SePay transaction id when present, else hash from SepayService::buildTransactionKey().
             */
            $table->string('dedupe_key', 191);

            $table->string('invoice_number', 64)->nullable()->index();
            $table->string('provider_event', 80)->nullable();
            $table->string('status', 32)->default('RECORDED');

            $table->decimal('amount', 12, 2)->nullable();
            $table->string('currency', 10)->default('VND');

            $table->json('raw_payload')->nullable();

            $table->timestamps();

            $table->unique(['channel', 'dedupe_key']);
            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
