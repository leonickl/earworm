<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\Models\SpotifyCover;
use App\Models\SpotifyExtendedItem;
use App\Services\RepairService;

class CoverController extends Controller
{
    public function cover(string $source, int $play, int $size)
    {
        $item = SpotifyExtendedItem::find($play);

        if ($item === null) {
            throw new ModelNotFoundException("history item '$source.$play'");
        }

        $covers = $item->covers();

        if (count($covers) === 0) {
            (new RepairService)->repair($item->track_id);

            $covers = SpotifyExtendedItem::find($play)->covers();
        }

        header('Content-Type: image/jpeg');

        return file_get_contents($covers[$size] ?? array_first($covers));
    }
}