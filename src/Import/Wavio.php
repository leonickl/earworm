<?php

namespace App\Import;

use App\Models\WavioItem;
use PXP\Data\DB;
use PXP\Ds\Vector;
use Carbon\Carbon;

class Wavio extends Import
{
    private string $dir;
    private DB $navidromeDB;

    public function __construct()
    {
        $this->dir = config('wavio-export-dir');
        $this->navidromeDB = DB::init(config('navidrome-database-file'));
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
        $playHistory = $this->files()
            ->map(function ($filename) {
                $export = json_decode(file_get_contents("$this->dir/$filename"));
                $playHistory = json_decode($export->scoped[0]->values->playHistory);

                return v(...$playHistory->state->history)
                    ->map(function ($item) {
                        return obj(
                            time: date("Y-m-d\TH:i:s\Z", $item->playedAt / 1000),
                            title: $item->title,
                            artist: $item->artist,
                            duration: $item->duration * 1000,
                        );
                    });

                return v(...$playHistory->state->history);
            })
            ->flatten();

        $activity = $this->files()
            ->map(function ($filename) {
                $export = json_decode(file_get_contents("$this->dir/$filename"));
                $activity = json_decode($export->scoped[0]->values->activity);

                return v(...$activity->state->activity)
                    ->map(function ($item) {
                        $info = $this->navidromeDB->select(
                            'select duration from media_file where title = ? and artist = ?',
                            [$item->title, $item->artist],
                        );

                        if (count($info) === null) {
                            throw new RuntimeException("Song '$item->title' by '$item->artist' not found in database");
                        }

                        return obj(
                            time: date("Y-m-d\TH:i:s\Z", $item->playedAt / 1000),
                            title: $item->title,
                            artist: $item->artist,
                            duration: (int)($info[0]->duration * 1000),
                        );
                    });
            })
            ->flatten()
            ->filter(function ($item) use ($playHistory) {
                // use only those from activity where entry
                // is not in playHistory, which is more
                // accurate and contains the duration
                // (entries may differ by a few seconds)

                return $playHistory
                    ->filter(function ($playItem) use ($item) {
                        // check if it is the same song
                        if ($playItem->title !== $item->title || $playItem->artist !== $item->artist) {
                            return false;
                        }

                        // check if it is the same listening
                        // of that song (within same 90s)

                        $diffInSeconds = Carbon::parse($item->time)
                            ->diffInSeconds(Carbon::parse($playItem->time));

                        return abs($diffInSeconds) <= 90;
                    })->count() === 0;
            });

        echo v(...$playHistory, ...$activity)
            ->map(function ($item) {
                $item->title = substr($item->title, 0, 50);

                return $item;
            })
            ->sort(fn ($one, $other) => $one->time <=> $other->time)
            ->table();

        exit;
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
