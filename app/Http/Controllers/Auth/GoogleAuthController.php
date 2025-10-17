<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        $cfg = config('services.google');

        $state = Str::random(32);
        $codeVerifier = $this->generateCodeVerifier();
        $codeChallenge = $this->generateCodeChallenge($codeVerifier);

        Session::put('google_oauth_state', $state);
        Session::put('google_code_verifier', $codeVerifier);

        $query = http_build_query([
            'client_id' => $cfg['client_id'],
            'redirect_uri' => $cfg['redirect'],
            'response_type' => 'code',
            'scope' => implode(' ', $cfg['scopes']),
            'access_type' => 'offline',
            'include_granted_scopes' => 'true',
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'consent',
        ]);

        $authorizeUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . $query;

        Log::info('Google OAuth redirect', [
            'state' => $state,
            'redirect_uri' => $cfg['redirect'],
            'authorize_url' => $authorizeUrl
        ]);

        return redirect($authorizeUrl);
    }

    public function callback(Request $request)
    {
        $cfg = config('services.google');

        $state = $request->get('state');
        $savedState = Session::pull('google_oauth_state');
        $codeVerifier = Session::pull('google_code_verifier');
        $code = $request->get('code');

        Log::info('Google OAuth callback received', [
            'state' => $state,
            'saved_state' => $savedState,
            'has_code' => !empty($code),
            'has_verifier' => !empty($codeVerifier),
            'all_params' => $request->all()
        ]);

        if (!$state || !$savedState || $state !== $savedState) {
            Log::error('Google OAuth state mismatch', [
                'received_state' => $state,
                'saved_state' => $savedState
            ]);
            abort(400, 'Invalid state');
        }

        if (!$code || !$codeVerifier) {
            Log::error('Google OAuth missing code or verifier', [
                'has_code' => !empty($code),
                'has_verifier' => !empty($codeVerifier)
            ]);
            abort(400, 'Missing code or verifier');
        }

        // Exchange code for tokens
        Log::info('Google OAuth exchanging code for token', [
            'client_id' => $cfg['client_id'],
            'redirect_uri' => $cfg['redirect']
        ]);

        $tokenResp = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $cfg['redirect'],
            'code_verifier' => $codeVerifier,
        ]);

        if (!$tokenResp->ok()) {
            Log::error('Google token error', [
                'status' => $tokenResp->status(),
                'body' => $tokenResp->body()
            ]);
            abort(400, 'Google token request failed');
        }

        $token = $tokenResp->json();
        $accessToken = $token['access_token'] ?? null;

        Log::info('Google OAuth token received', [
            'has_access_token' => !empty($accessToken),
            'token_type' => $token['token_type'] ?? null
        ]);

        if (!$accessToken) {
            Log::error('Google OAuth no access token in response', ['token_response' => $token]);
            abort(400, 'No access token');
        }

        // Fetch user info
        Log::info('Google OAuth fetching user profile');

        $me = Http::withToken($accessToken)
            ->get('https://www.googleapis.com/oauth2/v2/userinfo');

        if (!$me->ok()) {
            Log::error('Google profile request failed', [
                'status' => $me->status(),
                'body' => $me->body()
            ]);
            abort(400, 'Google profile request failed');
        }

        $profile = $me->json();
        $googleId = $profile['id'] ?? null;
        $email = $profile['email'] ?? null;
        $name = $profile['name'] ?? ($profile['given_name'] ?? 'Google User');
        $picture = $profile['picture'] ?? null;

        Log::info('Google OAuth profile received', [
            'google_id' => $googleId,
            'email' => $email,
            'name' => $name,
            'has_picture' => !empty($picture)
        ]);

        if (!$googleId || !$email) {
            Log::error('Google OAuth invalid profile', [
                'has_google_id' => !empty($googleId),
                'has_email' => !empty($email),
                'profile' => $profile
            ]);
            abort(400, 'Invalid Google profile - missing ID or email');
        }

        // Find or create using google_id if column exists; otherwise fallback by email
        $userQuery = \App\Models\User::query();
        $hasGoogleIdColumn = Schema::hasColumn('users', 'google_id');

        Log::info('Google OAuth finding/creating user', [
            'has_google_id_column' => $hasGoogleIdColumn,
            'google_id' => $googleId,
            'email' => $email
        ]);

        if ($hasGoogleIdColumn) {
            $user = $userQuery->where('google_id', $googleId)->first();
        } else {
            $user = $userQuery->where('email', $email)->first();
        }

        if (!$user) {
            Log::info('Google OAuth creating new user', [
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId
            ]);

            $data = [
                'name' => $name,
                'email' => $email,
                'password' => Str::random(32),
                'avatar' => null,
            ];
            if ($hasGoogleIdColumn) {
                $data['google_id'] = $googleId;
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
    }

    private function generateCodeVerifier(): string
    {
        $length = 64;
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-._~';
        $result = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[random_int(0, $max)];
        }
        return $result;
    }

    private function generateCodeChallenge(string $codeVerifier): string
    {
        $hash = hash('sha256', $codeVerifier, true);
        return rtrim(strtr(base64_encode($hash), '+/', '-_'), '=');
    }
}


