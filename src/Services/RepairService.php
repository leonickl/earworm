<?php

namespace App\Services;

use PXP\Ds\Vector;
use PXP\Data\DB;
use App\Services\SpotifyApiService;
use App\Models\SpotifyExtendedItem;
use App\Models\SpotifyCover;
use Exception;

class RepairService
{
    public function repairAll(): bool
    {
        $count = 0;

        foreach (SpotifyExtendedItem::missingAlbum() as $trackId) {
            $this->repair($trackId);
            $count++;
        }

        info("repaired $count missing albums");

        return $count > 0;
    }

    public function repair(string $trackId): void
    {
        $items = SpotifyExtendedItem::findAllBy('track_id', $trackId);
        
        if ($items->count() === 0) {
            throw new Exception("count === 0: should not happen");
        }

        info("'{$items[0]->title}' by '{$items[0]->artist}': ");

        $details = (new SpotifyApiService)->trackDetails($trackId);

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
    }
}