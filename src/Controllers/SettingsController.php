<?php

namespace App\Controllers;

use App\Services\SpotifyApiService;
use PXP\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings', [
            'spotify_connected' => (new SpotifyApiService)->isAuthenticated(),
            'spotify_connected' => (new SpotifyApiService)->isAuthenticated(),
        ]);
    }
}
