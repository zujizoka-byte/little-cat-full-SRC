<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use App\Services\CanUseLittleCatService;
use Inertia\Inertia;
use Inertia\Response;

class HomePageController extends Controller
{
    public function __construct(
        private readonly CanUseLittleCatService $canUseLittleCatService,
    ) {
    }

    public function index(): Response
    {
        $user = auth()->user();

        $hasPaidOrder = false;
        if ($user) {
            $hasPaidOrder = Order::query()
                ->where('user_id', $user->id)
                ->where('status', 'PAID')
                ->exists();
        }

        $mathGame = Game::query()
            ->where('component_name', MathsController::MATH_KIDS_GAME_COMPONENt)
            ->first();

        $isAccessMath = $mathGame
            ? ($this->canUseLittleCatService->canUseGameService($mathGame)['hasAccess'] ?? false)
            : false;

        return Inertia::render('HomePage', [
            'hasPaidOrder' => $hasPaidOrder,
            'isAccessMath' => $isAccessMath,
        ]);
    }
}

