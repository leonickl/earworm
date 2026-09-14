<?php

namespace App\Ranking;

class Artists extends Ranking
{
    #[\Override]
    protected function sql(int $limit): array
    {
        return match ($this->criterion) {
            Criterion::DURATION => ['select artist, sum(duration) as total '.
                'from history '.$this->timeliness().' group by artist collate nocase '.
                'order by total desc limit ?', [$limit]],
            Criterion::COUNT => ['select artist, count(*) as total '.
                'from history '.$this->timeliness().' group by artist collate nocase '.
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
