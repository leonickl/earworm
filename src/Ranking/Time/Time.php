<?php

namespace App\Ranking\Time;

use PXP\Data\DB;
use PXP\Ds\Vector;
use ReflectionClass;

abstract class Time
{
    public static function fromString(string $time): static
    {
        $parts = array_slice(explode('-', $time), 0, static::countConstructorParameters());

        foreach ($parts as &$part) {
            if (! is_numeric($part)) {
                throw new Exception('time is expected to consist of integers');
            }

            $part = (int) $part;
        }

        return new static(...$parts);
    }

    private static function countConstructorParameters(): int
    {
        return count(
            new ReflectionClass(static::class)
                ->getConstructor()
                ->getParameters(),
        );
    }

    public static function all(): Vector
    {
        return DB::init()
            ->select("select distinct strftime('".static::STRFTIME_PATTERN."', time) as time from history")
            ->map(fn ($record) => $record->time);
    }

    abstract public function toString(): string;

    public function pattern(): string
    {
        return $this->toString().'-%';
    }
}
