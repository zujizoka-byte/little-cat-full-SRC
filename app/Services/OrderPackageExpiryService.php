<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Carbon;

class OrderPackageExpiryService
{
    public const PLAN_ONE_YEAR = '1y';

    public const PLAN_TWO_YEARS = '2y';

    public const PLAN_LIFETIME = 'lifetime';

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public function planOptions(): array
    {
        return [
            ['value' => self::PLAN_ONE_YEAR, 'label' => '1 năm'],
            ['value' => self::PLAN_TWO_YEARS, 'label' => '2 năm'],
            ['value' => self::PLAN_LIFETIME, 'label' => 'Vĩnh viễn'],
        ];
    }

    public function planFromOrder(Order $order): ?string
    {
        $meta = is_array($order->meta) ? $order->meta : [];
        $plan = $meta['plan'] ?? null;

        if (is_string($plan) && $plan !== '') {
            return $plan;
        }

        if (! empty($meta['sale_off']) && (int) round((float) $order->amount) === 390000) {
            return self::PLAN_LIFETIME;
        }

        return $this->inferPlanFromAmount((float) $order->amount);
    }

    public function inferPlanFromAmount(float $amount): ?string
    {
        $amount = (int) round($amount);

        return match ($amount) {
            360000 => self::PLAN_ONE_YEAR,
            390000 => self::PLAN_LIFETIME,
            490000 => self::PLAN_TWO_YEARS,
            690000 => self::PLAN_LIFETIME,
            default => null,
        };
    }

    public function planExpiresAtForPlan(string $plan, Carbon $paidAt): ?Carbon
    {
        return match ($plan) {
            self::PLAN_ONE_YEAR => $paidAt->copy()->addYear(),
            self::PLAN_TWO_YEARS => $paidAt->copy()->addYears(2),
            self::PLAN_LIFETIME => null,
            default => null,
        };
    }

    public function applyPlanExpiryOnPaid(Order $order, ?Carbon $paidAt = null): void
    {
        if ($order->status !== 'PAID') {
            $order->plan_expires_at = null;

            return;
        }

        $paidAt = Carbon::parse($paidAt ?? $order->paid_at ?? now());
        $plan = $this->planFromOrder($order);

        if ($plan === null) {
            return;
        }

        $order->plan_expires_at = $this->planExpiresAtForPlan($plan, $paidAt);
    }
}
