<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read string $time
 * @property-read int $duration
 * @property-read string $title
 * @property-read string $artist
 * @property-read ?string $track_id
 * @property-read ?string $album_id
 * @property-read bool $skipped
 */
class SpotifyExtendedItem extends Model
{
    protected string $table = 'history_spotify_extended';
}
