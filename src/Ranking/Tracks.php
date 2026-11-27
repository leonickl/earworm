<?php

namespace App\Ranking;

class Tracks extends Ranking
{
    #[\Override]
    protected function sql(int $limit): array
    {
        return match ($this->criterion) {
            Criterion::DURATION => ['select title, artist, sum(duration) as total, source, id as play '.
                'from history '.$this->timeliness().' group by title collate nocase, artist collate nocase '.
                'order by total desc limit ?', [$limit]],
            Criterion::COUNT => ['select title, artist, count(*) as total, source, id as play '.
                'from history '.$this->timeliness().' group by title collate nocase, artist collate nocase '.
                'order by total desc limit ?', [$limit]],
        };
    }

    #[\Override]
    public function mapper(object $record): object
    {
        return obj(
            title: $record->title,
            artist: $record->artist,
            total: $this->mutate($record->total),
            source: $record->source,
            play: $record->play,
        );
    }
}
