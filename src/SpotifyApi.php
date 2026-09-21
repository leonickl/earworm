<?php

namespace App;

use PXP\Ds\Obj;
use RuntimeException;

class SpotifyApi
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
        return session('spotify.access-token') !== null
            && session('spotify.access-token') !== '';
    }

    public function destroy(): void
    {
        session([
            'spotify.access-token' => null,
            'spotify.refresh-token' => null,
            'spotify.expires-at' => null,
        ]);
    }

    /**
     * Exchange the authorization code for an access and refresh token.
     *
     * @param  array<string, mixed>  $query
     */
    public function callback(array $query): void
    {
        if (isset($query['error'])) {
            error(RuntimeException::class, 'Spotify authorization failed ('.$query['error'].')');
        }

        if (! isset($query['code'])) {
            error(RuntimeException::class, 'Spotify authorization code missing');
        }

        $tokens = $this->tokenRequest([
            'grant_type' => 'authorization_code',
            'code' => $query['code'],
            'redirect_uri' => $this->redirectUri(),
        ]);

        $this->store($tokens);
    }

    /**
     * Return the recently played items.
     *
     * @return Obj<array<string, mixed>>
     */
    public function recentlyPlayed(?int $limit = null): Obj
    {
        if (! $this->isAuthenticated()) {
            error(RuntimeException::class, 'Spotify not connected');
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
            error(RuntimeException::class, 'Unable to reach the Spotify recently played endpoint');
        }

        $page = o(...json_decode($response, true));

        if (isset($page->error)) {
            error(RuntimeException::class, 'Spotify recently played request failed ('.$page->error->message.')');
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

        return session('spotify.access-token');
    }

    public function refresh(): void
    {
        $refreshToken = session('spotify.refresh-token');

        if ($refreshToken === null || $refreshToken === '') {
            error(RuntimeException::class, 'Missing Spotify refresh token');
        }

        $tokens = $this->tokenRequest([
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ]);

        $this->store($tokens);
    }

    private function expired(): bool
    {
        $expiresAt = session('spotify.expires-at');

        if ($expiresAt === null) {
            return true;
        }

        return $expiresAt <= time();
    }

    /**
     * @param  Obj<array<string, mixed>>  $tokens
     */
    private function store(Obj $tokens): void
    {
        session([
            'spotify.access-token' => $tokens['access_token'],
            'spotify.refresh-token' => $tokens['refresh_token'] ?? session('spotify.refresh-token'),
            'spotify.expires-at' => time() + (int) ($tokens['expires_in'] ?? 3600),
        ]);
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
            error(RuntimeException::class, 'Unable to reach the Spotify token endpoint');
        }

        $tokens = o(...json_decode($response, true));

        if (! $tokens->access_token) {
            error(RuntimeException::class, 'Spotify token request failed ('.$tokens->error_description.')');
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
