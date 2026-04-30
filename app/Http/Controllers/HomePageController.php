<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;

class HomePageController extends Controller
{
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

        return Inertia::render('HomePage', [
            'hasPaidOrder' => $hasPaidOrder,
        ]);
    }
}

