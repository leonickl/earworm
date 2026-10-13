<?php

namespace App\Models;

use PXP\Data\Model;
use DateTime;

/**
 * @property-read string $source
 * @property-read int $id
 * @property-read string $time
 * @property-read int $duration
 * @property-read string $title
 * @property-read string $artist
 */
class Item extends Model
{
    protected string $table = 'history';

    public function time(): DateTime
    {
        return new DateTime($this->time)
            ->setTimezone(config('timezone'));
    }
}
