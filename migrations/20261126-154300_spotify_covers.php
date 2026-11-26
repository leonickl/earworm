<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_covers', [
        'album_id' => 'string',
        'size' => 'int',
        'url' => 'string',
    ]);
});
