<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('history_wavio', [
        'time' => 'string not null',
        'duration' => 'int not null',
        'title' => 'string not null',
        'artist' => 'string not null',
    ]);

    $db->sql(<<<'SQL'
        create unique index if not exists
        unique_history_wavio on
        history_wavio(time, title, artist)
    SQL);
});
