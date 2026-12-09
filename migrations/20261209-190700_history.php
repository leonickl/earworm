<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

/**
 * Migrate the history view. If the sql is updated,
 * just rename this migration file using the current
 * timestamp. Do not create a new migration for it.
 * Just override this one here.
 */
return new Migration(function (DB $db) {
    // drop previous version
    $db->sql('drop view if exists history');

    // create new version
    $db->sql(file_get_contents(path('migrations/sql/history.sql')));
});
