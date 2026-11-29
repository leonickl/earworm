<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    // drop previous version
    $db->sql('drop view if exists track_infos');

    // create new version
    $db->sql(file_get_contents(path('migrations/sql/track_infos.sql')));
});
