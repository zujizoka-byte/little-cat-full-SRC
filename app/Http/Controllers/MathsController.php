<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Services\CanUseLittleCatService;
use App\Models\Game;

class MathsController extends Controller
{
    const MATH_KIDS_GAME_COMPONENt = 'MathLittleCat9LevelKinerGrade2.vue';

    public function __construct(
        private readonly CanUseLittleCatService $canUseLittleCatService,
    ) {
    }

    public function index(): Response
    {
        $game = Game::query()
            ->where('component_name', self::MATH_KIDS_GAME_COMPONENt)
            ->first();

        if (!$game || !$game->component_name) {
            abort(404);
        }

        return Inertia::render('Maths/Index', [
            'game' => $game,
            'isAccessGame' => $this->canUseLittleCatService->canUseGameService($game)['hasAccess'] ?? false,
        ]);
    }
}

