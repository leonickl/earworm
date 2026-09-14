<?php

namespace App\Ranking;

use PXP\Data\DB;
use PXP\Ds\Vector;

abstract class Ranking
{
    public function __construct(
        protected Type $type,
        protected Criterion $criterion,
        protected ?string $time,
    ) {}

    abstract protected function sql(int $limit): array;

    abstract protected function mapper(object $record): object;

    protected function timeliness(): string
    {
        $timeUnit = $this->type->timeUnit();

        if ($this->time === null || $timeUnit === null) {
            return '';
        }

        $pattern = $timeUnit::fromString($this->time)->pattern();

        return "where time like '".$pattern."'";
    }

    protected function mutate(int $total): string
    {
        return match ($this->criterion) {
            Criterion::DURATION => round($total / 1000 / 60 / 60, precision: 1).' h',
            Criterion::COUNT => $total.'×',
        };
    }

    public function list(?int $limit = null): Vector
    {
        return DB::init()
            ->select(...$this->sql($limit ?? 100))
            ->map($this->mapper(...));
    }
}
