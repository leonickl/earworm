<?php

namespace App\Controllers;

use App\Models\TrackInfo;
use Exception;
use App\Services\CoverService;
use PXP\Http\Controllers\Controller;

class CoverController extends Controller
{
    public function cover(string $artist, string $title, int $size)
    {
        $info = TrackInfo::findByTitleAndArtist(title: $title, artist: $artist);

        if ($info === null) {
            throw new Exception("no track info for '$title' by '$artist'");
        }

        header('Content-Type: image/jpeg');

        return (new CoverService)->cover($info, $size);
    }
}
