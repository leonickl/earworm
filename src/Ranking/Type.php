<?php

namespace App\Ranking;

use App\Ranking\Time\Month;
use App\Ranking\Time\Time;
use App\Ranking\Time\Year;

enum Type: string
{
    case LIFETIME = 'lifetime';
    case YEARLY = 'yearly';
    case MONTHLY = 'monthly';
    case RANGE = 'range';
    case RECENT = 'recent';

    /**
     * @return null|class-string<Time>
     */
    public function timeUnit(): ?string
    {
        return match ($this) {
            self::YEARLY => Year::class,
            self::MONTHLY => Month::class,
            default => null,
        };
    }
}
