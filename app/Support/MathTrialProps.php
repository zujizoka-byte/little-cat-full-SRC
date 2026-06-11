<?php

namespace App\Support;

use App\Http\Controllers\MathsController;
use App\Models\Game;
use App\Services\CanUseLittleCatService;

final class MathTrialProps
{
    /**
     * @return array{isAccessMath: bool, mathGameSlug: string}
     */
    public static function resolve(): array
    {
        $mathGame = Game::query()
            ->where('component_name', MathsController::MATH_KIDS_GAME_COMPONENt)
            ->first();

        if (! $mathGame) {
            return [
                'isAccessMath' => false,
                'mathGameSlug' => '',
            ];
        }

        $service = app(CanUseLittleCatService::class);
        $isAccessMath = $service->canUseGameService($mathGame)['hasAccess'] ?? false;

        return [
            'isAccessMath' => $isAccessMath,
            'mathGameSlug' => (string) $mathGame->slug,
        ];
    }
}
