<?php

namespace App\Models;

use PXP\Ds\Vector;
use PXP\Data\Model;

/**
 * @property-read string $time
 * @property-read int $duration
 * @property-read string $title
 * @property-read string $artist
 * @property-read bool $skipped
 */
class SpotifyExtendedItem extends Model
{
    protected string $table = 'history_spotify_extended';
}
