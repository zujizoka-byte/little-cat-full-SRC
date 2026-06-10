<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Order extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'user_id',
        'orderable_type',
        'orderable_id',
        'invoice_number',
        'status',
        'currency',
        'amount',
        'description',
        'meta',
        'expires_at',
        'plan_expires_at',
        'paid_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'expires_at' => 'datetime',
        'plan_expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderable(): MorphTo
    {
        return $this->morphTo();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    /**
     * Paid orders whose plan access has not expired (null = lifetime).
     */
    public function scopePaidWithActivePlan(Builder $query): Builder
    {
        return $query
            ->where('status', 'PAID')
            ->where(function (Builder $q) {
                $q->whereNull('plan_expires_at')
                    ->orWhere('plan_expires_at', '>', now());
            });
    }
}
