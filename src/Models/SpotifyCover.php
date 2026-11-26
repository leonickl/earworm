<?php

namespace App\Models;

use PXP\Data\Model;
use PXP\Ds\Vector;

/**
 * @property-read int $id
 * @property-read string $album_id
 * @property-read int $size
 * @property-read string $url
 */
class SpotifyCover extends Model
{
    protected $table = 'spotify_covers';

    public static function ensure(string $albumId, int $size, string $url): bool
    {
        $record = self::select()
            ->whereIs('album_id', $albumId)
            ->whereIs('size', $size)
            ->whereIs('url', $url)
            ->get()
            ->first();

        if ($record !== null) {
            return true;
        }

        self::create(
            album_id: $albumId,
            size: $size,
            url: $url,
        );

        return false;
    }

    public static function allForItem(SpotifyExtendedItem $item): Vector
    {
        if ($item->album_id === null || trim($item->album_id) === '') {
            return v();
        }

        return self::findAllBy('album_id', $item->album_id);
    }
}