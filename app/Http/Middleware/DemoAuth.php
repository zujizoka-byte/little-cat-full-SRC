<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class DemoAuth
{
    public function handle(Request $request, Closure $next)
    {
        // For demo purposes, automatically log in the test user
        $user = User::where('email', 'test@example.com')->first();

        if ($user) {
            auth()->login($user);
        }

        return $next($request);
    }
}
