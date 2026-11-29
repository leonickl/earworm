<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read int $id
 * @property-read string $track_id
 * @property-read string $isrc
 */
class SpotifyIsrc extends Model
{
    protected $table = 'spotify_isrcs';

    public static function ensure(string $trackId, string $isrc): bool
    {
        $record = self::findByOrNull('track_id', $trackId);

        if ($record !== null) {
            return true;
        }

        self::create(
            track_id: $trackId,
            isrc: $isrc,
        );

        return false;
    }
}