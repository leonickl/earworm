<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('local_covers', [
        'file' => 'string',
        'uuid' => 'string',
    ]);
});
