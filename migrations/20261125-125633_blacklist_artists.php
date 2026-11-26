<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('blacklist_artists', [
        'artist' => 'string not null',
    ]);
});
