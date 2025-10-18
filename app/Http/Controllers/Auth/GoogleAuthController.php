<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        Log::info('Google OAuth redirect initiated');

        return Socialite::driver('google')
            ->redirect();
    }

    public function callback(Request $request)
    {
        Log::info('Google OAuth callback received', [
            'all_params' => $request->all()
        ]);

        try {
            $googleUser = Socialite::driver('google')->user();

            Log::info('Google OAuth user data received', [
                'google_id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'avatar' => $googleUser->getAvatar()
            ]);

            // Find or create user
            $userQuery = \App\Models\User::query();
            $hasGoogleIdColumn = Schema::hasColumn('users', 'google_id');

            Log::info('Google OAuth finding/creating user', [
                'has_google_id_column' => $hasGoogleIdColumn,
                'google_id' => $googleUser->getId(),
                'email' => $googleUser->getEmail()
            ]);

            if ($hasGoogleIdColumn) {
                $user = $userQuery->where('google_id', $googleUser->getId())->first();
            } else {
                $user = $userQuery->where('email', $googleUser->getEmail())->first();
            }

            if (!$user) {
                Log::info('Google OAuth creating new user', [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId()
                ]);

                $data = [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => Str::random(32),
                    'avatar' => null,
                ];

                if ($hasGoogleIdColumn) {
                    $data['google_id'] = $googleUser->getId();
                }

                $user = \App\Models\User::create($data);
            } else {
                Log::info('Google OAuth found existing user', [
                    'user_id' => $user->id,
                    'user_email' => $user->email
                ]);
            }

            Auth::login($user, true);

            Log::info('Google OAuth login successful', [
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);

            return redirect()->intended('/');

        } catch (\Exception $e) {
            Log::error('Google OAuth error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('login')->with('error', 'Đăng nhập bằng Google thất bại. Vui lòng thử lại.');
        }
    }
}
