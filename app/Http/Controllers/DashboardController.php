<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('is_active', true)
            ->with(['questions' => function ($query) {
                $query->inRandomOrder();
            }, 'topic', 'subject'])
            ->get();

        return Inertia::render('Dashboard', [
            'auth' => [
                'user' => auth()->user() ? [
                    'id' => auth()->user()->id,
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                ] : null,
            ],
            'quizzes' => $quizzes,
        ]);
    }
}
