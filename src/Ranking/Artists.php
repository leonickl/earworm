<?php

namespace App\Ranking;

use PXP\Data\DB;
use PXP\Ds\Vector;

class Artists extends Ranking
{
    #[\Override]
    protected function sql(int $limit): array
    {
        return match ($this->criterion) {
            Criterion::DURATION => ['select artist, sum(duration) as total '.
                'from history group by artist collate nocase '.
                'order by total desc limit ?', [$limit]],
            Criterion::COUNT => ['select artist, count(*) as total '.
                'from history group by artist collate nocase '.
                'order by total desc limit ?', [$limit]],
        };
    }

    #[\Override]
    protected function mapper(object $record): object
    {
        return obj(
            artist: $record->artist,
            total: $this->mutate($record->total),
        );
    }
}