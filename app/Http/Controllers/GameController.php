<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    public function index(): Response
    {
        $games = Game::query()
            ->select([
                'id',
                'slug',
                'name',
                'image',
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

        return Inertia::render('Games/Show', [
            'game' => $game,
        ]);
    }
}
