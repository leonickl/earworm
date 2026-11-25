<?php

namespace App\Controllers;

use App\Services\SpotifyApiService;
use PXP\Http\Controllers\Controller;
use PXP\Http\Response\Redirect;
use PXP\Http\Response\View;
use PXP\Lib\Notification;

class SpotifyApiController extends Controller
{
    public function callback(): Redirect
    {
        $this->api()->callback([
            'code' => request('code'),
            'error' => request('error'),
        ]);

        Notification::success('Spotify connected');

        return Redirect::route('settings');
    }

    public function connect(): string
    {
        return $this->api()->redirect();
    }

    public function disconnect(): Redirect
    {
        $this->api()->destroy();

        Notification::warn('Spotify disconnected');

        return Redirect::route('settings');
    }

    public function recentlyPlayed(): View
    {
        $data = request()->validate(fn ($req) => [
            $req->limit->int()->nullable(),
        ]);

        $response = $this->api()->recentlyPlayed(
            limit: $data->limit ?: null,
        );

        return view('spotify.recently-played', [
            'items' => $response->items,
        ]);
    }

    private function api(): SpotifyApiService
    {
        return new SpotifyApiService;
    }
}
