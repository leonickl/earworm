<?php

namespace App\Controllers;

use App\Import\Navidrome;
use App\Import\Spotify;
use App\Import\SpotifyExtended;
use App\Import\Wavio;
use Exception;
use PXP\Http\Controllers\Controller;

class ImportController extends Controller
{
    private function import(string $class)
    {
        $data = request()->validate(fn ($req) => [
            $req->offset->int()->default(0),
        ]);

        header('Content-Type: application/json');

        try {
            foreach ((new $class)->persistPart(offset: $data->offset) as $info) {
                return $info;
            }
        } catch (Exception $e) {
            http_response_code(500);

            return ['error' => $e->getMessage()];
        }
    }

    public function spotifyExtended()
    {
        return $this->import(SpotifyExtended::class);
    }

    public function spotify()
    {
        return $this->import(Spotify::class);
    }

    public function navidrome()
    {
        return $this->import(Navidrome::class);
    }

    public function wavio()
    {
        return $this->import(Wavio::class);
    }
}
