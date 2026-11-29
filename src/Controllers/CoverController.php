<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\Models\SpotifyCover;
use App\Models\SpotifyExtendedItem;
use App\Models\Item;
use App\Models\TrackInfo;
use Exception;

class CoverController extends Controller
{
    public function cover(string $source, int $play, int $size)
    {
        $item = Item::select()
            ->whereIs('source', $source)
            ->whereIs('id', $play)
            ->get()
            ->first();

        if ($item === null) {
            throw new Exception("history item '$source.$play'");
        }

        $info = TrackInfo::findByTitleAndArtist(
            title: $item->title,
            artist: $item->artist,
        );

        if ($info === null) {
            throw new Exception("no track info for '$item->title' by '$item->artist'");
        }

        $covers = $info->covers();

        if (count($covers) === 0) {
            $covers = $info->repair()->reload()->covers();
        }

        if (count($covers) === 0) {
            throw new Exception("still no covers after repair");
        }

        header('Content-Type: image/jpeg');

        return file_get_contents($covers[$size] ?? array_first($covers));
    }
}