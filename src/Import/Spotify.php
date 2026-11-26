<?php

namespace App\Import;

use App\Models\SpotifyItem;
use App\Services\SpotifyApiService;
use PXP\Ds\Vector;

class Spotify extends Import
{
    private string $dir;

    public function __construct() {}

    #[\Override]
    protected function model(): string
    {
        return SpotifyItem::class;
    }

    private function items(): Vector
    {
        $items = (new SpotifyApiService)
            ->recentlyPlayed()
            ->items;

        return v(...$items);
    }

    #[\Override]
    protected function process(): Vector
    {
        return $this->items()
            ->map(fn ($item) => SpotifyItem::new(
                time: $item['played_at'],
                duration: $item['track']['duration_ms'],
                title: $item['track']['name'],
                artist: $item['track']['artists'][0]['name'],
                track_id: $item['track']['id'],
                album_id: $item['track']['album']['id'],
            ));
    }
}
