<?php

namespace App\Ranking;

use PXP\Data\DB;
use PXP\Ds\Vector;

class Tracks
{
    public function __construct(private Criterion $criterion) {}

    private function sql(int $limit): array
    {
        return match ($this->criterion) {
            Criterion::DURATION => ['select title, artist, sum(duration) as total '.
                'from history group by title, artist '.
                'order by total desc limit ?', [$limit]],
            Criterion::COUNT => ['select title, artist, count(*) as total '.
                'from history group by title, artist '.
                'order by total desc limit ?', [$limit]],
        };
    }

    private function mutate(int $total): string
    {
        return match ($this->criterion) {
            Criterion::DURATION => round($total / 1000 / 60 / 60, precision: 1)." h",
            Criterion::COUNT => $total."×",
        };
    }

    public function list(?int $limit = null): Vector
    {
        return DB::init()
            ->select(...$this->sql($limit ?? 100))
            ->map(fn ($track) => obj(
                title: $track->title,
                artist: $track->artist,
                total: $this->mutate($track->total),
            ));
    }
}