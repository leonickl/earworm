<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->addColumns('history_spotify', [
        'track_id' => 'string nullable',
        'album_id' => 'string nullable',
    ]);

    $db->addColumns('history_spotify_extended', [
        'track_id' => 'string nullable',
        'album_id' => 'string nullable',
    ]);
});
