<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use PXP\Exceptions\ModelNotFoundException;
use App\Track;
use App\Models\Item;

class TrackController extends Controller
{
    public function track(string $source, int $play)
    {
        $track = Track::findByPlay($source, $play);

        if ($track === null) {
            throw new ModelNotFoundException("history item '$source.$play'");
        }

        $formatSource = fn (string $source) => match ($source) {
            'spotify_extended' => 'Spotify',
            'spotify' => 'Spotify',
            'navidrome' => 'Navidrome',
            default => "?? $source ??",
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

        $formatPlay = fn (Item $play) => $formatDayOfWeek(date('N', strtotime($play->time))).', '.date('d. M Y', strtotime($play->time))
            .' at '.date('H:i', strtotime($play->time))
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