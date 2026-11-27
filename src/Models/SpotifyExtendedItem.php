<?php

namespace App\Models;

use PXP\Data\Model;
use PXP\Ds\Vector;
use PXP\Data\DB;
use App\Services\RepairService;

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

    public static function missingAlbum(): Vector
    {
        return DB::init()
            ->select(<<<'SQL'
                select track_id
                    from history_spotify_extended
                where track_id is not null
                    and album_id is null
                group by track_id
                limit 50;
                SQL)
            ->pluck('track_id');
    }

    public static function findByTitleAndArtist(string $title, string $artist): ?self
    {
        $items = DB::init()
            ->select('select * from history_spotify_extended '
                .'where title collate nocase = ? and artist collate nocase = ?',
                [$title, $artist]);

        return self::map($items)->first();
    }

    public function covers(): array
    {
        $covers = SpotifyCover::allForItem($this);

        return array_combine(
            keys: $covers->pluck('size')->toArray(),
            values: $covers->pluck('url')->toArray(),
        );
    }
}
