<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Order;

class CanUseLittleCatService
{
    /**
     * @return array{hasAccess: bool, canPurchase: bool, reason: string|null}|null
     */
    public function canUseGameService(Game $game): ?array
    {
        $userId = auth()->id();
        $hasAccess = false;

        if ($userId) {
            $hasAccess = Order::query()
                ->where('user_id', $userId)
                ->where('orderable_type', $game->getMorphClass())
                ->where('orderable_id', $game->getKey())
                ->where('status', 'PAID')
                ->exists();
        }

        return [
            'hasAccess' => $hasAccess,
            'canPurchase' => ! $hasAccess,
            'reason' => $hasAccess ? 'ALREADY_PURCHASED' : null,
        ];
    }
}
