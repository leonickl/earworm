<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_isrcs', [
        'track_id' => 'string not null',
        'isrc' => 'string not null',
    ]);
});