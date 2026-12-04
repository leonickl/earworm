<?php

namespace App\Services;

use PXP\Data\DB;
use PXP\Lib\Log;
use getID3;
use App\Models\LocalCover;
use PXP\Ds\Vector;

class LocalFileService
{
    private function db(): DB
    {
        return DB::init(config('navidrome-database-file'));
    }

    public function exists(string $title, string $artist): ?string
    {
        $found = $this->db()
            ->select(
                'select path, title, artist from media_file '
                    .'where title collate nocase = ? and artist collate nocase = ?',
                [$title, $artist],
            );

        if ($found->count() === 0) {
            return null;
        }

        if ($found->count() > 1) {
            Log::log("multiple results for '$title - $artist.*'");
        }

        return $found->first()->path;
    }
}
