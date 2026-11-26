<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_aliases', [
        'spotify_title' => 'string not null',
        'spotify_artist' => 'string not null',
        'local_title' => 'string not null',
        'local_artist' => 'string not null',
    ]);
});
