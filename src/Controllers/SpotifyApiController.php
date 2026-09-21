<?php

namespace App\Controllers;

use App\SpotifyApi;
use PXP\Http\Controllers\Controller;
use PXP\Http\Response\Redirect;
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

    private function api(): SpotifyApi
    {
        return new SpotifyApi;
    }
}
