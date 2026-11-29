<?php

namespace App\Controllers;

use App\Models\TrackInfo;
use Exception;
use PXP\Http\Controllers\Controller;

class CoverController extends Controller
{
    public function cover(string $artist, string $title, int $size)
    {
        $info = TrackInfo::findByTitleAndArtist(title: $title, artist: $artist);

        if ($info === null) {
            throw new Exception("no track info for '$info->title' by '$info->artist'");
        }

        $covers = $info->covers();

        if (count($covers) === 0) {
            $covers = $info->repair()->reload()->covers();
        }

        if (count($covers) === 0) {
            throw new Exception('still no covers after repair');
        }

        $url = $covers[$size] ?? array_first($covers);

        return $this->load($url);
    }

    private function load(string $url)
    {
        $identifier = array_last(explode('/', $url));

        if (! preg_match('/^[a-zA-Z0-9]*$/', $identifier)) {
            throw new Exception("invalid image identifier '$identifier'");
        }

        if (! file_exists(path('storage/covers'))) {
            mkdir(path('storage/covers'), recursive: true);
        }

        $local = path("storage/covers/$identifier.jpg");

        if (! file_exists($local)) {
            file_put_contents($local, file_get_contents($url));
        }

        header('Content-Type: image/jpeg');

        return file_get_contents($local);
    }
}
