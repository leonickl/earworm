<?php

namespace App;

use PXP\Lib\Log;

class LocalFiles
{
    public function exists(string $title, string $artist): ?string
    {
        $dir = config('local-music-directory');
        $filename = preg_quote("$title - $artist.", '/');

        $found = preg_grep("/$filename*/i", glob("$dir/*.*"));

        if ($found === false) {
            Log::log("invalid filename or so for '$title - $artist'");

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
