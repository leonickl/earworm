<?php

namespace App\Ranking;

enum Criterion: string
{
    case DURATION = 'duration';
    case COUNT = 'count';
}
