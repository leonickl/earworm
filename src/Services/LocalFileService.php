<?php

namespace App\Services;

use PXP\Data\DB;
use PXP\Lib\Log;

class LocalFileService
{
    public function exists(string $title, string $artist): ?string
    {
        $found = DB::init(config('navidrome-database-file'))
            ->select(
                'select path, title, artist from media_file '
                    .'where title collate nocase = ? and artist collate nocase = ?',
                [$title, $artist],
            );

        if ($found->count() === 0) {
            return null;
        }

        if ($found->count() > 1) {
            Log::log("multiple results for '$dir/$title - $artist.*'");
        }

        return $found->first()->path;
    }
}
