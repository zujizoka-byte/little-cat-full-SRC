<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GamePaymentController extends Controller
{
    public function access(Request $request, Game $game): JsonResponse
    {
        $user = $request->user();

        $hasAccess = Order::query()
            ->where('user_id', $user?->id)
            ->where('orderable_type', $game->getMorphClass())
            ->where('orderable_id', $game->getKey())
            ->where('status', 'PAID')
            ->exists();

        return response()->json([
            'hasAccess' => $hasAccess,
        ]);
    }
}
