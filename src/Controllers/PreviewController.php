<?php

namespace App\Controllers;

use App\Models\TrackInfo;
use Exception;
use PXP\Http\Controllers\Controller;

class PreviewController extends Controller
{
    public function preview(string $artist, string $title)
    {
        $info = TrackInfo::findByTitleAndArtist(title: $title, artist: $artist);

        if ($info === null) {
            throw new Exception("no track info for '$info->title' by '$info->artist'");
        }

        $isrc = $info->isrc();

        if ($isrc === null) {
            $isrc = $info->repair()->reload()->isrc();
        }

        if ($isrc === null) {
            throw new Exception('still no isrc after repair');
        }

        $preview = $info->preview();

        if ($preview === null) {
            $preview = $info->repairPreview()->reload()->preview();
        }

        if ($preview === null) {
            throw new Exception('still no preview after repair');
        }

        return $this->load($preview->url, $isrc->isrc);
    }

    private function load(string $url, string $isrc)
    {
        if (! preg_match('/^[a-zA-Z0-9]*$/', $isrc)) {
            throw new Exception("invalid isrc");
        }

        if (! file_exists(path('storage/previews'))) {
            mkdir(path('storage/previews'), recursive: true);
        }

        $local = path("storage/previews/$isrc.mp3");

        if (! file_exists($local)) {
            file_put_contents($local, file_get_contents($url));
        }

        header('Content-Type: audio/mpeg');

        return file_get_contents($local);
    }
}
