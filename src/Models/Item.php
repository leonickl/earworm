<?php

namespace App\Models;

use DateTime;
use PXP\Data\Model;

/**
 * @property-read string $source
 * @property-read int $id
 * @property-read string $time
 * @property-read int $duration
 * @property-read string $title
 * @property-read string $artist
 * @property-read string $track_id
 * @property-read string $album_id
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
