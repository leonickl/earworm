<?php

namespace App\Import;

use PXP\Ds\Vector;
use App\Models\NavidromeItem;
use PXP\Data\DB;

abstract class Import
{
    protected abstract function model(): string;

    protected abstract function process(): Vector;

    public function persistPart(int $batchSize = 1000)
    {
        $items = $this->process();
        $stack = [];

        $total = count($items);
        $counter = 0;

        foreach ($items as $item) {
            $stack[] = $item;
            $counter++;

            if ($counter % $batchSize === 0 || $counter === $total) {
                static::model()::insertOrIgnoreMany(...$stack);
                $stack = [];

                yield "inserted $counter/$total\n";
                continue;
            }
        }
    }

    public function persistAll(int $batchSize = 1000)
    {
        foreach ($this->persistPart($batchSize) as $message) {
            echo $message;
        }
    }
}