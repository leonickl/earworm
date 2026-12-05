<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_isrcs', [
        'track_id' => 'text not null',
        'isrc' => 'text not null',
    ]);
});