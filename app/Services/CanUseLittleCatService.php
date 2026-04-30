<?php

namespace App\Services;

use App\Models\Game;
use App\Models\Order;

class CanUseLittleCatService
{
    public const LITTLE_CAT_GAME_SLUG = 'math-little-cat-grade-2';

    /**
     * @return array{hasAccess: bool, canPurchase: bool, reason: string|null}|null
     */
    public function canUseGameService(Game $game): ?array
    {
        if ($game->slug !== self::LITTLE_CAT_GAME_SLUG) {
            return null;
        }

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
