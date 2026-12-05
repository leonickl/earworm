<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('deezer_previews', [
        'isrc' => 'text not null',
        'url' => 'text not null',
    ]);
});