<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\Models\SpotifyCover;
use App\Models\SpotifyExtendedItem;
use App\Models\Item;
use App\Services\RepairService;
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

        $spotifyItem = SpotifyExtendedItem::findByTitleAndArtist(
            title: $item->title,
            artist: $item->artist,
        );

        if ($spotifyItem === null) {
            throw new Exception("no spostify extended history item for '$item->title' by '$item->artist'");
        }

        $covers = $spotifyItem->covers();

        if (count($covers) === 0) {
            if ($spotifyItem->track_id === null) {
                throw new Exception("'$spotifyItem->title' by '$spotifyItem->artist' has neither cover, nor track id");
            }

            (new RepairService)->repair($spotifyItem->track_id);

            $covers = SpotifyExtendedItem::find($play)->covers();
        }

        header('Content-Type: image/jpeg');

        return file_get_contents($covers[$size] ?? array_first($covers));
    }
}