<?php

namespace App\Import;

use App\Models\WavioItem;
use PXP\Data\DB;
use PXP\Ds\Vector;

class Wavio extends Import
{
    private string $dir;

    public function __construct()
    {
        $this->dir = config('wavio-export-dir');
    }

    #[\Override]
    protected function model(): string
    {
        return WavioItem::class;
    }

    private function files(): Vector
    {
        return v(...scandir($this->dir))
            ->filter(fn ($filename) => str_ends_with($filename, '.json'));
    }

    private function items(): Vector
    {
        return $this->files()
            ->map(function ($filename) {
                $export = json_decode(file_get_contents("$this->dir/$filename"));
                $playHistory = json_decode($export->scoped[0]->values->playHistory);

                return v(...$playHistory->state->history);
            })
            ->flatten();
    }

    #[\Override]
    protected function process(): Vector
    {
        return $this->items()
            ->map(fn ($item) => WavioItem::new(
                time: date("Y-m-d\TH:i:s\Z", $item->playedAt / 1000),
                duration: $item->duration,
                title: $item->title,
                artist: $item->artist,
            ));
    }
}
