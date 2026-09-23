<?php

namespace App\Import;

use PXP\Ds\Vector;
use PXP\Lib\Log;

abstract class Import
{
    abstract protected function model(): string;

    abstract protected function process(): Vector;

    public function persistPart(int $batchSize = 1000, int $offset = 0)
    {
        $items = $this->process();
        $stack = [];

        $before = static::model()::count();

        $total = count($items);
        $counter = $batchSize * $offset;

        foreach ($items->skip($offset * $batchSize) as $item) {
            $stack[] = $item;
            $counter++;

            if ($counter % $batchSize === 0 || $counter === $total) {
                static::model()::insertOrIgnoreMany(...$stack);
                $stack = [];

                $after = static::model()::count();
                $diff = $after - $before;
                $before = $after;

                yield obj(diff: $diff, counter: $counter, total: $total);
            }
        }
    }

    public function persistAll(int $batchSize = 1000)
    {
        foreach ($this->persistPart($batchSize) as $info) {
            $message = "inserted $info->diff ($info->counter/$info->total)";
            $class = static::class;

            echo $message, "\n";
            Log::log("$message in $class");
        }
    }
}
