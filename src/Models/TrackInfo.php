<?php

namespace App\Models;

use App\Services\SpotifyApiService;
use App\Services\DeezerApiService;
use App\Services\LocalFileService;
use Exception;
use PXP\Data\DB;
use PXP\Data\Model;
use App\Models\Item;
use PXP\Data\Query\Select;
use PXP\Ds\Vector;
use getID3;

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

    private function plays(): Select
    {
        return Item::select()
            ->where('title', '=', $this->title)
            ->where('artist', '=', $this->artist);
    }

    public function firstPlay(): Item
    {
        return $this->plays()
            ->order('time')
            ->limit(1)
            ->get()
            ->first();
    }

    public function latestPlay(): Item
    {
        return $this->plays()
            ->order('time', desc: true)
            ->limit(1)
            ->get()
            ->first();
    }

    public function duration(): int
    {
        return DB::init()
            ->select('select sum(duration) as duration from history where title = ? and artist = ?', [$this->title, $this->artist])
            ->first()
            ->duration;
    }

    public function itemCount(): int
    {
        return DB::init()
            ->select('select count(*) as count from history where title = ? and artist = ?', [$this->title, $this->artist])
            ->first()
            ->count;
    }

    public function spotifyCovers(): Vector
    {
        if ($this->album_id === null || trim($this->album_id) === '') {
            return v();
        }

        return SpotifyCover::findAllBy('album_id', $this->album_id);
    }

    public function localCovers(): Vector
    {
        $file = (new LocalFileService)->exists($this->title, $this->artist);

        return LocalCover::findAllBy('file', $file);
    }

    public function isrc(): ?SpotifyIsrc
    {
        if ($this->track_id === null) {
            throw new Exception('isrc only available for track with track_id');
        }

        return SpotifyIsrc::findByOrNull('track_id', $this->track_id);
    }

    public function preview(): ?DeezerPreview
    {
        $isrc = $this->isrc()?->isrc;

        if ($isrc === null) {
            throw new Exception('preview only available for track with isrc');
        }

        return DeezerPreview::findByOrNull('isrc', $isrc);
    }

    /**
     * searches for an updated version of this same track info
     */
    public function reload(): self
    {
        return self::findByTitleAndArtist($this->title, $this->artist);
    }

    public function repairLocal(): self
    {
        $service = new LocalFileService;

        $file = $service->exists($this->title, $this->artist);

        if ($file === null) {
            throw new Exception('can only repair track infos with existing local file');
        }

        $covers = LocalCover::findAllBy('file', $file);

        if ($covers->count() > 0) {
            info("'$this->title' by '$this->artist' already has local covers");

            return $this;
        }

        $directory = config('local-music-directory');

        $info = (new getID3)->analyze("$directory/$file");

        $images = v(...$info['comments']['picture'])
            ->map(fn ($image) => $image['data']);

        foreach ($images as $image) {
            $uuid = uuid();
            $imagefile = path("storage/covers/$uuid.jpg");

            if (file_exists($imagefile)) {
                throw new Exception("uuid collision for $uuid");
            }

            file_put_contents($imagefile, $image);

            LocalCover::create(file: $file, uuid: $uuid);
        }

        return $this;
    }

    public function repair(): self
    {
        if ($this->track_id === null) {
            throw new Exception('can only repair track infos with track_id');
        }

        $items = [
            ...SpotifyExtendedItem::findAllBy('track_id', $this->track_id),
            ...SpotifyItem::findAllBy('track_id', $this->track_id),
        ];

        if (count($items) === 0) {
            throw new Exception("no items with track id '$this->track_id' found");
        }

        $details = (new SpotifyApiService)->trackDetails($this->track_id);

        $this->repairAlbumId($items, $details);
        $this->repairCovers($details);
        $this->repairIsrc($details);

        return $this->reload();
    }

    private function repairAlbumId(array $items, object $details): void
    {
        foreach ($items as $item) {
            if ($item->album_id === null) {
                $item->fill(album_id: $details->album->id)->save();
            }
        }

        info("added album id '{$details->album->id} to ".count($items)." items'");
    }

    private function repairCovers(object $details): void
    {
        if (count($this->spotifyCovers()) > 0) {
            info("'$this->title' by '$this->artist' already has spotify covers");

            return;
        }

        foreach ($details->album->images as $cover) {
            $ensured = SpotifyCover::ensure(
                albumId: $details->album->id,
                size: $cover->width,
                url: $cover->url,
            );

            info($ensured
                ? "'$this->title' by '$this->artist' - cover existed ($cover->width)"
                : "'$this->title' by '$this->artist' - created cover ($cover->width)");
        }
    }

    private function repairIsrc(object $details)
    {
        if ($this->isrc() !== null) {
            info("'$this->title' by '$this->artist' already has an isrc");

            return;
        }

        SpotifyIsrc::ensure(
            trackId: $this->track_id,
            isrc: $details->external_ids?->isrc,
        );
    }

    public function repairPreview(): self
    {
        if ($this->preview() !== null) {
            info("'$this->title' by '$this->artist' already has a preview");

            return $this;
        }

        $isrc = $this->isrc()?->isrc;

        if ($isrc === null) {
            throw new Exception("needs an isrc to fetch preview");
        }

        $url = (new DeezerApiService)->preview($isrc, $this->artist, $this->title);

        DeezerPreview::ensure(
            isrc: $isrc,
            url: $url,
        );

        return $this;
    }
}
