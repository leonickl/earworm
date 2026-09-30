<?php

namespace App;

use App\Models\Item;
use PXP\Data\DB;
use PXP\Data\Query\Select;

readonly class Track
{
    private function __construct(public string $title, public string $artist) {}

    public static function findByPlay(string $source, int $play): ?self
    {
        $track = Item::select('title', 'artist')
            ->where('source', '=', $source)
            ->where('id', '=', $play)
            ->get()
            ->first();

        return new self($track->title, $track->artist);
    }

    public static function fromTitleAndArtist(string $title, string $artist)
    {
        return new self($title, $artist);
    }

    private function plays(): Select
    {
        return Item::select()
            ->where('title', '=', $this->title)
            ->where('artist', '=', $this->artist);
    }

    public function firstPlay(): Item
    {
        return $this->plays()
            ->order('time')
            ->limit(1)
            ->get()
            ->first();
    }

    public function latestPlay(): Item
    {
        return $this->plays()
            ->order('time', desc: true)
            ->limit(1)
            ->get()
            ->first();
    }

    public function duration(): int
    {
        return DB::init()
            ->select('select sum(duration) as duration from history where title = ? and artist = ?', [$this->title, $this->artist])
            ->first()
            ->duration;
    }

    public function count(): int
    {
        return DB::init()
            ->select('select count(*) as count from history where title = ? and artist = ?', [$this->title, $this->artist])
            ->first()
            ->count;
    }
}
