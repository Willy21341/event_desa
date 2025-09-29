<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class GoogleOAuthService
{
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $baseUrl = 'https://accounts.google.com/o/oauth2';

    public function __construct()
    {
        $this->clientId = config('services.google.client_id');
        $this->clientSecret = config('services.google.client_secret');
        $this->redirectUri = config('services.google.redirect_uri');
    }

    /**
     * Get authorization URL for Google OAuth
     */
    public function getAuthorizationUrl($scopes = [], $state = null): string
    {
        $defaultScopes = [
            'openid',
            'profile',
            'email',
            'https://www.googleapis.com/auth/youtube.readonly'
        ];

        $scopes = array_merge($defaultScopes, $scopes);
        $state = $state ?: $this->generateState();

        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'scope' => implode(' ', $scopes),
            'response_type' => 'code',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state
        ];

        // Store state in session for verification
        Session::put('google_oauth_state', $state);

        return $this->baseUrl . '/v2/auth?' . http_build_query($params);
    }

    /**
     * Exchange authorization code for access token
     */
    public function getAccessToken($code, $state = null): ?array
    {
        // Verify state parameter
        if ($state && Session::get('google_oauth_state') !== $state) {
            Log::error('Google OAuth state mismatch');
            return null;
        }

        try {
            $response = Http::post('https://oauth2.googleapis.com/token', [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'code' => $code,
                'grant_type' => 'authorization_code',
                'redirect_uri' => $this->redirectUri,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Clear state from session
                Session::forget('google_oauth_state');

                return $data;
            }

            Log::error('Google OAuth token exchange failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('Google OAuth Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Get user profile information
     */
    public function getUserProfile($accessToken): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/oauth2/v2/userinfo');

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Google UserInfo API failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('Google UserInfo API Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Refresh access token
     */
    public function refreshAccessToken($refreshToken): ?array
    {
        try {
            $response = Http::post('https://oauth2.googleapis.com/token', [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'refresh_token' => $refreshToken,
                'grant_type' => 'refresh_token',
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Google OAuth token refresh failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        } catch (\Exception $e) {
            Log::error('Google OAuth Refresh Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Revoke access token
     */
    public function revokeToken($token): bool
    {
        try {
            $response = Http::post('https://oauth2.googleapis.com/revoke', [
                'token' => $token
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Google OAuth Revoke Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Like a YouTube video (requires YouTube API scope)
     */
    public function likeYouTubeVideo($accessToken, $videoId): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post('https://www.googleapis.com/youtube/v3/videos/rate', [
                'id' => $videoId,
                'rating' => 'like'
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('YouTube Like API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'video_id' => $videoId
            ]);
        } catch (\Exception $e) {
            Log::error('YouTube Like API Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Unlike a YouTube video
     */
    public function unlikeYouTubeVideo($accessToken, $videoId): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post('https://www.googleapis.com/youtube/v3/videos/rate', [
                'id' => $videoId,
                'rating' => 'none'
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('YouTube Unlike API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'video_id' => $videoId
            ]);
        } catch (\Exception $e) {
            Log::error('YouTube Unlike API Error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Get user's rating for a video
     */
    public function getVideoRating($accessToken, $videoId): ?string
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/youtube/v3/videos/getRating', [
                'id' => $videoId
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['items'][0]['rating'])) {
                    return $data['items'][0]['rating']; // 'like', 'dislike', or 'none'
                }
            }

            Log::error('YouTube GetRating API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'video_id' => $videoId
            ]);
        } catch (\Exception $e) {
            Log::error('YouTube GetRating API Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Generate secure random state
     */
    private function generateState(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * Validate access token
     */
    public function validateAccessToken($accessToken): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/oauth2/v2/userinfo');

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Google Access Token Validation Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get token info
     */
    public function getTokenInfo($accessToken): ?array
    {
        try {
            $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
                'access_token' => $accessToken
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('Google Token Info Error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Check if token has required scopes
     */
    public function hasRequiredScopes($accessToken, $requiredScopes): bool
    {
        $tokenInfo = $this->getTokenInfo($accessToken);

        if (!$tokenInfo || !isset($tokenInfo['scope'])) {
            return false;
        }

        $tokenScopes = explode(' ', $tokenInfo['scope']);

        foreach ($requiredScopes as $scope) {
            if (!in_array($scope, $tokenScopes)) {
                return false;
            }
        }

        return true;
    }
}
