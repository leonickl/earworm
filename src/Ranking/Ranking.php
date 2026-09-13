<?php

namespace App\Ranking;

use PXP\Data\DB;
use PXP\Ds\Vector;

abstract class Ranking
{
    public function __construct(protected Criterion $criterion) {}

    protected abstract function sql(int $limit): array;

    protected abstract function mapper(object $record): object;

    protected function mutate(int $total): string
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
            ->map($this->mapper(...));
    }
}