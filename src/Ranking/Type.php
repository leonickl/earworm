<?php

namespace App\Ranking;

use App\Ranking\Time\Month;
use App\Ranking\Time\Time;
use App\Ranking\Time\Year;
use PXP\Ds\Vector;

enum Type: string
{
    case LIFETIME = 'lifetime';
    case YEARLY = 'yearly';
    case MONTHLY = 'monthly';
    case RANGE = 'range';
    case RECENT = 'recent';

    public function times(): ?Vector
    {
        return match ($this) {
            self::YEARLY => Year::all(),
            self::MONTHLY => Month::all(),
            default => null,
        };
    }

    public function formatTime(string $time): ?string
    {
        return match ($this) {
            self::YEARLY => Year::fromString($time)->toString(),
            self::MONTHLY => Month::fromString($time)->toString(),
            default => null,
        };
    }

    public function timeliness(string $time): ?string
    {
        $pattern = match ($this) {
            self::YEARLY => Year::fromString($time)->pattern(),
            self::MONTHLY => Month::fromString($time)->pattern(),
            default => null,
        };

        return "where time like '".$pattern."'";
    }
}
