<?php

namespace App\Services;

use App\Models\SpotifySession;
use Exception;
use PXP\Ds\Obj;

class SpotifyApiService
{
    private const SCOPES = ['user-read-recently-played'];

    private const AUTHORIZE_URL = 'https://accounts.spotify.com/authorize';

    private const TOKEN_URL = 'https://accounts.spotify.com/api/token';

    private const RECENTLY_PLAYED_URL = 'https://api.spotify.com/v1/me/player/recently-played';

    public function redirect(): string
    {
        header('location: '.$this->authUrl());

        return '';
    }

    public function isAuthenticated(): bool
    {
        $session = SpotifySession::current();

        return $session !== null
            && $session->access_token !== '';
    }

    public function destroy(): void
    {
        SpotifySession::current()?->delete();
    }

    /**
     * Exchange the authorization code for an access and refresh token.
     *
     * @param  array<string, mixed>  $query
     */
    public function callback(array $query): void
    {
        if (isset($query['error'])) {
            error(Exception::class, 'Spotify authorization failed ('.$query['error'].')');
        }

        if (! isset($query['code'])) {
            error(Exception::class, 'Spotify authorization code missing');
        }

        $tokens = $this->tokenRequest([
            'grant_type' => 'authorization_code',
            'code' => $query['code'],
            'redirect_uri' => $this->redirectUri(),
        ]);

        $this->store($tokens);
    }

    public function trackDetails(string $trackId): object
    {
        if (! $this->isAuthenticated()) {
            error(Exception::class, 'Spotify not connected');
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => 'Authorization: Bearer '.$this->accessToken(),
                'ignore_errors' => true,
            ],
        ]);

        $response = file_get_contents("https://api.spotify.com/v1/tracks/$trackId", false, $context);

        if ($response === false) {
            error(Exception::class, 'Unable to reach the Spotify tracks endpoint');
        }

        $page = json_decode($response);

        if (isset($page->error)) {
            error(Exception::class, 'Spotify tracks request failed ('.$page->error->message.')');
        }

        return $page;
    }

    /**
     * Return the recently played items.
     *
     * @return Obj<array<string, mixed>>
     */
    public function recentlyPlayed(?int $limit = null): Obj
    {
        if (! $this->isAuthenticated()) {
            error(Exception::class, 'Spotify not connected');
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => 'Authorization: Bearer '.$this->accessToken(),
                'ignore_errors' => true,
            ],
        ]);

        $params = [
            'limit' => max(1, min(50, $limit ?: 50)),
        ];

        $response = file_get_contents(self::RECENTLY_PLAYED_URL.'?'.http_build_query($params), false, $context);

        if ($response === false) {
            error(Exception::class, 'Unable to reach the Spotify recently played endpoint');
        }

        $page = o(...json_decode($response, true));

        if (isset($page->error)) {
            error(Exception::class, 'Spotify recently played request failed ('.$page->error->message.')');
        }

        return $page;
    }

    /**
     * Return a valid access token, refreshing it when expired.
     */
    public function accessToken(): string
    {
        if ($this->expired()) {
            $this->refresh();
        }

        return SpotifySession::current()->access_token ?? '';
    }

    public function refresh(): void
    {
        $refreshToken = SpotifySession::current()?->refresh_token;

        if ($refreshToken === null || $refreshToken === '') {
            error(Exception::class, 'Missing Spotify refresh token');
        }

        $tokens = $this->tokenRequest([
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ]);

        $this->store($tokens);
    }

    private function expired(): bool
    {
        $expiresAt = SpotifySession::current()?->expires_at;

        if ($expiresAt === null || $expiresAt === '') {
            return true;
        }

        return (int) $expiresAt <= time();
    }

    /**
     * @param  Obj<array<string, mixed>>  $tokens
     */
    private function store(Obj $tokens): void
    {
        SpotifySession::upsert(
            access_token: $tokens['access_token'],
            refresh_token: $tokens['refresh_token'] ?? SpotifySession::current()?->refresh_token,
            expires_at: time() + (int) ($tokens['expires_in'] ?? 3600),
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return Obj<array<string, mixed>>
     */
    private function tokenRequest(array $payload): Obj
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", [
                    'Authorization: Basic '.$this->authCredentials(),
                    'Content-Type: application/x-www-form-urlencoded',
                ]),
                'content' => http_build_query($payload),
                'ignore_errors' => true,
            ],
        ]);

        $response = file_get_contents(self::TOKEN_URL, false, $context);

        if ($response === false) {
            error(Exception::class, 'Unable to reach the Spotify token endpoint');
        }

        $tokens = o(...json_decode($response, true));

        if (! $tokens->access_token) {
            error(Exception::class, 'Spotify token request failed ('.$tokens->error_description.')');
        }

        return $tokens;
    }

    private function authCredentials(): string
    {
        return base64_encode(config('spotify-client-id').':'.config('spotify-client-secret'));
    }

    private function redirectUri(): string
    {
        return config('spotify-redirect-url');
    }

    private function authUrl(): string
    {
        $params = obj(
            client_id: config('spotify-client-id'),
            response_type: 'code',
            redirect_uri: $this->redirectUri(),
            scope: implode(' ', self::SCOPES),
            show_dialog: 'true',
        );

        return self::AUTHORIZE_URL.'?'.http_build_query($params);
    }
}
