<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Models\User;

class ZaloAuthController extends Controller
{
    public function redirect(Request $request)
    {
        $cfg = config('services.zalo');

        // Log configuration for debugging
        Log::info('Zalo OAuth redirect started', [
            'app_id' => $cfg['app_id'],
            'redirect_uri' => $cfg['redirect_uri'],
            'authorize_url' => $cfg['authorize_url'],
            'request_url' => $request->fullUrl(),
            'user_agent' => $request->userAgent(),
            'env_redirect_uri' => env('ZALO_REDIRECT_URI'),
            'config_redirect_uri' => config('services.zalo.redirect_uri'),
        ]);

        // Validate redirect_uri
        if (empty($cfg['redirect_uri'])) {
            Log::error('Zalo OAuth redirect_uri is empty', [
                'config' => $cfg,
                'env_redirect_uri' => env('ZALO_REDIRECT_URI'),
            ]);
            abort(500, 'Zalo redirect URI is not configured');
        }

        $state = Str::random(32);
        $codeVerifier = $this->generateCodeVerifier();
        $codeChallenge = $this->generateCodeChallenge($codeVerifier);

        Session::put('zalo_oauth_state', $state);
        Session::put('zalo_code_verifier', $codeVerifier);

        $queryParams = [
            'app_id' => $cfg['app_id'],
            'redirect_uri' => $cfg['redirect_uri'],
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
        ];

        $query = http_build_query($queryParams);
        $authorizeUrl = $cfg['authorize_url'] . '?' . $query;

        // Log the final URL being redirected to
        Log::info('Zalo OAuth redirect URL', [
            'authorize_url' => $authorizeUrl,
            'query_params' => $queryParams,
        ]);

        return redirect($authorizeUrl);
    }

    public function callback()
    {
        $cfg = config('services.zalo');

        // Log all incoming parameters for debugging
        Log::info('Zalo OAuth callback received', [
            'all_params' => request()->all(),
            'state' => request('state'),
            'code' => request('code'),
            'error' => request('error'),
            'error_code' => request('error_code'),
            'error_description' => request('error_description'),
            'redirect_uri' => $cfg['redirect_uri'],
            'request_url' => request()->fullUrl(),
        ]);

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
        $tokenRequestData = [
            'code' => $code,
            'app_id' => $cfg['app_id'],
            'grant_type' => 'authorization_code',
            'code_verifier' => $codeVerifier,
        ];

        Log::info('Zalo token request', [
            'token_url' => $cfg['token_url'],
            'request_data' => $tokenRequestData,
            'app_secret_length' => strlen($cfg['app_secret']),
        ]);

        $tokenResp = Http::asForm()
            ->withHeaders(['secret_key' => $cfg['app_secret']])
            ->post($cfg['token_url'], $tokenRequestData);

        Log::info('Zalo token response', [
            'status' => $tokenResp->status(),
            'headers' => $tokenResp->headers(),
            'body' => $tokenResp->body(),
        ]);

        if (!$tokenResp->ok()) {
            Log::error('Zalo token error', [
                'status' => $tokenResp->status(),
                'body' => $tokenResp->body(),
                'headers' => $tokenResp->headers(),
            ]);
            abort(400, 'Zalo token request failed');
        }

        $token = $tokenResp->json();
        $accessToken = $token['access_token'] ?? null;

        if (!$accessToken) {
            abort(400, 'No access token');
        }

        // Fetch user profile
        $profileRequestData = [
            'access_token' => $accessToken,
            'fields' => 'id,name,picture',
        ];

        Log::info('Zalo profile request', [
            'me_url' => $cfg['me_url'],
            'request_data' => $profileRequestData,
        ]);

        $me = Http::get($cfg['me_url'], $profileRequestData);

        Log::info('Zalo profile response', [
            'status' => $me->status(),
            'headers' => $me->headers(),
            'body' => $me->body(),
        ]);

        if (!$me->ok()) {
            Log::error('Zalo profile error', [
                'status' => $me->status(),
                'body' => $me->body(),
                'headers' => $me->headers(),
            ]);
            abort(400, 'Zalo profile request failed');
        }

        $profile = $me->json();
        $zaloId = $profile['id'] ?? null;
        $name = $profile['name'] ?? 'Zalo User';
        $avatar = data_get($profile, 'picture.data.url');

        Log::info('Zalo profile data', [
            'zalo_id' => $zaloId,
            'name' => $name,
            'avatar' => $avatar,
            'full_profile' => $profile,
        ]);

        if (!$zaloId) {
            Log::error('Invalid Zalo profile - missing ID', [
                'profile' => $profile,
            ]);
            abort(400, 'Invalid Zalo profile');
        }

        // Find or create user using zalo_id dedicated column
        $user = User::where('zalo_id', $zaloId)->first();

        if (!$user) {
            Log::info('Creating new Zalo user', [
                'zalo_id' => $zaloId,
                'name' => $name,
                'email' => $zaloId.'@from.zalo',
            ]);

            $user = User::create([
                'zalo_id' => $zaloId,
                'name' => $name,
                'email' => $zaloId.'@from.zalo', // synthetic email
                'password' => Str::random(32),
            ]);
        } else {
            Log::info('Found existing Zalo user', [
                'user_id' => $user->id,
                'zalo_id' => $zaloId,
                'name' => $name,
            ]);
        }

        $user->update([
            'avatar' => $avatar,
        ]);

        Auth::login($user, true);

        Log::info('Zalo OAuth completed successfully', [
            'user_id' => $user->id,
            'zalo_id' => $zaloId,
            'name' => $name,
        ]);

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
