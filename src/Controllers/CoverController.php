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

        header('Content-Type: image/jpeg');

        return file_get_contents($covers[$size] ?? array_first($covers));
    }
}
