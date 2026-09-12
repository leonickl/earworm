<?php

namespace App\Ranking;

use PXP\Data\DB;
use PXP\Ds\Vector;

class Artists
{
    public function __construct(private Criterion $criterion) {}

    private function sql(): string
    {
        return match($this->criterion) {
            Criterion::DURATION => 'select artist, sum(duration) as total '.
                'from history_spotify_extended group by artist order by total desc',
            Criterion::COUNT => 'select artist, count(*) as total '.
                'from history_spotify_extended group by artist order by total desc',
        };
    }

    public function list(): Vector
    {
        return DB::init()->select($this->sql());
    }
}