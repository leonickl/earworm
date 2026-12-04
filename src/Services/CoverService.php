<?php

namespace App\Services;

use PXP\Data\DB;
use PXP\Lib\Log;
use PXP\Ds\Vector;
use App\Models\TrackInfo;
use Exception;
use App\Models\LocalCover;
use App\Models\SpotifyCover;

class CoverService
{
    public function cover(TrackInfo $track, int $size)
    {
        $covers = $this->covers($track);
        $sized = $covers->filter(fn ($cover) => $cover->size === $size);

        return $this->storeAndGet(
            $sized->first() ?? $covers->first(),
        );
    }

    private function covers(TrackInfo $track): Vector
    {
        $sources = [
            fn () => $track->spotifyCovers(),
            fn () => $track->localCovers(),
            fn () => $track->repair()->reload()->spotifyCovers(),
            fn () => $track->repairLocal()->reload()->spotifyCovers(),
        ];

        foreach ($sources as $source) {
            try {
                $covers = $source();
            } catch (Exception $e) {
                continue;
            }

            if ($covers->count() > 0) {
                return $covers;
            }
        }

        throw new Exception('still no covers after repair');
    }

    private function storeAndGet(SpotifyCover|LocalCover $cover)
    {
        return match (true) {
            $cover instanceof SpotifyCover => $this->storeAndGetFromSpotify($cover),
            $cover instanceof LocalCover => $this->storeAndGetFromLocal($cover),
        };
    }

    private function storeAndGetFromSpotify(SpotifyCover $cover)
    {
        $identifier = array_last(explode('/', $cover->url));

        if (! preg_match('/^[a-zA-Z0-9]*$/', $identifier)) {
            throw new Exception("invalid image identifier '$identifier'");
        }

        if (! file_exists(path('storage/covers'))) {
            mkdir(path('storage/covers'), recursive: true);
        }

        $local = path("storage/covers/$identifier.jpg");

        if (! file_exists($local)) {
            file_put_contents($local, file_get_contents($cover->url));
        }

        return file_get_contents($local);
    }

    private function storeAndGetFromLocal(LocalCover $cover)
    {
        return file_get_contents(path("storage/covers/{$cover->uuid}.jpg"));
    }
}
