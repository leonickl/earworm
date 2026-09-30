<?php

namespace App\Ranking;

class TracksOnRepeat extends Ranking
{
    #[\Override]
    protected function sql(int $limit): array
    {
        $order_by = match ($this->criterion) {
            Criterion::DURATION => 'total_duration',
            Criterion::COUNT => 'total_count',
        };

        $sql = <<<SQL
            with monthly_tops as (
                select
                    title,
                    artist,
                    strftime('%Y-%m', time) as month,
                    sum(duration) as total_duration,
                    count(*) as total_count,
                    source,
                    id as play
                from history
                group by title collate nocase, artist collate nocase, month
            ),
            ranked as (
                select *, rank() over (partition by month order by $order_by desc) as rn
                from monthly_tops
            ),
            top_k as (
                select month, title, artist, rn, source, play
                from ranked
                where rn <= 5
            )

            select top_k.title, top_k.artist, totals.total_duration, totals.total_count, count(*) as repeatcount, source, play
            from top_k
            left join (
                    select title, artist, sum(duration) as total_duration, count(*) as total_count
                    from history group by title collate nocase, artist collate nocase
                ) as totals
                on top_k.title collate nocase = totals.title and top_k.artist collate nocase = totals.artist
            group by top_k.title collate nocase, top_k.artist collate nocase
            order by repeatcount desc
            limit ?
        SQL;

        return [$sql, [$limit]];
    }

    #[\Override]
    protected function mapper(object $record): object
    {
        return obj(
            title: $record->title,
            artist: $record->artist,
            total_duration: round($record->total_duration / 1000 / 60 / 60, precision: 1).' h',
            total_count: $record->total_count.'×',
            repeatcount: $record->repeatcount,
            source: $record->source,
            play: $record->play,
        );
    }
}
