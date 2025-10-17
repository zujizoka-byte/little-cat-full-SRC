<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ZaloAuthController extends Controller
{
    public function redirect(Request $request)
    {
        $cfg = config('services.zalo');

        $state = Str::random(32);
        $codeVerifier = Str::random(64);
        $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');

        Session::put('zalo_oauth_state', $state);
        Session::put('zalo_code_verifier', $codeVerifier);

        $query = http_build_query([
            'app_id' => $cfg['app_id'],
            'redirect_uri' => $cfg['redirect_uri'],
            'state' => $state,
            'scope' => $cfg['scope'],
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'response_type' => 'code',
        ]);

        return redirect($cfg['authorize_url'] . '?' . $query);
    }

    public function callback()
    {
        $cfg = config('services.zalo');

        $state = request('state');
        $savedState = Session::pull('zalo_oauth_state');
        $codeVerifier = Session::pull('zalo_code_verifier');
        $code = request('code');

        if (!$state || !$savedState || $state !== $savedState) {
            abort(400, 'Invalid state');
        }

        if (!$code || !$codeVerifier) {
            abort(400, 'Missing code or verifier');
        }

        // Exchange code for token
        $tokenResp = Http::asForm()->post($cfg['token_url'], [
            'app_id' => $cfg['app_id'],
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $cfg['redirect_uri'],
            'code_verifier' => $codeVerifier,
        ]);

        if (!$tokenResp->ok()) {
            Log::error('Zalo token error', ['body' => $tokenResp->body()]);
            abort(400, 'Zalo token request failed');
        }

        $token = $tokenResp->json();
        $accessToken = $token['access_token'] ?? null;

        if (!$accessToken) {
            abort(400, 'No access token');
        }

        // Fetch user profile
        $me = Http::withToken($accessToken)->get($cfg['me_url'], [
            'fields' => 'id,name,picture',
        ]);

        if (!$me->ok()) {
            Log::error('Zalo me error', ['body' => $me->body()]);
            abort(400, 'Zalo profile request failed');
        }

        $profile = $me->json();
        $zaloId = $profile['id'] ?? null;
        $name = $profile['name'] ?? 'Zalo User';
        $avatar = data_get($profile, 'picture.data.url');

        if (!$zaloId) {
            abort(400, 'Invalid Zalo profile');
        }

        // Find or create user by phone/email-less using zalo id
        // We’ll store zalo_id in users.phone if empty, otherwise just login existing
        $user = \App\Models\User::where('phone', $zaloId)->first();
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => $name,
                'email' => $zaloId.'@zalo.local', // synthetic email
                'password' => Str::random(32),
                'phone' => $zaloId,
                'avatar' => null,
            ]);
        }

        Auth::login($user, true);

        return redirect()->intended('/');
    }

}
