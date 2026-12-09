<?php

namespace App\Controllers;

use App\Models\BlacklistArtist;
use PXP\Http\Controllers\Controller;
use PXP\Http\Response\Redirect;
use PXP\Http\Response\Response;

class BlacklistController extends Controller
{
    public function index(): Response
    {
        return view('blacklist', [
            'blacklist' => BlacklistArtist::all(),
        ]);
    }

    public function add(string $artist): Redirect
    {
        BlacklistArtist::add($artist);

        return redirect('blacklist');
    }

    public function remove(string $artist): Redirect
    {
        BlacklistArtist::remove($artist);

        return redirect('blacklist');
    }
}