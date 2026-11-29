<?php

namespace App\Controllers;

use App\Models\Item;
use App\Models\TrackInfo;
use PXP\Exceptions\ModelNotFoundException;
use PXP\Http\Controllers\Controller;

class TrackController extends Controller
{
    public function track(string $artist, string $title)
    {
        $track = TrackInfo::findByTitleAndArtist($title, $artist);

        if ($track === null) {
            throw new ModelNotFoundException("history item '$source.$play'");
        }

        $formatSource = fn (string $source) => match ($source) {
            'spotify_extended' => 'Spotify',
            'spotify' => 'Spotify',
            'navidrome' => 'Navidrome',
            'wavio' => 'Wavio',
            default => throw new Exception("unknown source '$source'"),
        };

        $formatDayOfWeek = fn (int $day) => match ($day) {
            1 => 'Mon',
            2 => 'Tue',
            3 => 'Wed',
            4 => 'Thu',
            5 => 'Fri',
            6 => 'Sat',
            7 => 'Sun',
        };

        $formatPlay = fn (Item $play) => $formatDayOfWeek($play->time()->format('N'))
            .', '.$play->time()->format('d. M Y')
            .' at '.$play->time()->format('H:i')
            .' on '.$formatSource($play->source);

        $formatDuration = fn (int $duration) => round($duration / 1000 / 60 / 60, precision: 1).' h';

        $formatCount = fn (int $count) => $count.'×';

        return view('track', [
            'track' => $track,
            'formatPlay' => $formatPlay,
            'formatDuration' => $formatDuration,
            'formatCount' => $formatCount,
        ]);
    }
}
