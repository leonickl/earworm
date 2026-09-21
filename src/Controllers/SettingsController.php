<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\SpotifyApi;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings', [
            'spotifyConnected' => (new SpotifyApi)->isAuthenticated(),
        ]);
    }
}