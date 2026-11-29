<?php

namespace App\Models;

use PXP\Data\Model;
use PXP\Data\DB;
use PXP\Ds\Vector;
use App\Services\SpotifyApiService;
use App\Models\SpotifyExtendedItem;
use App\Models\SpotifyItem;
use App\Models\SpotifyCover;
use Exception;

/**
 * @property-read string title
 * @property-read string artist
 * @property-read string track_id
 * @property-read string album_id
 */
class TrackInfo extends Model
{
    protected $table = 'track_infos';

    public static function findByTitleAndArtist(string $title, string $artist): ?self
    {
        $sql = 'select * from track_infos where title collate nocase = ? and artist collate nocase = ?';

        return self::map(
            DB::init()->select($sql, [$title, $artist])
        )->first();
    }

    public function covers(): array
    {
        if ($this->album_id === null || trim($this->album_id) === '') {
            return [];
        }

        $covers = SpotifyCover::findAllBy('album_id', $this->album_id);

        return array_combine(
            keys: $covers->pluck('size')->toArray(),
            values: $covers->pluck('url')->toArray(),
        );
    }

    /**
     * searches for an updated version of this same track info
     */
    public function reload(): self
    {
        return self::findByTitleAndArtist($this->title, $this->artist);
    }

    public function repair(): self
    {
        if ($this->track_id === null) {
            throw new Exception("can only repair track infos with track_id");
        }

        if (count($this->covers()) > 0) {
            info("'$this->title' by '$this->artist' already has covers");

            return $this;
        }

        $items = [
            ...SpotifyExtendedItem::findAllBy('track_id', $this->track_id),
            ...SpotifyItem::findAllBy('track_id', $this->track_id),
        ];

        if (count($items) === 0) {
            throw new Exception("no items with track id '$this->track_id' found");
        }

        info("'$this->title' by '$this->artist': ");

        $details = (new SpotifyApiService)->trackDetails($this->track_id);

        foreach ($items as $item) {
            if ($item->album_id === null) {
                $item->fill(album_id: $details->album->id)->save();
            }
        }

        info("added album id '{$details->album->id} to ".count($items)." items'");

        foreach ($details->album->images as $cover) {
            $ensured = SpotifyCover::ensure(
                albumId: $details->album->id,
                size: $cover->width,
                url: $cover->url,
            );

            info($ensured
                ? "- cover existed ($cover->width)"
                : "- created cover ($cover->width)");
        }

        return $this->reload();
    }
}