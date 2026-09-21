<?php

namespace App\Controllers;

use App\SpotifyApi;
use PXP\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings', [
            'spotify_connected' => (new SpotifyApi)->isAuthenticated(),
            'session_id' => session_id(),
        ]);
    }
}
