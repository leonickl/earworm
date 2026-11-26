<?php

namespace App\Import;

use App\Models\SpotifyExtendedItem;
use PXP\Ds\Vector;

class SpotifyExtended extends Import
{
    private string $dir;

    public function __construct()
    {
        $this->dir = config('spotify-history-directory');
    }

    #[\Override]
    protected function model(): string
    {
        return SpotifyExtendedItem::class;
    }

    private function files(): Vector
    {
        return v(...scandir($this->dir))
            ->filter(fn ($filename) => str_ends_with($filename, '.json'));
    }

    private function items(): Vector
    {
        return $this->files()
            ->map(fn ($filename) => v(...json_decode(file_get_contents("$this->dir/$filename"))))
            ->flatten();
    }

    #[\Override]
    protected function process(): Vector
    {
        return $this->items()
            ->filter(fn ($item) => $item->master_metadata_track_name !== null)
            ->map(fn ($item) => SpotifyExtendedItem::new(
                time: $item->ts,
                duration: $item->ms_played,
                title: $item->master_metadata_track_name,
                artist: $item->master_metadata_album_artist_name,
                track_id: array_last(explode(':', $item->spotify_track_uri)),
                skipped: $item->skipped,
            ));
    }
}
