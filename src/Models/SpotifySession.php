<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read string $access_token
 * @property-read string $refresh_token
 * @property-read string $expires_at
 */
class SpotifySession extends Model
{
    protected string $table = 'spotify_sessions';

    public static function current(): ?static
    {
        return static::all()->first();
    }

    public static function upsert(mixed ...$props): static
    {
        $session = static::current();

        if ($session) {
            return $session->fill(...$props)->save();
        }

        return static::create(...$props);
    }
}
