<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Services\CanUseLittleCatService;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    public function __construct(
        private readonly CanUseLittleCatService $canUseLittleCatService,
    ) {
    }

    public function index(): Response
    {
        $games = Game::query()
            ->select([
                'id',
                'slug',
                'name',
                'image',
                'price',
                'component_name',
                'seo_title',
                'seo_description',
                'created_at',
            ])
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Games/Index', [
            'games' => $games,
        ]);
    }

    public function show(Game $game): Response
    {
        if (! $game->component_name) {
            abort(404);
        }

        // Check has access game
        $gameAccess = $this->canUseLittleCatService->canUseGameService($game);
        if (!$gameAccess || !$gameAccess['hasAccess']) {
            abort(403);
        }

        return Inertia::render('Games/Show', [
            'game' => $game,
            'gameAccess' => $this->canUseLittleCatService->canUseGameService($game),
        ]);
    }

    /**
     * Public landing + embedded game (Math Little Cat). No MasterLayout.
     */
    public function showMathLittleCatProgram(): Response
    {
        $game = Game::query()
            ->where('slug', CanUseLittleCatService::LITTLE_CAT_GAME_SLUG)
            ->firstOrFail();

        if (! $game->component_name) {
            abort(404);
        }

        return Inertia::render('Games/MathLittleCatProgram', [
            'game' => $game,
            'gameAccess' => $this->canUseLittleCatService->canUseGameService($game),
            'isAuthenticated' => auth()->check(),
        ]);
    }
}
