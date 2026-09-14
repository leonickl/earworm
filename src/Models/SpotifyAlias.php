<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read string $spotify_title
 * @property-read string $spotify_artist
 * @property-read string $local_title
 * @property-read string $local_artist
 */
class Alias extends Model
{
    protected $table = 'spotify_aliases';
}
