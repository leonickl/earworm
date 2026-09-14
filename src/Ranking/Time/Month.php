<?php

namespace App\Ranking\Time;

class Month extends Time
{
    protected const STRFTIME_PATTERN = '%Y-%m';

    public function __construct(private int $year, private int $month = 1) {}

    #[\Override]
    public function toString(): string
    {
        $year = $this->year;
        $month = $this->month < 10 ? "0$this->month" : $this->month;

        return "$year-$month";
    }
}
