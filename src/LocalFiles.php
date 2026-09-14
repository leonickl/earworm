<?php

namespace App;

use PXP\Lib\Log;

class LocalFiles
{
    public function exists(string $title, string $artist): ?string
    {
        $dir = config('local-music-directory');

        $found = preg_grep("/$title - $artist.*/i", glob("$dir/*.*"));

        if ($found === false) {
            Log::log('invalid filename or so for '.json_encode(obj(title: $title, artist: $artist)));

            return null;
        }

        if (count($found) === 0) {
            return null;
        }

        if (count($found) > 1) {
            Log::log("multiple results for '$dir/$title - $artist.*'");
        }

        return str_replace("$dir/", '', array_first($found));
    }
}
