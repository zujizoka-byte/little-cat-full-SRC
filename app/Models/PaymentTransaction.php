<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One row per SePay-side transaction notification we persist (Bank Hub or PG IPN).
 * SePay API/docs use "transaction" / giao dịch — not a fixed DB name on their side.
 */
class PaymentTransaction extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'order_id',
        'payment_id',
        'channel',
        'dedupe_key',
        'invoice_number',
        'provider_event',
        'status',
        'amount',
        'currency',
        'raw_payload',
    ];

    protected $casts = [
        'raw_payload' => 'array',
        'amount' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
