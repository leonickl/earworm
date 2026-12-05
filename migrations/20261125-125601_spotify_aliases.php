<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_aliases', [
        'spotify_title' => 'text not null',
        'spotify_artist' => 'text not null',
        'local_title' => 'text not null',
        'local_artist' => 'text not null',
    ]);
});
