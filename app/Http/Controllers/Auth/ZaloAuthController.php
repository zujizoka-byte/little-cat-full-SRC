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
        $codeVerifier = $this->generateCodeVerifier();
        $codeChallenge = $this->generateCodeChallenge($codeVerifier);

        Session::put('zalo_oauth_state', $state);
        Session::put('zalo_code_verifier', $codeVerifier);

        $query = http_build_query([
            'app_id' => $cfg['app_id'],
            'redirect_uri' => $cfg['redirect_uri'],
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
        ]);

        $authorizeUrl = $cfg['authorize_url'] . '?' . $query;

        // Debug log (safe: do not log code_verifier)
        Log::info('Zalo OAuth redirect prepared', [
            'redirect_uri' => $cfg['redirect_uri'] ?? null,
            'authorize_url' => $authorizeUrl,
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'app_id' => $cfg['app_id'] ?? null,
        ]);

        return redirect($authorizeUrl);
    }

    public function callback()
    {
        $cfg = config('services.zalo');

        $state = request('state');
        $savedState = Session::pull('zalo_oauth_state');
        $codeVerifier = Session::pull('zalo_code_verifier');
        $code = request('code');

        Log::info('Zalo OAuth callback hit', [
            'received_state' => $state,
            'saved_state_exists' => (bool) $savedState,
            'has_code' => (bool) $code,
            'redirect_uri' => $cfg['redirect_uri'] ?? null,
        ]);

        if (!$state || !$savedState || $state !== $savedState) {
            abort(400, 'Invalid state');
        }

        if (!$code || !$codeVerifier) {
            abort(400, 'Missing code or verifier');
        }

        // Exchange code for token
        $tokenResp = Http::asForm()
            ->withHeaders(['secret_key' => $cfg['app_secret']])
            ->post($cfg['token_url'], [
                'code' => $code,
                'app_id' => $cfg['app_id'],
                'grant_type' => 'authorization_code',
                'code_verifier' => $codeVerifier,
            ]);

        Log::info('Zalo token response', [
            'status' => $tokenResp->status(),
            'ok' => $tokenResp->ok(),
            'body' => $tokenResp->body(),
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
        $me = Http::get($cfg['me_url'], [
            'access_token' => $accessToken,
            'fields' => 'id,name,picture',
        ]);

        Log::info('Zalo profile response', [
            'status' => $me->status(),
            'ok' => $me->ok(),
            'body' => $me->body(),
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

    /**
     * Generate a PKCE code_verifier (RFC 7636): characters [A-Z a-z 0-9 - . _ ~], length 64.
     */
    private function generateCodeVerifier(): string
    {
        $length = 64; // between 43 and 128
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-._~';
        $result = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[random_int(0, $max)];
        }
        return $result;
    }

    /**
     * Generate S256 code_challenge: base64url( SHA256( ASCII(code_verifier) ) ) without padding.
     */
    private function generateCodeChallenge(string $codeVerifier): string
    {
        $hash = hash('sha256', $codeVerifier, true); // binary hash of ASCII input
        return rtrim(strtr(base64_encode($hash), '+/', '-_'), '='); // base64url without padding
    }

}
