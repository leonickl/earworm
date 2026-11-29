<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read int $id
 * @property-read string $isrc
 * @property-read string $url
 */
class DeezerPreview extends Model
{
    protected $table = 'deezer_previews';

    public static function ensure(string $isrc, string $url): bool
    {
        $record = self::findByOrNull('isrc', $isrc);

        if ($record !== null) {
            return true;
        }

        self::create(
            isrc: $isrc,
            url: $url,
        );

        return false;
    }
}