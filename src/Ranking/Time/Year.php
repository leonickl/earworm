<?php

namespace App\Ranking\Time;

class Year extends Time
{
    protected const STRFTIME_PATTERN = '%Y';

    public function __construct(private int $year) {}

    #[\Override]
    public function toString(): string
    {
        return "$this->year";
    }
}
