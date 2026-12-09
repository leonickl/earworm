<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read int $id
 * @property-read string $artist
 * @property-read string $created_at
 * @property-read string $modified_at
 * @property-read ?string $deleted_at
 */
class BlacklistArtist extends Model
{
    protected string $table = 'blacklist_artists';

    public static function findByArtist(string $artist, bool $deleted = false): ?self
    {
        return self::select()
            ->whereIs('artist', $artist)
            ->deleted($deleted)
            ->get()
            ->first();
    }

    public static function add(string $artist): self
    {
        $existing = self::findByArtist($artist, deleted: true);

        if ($existing === null) {
            return self::create(artist: $artist);
        }

        if ($existing->deleted_at !== null) {
            $existing->restore();
        }

        return $existing;
    }

    public static function remove(string $artist): void
    {
        $existing = self::findByArtist($artist);

        if ($existing) {
            $existing->delete();
        }
    }

    public static function exists(string $artist): bool
    {
        return self::findByArtist($artist) !== null;
    }
}