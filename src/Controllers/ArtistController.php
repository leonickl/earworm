<?php

namespace App\Controllers;

use App\Models\BlacklistArtist;
use PXP\Http\Controllers\Controller;
use PXP\Http\Response\View;

class ArtistController extends Controller
{
    public function show(string $artist): View
    {
        return view('artist', [
            'artist' => $artist,
            'blacklist' => BlacklistArtist::exists($artist),
        ]);
    }
}